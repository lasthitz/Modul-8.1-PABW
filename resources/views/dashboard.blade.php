<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    You're logged in!
                </div>
            </div>

            {{-- MENU MODUL 8 --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-3">Menu Job Finder</h3>

                    <a href="{{ route('inventaris.index') }}"
                       class="inline-block px-4 py-2 bg-blue-600 text-white rounded-md mr-2">
                        Lowongan Pekerjaan
                    </a>

                    <a href="{{ route('pendaftaran.index') }}"
                       class="inline-block px-4 py-2 bg-green-600 text-white rounded-md">
                        Lamaran Pekerjaan
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
