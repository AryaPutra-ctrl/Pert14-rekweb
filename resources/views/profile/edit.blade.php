<x-app-layout>
    <x-slot name="header">
        <h2 class="ui-head-title">{{ __('Profil Akun') }}</h2>
    </x-slot>

    <link rel="stylesheet" href="{{ asset('css/ui.css') }}">
    <script src="{{ asset('js/ui.js') }}" defer></script>

    <div class="ui-page">
        <div class="ui-container ui-container-sm">
            <div class="ui-card">
                <div class="ui-card-body">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="ui-card">
                <div class="ui-card-body">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="ui-card">
                <div class="ui-card-body">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
