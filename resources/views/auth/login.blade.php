<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Login Form -->
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" 
                          type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" 
                          type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

       <div class="flex items-center justify-between mt-4">
    <label for="remember_me" class="inline-flex items-center">
        <input id="remember_me" type="checkbox" 
               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" 
               name="remember">
        <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
    </label>

    @if (Route::has('password.request'))
        <a class="text-sm text-blue-500 hover:underline" href="{{ route('password.request') }}">
            {{ __('Forgot your password?') }}
        </a>
    @endif
</div>


        <!-- Login Button -->
        <div class="flex justify-end mt-4">
            <x-primary-button>{{ __('Log in') }}</x-primary-button>
        </div>
        
    </form>

    <!-- 🔐 Two-Factor Modal -->
    @if(
     (!empty($showTwoFactorModal) && $showTwoFactorModal === true)
         || $errors->has('two_factor_code')
        )
        <div 
            x-data="{
                open: true,
                countdown: 0,
                success: @json(session('two_factor_success') ?? false),
                redirectUrl: @json(session('redirect_url') ?? null),
                startCountdown() {
                    this.countdown = 60;
                    const timer = setInterval(() => {
                        if (this.countdown > 0) this.countdown--;
                        else clearInterval(timer);
                    }, 1000);
                },
                closeModal() { this.open = false; }
            }"
            x-show="open"
            class="fixed inset-0 bg-gray-800 bg-opacity-60 flex items-center justify-center z-50"
            x-cloak
            x-init="
                @if(session('status') === 'Verification code resent!')
                    startCountdown()
                @endif

                if(success && redirectUrl){
                    setTimeout(() => {
                        open = false;
                        window.location.href = redirectUrl;
                    }, 1000);
                }
            "
        >
            <div class="bg-white items-center p-6 rounded-xl shadow-xl w-l max-w-l text-center relative">
                <!-- Close Button -->
                <button @click="closeModal()" 
                        class="absolute top-2 right-3 text-gray-500 hover:text-gray-800 text-3xl p-2">&times;</button>

                <h2 class="text-xl font-semibold mb-4 text-gray-800">Enter Verification Code</h2>
                <h3 class="text-lg font-medium mb-4 text-gray-700">Enter the code sent to your Email Account</h3>

                <!-- ✅ Success Message -->
                <template x-if="success">
                    <div class="mb-3 p-2 rounded bg-green-100 text-green-700 text-sm">
                        ✅ Verification successful! Redirecting...
                    </div>
                </template>

                <!-- 📢 Session Status -->
                @if (session('status'))
                    <div class="mb-3 p-2 rounded bg-green-100 text-green-700 text-sm">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- ❌ Error Message -->
                @if ($errors->has('two_factor_code'))
                    <div class="mb-3 p-2 rounded bg-red-100 text-red-700 text-sm">
                        ❌ {{ $errors->first('two_factor_code') }}
                    </div>
                    <script>
                        document.addEventListener("DOMContentLoaded", () => {
                            // force open modal again kapag mali ang PIN
                            const el = document.querySelector('[x-data]');
                            if (el && el.__x) {
                                el.__x.$data.open = true;
                            }
                        });
                    </script>
                @endif

                <!-- Verification Form -->
              <form method="POST" action="{{ route('two-factor.verify') }}">
    @csrf
    <input type="hidden" name="user_id" value="{{ $userId ?? session(['two_factor:user:id =>user->id']) }}">

    <x-text-input class="w-full border rounded p-2 mb-3 text-center text-xl tracking-widest"
                  type="text" name="two_factor_code"
                  placeholder="Enter 6-digit code" maxlength="6" required />

    <div class="flex flex-col gap-2 mt-2 w-full text-center">
        <x-primary-button class="w-full py-2 px-2 mx-auto block flex justify-center items-center">
            Verify
        </x-primary-button>

        <button formaction="{{ route('two-factor.resend') }}"
                formmethod="POST"
                class="w-full text-sm text-blue-500 hover:underline disabled:opacity-50 py-2 rounded border"
                :disabled="countdown > 0"
                x-on:click="startCountdown()">
            <span x-show="countdown === 0">Resend Code</span>
            <span x-show="countdown > 0">Resend in <span x-text="countdown"></span>s</span>
        </button>
    </div>
</form>

            </div>
        </div>
    @endif
</x-guest-layout>
