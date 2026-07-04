@extends('layouts.app')

@section('content')
<div
    x-data="chatApp({
        initialConversationId: @js($conversation->id ?? null),
        initialMessages: @js(($messages ?? collect())->map(fn ($message) => [
            'id' => $message->id,
            'role' => $message->role,
            'content' => $message->content,
            'created_at' => $message->created_at,
        ])->values()),
        initialConversations: @js(($conversations ?? collect())->map(fn ($item) => [
            'id' => $item->id,
            'title' => $item->title ?: 'New chat',
            'url' => route('chat.show', $item),
        ])->values()),
        sendUrl: @js(route('chat.send')),
        deleteTemplate: @js(route('chat.destroy', '__ID__')),
        chatIndexUrl: @js(route('chat.index')),
        chatShowTemplate: @js(route('chat.show', '__ID__')),
    })"
    x-init="init()"
    class="relative flex h-screen overflow-hidden bg-gray-950 text-gray-100"
>
    <div class="pointer-events-none absolute inset-0 opacity-50" style="background: radial-gradient(circle at 15% 20%, rgba(79, 70, 229, 0.25), transparent 40%), radial-gradient(circle at 85% 80%, rgba(15, 23, 42, 0.75), transparent 50%);"></div>

    <div
        x-show="sidebarOpen"
        x-transition.opacity
        @click="sidebarOpen = false"
        class="fixed inset-0 z-20 bg-gray-950/70 backdrop-blur-sm lg:hidden"
    ></div>

    <aside
        class="fixed inset-y-0 left-0 z-30 flex w-80 flex-col border-r border-gray-800/80 bg-gray-900/85 backdrop-blur-xl transition-transform duration-300 lg:static lg:translate-x-0"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    >
        <div class="border-b border-gray-800/80 p-4">
            <button
                @click="newConversation()"
                class="group flex w-full items-center justify-center gap-2 rounded-xl border border-indigo-500/30 bg-indigo-500/10 px-4 py-3 text-sm font-semibold text-indigo-200 transition hover:border-indigo-400/70 hover:bg-indigo-500/20"
            >
                <svg class="h-4 w-4 transition group-hover:rotate-90" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                New Chat
            </button>
        </div>

        <div class="flex-1 space-y-2 overflow-y-auto p-3">
            <template x-if="conversations.length === 0">
                <div class="rounded-xl border border-dashed border-gray-700/70 bg-gray-900/40 p-4 text-center text-xs text-gray-500">
                    No conversations yet
                </div>
            </template>

            <template x-for="conversationItem in conversations" :key="conversationItem.id">
                <div
                    class="group flex items-start gap-2 rounded-xl px-2 py-2 text-sm transition"
                    :class="conversationItem.id === conversationId ? 'bg-gray-800 text-gray-100 shadow-[0_0_0_1px_rgba(99,102,241,.35)]' : 'text-gray-400 hover:bg-gray-800/70 hover:text-gray-200'"
                >
                    <a :href="conversationItem.url" class="flex min-w-0 flex-1 items-start gap-3 px-1 py-0.5">
                        <svg class="mt-0.5 h-4 w-4 flex-none" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h8m-8 4h5m7 5-4.5-2A8.97 8.97 0 0 1 12 18c-4.97 0-9-3.58-9-8s4.03-8 9-8 9 3.58 9 8c0 1.9-.74 3.64-2 5z" />
                        </svg>
                        <span class="line-clamp-2" x-text="conversationItem.title"></span>
                    </a>
                    <button
                        @click.prevent="deleteConversation(conversationItem.id)"
                        :disabled="deletingConversationId === conversationItem.id"
                        class="mt-0.5 inline-flex h-7 w-7 flex-none items-center justify-center rounded-md text-gray-500 transition hover:bg-gray-700/60 hover:text-red-300 disabled:opacity-40"
                        title="Delete conversation"
                        aria-label="Delete conversation"
                    >
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 7h12m-9 0V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2m-8 0 1 12a1 1 0 0 0 1 .92h6a1 1 0 0 0 1-.92L17 7" />
                        </svg>
                    </button>
                </div>
            </template>
        </div>
    </aside>

    <main class="relative z-10 flex min-w-0 flex-1 flex-col">
        <header class="flex items-center gap-3 border-b border-gray-800/70 bg-gray-950/70 px-4 py-3 backdrop-blur lg:px-6">
            <button
                @click="sidebarOpen = true"
                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-gray-700 text-gray-300 transition hover:text-white lg:hidden"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-600/20 text-indigo-300">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17 15 12l-5.25-5m6.75 10h.01M3 12a9 9 0 1 0 18 0 9 9 0 0 0-18 0z" />
                </svg>
            </div>

            <div>
                <h1 class="text-sm font-semibold tracking-wide">Store AI Assistant</h1>
                <p class="text-xs text-gray-400">Ask about products, prices, and categories</p>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="ml-auto">
                @csrf
                <button type="submit" class="inline-flex items-center rounded-lg border border-gray-700 px-3 py-1.5 text-xs font-medium text-gray-300 transition hover:border-gray-500 hover:text-white">
                    Logout
                </button>
            </form>
        </header>

        <section x-ref="messagesContainer" class="flex-1 space-y-6 overflow-y-auto px-4 py-6 sm:px-6">
            <template x-if="messages.length === 0">
                <div class="mx-auto mt-12 max-w-xl rounded-3xl border border-gray-800 bg-gray-900/60 p-8 text-center shadow-2xl shadow-black/20">
                    <div class="mx-auto mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-500/20 text-indigo-300">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M12 6v12m6-6H6m3-7h6a5 5 0 0 1 5 5v4a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5v-4a5 5 0 0 1 5-5z" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-semibold text-gray-100">Start your shopping conversation</h2>
                    <p class="mt-2 text-sm leading-relaxed text-gray-400">I can help you find products, compare categories, and answer store-related questions.</p>
                </div>
            </template>

            <template x-for="(message, index) in messages" :key="`${message.id}-${index}`">
                <div class="flex gap-3" :class="message.role === 'user' ? 'justify-end' : 'justify-start'">
                    <template x-if="message.role === 'assistant'">
                        <div class="mt-1 flex h-8 w-8 flex-none items-center justify-center rounded-full border border-gray-700 bg-gray-900 text-gray-200">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2v4m0 12v4m4.95-14.95-2.83 2.83m-2.24 2.24-2.83 2.83M22 12h-4M6 12H2m14.95 4.95-2.83-2.83m-2.24-2.24-2.83-2.83" />
                            </svg>
                        </div>
                    </template>

                    <div
                        class="max-w-[85%] rounded-2xl px-4 py-3 text-sm leading-relaxed shadow-lg sm:max-w-xl"
                        :class="message.role === 'user' ? 'rounded-tr-sm bg-indigo-600 text-white shadow-indigo-900/40' : 'rounded-tl-sm border border-gray-700 bg-gray-800 text-gray-100 shadow-black/30'"
                    >
                        <p class="whitespace-pre-wrap" x-text="message.content"></p>
                        <div class="mt-2 text-[11px]" :class="message.role === 'user' ? 'text-indigo-200/80' : 'text-gray-400'" x-text="formatTime(message.created_at)"></div>
                    </div>
                </div>
            </template>

            <div x-show="isTyping" x-transition.opacity class="flex justify-start gap-3">
                <div class="mt-1 flex h-8 w-8 flex-none items-center justify-center rounded-full border border-gray-700 bg-gray-900 text-gray-200">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2v4m0 12v4m4.95-14.95-2.83 2.83m-2.24 2.24-2.83 2.83M22 12h-4M6 12H2m14.95 4.95-2.83-2.83m-2.24-2.24-2.83-2.83" />
                    </svg>
                </div>
                <div class="rounded-2xl rounded-tl-sm border border-gray-700 bg-gray-800 px-4 py-3">
                    <div class="flex items-center gap-1.5">
                        <span class="h-2 w-2 animate-bounce rounded-full bg-gray-400" style="animation-delay: 0ms"></span>
                        <span class="h-2 w-2 animate-bounce rounded-full bg-gray-400" style="animation-delay: 150ms"></span>
                        <span class="h-2 w-2 animate-bounce rounded-full bg-gray-400" style="animation-delay: 300ms"></span>
                    </div>
                </div>
            </div>
        </section>

        <footer class="border-t border-gray-800/70 bg-gray-950/90 px-3 py-3 backdrop-blur sm:px-5 sm:py-4">
            <div class="mx-auto max-w-4xl rounded-2xl border border-gray-700 bg-gray-900/95 p-2 shadow-2xl shadow-black/30">
                <div class="flex items-end gap-2">
                    <textarea
                        x-ref="messageInput"
                        x-model="inputMessage"
                        @input="autoResize()"
                        @keydown.enter.prevent="!$event.shiftKey && sendMessage()"
                        rows="1"
                        class="max-h-44 min-h-[2.75rem] w-full resize-none bg-transparent px-3 py-2 text-sm leading-relaxed text-gray-100 outline-none placeholder:text-gray-500"
                        placeholder="Ask about a product... (Enter to send, Shift+Enter for new line)"
                        dir="auto"
                    ></textarea>
                    <button
                        @click="sendMessage()"
                        :disabled="isTyping || !inputMessage.trim()"
                        class="mb-1 inline-flex h-10 w-10 flex-none items-center justify-center rounded-xl bg-indigo-600 text-white transition hover:bg-indigo-500 disabled:cursor-not-allowed disabled:opacity-40"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 11.25 20.5 3 13 20.5l-2.5-7L3 11.25Z" />
                        </svg>
                    </button>
                </div>
                <p class="px-2 pb-1 text-center text-[11px] text-gray-500">AI responses can be imperfect. Verify critical details before acting.</p>
            </div>
        </footer>
    </main>
