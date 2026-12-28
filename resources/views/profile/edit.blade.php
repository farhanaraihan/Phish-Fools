<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6">
    <x-input-label for="phone_number" value="Phone Number (for SMS 2FA)" />
    <x-text-input id="phone_number" name="phone_number" type="tel" class="mt-1 block w-full" 
        value="{{ old('phone_number', $user->phone_number) }}" />
    <x-input-error class="mt-2" :messages="$errors->get('phone_number')" />
    <p class="mt-1 text-xs text-zinc-500">Required for SMS two-factor authentication</p>
</div>
</x-app-layout>
