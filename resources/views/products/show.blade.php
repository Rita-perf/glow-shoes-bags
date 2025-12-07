@extends('layouts.app')

@section('content')
<div class="product-show py-5">
    <div class="container">
        <div class="mb-4">
            <a href="{{ url()->previous() }}" class="back-link">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
        </div>

        <div class="product-show-card">
            <div class="row g-4">
                <!-- Image principale -->
                <div class="col-lg-6">
                    <div class="product-main-image-wrapper">
                        <img
                            src="{{ asset('storage/' . $product->image_path) }}"
                            alt="{{ $product->name }}"
                            class="product-main-image"
                            onerror="this.src='https://via.placeholder.com/800x600?text=Image+indisponible';"
                        >
                    </div>
                </div>

                <!-- Infos produit -->
                <div class="col-lg-6">
                    <div class="product-info">
                        @if(!empty($product->category))
                            <span class="product-category-badge">
                                {{ $product->category }}
                            </span>
                        @endif

                        <h1 class="product-name">{{ $product->name }}</h1>

                        <div class="product-price-block">
                            <span class="product-price">
                                {{ number_format($product->price, 0, ',', ' ') }} FCFA
                            </span>
                            <span class="product-meta-small">
                                <i class="bi bi-calendar2"></i>
                                Ajouté le {{ $product->created_at->format('d/m/Y') }}
                            </span>
                        </div>

                        <div class="product-description-block">
                            <h2>Description</h2>
                            <p>
                                {{ $product->details ?: 'Aucune description détaillée fournie pour ce produit.' }}
                            </p>
                        </div>

                        @auth
                            @if(auth()->id() === $product->user_id)
                                <div class="product-actions">
                                    <a href="{{ route('products.edit', $product) }}"
                                       class="btn btn-product-secondary">
                                        <i class="bi bi-pencil"></i> Modifier
                                    </a>

                                    <form
                                        action="{{ route('products.destroy', $product) }}"
                                        method="POST"
                                        onsubmit="return confirm('Supprimer ce produit ?');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-product-danger">
                                            <i class="bi bi-trash"></i> Supprimer
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @endauth>
                    </div>
                </div>
            </div>
        </div>

        @if(isset($relatedProducts) && $relatedProducts->count() > 0)
            <div class="mt-5">
                <h3 class="related-title">Vous aimerez aussi</h3>
                <div class="row g-4 mt-2">
                    @foreach($relatedProducts as $related)
                        <div class="col-md-3 col-sm-6">
                            <div class="product-card">
                                <div class="product-image-wrapper">
                                    <img
                                        src="{{ asset('storage/' . $related->image_path) }}"
                                        alt="{{ $related->name }}"
                                        class="product-image"
                                        onerror="this.src='https://via.placeholder.com/400x300?text=Image+indisponible';"
                                    >
                                    <div class="product-price-chip">
                                        {{ number_format($related->price, 0, ',', ' ') }} FCFA
                                    </div>
                                </div>
                                <div class="product-body">
                                    <h4 class="product-title">
                                        {{ \Illuminate\Support\Str::limit($related->name, 40) }}
                                    </h4>
                                    <p class="product-description">
                                        {{ \Illuminate\Support\Str::limit($related->details, 60) }}
                                    </p>
                                </div>
                                <div class="product-footer">
                                    <a href="{{ route('products.public.show', $related) }}"
                                       class="btn btn-product-primary">
                                        Voir
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

<style>
    .product-show {
        background: #f3f4f6;
    }

    .product-show-card {
        background: #ffffff;
        border-radius: 24px;
        padding: 24px;
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.12);
        border: 1px solid #e5e7eb;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #4b5563;
        text-decoration: none;
        font-size: 0.9rem;
    }

    .back-link:hover {
        color: #111827;
    }

    .product-main-image-wrapper {
        border-radius: 20px;
        overflow: hidden;
        background: #f3f4f6;
    }

    .product-main-image {
        width: 100%;
        height: 100%;
        max-height: 480px;
        object-fit: cover;
        display: block;
    }

    .product-info {
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .product-category-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 0.75rem;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .product-name {
        font-size: 1.8rem;
        font-weight: 800;
        color: #111827;
        margin-bottom: 8px;
    }

    .product-price-block {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
        margin-bottom: 20px;
    }

    .product-price {
        font-size: 1.6rem;
        font-weight: 700;
        color: #16a34a;
    }

    .product-meta-small {
        font-size: 0.85rem;
        color: #6b7280;
    }

    .product-description-block h2 {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 6px;
        color: #111827;
    }

    .product-description-block p {
        font-size: 0.98rem;
        color: #4b5563;
        line-height: 1.6;
    }

    .product-actions {
        margin-top: auto;
        display: flex;
        gap: 10px;
        margin-top: 20px;
    }

    .btn-product-secondary,
    .btn-product-danger {
        border-radius: 999px;
        font-size: 0.9rem;
        padding: 8px 14px;
        font-weight: 500;
    }

    .btn-product-secondary {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        color: #111827;
    }
    .btn-product-secondary:hover {
        background: #eff6ff;
        border-color: #93c5fd;
        color: #1d4ed8;
    }

    .btn-product-danger {
        border: none;
        background: #ef4444;
        color: #f9fafb;
    }
    .btn-product-danger:hover {
        background: #b91c1c;
    }

    .related-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #111827;
    }
</style>
@endsection
