@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Ajouter un produit</h1>

    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary mb-3">
        ← Retour à mes produits
    </a>

    {{-- Affichage des messages d'erreur --}}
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

    {{-- Formulaire de création de produit --}}
    <form
        action="{{ route('products.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="card p-4 shadow-sm"
    >
        @csrf

        {{-- Nom du produit --}}
        <div class="mb-3">
            <label class="form-label">Nom du produit <span class="text-danger">*</span></label>
            <input
                type="text"
                name="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}"
                required
            >
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Prix --}}
        <div class="mb-3">
            <label class="form-label">Prix (€) <span class="text-danger">*</span></label>
            <input
                type="number"
                step="0.01"
                name="price"
                class="form-control @error('price') is-invalid @enderror"
                value="{{ old('price') }}"
                required
            >
            @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Catégorie --}}
        <div class="mb-3">
            <label class="form-label">Catégorie</label>
            <select
                name="category"
                class="form-control @error('category') is-invalid @enderror"
            >
                <option value="">-- Choisir une catégorie --</option>
                <option value="Electronique" {{ old('category') === 'Electronique' ? 'selected' : '' }}>Électronique</option>
                <option value="Vêtements"   {{ old('category') === 'Vêtements'   ? 'selected' : '' }}>Vêtements</option>
                <option value="Alimentation"{{ old('category') === 'Alimentation'? 'selected' : '' }}>Alimentation</option>
                <option value="Maison"      {{ old('category') === 'Maison'      ? 'selected' : '' }}>Maison</option>
                <option value="Autre"       {{ old('category') === 'Autre'       ? 'selected' : '' }}>Autre</option>
            </select>
            @error('category')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Description --}}
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea
                name="details"
                rows="4"
                class="form-control @error('details') is-invalid @enderror"
                placeholder="Décrivez votre produit..."
            >{{ old('details') }}</textarea>
            @error('details')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Image --}}
        <div class="mb-3">
            <label class="form-label">Image du produit <span class="text-danger">*</span></label>
            <input
                type="file"
                name="image"
                class="form-control @error('image') is-invalid @enderror"
                accept="image/*"
                required
            >
            <small class="text-muted">
                Formats acceptés : jpg, jpeg, png, gif, webp – max 2 Mo
            </small>
            @error('image')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- Bouton d'enregistrement --}}
        <button type="submit" class="btn btn-success">
            Enregistrer
        </button>
    </form>
</div>
@endsection
