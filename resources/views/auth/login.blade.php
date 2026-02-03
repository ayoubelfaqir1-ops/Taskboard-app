<x-guest-layout>
    <div class="text-center">
        <h1 class="text-5xl font-extrabold tracking-tight text-[#005461] dark:text-[#00B7B5]">TaskBoard</h1>
        <p class="mt-3 text-lg text-gray-600 dark:text-gray-400">Welcome back!</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mt-6" :status="session('status')" />

    <form class="mt-10" method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="sr-only">{{ __('Email') }}</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="Email"
                class="block w-full rounded-xl border-0 bg-[#F4F4F4] dark:bg-gray-700 px-6 py-4 text-gray-700 dark:text-gray-200 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-[#00B7B5]"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-5">
            <label for="password" class="sr-only">{{ __('Password') }}</label>
            <input
                id="password"
                name="password"
                type="password"
                required
                autocomplete="current-password"
                placeholder="Password"
                class="block w-full rounded-xl border-0 bg-[#F4F4F4] dark:bg-gray-700 px-6 py-4 text-gray-700 dark:text-gray-200 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-[#00B7B5]"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <button
            type="submit"
            class="mt-7 block w-full rounded-xl bg-[#018790] px-6 py-4 text-center font-semibold text-white shadow-sm transition hover:bg-[#005461] focus:outline-none focus:ring-2 focus:ring-[#00B7B5] focus:ring-offset-2"
        >
            Login
        </button>

        <p class="mt-8 text-center text-sm text-gray-600 dark:text-gray-400">
            Don't have an account?
            <a href="{{ route('register') }}" class="font-semibold text-[#00B7B5] hover:text-[#018790]">Sign Up</a>
        </p>

    </form>
</x-guest-layout>
