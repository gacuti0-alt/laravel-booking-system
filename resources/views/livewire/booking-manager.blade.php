<div class="mt-4 space-y-2">
    @if(session()->has('success'))
        <div class="bg-green-100 p-2 rounded">
            {{ session('success') }}
        </div>
    @endif

    <input type="date" wire:model="start_date" class="border p-2 rounded w-full">
    <input type="date" wire:model="end_date" class="border p-2 rounded w-full">

    <button 
        wire:click="book"
        class="bg-blue-600 text-white px-4 py-2 rounded"
    >
        Book
    </button>
</div>