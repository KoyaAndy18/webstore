<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center pt-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full bg-white/10 border border-white/20 rounded-3xl shadow-2xl backdrop-blur-md p-8 space-y-6">
            
            {{-- Header --}}
            <div class="text-center">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white mb-2">Welcome Back</h2>
                <p class="text-red-100/80 text-sm">Sign in to your WebStore account</p>
            </div>

            {{-- Session Status --}}
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form class="space-y-6" method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-red-100 font-medium"/>
                    <x-text-input id="email" class="mt-1 block w-full rounded-xl border border-white/20 bg-white/10 text-white focus:border-red-500 focus:ring-red-500 shadow-lg" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-rose-200"/>
                </div>

                {{-- Password --}}
                <div>
                    <x-input-label for="password" :value="__('Password')" class="text-red-100 font-medium"/>
                    <x-text-input id="password" class="mt-1 block w-full rounded-xl border border-white/20 bg-white/10 text-white focus:border-red-500 focus:ring-red-500 shadow-lg" type="password" name="password" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-rose-200"/>
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center space-x-2">
                        <input id="remember_me" type="checkbox" class="rounded border-white/30 text-red-500 focus:ring-red-500" name="remember">
                        <span class="text-sm text-red-100">{{ __('Remember me') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm text-red-200 hover:text-white font-medium">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif
                </div>

                {{-- Submit --}}
                <div>
                    <x-primary-button class="w-full py-3 text-lg font-semibold rounded-xl bg-red-600 hover:bg-red-700 focus:ring-2 focus:ring-offset-2 focus:ring-red-400 transition">
                        {{ __('Log in') }}
                    </x-primary-button>
                </div>

            </form>

            {{-- Footer --}}
            <p class="mt-6 text-center text-sm text-red-100/80">
                Don't have an account? 
                <a href="{{ route('register') }}" class="text-red-200 hover:text-white font-medium">Sign up</a>
            </p>
        </div>
    </div>
</x-guest-layout>