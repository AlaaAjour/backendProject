@extends('layouts.app')

@section('content')
<div class="relative flex min-h-screen items-center justify-center overflow-hidden bg-gray-950 px-4 py-10 text-gray-100">
    <div class="pointer-events-none absolute inset-0 opacity-60" style="background: radial-gradient(circle at 15% 20%, rgba(79, 70, 229, 0.22), transparent 40%), radial-gradient(circle at 85% 75%, rgba(16, 185, 129, 0.14), transparent 35%);"></div>

    <div class="relative z-10 w-full max-w-md rounded-3xl border border-gray-800 bg-gray-900/85 p-7 shadow-2xl shadow-black/35 backdrop-blur-xl sm:p-8">
        <div class="mb-8 text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-indigo-300">Store Assistant</p>
            <h1 class="mt-3 text-2xl font-semibold">Create your account</h1>
            <p class="mt-2 text-sm text-gray-400">Register once, then start chatting with your personalized AI assistant.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium text-gray-300">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required class="w-full rounded-xl border border-gray-700 bg-gray-950 px-4 py-2.5 text-sm text-gray-100 outline-none transition focus:border-indigo-500" />
                @error('name')
                    <p class="mt-1 text-xs text-red-300">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-gray-300">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-xl border border-gray-700 bg-gray-950 px-4 py-2.5 text-sm text-gray-100 outline-none transition focus:border-indigo-500" />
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

            <div>
                <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-gray-300">Confirm Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required class="w-full rounded-xl border border-gray-700 bg-gray-950 px-4 py-2.5 text-sm text-gray-100 outline-none transition focus:border-indigo-500" />
            </div>

            <button type="submit" class="mt-2 inline-flex w-full items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-500">
                Register
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-400">
            Already have an account?
            <a href="{{ route('login') }}" class="font-medium text-indigo-300 hover:text-indigo-200">Sign in</a>
        </p>
    </div>
</div>
@endsection
