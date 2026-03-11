<x-app-layout>

<div class="max-w-7xl mx-auto p-6">

    <h1 class="text-2xl font-bold mb-6">Properties</h1>

    <div class="grid grid-cols-3 gap-6">

        @foreach($properties as $property)

            <div class="border rounded p-4">

                <h2 class="text-xl font-semibold">
                    {{ $property->name }}
                </h2>

                <p class="text-gray-600">
                    {{ $property->description }}
                </p>

                <p class="font-bold mt-2">
                    ${{ $property->price_per_night }} / night
                    <livewire:booking-manager :property="$property" />
                </p>

            </div>

        @endforeach

    </div>

</div>

</x-app-layout>