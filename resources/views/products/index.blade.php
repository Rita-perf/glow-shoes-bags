@extends('layouts.app')

@section('content')
<div class="container py-4 products-page">

    {{-- En-tête --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="page-title mb-1">
                Mes produits
            </h1>
            <p class="page-subtitle">
                Consultez et gérez vos produits. Ils s’affichent maintenant en grille, trois par ligne.
            </p>
        </div>

        <a href="{{ route('products.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Ajouter un produit
        </a>
        
    </div>

    {{-- Message flash --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Liste des produits --}}
    @if ($products->count() > 0)
        <div class="products-grid">
            @foreach ($products as $product)
                <div class="product-card">
                    {{-- Image --}}
                    <div class="product-image-wrapper">
                        <img
                            src="{{ asset('storage/' . $product->image_path) }}"
                            alt="{{ $product->name }}"
                            class="product-image"
                            onerror="this.src='https://via.placeholder.com/400x300?text=Image';"
                        >
                        <span class="product-price-chip">
                            {{ number_format($product->price, 0, ',', ' ') }} FCFA
                        </span>
                    </div>

                    {{-- Contenu --}}
                    <div class="product-body">
                        <h3 class="product-title">
                            {{ \Illuminate\Support\Str::limit($product->name, 45) }}
                        </h3>

                        <p class="product-description">
                            {{ \Illuminate\Support\Str::limit($product->details, 90) }}
                        </p>

                        <p class="product-meta">
                            Ajouté le {{ $product->created_at->format('d/m/Y') }}
                        </p>
                    </div>

                    {{-- Actions --}}
                    <div class="product-footer">
                        <div class="d-flex gap-2">
                            <a href="{{ route('products.show', $product) }}"
                               class="btn btn-sm btn-outline-info flex-fill">
                                Voir détails
                            </a>

                            <a href="{{ route('products.edit', $product) }}"
                               class="btn btn-sm btn-outline-warning flex-fill">
                                Modifier
                            </a>

                            <form
                                action="{{ route('products.destroy', $product) }}"
                                method="POST"
                                class="flex-fill"
                                onsubmit="return confirm('Supprimer ce produit ?');"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $products->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <h4>Aucun produit pour le moment</h4>
            <p class="text-muted mb-3">
                Ajoutez votre premier produit pour le voir apparaître ici.
            </p>
            <a href="{{ route('products.create') }}" class="btn btn-primary">
                Ajouter un produit
            </a>
        </div>
    @endif
</div>

<style>
    .products-page {
        background: #f5f5f7;
    }

    .page-title {
        font-size: 1.7rem;
        font-weight: 700;
        color: #111827;
    }

    .page-subtitle {
        color: #6b7280;
        font-size: 0.95rem;
    }

    /* ✅ Grille : 3 produits par ligne */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.5rem;
    }

    @media (max-width: 992px) {
        .products-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 576px) {
        .products-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    .product-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.06);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.14);
    }

    .product-image-wrapper {
        position: relative;
        height: 190px;
        background: #f3f4f6;
        overflow: hidden;
    }

    .product-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.3s ease;
    }

    .product-card:hover .product-image {
        transform: scale(1.05);
    }

    .product-price-chip {
        position: absolute;
        right: 10px;
        bottom: 10px;
        background: rgba(15, 23, 42, 0.92);
        color: #f9fafb;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .product-body {
        padding: 12px 14px 8px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .product-title {
        font-size: 1rem;
        font-weight: 700;
        color: #111827;
        margin-bottom: 4px;
    }

    .product-description {
        font-size: 0.9rem;
        color: #6b7280;
        flex: 1;
        margin-bottom: 6px;
    }

    .product-meta {
        font-size: 0.8rem;
        color: #9ca3af;
        margin-bottom: 4px;
    }

    .product-footer {
        padding: 10px 14px 12px;
        border-top: 1px solid #e5e7eb;
    }
</style>
@endsection
