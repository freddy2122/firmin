@extends('layouts.dashboard')

@section('title', 'Livres')

@section('content')

@if(session('success'))
    <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
        {{ session('success') }}
    </div>
@endif
@if ($errors->any())
    <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
        <strong>Erreur(s) :</strong>
        <ul class="list-disc list-inside text-sm mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


<div class="flex justify-between items-center mb-4">
    <h2 class="text-2xl font-bold">Liste des Livres</h2>
    <button id="openModalBtn" class="px-4 py-2 bg-primary text-white rounded hover:bg-red-600 transition">Ajouter un livre</button>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($livres as $livre)
        <div class="card p-4">
            @if($livre->image)
                <img src="{{ asset('storage/' . $livre->image) }}" class="w-full h-48 object-cover rounded mb-4" alt="Image du livre">
            @endif
            <h3 class="text-xl font-semibold mb-2">{{ $livre->titre }}</h3>
            <p class="text-gray-600 mb-2">Auteur : {{ $livre->auteur ?? '-' }}</p>
            <p class="text-gray-700">{{ Str::limit($livre->description, 100) }}</p>
        </div>
    @empty
        <p>Aucun livre pour le moment...</p>
    @endforelse
</div>

<!-- Modal -->
<div id="livreModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold">Ajouter un livre</h3>
            <button id="closeModalBtn" class="text-gray-600 hover:text-gray-900">&times;</button>
        </div>

        <form action="{{ route('livres.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <!-- Titre -->
    <div class="mb-4">
        <label for="titre" class="block font-semibold">Titre *</label>
        <input type="text" name="titre" id="titre" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-primary" value="{{ old('titre') }}">
        @error('titre')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    <!-- Auteur -->
    <div class="mb-4">
        <label for="auteur" class="block font-semibold">Auteur</label>
        <input type="text" name="auteur" id="auteur" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-primary" value="{{ old('auteur') }}">
        @error('auteur')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    <!-- Description -->
    <div class="mb-4">
        <label for="description" class="block font-semibold">Description</label>
        <textarea name="description" id="description" rows="4" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-primary">{{ old('description') }}</textarea>
        @error('description')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    <!-- Image -->
    <div class="mb-4">
        <label for="image" class="block font-semibold">Image</label>
        <input type="file" name="image" id="image" class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-primary">
        @error('image')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    <!-- Gratuit ou pas -->
    <div class="mb-4">
        <label for="is_gratuit" class="block font-semibold">Ce livre est-il gratuit ?</label>
        <select name="is_gratuit" id="is_gratuit" class="form-select w-full rounded border-gray-300">
            <option value="1">Oui</option>
            <option value="0">Non</option>
        </select>
        @error('is_gratuit')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    <!-- Prix si payant -->
    <div class="mb-4" id="prixField" style="display: none;">
        <label for="prix" class="block font-semibold">Prix (€)</label>
        <input type="number" step="0.01" name="prix" id="prix" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-primary" value="{{ old('prix') }}">
        @error('prix')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>
    <!-- Prix promotionnel -->
<div class="mb-4" id="prixPromoField" style="display: none;">
    <label for="prix_promo" class="block font-semibold">Prix promotionnel (€)</label>
    <input type="number" step="0.01" name="prix_promo" id="prix_promo" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-primary" value="{{ old('prix_promo') }}">
    @error('prix_promo')
        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
    @enderror
</div>


    <!-- PDF gratuit -->
    <div class="mb-4" id="pdfGratuitField">
        <label for="pdf_gratuit" class="block font-semibold">PDF (Gratuit)</label>
        <input type="file" name="pdf_gratuit" id="pdf_gratuit" class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-primary">
        @error('pdf_gratuit')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    <!-- PDF payant -->
    <div class="mb-4" id="pdfPayantField" style="display: none;">
        <label for="pdf_payant" class="block font-semibold">PDF (Payant)</label>
        <input type="file" name="pdf_payant" id="pdf_payant" class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-primary">
        @error('pdf_payant')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    <!-- Actions -->
    <div class="flex justify-end">
        <button type="button" id="cancelModalBtn" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 mr-2">Annuler</button>
        <button type="submit" class="px-4 py-2 bg-primary text-white rounded hover:bg-red-600">Sauvegarder</button>
    </div>
</form>

    </div>
</div>

<script>
    const openModalBtn = document.getElementById('openModalBtn');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const cancelModalBtn = document.getElementById('cancelModalBtn');
    const livreModal = document.getElementById('livreModal');

    openModalBtn.addEventListener('click', function() {
        livreModal.classList.remove('hidden');
    });

    closeModalBtn.addEventListener('click', function() {
        livreModal.classList.add('hidden');
    });

    cancelModalBtn.addEventListener('click', function() {
        livreModal.classList.add('hidden');
    });

    // Fermer modal en cliquant en dehors du modal
    livreModal.addEventListener('click', function(e) {
        if (e.target === livreModal) {
            livreModal.classList.add('hidden');
        }
    });
</script>
<script>
    const isGratuitSelect = document.getElementById('is_gratuit');
    const prixField = document.getElementById('prixField');
    const prixPromoField = document.getElementById('prixPromoField');
    const pdfGratuitField = document.getElementById('pdfGratuitField');
    const pdfPayantField = document.getElementById('pdfPayantField');

    function toggleFields() {
        const isGratuit = isGratuitSelect.value === '1';
        
        prixField.style.display = isGratuit ? 'none' : 'block';
        prixPromoField.style.display = isGratuit ? 'none' : 'block';
        
        pdfGratuitField.style.display = isGratuit ? 'block' : 'none';
        pdfPayantField.style.display = isGratuit ? 'none' : 'block';
    }

    isGratuitSelect.addEventListener('change', toggleFields);
    document.addEventListener('DOMContentLoaded', toggleFields);
</script>



@endsection
