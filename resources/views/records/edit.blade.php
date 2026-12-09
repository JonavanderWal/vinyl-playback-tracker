<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Plaat bewerken: {{ $record->title }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('records.update', $record) }}" class="space-y-5">
                    @method('PUT')
                    @include('records._form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
