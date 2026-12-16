<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Fragment uploaden</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @php($fout = session('error') ?? (request()->boolean('te_groot') ? 'Het bestand is te groot. Het mag maximaal 10 MB zijn.' : null))
            @if ($fout)
                <div class="rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">{{ $fout }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-xl p-6 space-y-5">
                <p class="text-gray-600">
                    Neem een kort stukje op van de plaat die je nu draait en upload het hier.
                    Tip: neem 10 tot 20 seconden op, dicht bij de speaker.
                </p>

                <form method="POST" action="{{ route('recognitions.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="fragment" value="Geluidsfragment" />
                        <input id="fragment" name="fragment" type="file" accept=".mp3,.wav,.m4a,audio/mpeg,audio/wav,audio/mp4" required
                               class="mt-1 block w-full text-sm text-gray-700 border border-gray-300 rounded-lg p-2 file:me-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:font-semibold file:text-brand-700 hover:file:bg-brand-100" />
                        <p class="mt-1 text-sm text-gray-500">mp3, wav of m4a · maximaal 10 MB</p>
                        <x-input-error :messages="$errors->get('fragment')" class="mt-2" />
                    </div>

                    <x-primary-button>Herkennen</x-primary-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
