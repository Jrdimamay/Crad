<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Enter the verification code we sent to your email.') }}
    </div>

    @if (session('status'))
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('verify.store') }}">
        @csrf

        <div>
            <x-input-label for="two_factor_code" value="{{ __('Code') }}" />
            <x-text-input id="two_factor_code" class="block mt-1 w-full" type="text" name="two_factor_code" required autofocus />
            <x-input-error :messages="$errors->get('two_factor_code')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-4">
            <x-primary-button>
                {{ __('Verify') }}
            </x-primary-button>

            <a href="{{ route('verify.resend') }}" class="text-sm text-blue-600">
                {{ __('Resend Code') }}
            </a>
        </div>
    </form>
</x-guest-layout>