</div>

@push('scripts')
<script>
    function chatApp(config) {
        return {
            sidebarOpen: window.innerWidth >= 1024,
            conversationId: config.initialConversationId,
            conversations: config.initialConversations,
            messages: config.initialMessages,
            inputMessage: '',
            isTyping: false,
            deletingConversationId: null,
            sendUrl: config.sendUrl,
            deleteTemplate: config.deleteTemplate,
            chatIndexUrl: config.chatIndexUrl,
            chatShowTemplate: config.chatShowTemplate,

            init() {
                this.$nextTick(() => {
                    this.scrollToBottom(false);
                    this.autoResize();
                });
            },

            autoResize() {
                const textarea = this.$refs.messageInput;

                if (!textarea) {
                    return;
                }

                textarea.style.height = 'auto';
                textarea.style.height = `${Math.min(textarea.scrollHeight, 176)}px`;
            },

            formatTime(datetime) {
                if (!datetime) {
                    return '';
                }

                return new Date(datetime).toLocaleTimeString([], {
                    hour: '2-digit',
                    minute: '2-digit',
                });
            },

            scrollToBottom(smooth = true) {
                const container = this.$refs.messagesContainer;

                if (!container) {
                    return;
                }

                container.scrollTo({
                    top: container.scrollHeight,
                    behavior: smooth ? 'smooth' : 'auto',
                });
            },

            newConversation() {
                this.conversationId = null;
                this.messages = [];
                this.inputMessage = '';
                this.sidebarOpen = window.innerWidth >= 1024;
                window.history.pushState({}, '', this.chatIndexUrl);

                this.$nextTick(() => {
                    this.autoResize();
                    this.scrollToBottom(false);
                });
            },

            async deleteConversation(id) {
                if (this.deletingConversationId || !confirm('Delete this conversation?')) {
                    return;
                }

                this.deletingConversationId = id;

                try {
                    const response = await fetch(this.deleteTemplate.replace('__ID__', id), {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        },
                    });

                    const data = await response.json();

                    if (!response.ok || !data.success) {
                        throw new Error('Delete failed');
                    }

                    this.conversations = this.conversations.filter((item) => item.id !== id);

                    if (this.conversationId === id) {
                        this.newConversation();
                    }
                } catch (error) {
                    alert('Unable to delete conversation right now.');
                } finally {
                    this.deletingConversationId = null;
                }
            },

            async sendMessage() {
                const text = this.inputMessage.trim();

                if (!text || this.isTyping) {
                    return;
                }

                const creatingConversation = !this.conversationId;
                const userPreviewTitle = text.length > 50 ? `${text.slice(0, 50)}...` : text;

                this.messages.push({
                    id: Date.now(),
                    role: 'user',
                    content: text,
                    created_at: new Date().toISOString(),
                });

                this.inputMessage = '';
                this.isTyping = true;

                this.$nextTick(() => {
                    this.autoResize();
                    this.scrollToBottom();
                });

                try {
                    const response = await fetch(this.sendUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        },
                        body: JSON.stringify({
                            message: text,
                            conversation_id: this.conversationId,
                        }),
                    });

                    const data = await response.json();

                    if (!response.ok || !data.success) {
                        throw new Error(data.message || 'Unable to send message.');
                    }

                    this.conversationId = data.conversation_id;

                    if (creatingConversation) {
                        this.conversations.unshift({
                            id: data.conversation_id,
                            title: data.conversation_title || userPreviewTitle,
                            url: this.chatShowTemplate.replace('__ID__', data.conversation_id),
                        });
                    }

                    window.history.replaceState({}, '', this.chatShowTemplate.replace('__ID__', data.conversation_id));

                    this.messages.push({
                        id: Date.now() + 1,
                        role: 'assistant',
                        content: data.message,
                        created_at: new Date().toISOString(),
                    });
                } catch (error) {
                    this.messages.push({
                        id: Date.now() + 2,
                        role: 'assistant',
                        content: error?.message || 'An error happened while contacting the server. Please try again.',
                        created_at: new Date().toISOString(),
                    });
                } finally {
                    this.isTyping = false;
                    this.$nextTick(() => this.scrollToBottom());
                }
            },
        };
    }
</script>
@endpush
@endsection
