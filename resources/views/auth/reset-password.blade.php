<x-guest-layout>
    <style>
        [x-cloak] { display: none !important; }
    </style>

    <div 
        x-data="passwordReset()" 
        class="flex items-center justify-center min-h-screen bg-gray-50 relative"
    >
        <!-- ✅ STEP 1: Email -->
        <div 
            x-show="step === 1"
            x-cloak
            class="w-full max-w-sm bg-white p-6 rounded-lg shadow text-center transition-all duration-300"
        >
            <h2 class="text-2xl font-semibold mb-4 text-gray-800">Forgot Password</h2>

            <form @submit.prevent="sendCode" class="space-y-3">
                <x-input-label for="email" :value="__('Email')" class="block text-left"/>
                <x-text-input 
                    id="email" 
                    type="email" 
                    x-model="email" 
                    required 
                    autofocus 
                    class="w-full mt-1 mb-2 text-center"
                />
                <x-primary-button type="submit" class="w-full py-2">
                    Send Verification Code
                </x-primary-button>
                <div class="mt-2 text-red-500" x-text="errorMessage"></div>
            </form>

            <div class="mt-4">
                <a href="{{ route('login') }}" class="text-sm text-blue-500 hover:underline">
                    ← Back to Login
                </a>
            </div>
        </div>

        <!-- ✅ STEP 2: Verification Code MODAL -->
        <div 
            x-show="step === 2"
            x-cloak
            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 transition"
        >
            <div class="bg-white p-6 rounded-xl shadow-xl w-full max-w-md text-center relative">
                <button 
                    @click="step = 1"
                    class="absolute top-3 right-3 text-gray-500 hover:text-gray-700"
                >
                    ✕
                </button>

                <h2 class="text-xl font-semibold mb-4">Enter Verification Code</h2>

                <form @submit.prevent="verifyCode">
                    <input 
                        type="email" 
                        x-model="email" 
                        readonly 
                        class="bg-gray-100 w-full rounded p-2 mb-3 text-center" 
                    />

                    <x-text-input 
                        type="text" 
                        x-model="code" 
                        placeholder="6-digit code" 
                        maxlength="6" 
                        required
                        @input="code = code.replace(/\D/g,'').slice(0,6)"
                        class="w-full border rounded p-2 mb-3 text-center text-xl tracking-widest"
                    />

                    <x-primary-button type="submit" class="w-full py-2 mb-2">
                        Verify Code
                    </x-primary-button>

                    <button 
                        type="button" 
                        @click="resendCode()" 
                        :disabled="countdown>0"
                        class="w-full text-sm text-blue-500 hover:underline disabled:opacity-50 py-2 rounded border"
                    >
                        <span x-text="countdown>0 ? `Resend in ${countdown}s` : 'Resend Code'"></span>
                    </button>

                    <div class="mt-2 text-red-500" x-text="errorMessage"></div>
                </form>
            </div>
        </div>

        <!-- ✅ STEP 3: Reset Password MODAL -->
        <div 
            x-show="step === 3"
            x-cloak
            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 transition"
        >
            <div class="bg-white p-6 rounded-xl shadow-xl w-full max-w-md text-center relative">
                <button 
                    @click="step = 1"
                    class="absolute top-3 right-3 text-gray-500 hover:text-gray-700"
                >
                    ✕
                </button>

                <h2 class="text-2xl font-semibold mb-4 text-gray-800">Reset Password</h2>

                <form @submit.prevent="resetPassword" class="space-y-3">
                    <x-input-label for="password" :value="__('New Password')" class="block text-left"/>
                    <x-text-input 
                        type="password" 
                        x-model="password" 
                        class="w-full mt-1 mb-2 text-center" 
                        required
                    />

                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="block text-left"/>
                    <x-text-input 
                        type="password" 
                        x-model="password_confirmation" 
                        class="w-full mt-1 mb-2 text-center" 
                        required
                    />

                    <x-primary-button type="submit" class="w-full py-2">
                        Reset Password
                    </x-primary-button>

                    <div class="mt-2 text-red-500" x-text="errorMessage"></div>
                </form>
            </div>
        </div>
    </div>

    <script>
    function passwordReset() {
        return {
            step: 1,
            email: '',
            code: '',
            password: '',
            password_confirmation: '',
            countdown: 0,
            errorMessage: '',

            sendCode() {
                this.errorMessage = '';
                fetch('{{ route("password.send_code") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({email: this.email})
                })
                .then(async res => {
                    const body = await res.json().catch(()=>({}));
                    if (res.ok && body.success) {
                        this.step = 2;
                        this.countdown = 60;
                        this.startCountdown();
                    } else {
                        this.errorMessage = body.message || 'May error. Subukang muli.';
                    }
                })
                .catch(() => this.errorMessage = 'May error. Subukang muli.');
            },

            startCountdown() {
                let interval = setInterval(() => {
                    if (this.countdown > 0) this.countdown--;
                    else clearInterval(interval);
                }, 1000);
            },

            resendCode() { this.sendCode(); },

            verifyCode() {
                this.errorMessage = '';
                if (this.code.length !== 6) {
                    this.errorMessage = 'Code must be 6 digits';
                    return;
                }

                fetch('{{ route("password.verify_code") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({email: this.email, code: this.code})
                })
                .then(async res => {
                    const body = await res.json().catch(()=>({}));
                    if (res.ok && body.success) {
                        this.step = 3;
                        this.code = '';
                    } else {
                        this.errorMessage = body.message || 'Invalid or expired code';
                    }
                })
                .catch(() => this.errorMessage = 'May error. Subukang muli.');
            },

            resetPassword() {
                this.errorMessage = '';
                fetch('{{ route("password.update") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        email: this.email,
                        password: this.password,
                        password_confirmation: this.password_confirmation
                    })
                })
                .then(async res => {
                    const body = await res.json().catch(()=>({}));
                    if (res.ok && body.success) {
                        alert(body.message);
                        window.location.href = '{{ route("login") }}';
                    } else {
                        this.errorMessage = body.message || 'May error. Subukang muli.';
                    }
                })
                .catch(() => this.errorMessage = 'May error. Subukang muli.');
            }
        }
    }
    </script>
</x-guest-layout>
