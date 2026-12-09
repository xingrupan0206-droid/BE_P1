<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Overzicht leverancier gegevens
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="mb-4">
                        Leverancier van {{ $leverancier->ProductNaam }}
                    </p>

                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse text-left">
                            <thead>
                                <tr class="border-b border-gray-300">
                                    <th scope="col" class="p-3">Naam Leverancier</th>
                                    <th scope="col" class="p-3">Contactpersoon</th>
                                    <th scope="col" class="p-3">Mobiel</th>
                                    <th scope="col" class="p-3">Stad</th>
                                    <th scope="col" class="p-3">Straat</th>
                                    <th scope="col" class="p-3">Huisnummer</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b border-gray-200">
                                    <td class="p-3">{{ $leverancier->Naam }}</td>
                                    <td class="p-3">{{ $leverancier->ContactPersoon }}</td>
                                    <td class="p-3">{{ $leverancier->Mobiel }}</td>
                                    @if ($leverancier->HeeftAdresgegevens)
                                        <td class="p-3">{{ $leverancier->Stad }}</td>
                                        <td class="p-3">{{ $leverancier->Straat }}</td>
                                        <td class="p-3">{{ $leverancier->Huisnummer }}</td>
                                    @else
                                        <td colspan="3" class="p-3">Er zijn geen adresgegevens bekend.</td>
                                    @endif
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <a href="{{ route('allergenen.index') }}" class="mt-6 inline-flex rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Terug naar Overzicht Allergenen
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
