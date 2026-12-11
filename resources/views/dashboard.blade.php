<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}

                    @if (in_array(strtolower(auth()->user()->rolename ?? ''), ['manager', 'admin', 'magazijnmedewerker']))
                        <div class="mt-4">
                            <a href="{{ route('leveranciers.wijzigen.index') }}"
                               class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700">
                                Wijzigen leveranciers
                            </a>
                        </div>
                    @endif

                    @if (in_array(strtolower(auth()->user()->rolename ?? ''), ['manager', 'admin']))
                        <div class="mt-4">
                            <a href="{{ route('allergenen.index') }}"
                               class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700">
                                Overzicht Allergenen
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
