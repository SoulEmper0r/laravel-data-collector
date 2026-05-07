<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12" data-analytics-url="{{ route('analytics.summary') }}">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                    <p id="analytics-error" class="mt-2 text-sm text-red-600"></p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Визиты по часам</h3>
                    <canvas id="chart-visits-hour" height="220"></canvas>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Распределение по городам</h3>
                    <canvas id="chart-visits-city" height="220"></canvas>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        @vite(['resources/js/analytics-dashboard.js'])
    @endpush
</x-app-layout>
