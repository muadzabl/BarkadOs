@extends('layouts.app')

@section('content')
    @include('partials.login')

    <div id="appWrapper" class="{{ $currentUser ? '' : 'hidden' }} flex flex-col min-h-screen">
        @include('partials.header')

        <div class="flex flex-1">
            @include('partials.sidebar')

            <main class="flex-1 overflow-y-auto">
                <div class="max-w-5xl mx-auto p-4 sm:p-6 space-y-5 pb-24 lg:pb-8">
                    @include('tabs.dashboard')
                    @include('tabs.transactions')
                    @include('tabs.payroll')
                    @include('tabs.services')
                    @include('tabs.barbers')
                    @include('tabs.users')
                    @include('tabs.queue')
                    @include('tabs.stock')
                </div>
            </main>
        </div>

        @include('partials.bottom-nav')
    </div>

    @include('partials.modal-pos')
    @include('partials.modal-receipt')
    @include('partials.modal-queue')
    @include('partials.modals-crud')

    <div id="toast-container" class="fixed top-5 right-5 z-[9999] flex flex-col gap-2 max-w-sm pointer-events-none"></div>

    @include('partials.scripts')
@endsection
