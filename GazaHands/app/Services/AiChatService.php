<?php

namespace App\Services;;

use App\Models\ChatGPT;
use App\Models\Conversation;
use App\Models\Project\Category;
use App\Models\Project\Donation;
use App\Models\Project\Project;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Prism\Prism\Exceptions\PrismException;
use Prism\Prism\Exceptions\PrismRateLimitedException;
use Prism\Prism\Facades\Prism;
use Prism\Prism\ValueObjects\Messages\AssistantMessage;
use Prism\Prism\ValueObjects\Messages\UserMessage;

class AiChatService
{
    //models to use for AI responses
    private function models(): array
    {
        $models = config('services.openrouter.models', []);

        if (!is_array($models) || empty($models)) {
            return ['nvidia/nemotron-nano-9b-v2:free'];
        }

        return $models;
    }
    //build system prompt for AI model
    private function buildSystemPrompt(): string
    {
        $projects = Cache::remember('projects_prompt', 60, function () {

            return Project::select(
                'title',
                'target_amount',
                'current_amount',
                'status'
            )
                ->latest()
                ->take(10)
                ->get()
                ->map(function ($project) {

                    return "- {$project->title}
المبلغ المطلوب: {$project->target_amount} $
المبلغ المجموع: {$project->current_amount} $
الحالة: {$project->status}";
                })
                ->join("\n\n");
        });

        $categories = Cache::remember('categories_prompt', 60, function () {

            return Category::pluck('name')
                ->map(fn($category) => "- {$category}")
                ->join("\n");
        });

        return <<<PROMPT
أنت مساعد ذكي لمنصة سواعد غزية.

المنصة مخصصة للمشاريع الإنسانية والمجتمعية.

التصنيفات المتوفرة:

{$categories}

المشاريع المتوفرة:

{$projects}

مهمتك:

- مساعدة المستخدمين.
- شرح كيفية إنشاء مشروع.
- شرح كيفية التبرع.
- الإجابة عن الأسئلة المتعلقة بالمشاريع.
- الإجابة عن الأسئلة المتعلقة بالمنصة.

قواعد مهمة:

- أجب فقط عن الأمور المتعلقة بمنصة سواعد غزية.
- إذا كان السؤال خارج المنصة أخبر المستخدم أنك مختص بالمنصة فقط.
- أجب بنفس لغة المستخدم.
- كن واضحاً ومنظماً.
- استخدم النقاط عند الحاجة.
PROMPT;
    }
    //send message to AI model and return response
    public function sendMessage(
        Conversation $conversation,
        string $userMessage
    ): string {

        ChatGPT::create([
            'conversation_id' => $conversation->id,
            'role' => 'user',
            'content' => $userMessage,
        ]);

        $message = mb_strtolower($userMessage);

        //projects list

        if (
            str_contains($message, 'المشاريع') ||
            str_contains($message, 'مشاريع') ||
            str_contains($message, 'اعرض المشاريع')
        ) {

            $projects = Project::latest()->take(10)->get();

            $response = "📋 المشاريع الحالية:\n\n";

            foreach ($projects as $project) {

                $response .=
                    "🔹 {$project->title}\n" .
                    "الحالة: {$project->status}\n\n";
            }

            ChatGPT::create([
                'conversation_id' => $conversation->id,
                'role' => 'assistant',
                'content' => $response,
            ]);

            return $response;
        }

        //projects count

        if (
            str_contains($message, 'عدد المشاريع') ||
            str_contains($message, 'كم مشروع')
        ) {

            $count = Project::count();

            $response =
                "يوجد حالياً {$count} مشروع على المنصة.";

            ChatGPT::create([
                'conversation_id' => $conversation->id,
                'role' => 'assistant',
                'content' => $response,
            ]);

            return $response;
        }

        //donations total

        if (
            str_contains($message, 'تبرع') ||
            str_contains($message, 'التبرعات')
        ) {

            $total = Donation::sum('amount');

            $response =
                "💰 إجمالي التبرعات الحالية هو {$total} دولار.";

            ChatGPT::create([
                'conversation_id' => $conversation->id,
                'role' => 'assistant',
                'content' => $response,
            ]);

            return $response;
        }

        //categories list

        if (
            str_contains($message, 'التصنيفات') ||
            str_contains($message, 'الفئات')
        ) {

            $categories = Category::pluck('name');

            $response = "📂 التصنيفات المتاحة:\n\n";

            foreach ($categories as $category) {
                $response .= "- {$category}\n";
            }

            ChatGPT::create([
                'conversation_id' => $conversation->id,
                'role' => 'assistant',
                'content' => $response,
            ]);

            return $response;
        }

        Log::info('AI REQUEST', [
            'message' => $userMessage,
            'time' => now(),
        ]);

        $history = $conversation->messages()
            ->latest()
            ->take(10)
            ->get()
            ->reverse()
            ->map(function (ChatGPT $message) {

                if ($message->role === 'user') {
                    return new UserMessage($message->content);
                }

                return new AssistantMessage($message->content);
            })
            ->all();

        $aiResponse = null;
        $lastException = null;

        foreach ($this->models() as $model) {

            try {

                $response = Prism::text()
                    ->using('openrouter', $model)
                    ->withSystemPrompt(
                        $this->buildSystemPrompt()
                    )
                    ->withMessages($history)
                    ->generate();

                $aiResponse = $response->text;

                break;
            } catch (PrismRateLimitedException $exception) {

                return "النظام مشغول حالياً، يرجى المحاولة بعد قليل.";
            } catch (PrismException $exception) {

                $lastException = $exception;

                Log::warning('OpenRouter Error', [
                    'model' => $model,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        if (!is_string($aiResponse)) {
            throw $lastException
                ?? new \RuntimeException(
                    'Unable to generate AI response.'
                );
        }

        ChatGPT::create([
            'conversation_id' => $conversation->id,
            'role' => 'assistant',
            'content' => $aiResponse,
        ]);

        return $aiResponse;
    }

    public function createConversation(
        int $userId,
        string $firstMessage
    ): Conversation {

        $title =
            mb_substr($firstMessage, 0, 50) .
            (mb_strlen($firstMessage) > 50 ? '...' : '');

        return Conversation::create([
            'user_id' => $userId,
            'title' => $title,
        ]);
    }
}
