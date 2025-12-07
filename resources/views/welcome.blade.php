@extends('layouts.app')

@section('content')
<div class="homepage">

    <!-- Bandeau principal -->
    <section class="hero-section">
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="hero-title">
                        Gérez et mettez en valeur vos produits
                    </h1>
                    <p class="hero-subtitle">
                        Une interface simple et élégante pour présenter vos articles avec des images,
                        des descriptions claires et des prix bien mis en avant.
                    </p>

                    <div class="hero-actions">
                        @auth
                            <a href="{{ route('products.create') }}" class="btn btn-lg btn-hero-primary">
                                <i class="bi bi-plus-circle"></i> Ajouter un nouveau produit
                            </a>
                            <a href="{{ route('products.index') }}" class="btn btn-lg btn-hero-outline">
                                <i class="bi bi-box-seam"></i> Voir mes produits
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-lg btn-hero-primary">
                                <i class="bi bi-person-circle"></i> Se connecter
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-lg btn-hero-outline">
                                <i class="bi bi-person-plus"></i> Créer un compte
                            </a>
                        @endauth
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="hero-card-preview">
                        <div class="hero-card-header">
                            <span class="badge badge-soft">Aperçu produit</span>
                        </div>
                        <div class="hero-card-body">
                            <div class="hero-card-image"></div>
                            <h3 class="hero-card-title">Produit d’exemple</h3>
                            <p class="hero-card-text">
                                Image claire, prix visible, texte lisible : vos produits sont présentés
                                de façon professionnelle et attirante.
                            </p>
                            <div class="hero-card-footer">
                                <span class="hero-card-price">75 000 FCFA</span>
                                <span class="hero-card-tag">Catégorie : Services</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section produits en vedette -->
    <section class="featured-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Produits en vedette</h2>
                <p class="section-subtitle">
                    Un aperçu rapide de vos derniers produits ajoutés.
                </p>
            </div>

            @if($products->count() > 0)
                <div class="row g-4">
                    @foreach($products as $product)
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <div class="product-card">
                                <div class="product-image-wrapper">
                                    <img
                                        src="{{ asset('storage/' . $product->image_path) }}"
                                        alt="{{ $product->name }}"
                                        class="product-image"
                                        onerror="this.src='https://via.placeholder.com/400x300?text=Image+indisponible'"
                                    >
                                    <div class="product-price-chip">
                                        {{ number_format($product->price, 0, ',', ' ') }} FCFA
                                    </div>
                                </div>

                                <div class="product-body">
                                    @if(!empty($product->category))
                                        <span class="product-category">
                                            {{ $product->category }}
                                        </span>
                                    @endif

                                    <h3 class="product-title">
                                        {{ $product->name }}
                                    </h3>

                                    <p class="product-description">
                                        {{ \Illuminate\Support\Str::limit($product->details, 90) }}
                                    </p>

                                    <div class="product-meta">
                                        <span class="product-date">
                                            <i class="bi bi-calendar2"></i>
                                            Ajouté le {{ $product->created_at->format('d/m/Y') }}
                                        </span>
                                    </div>
                                </div>

                                <div class="product-footer">
                                    <a
                                        href="{{ route('products.public.show', $product) }}"
                                        class="btn btn-product"
                                    >
                                        <i class="bi bi-eye"></i> Voir les détails
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <h3>Aucun produit disponible pour le moment</h3>
                    <p>Revenez bientôt pour découvrir nos nouveaux produits !</p>
                    @auth
                        <a href="{{ route('products.create') }}" class="btn btn-product">
                            <i class="bi bi-plus-circle"></i> Ajouter mon premier produit
                        </a>
                    @endauth
                </div>
            @endif
        </div>
    </section>
</div>

