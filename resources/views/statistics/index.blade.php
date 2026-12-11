<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Statistieken</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($topRecords->isEmpty())
                <div class="bg-white shadow-sm rounded-lg p-6 text-gray-600">
                    Nog geen luistermomenten.
                    <a href="{{ route('recognitions.create') }}" class="text-indigo-600 hover:underline">Upload een fragment</a>
                    om te beginnen.
                </div>
            @else
                <div class="grid gap-6 md:grid-cols-2 items-start">
                    <section class="bg-white shadow-sm rounded-lg p-6">
                        <h3 class="font-semibold text-gray-900">Meest gedraaide platen</h3>

                        <ol class="mt-4 space-y-4">
                            @foreach ($topRecords as $record)
                                <li>
                                    <div class="text-sm break-words">
                                        <span class="font-medium text-gray-900">{{ $record['name'] }}</span>
                                        <span class="text-gray-500">– {{ $record['artist'] }}</span>
                                    </div>
                                    <div class="mt-1 flex items-center gap-2">
                                        {{-- De bovenste plaat heeft een volle staaf; de andere staven zijn daarmee in verhouding. --}}
                                        <div class="flex-1">
                                            <div class="h-4 rounded-sm bg-[#4a6fa5]" style="width: {{ round($record['count'] / $topRecords->first()['count'] * 100) }}%"></div>
                                        </div>
                                        <span class="w-12 text-right text-sm text-gray-600">{{ $record['count'] }}×</span>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </section>

                    <section class="bg-white shadow-sm rounded-lg p-6">
                        <h3 class="font-semibold text-gray-900">Favoriete artiesten</h3>

                        <ol class="mt-4 space-y-2">
                            @foreach ($topArtists as $artist)
                                <li class="flex justify-between gap-4 rounded-md border border-gray-200 px-4 py-2 text-sm">
                                    <span class="min-w-0 break-words text-gray-900">{{ $loop->iteration }}. {{ $artist['name'] }}</span>
                                    <span class="whitespace-nowrap text-gray-600">{{ $artist['count'] }} keer gedraaid</span>
                                </li>
                            @endforeach
                        </ol>
                    </section>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
