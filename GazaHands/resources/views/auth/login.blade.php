@extends('layouts.app')

@section('content')
<div class="relative flex min-h-screen items-center justify-center overflow-hidden bg-gray-950 px-4 py-10 text-gray-100">
    <div class="pointer-events-none absolute inset-0 opacity-60" style="background: radial-gradient(circle at 10% 10%, rgba(79, 70, 229, 0.25), transparent 35%), radial-gradient(circle at 90% 85%, rgba(59, 130, 246, 0.15), transparent 30%);"></div>

    <div class="relative z-10 w-full max-w-md rounded-3xl border border-gray-800 bg-gray-900/85 p-7 shadow-2xl shadow-black/35 backdrop-blur-xl sm:p-8">
        <div class="mb-8 text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-indigo-300">Store Assistant</p>
            <h1 class="mt-3 text-2xl font-semibold">Welcome back</h1>
            <p class="mt-2 text-sm text-gray-400">Sign in to start chatting with your AI store helper.</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-gray-300">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="w-full rounded-xl border border-gray-700 bg-gray-950 px-4 py-2.5 text-sm text-gray-100 outline-none transition focus:border-indigo-500" />
                @error('email')
                    <p class="mt-1 text-xs text-red-300">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium text-gray-300">Password</label>
                <input id="password" name="password" type="password" required class="w-full rounded-xl border border-gray-700 bg-gray-950 px-4 py-2.5 text-sm text-gray-100 outline-none transition focus:border-indigo-500" />
                @error('password')
                    <p class="mt-1 text-xs text-red-300">{{ $message }}</p>
                @enderror
            </div>

            <label class="inline-flex items-center gap-2 text-sm text-gray-400">
                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-gray-600 bg-gray-900 text-indigo-500 focus:ring-indigo-500" />
                Remember me
            </label>

            <button type="submit" class="mt-2 inline-flex w-full items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-500">
                Sign in
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-400">
            New here?
            <a href="{{ route('register') }}" class="font-medium text-indigo-300 hover:text-indigo-200">Create an account</a>
        </p>
    </div>
</div>
@endsection