<style>
    :root {
        --primary: #2563eb;
        --primary-soft: #e0ebff;
        --accent: #f97316;
        --bg-soft: #f4f6fb;
        --text-main: #111827;
        --text-muted: #6b7280;
        --radius-lg: 18px;
        --shadow-soft: 0 15px 40px rgba(15, 23, 42, 0.12);
    }

    .homepage {
        background: #f9fafb;
    }

    /* Hero */
    .hero-section {
        position: relative;
        padding: 72px 0 56px;
        background: radial-gradient(circle at top left, #dbeafe 0, #eff6ff 30%, #f9fafb 70%);
        overflow: hidden;
    }

    .hero-overlay {
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 80% 20%, rgba(37, 99, 235, 0.12), transparent 55%);
        pointer-events: none;
    }

    .hero-content {
        position: relative;
        z-index: 1;
    }

    .hero-title {
        font-size: clamp(2.4rem, 3vw, 3rem);
        font-weight: 800;
        color: var(--text-main);
        margin-bottom: 16px;
    }

    .hero-subtitle {
        font-size: 1.05rem;
        color: var(--text-muted);
        max-width: 600px;
        margin-bottom: 28px;
    }

    .hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .btn-hero-primary {
        background: var(--primary);
        border-radius: 999px;
        color: #fff;
        padding: 10px 26px;
        border: none;
        font-weight: 600;
        box-shadow: 0 10px 25px rgba(37, 99, 235, 0.35);
    }
    .btn-hero-primary:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .btn-hero-outline {
        border-radius: 999px;
        border: 1px solid #d1d5db;
        background: #fff;
        color: var(--text-main);
        padding: 10px 24px;
        font-weight: 500;
    }
    .btn-hero-outline:hover {
        border-color: var(--primary);
        color: var(--primary);
        background: #f9fafb;
    }

    .hero-card-preview {
        background: #0f172a;
        color: #fff;
        border-radius: 24px;
        padding: 18px;
        box-shadow: var(--shadow-soft);
        transform: translateY(8px);
    }

    .hero-card-header .badge-soft {
        background: rgba(148, 163, 184, 0.25);
        color: #e5e7eb;
        border-radius: 999px;
        padding: 5px 14px;
        font-size: 0.75rem;
    }

    .hero-card-body {
        background: rgba(15, 23, 42, 0.9);
        border-radius: 18px;
        padding: 16px;
        margin-top: 14px;
    }

    .hero-card-image {
        height: 160px;
        border-radius: 16px;
        background: linear-gradient(135deg, #1d4ed8, #f97316);
        margin-bottom: 14px;
    }

    .hero-card-title {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .hero-card-text {
        font-size: 0.9rem;
        color: #cbd5f5;
        margin-bottom: 10px;
    }

    .hero-card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.85rem;
        color: #e5e7eb;
    }

    .hero-card-price {
        font-weight: 700;
        color: #facc15;
    }

    /* Section produits en vedette */
    .featured-section {
        padding: 40px 0 60px;
    }

    .section-header {
        text-align: center;
        margin-bottom: 28px;
    }

    .section-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 6px;
    }

    .section-subtitle {
        color: var(--text-muted);
        font-size: 0.98rem;
    }

    /* Cartes produits */
    .product-card {
        background: #ffffff;
        border-radius: var(--radius-lg);
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 100%;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        border: 1px solid #e5e7eb;
    }

    .product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.14);
    }

    .product-image-wrapper {
        position: relative;
        overflow: hidden;
        padding-top: 65%;
        background: #f3f4f6;
    }

    .product-image {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .product-card:hover .product-image {
        transform: scale(1.06);
    }

    .product-price-chip {
        position: absolute;
        right: 12px;
        bottom: 12px;
        background: rgba(15, 23, 42, 0.85);
        color: #f9fafb;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .product-body {
        padding: 14px 16px 10px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .product-category {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 999px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 0.75rem;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .product-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 6px;
    }

    .product-description {
        font-size: 0.9rem;
        color: var(--text-muted);
        flex: 1;
        margin-bottom: 10px;
    }

    .product-meta {
        font-size: 0.8rem;
        color: #9ca3af;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .product-footer {
        padding: 10px 16px 14px;
        border-top: 1px solid #e5e7eb;
    }

    .btn-product {
        width: 100%;
        border-radius: 999px;
        border: none;
        background: #111827;
        color: #f9fafb;
        font-weight: 500;
        padding: 8px 12px;
        font-size: 0.9rem;
    }
    .btn-product:hover {
        background: #0f172a;
        color: #fff;
    }

    .empty-state {
        text-align: center;
        background: #fff;
        padding: 28px;
        border-radius: 18px;
        border: 1px dashed #d1d5db;
        max-width: 600px;
        margin: 0 auto;
    }

    @media (max-width: 767px) {
        .hero-section {
            padding: 40px 0 30px;
        }

        .hero-title {
            font-size: 2rem;
        }

        .hero-card-preview {
            display: none;
        }
    }
</style>
@endsection
