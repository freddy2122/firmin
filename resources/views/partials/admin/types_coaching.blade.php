@extends('layouts.dashboard')

@section('title', 'Types de coaching')

@section('content')
<div class="p-6 bg-white rounded shadow max-w-4xl mx-auto">

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-semibold">Types de coaching disponibles</h2>
        <button id="openModalBtn"
            class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
            + Ajouter un type
        </button>
    </div>

    @if(session('success'))
        <div class="mb-4 text-green-600">{{ session('success') }}</div>
    @endif

    @forelse($offers as $offer)
        <div class="mb-4 border-b pb-4">
            <h3 class="text-lg font-bold">{{ $offer->titre }} 
                <span class="text-sm text-gray-500">({{ number_format($offer->prix) }} FCFA)</span>
            </h3>
            <p class="text-gray-700">{{ $offer->description }}</p>
        </div>
    @empty
        <p class="text-gray-500">Aucun type défini pour le moment...</p>
    @endforelse

</div>

<!-- Modal -->
<div id="modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative">

        <button id="closeModalBtn"
            class="absolute top-2 right-2 text-gray-400 hover:text-gray-600 text-3xl font-bold leading-none">
            &times;
        </button>

        <h3 class="text-xl font-bold mb-4">Ajouter un type de coaching</h3>

        <form action="{{ route('coaching-offers.store') }}" method="POST" id="offerForm">
            @csrf

            <div class="mb-4">
                <label for="titre" class="block text-sm font-medium text-gray-700">Titre</label>
                <input type="text" name="titre" id="titre" required
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200" />
            </div>

            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                <textarea name="description" id="description" rows="3" required
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200"></textarea>
            </div>

            <div class="mb-4">
                <label for="prix" class="block text-sm font-medium text-gray-700">Prix (FCFA)</label>
                <input type="number" name="prix" id="prix" required
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200" />
            </div>

            <div class="mb-4">
                <label for="event_type_uuid" class="block text-sm font-medium text-gray-700">Type Calendly</label>
                <select name="event_type_uuid" id="event_type_uuid" required
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200">
                    <option value="">-- Sélectionner un type --</option>
                    @foreach($uuids as $uuid)
                        <option value="{{ $uuid['uuid'] }}">{{ $uuid['name'] }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                    Enregistrer
                </button>
            </div>
        </form>

    </div>
</div>

<script>
    // Modal JS vanilla
    const openModalBtn = document.getElementById('openModalBtn');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const modal = document.getElementById('modal');

    openModalBtn.addEventListener('click', () => {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    });

    closeModalBtn.addEventListener('click', () => {
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    });

    // Fermer modal si clic en dehors
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }
    });
</script>
@endsection
