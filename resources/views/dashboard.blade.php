@php($role = auth()->user()->role ?? null)

@switch($role)
    @case('Admin')
        @include('dashboard-admin')
        @break
    @case('Employee')
        @include('dashboard-employee')
        @break
    @case('CEO')
        @include('dashboard-ceo')
        @break
    @case('Supervisor')
        @include('dashboard-supervisor')
        @break
    @default
        <x-layouts.app :title="__('Dashboard')">
            <div class="p-8 text-center">
                <h1 class="text-2xl font-bold">Welcome!</h1>
                <p>Your role is not recognized.</p>
            </div>
        </x-layouts.app>
@endswitch