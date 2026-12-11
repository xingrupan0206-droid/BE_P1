<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Overzicht Allergenen
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="GET" action="{{ route('allergenen.index') }}" class="mb-6 flex flex-wrap items-end gap-4">
                        <div>
                            <label for="allergeen" class="block text-sm font-medium text-gray-700">
                                Allergeen
                            </label>
                            <select id="allergeen" name="allergeen" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">Alle allergenen</option>
                                @foreach ($allergenen as $allergeen)
                                    <option value="{{ $allergeen->Id }}" @selected((string) $selectedAllergeenId === (string) $allergeen->Id)>
                                        {{ $allergeen->Naam }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700">
                            Maak selectie
                        </button>
                    </form>

                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse text-left">
                            <thead>
                                <tr class="border-b border-gray-300">
                                    <th scope="col" class="p-3">Naam Product</th>
                                    <th scope="col" class="p-3">Naam Allergeen</th>
                                    <th scope="col" class="p-3">Omschrijving</th>
                                    <th scope="col" class="p-3 text-center">Aantal Aanwezig</th>
                                    <th scope="col" class="p-3 text-center">Info</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($producten as $product)
                                    <tr class="border-b border-gray-200">
                                        <td class="p-3">{{ $product->ProductNaam }}</td>
                                        <td class="p-3">
                                            @forelse ($product->Allergenen as $allergeen)
                                                <div>{{ $allergeen->Naam }}</div>
                                            @empty
                                                -
                                            @endforelse
                                        </td>
                                        <td class="p-3">
                                            @forelse ($product->Allergenen as $allergeen)
                                                <div>{{ $allergeen->Omschrijving }}</div>
                                            @empty
                                                Dit product bevat geen allergeen
                                            @endforelse
                                        </td>
                                        <td class="p-3 text-center">{{ $product->AantalAanwezig ?? 'Onbekend' }}</td>
                                        <td class="p-3 text-center">
                                            <a href="{{ route('allergenen.leverancier', $product->ProductId) }}"
                                               aria-label="Leveranciersgegevens van {{ $product->ProductNaam }} bekijken"
                                               class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-gray-300 text-lg font-semibold text-gray-700 hover:bg-gray-50">
                                                <span aria-hidden="true">?</span>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="p-3">Er zijn geen producten met allergenen.</td>
                                    </tr>
                                @endforelse
                                @for ($emptyRow = 0; $emptyRow < 5 - max($producten->count(), 1); $emptyRow++)
                                    <tr class="h-14 border-b border-gray-200" aria-hidden="true">
                                        <td colspan="5"></td>
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $producten->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
