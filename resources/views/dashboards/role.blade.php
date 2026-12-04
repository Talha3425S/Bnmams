<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $role->label() }} Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100">
                <p class="font-medium">Welcome, {{ auth()->user()->name }}.</p>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ $role->description() }}</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($sections as $section)
                    @if ($section['route'])
                        <a href="{{ route($section['route']) }}"
                           class="block bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 hover:ring-2 hover:ring-indigo-500">
                            <h3 class="font-semibold text-gray-900 dark:text-gray-100">{{ $section['title'] }}</h3>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ $section['text'] }}</p>
                        </a>
                    @else
                        <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 opacity-60">
                            <h3 class="font-semibold text-gray-900 dark:text-gray-100">{{ $section['title'] }}</h3>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ $section['text'] }}</p>
                            <p class="mt-3 text-xs uppercase tracking-wide text-gray-500">Coming in {{ $section['phase'] }}</p>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
