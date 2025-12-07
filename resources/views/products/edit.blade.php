@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Modifier le produit</h1>

    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary mb-3">
        ← Retour à mes produits
    </a>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Erreurs :</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product) }}"
          method="POST"
          enctype="multipart/form-data"
          class="card p-4 shadow-sm">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nom du produit</label>
            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ old('name', $product->name) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Prix (€)</label>
            <input type="number"
                   step="0.01"
                   name="price"
                   class="form-control"
                   value="{{ old('price', $product->price) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Catégorie</label>
            @php
                $currentCategory = old('category', $product->category);
            @endphp
            <select name="category" class="form-control">
                <option value="">-- Choisir une catégorie --</option>
                <option value="Electronique" {{ $currentCategory === 'Electronique' ? 'selected' : '' }}>Électronique</option>
                <option value="Vêtements" {{ $currentCategory === 'Vêtements' ? 'selected' : '' }}>Vêtements</option>
                <option value="Alimentation" {{ $currentCategory === 'Alimentation' ? 'selected' : '' }}>Alimentation</option>
                <option value="Maison" {{ $currentCategory === 'Maison' ? 'selected' : '' }}>Maison</option>
                <option value="Autre" {{ $currentCategory === 'Autre' ? 'selected' : '' }}>Autre</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="details"
                      rows="4"
                      class="form-control">{{ old('details', $product->details) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Image actuelle</label><br>
            <img src="{{ asset('storage/' . $product->image_path) }}"
                 alt="{{ $product->name }}"
                 style="max-width: 200px; height: auto;"
                 onerror="this.src='https://via.placeholder.com/200x150?text=Image+indisponible'">
        </div>

        <div class="mb-3">
            <label class="form-label">Nouvelle image (optionnel)</label>
            <input type="file"
                   name="image"
                   class="form-control"
                   accept="image/*">
        </div>

        <button type="submit" class="btn btn-primary">
            Mettre à jour
        </button>
    </form>
</div>
@endsection
