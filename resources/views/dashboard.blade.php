@extends('layouts.app')

@section('content')
<div class="container py-4 dashboard">

    {{-- ⭐ EN-TÊTE / HERO --}}
    <div class="mb-4">
        <div class="card dashboard-hero">
            <div class="card-body">
                <div class="dashboard-hero-layout">

                    {{-- Texte à gauche --}}
                    <div class="dashboard-hero-left">
                        <p class="dashboard-hero-badge mb-2">Tableau de bord</p>

                        <h1 class="dashboard-hero-title mb-2">
                            Bienvenue dans votre boutique
                            <span class="dashboard-hero-brand">Glow Shoes &amp; Bags</span>
                        </h1>

                        <p class="dashboard-hero-subtitle mb-0">
                            Gérez facilement vos chaussures, sacs et autres produits au même endroit.
                        </p>

                        <div class="dashboard-hero-stat mt-3">
                            <span class="dashboard-hero-stat-label">Produits actifs</span>
                            <span class="dashboard-hero-stat-value">{{ $totalProducts }}</span>
                        </div>
                    </div>

                    {{-- Boutons à droite (y compris Statistiques) --}}
                    <div class="dashboard-hero-right">
                        <a href="{{ route('products.create') }}" class="btn btn-success dashboard-btn">
                            <i class="bi bi-plus-circle"></i> Ajouter un produit
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-primary dashboard-btn">
                            <i class="bi bi-list"></i> Voir tous mes produits
                        </a>
                       <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Se déconnecter</button>
</form>
                        <a href="{{ route('products.public') }}" class="btn btn-outline-primary dashboard-btn">
                            <i class="bi bi-shop"></i> Visiter la boutique
                        </a>
                        {{-- 🔥 Bouton Statistiques qui ouvre la fenêtre --}}
                        <button type="button" id="openStatsBtn" class="btn btn-outline-secondary dashboard-btn">
                            <i class="bi bi-graph-up"></i> Statistiques
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- 🧺 Mes produits récents --}}
    <div class="mb-4">
        <div class="card dashboard-section-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Mes produits récents</h5>
                <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-primary">
                    Voir tout
                </a>
            </div>

            <div class="card-body">
                @if($userProducts->count() > 0)
                    {{-- ✅ 3 produits par ligne --}}
                    <div class="dashboard-products-grid">
                        @foreach($userProducts as $product)
                            <div class="card dashboard-product-card">
                                <div class="position-relative dashboard-product-image-wrapper">
                                    <img
                                        src="{{ asset('storage/' . $product->image_path) }}"
                                        class="dashboard-product-image"
                                        alt="{{ $product->name }}"
                                        onerror="this.src='https://via.placeholder.com/400x300?text=Image';"
                                    >
                                    <span class="dashboard-price-chip">
                                        {{ number_format($product->price, 0, ',', ' ') }} FCFA
                                    </span>
                                </div>

                                <div class="card-body">
                                    <h6 class="card-title mb-1">
                                        {{ \Illuminate\Support\Str::limit($product->name, 40) }}
                                    </h6>
                                    <p class="card-text small text-muted mb-2">
                                        {{ \Illuminate\Support\Str::limit($product->details, 70) }}
                                    </p>

                                    <div class="d-flex gap-2">
                                        <a href="{{ route('products.show', $product) }}"
                                           class="btn btn-sm btn-outline-info flex-fill">
                                            Voir
                                        </a>
                                        <a href="{{ route('products.edit', $product) }}"
                                           class="btn btn-sm btn-outline-warning flex-fill">
                                            Modifier
                                        </a>
                                    </div>
                                </div>

                                <div class="card-footer text-muted small">
                                    Ajouté {{ $product->created_at->diffForHumans() }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    <div class="d-flex justify-content-center mt-3">
                        {{ $userProducts->links() }}
                    </div>
                @else
                    <div class="text-center py-4">
                        <div class="mb-3">
                            <i class="bi bi-box" style="font-size: 48px; color: #6c757d;"></i>
                        </div>
                        <h4>Aucun produit</h4>
                        <p class="text-muted">Commencez par ajouter votre premier produit.</p>
                        <a href="{{ route('products.create') }}" class="btn btn-primary">
                            Créer mon premier produit
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>

{{-- 🪟 MODAL STATISTIQUES (caché par défaut) --}}
<div id="statsModal" class="stats-modal-overlay">
    <div class="stats-modal">
        <div class="stats-modal-header">
            <h5 class="mb-0">Statistiques de la boutique</h5>
            <button type="button" id="closeStatsBtn" class="btn-close-custom">&times;</button>
        </div>
        <div class="stats-modal-body">
            <p class="text-muted small mb-3">
                Vue d’ensemble de vos produits Glow Shoes &amp; Bags.
            </p>
            <div class="row g-3 text-center">
                <div class="col-md-3 col-6">
                    <div class="p-3 border rounded-3 dashboard-stat-box">
                        <p class="mb-1 text-muted small">Produits total</p>
                        <h3 class="text-primary mb-0 fw-bold">{{ $totalProducts }}</h3>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="p-3 border rounded-3 dashboard-stat-box">
                        <p class="mb-1 text-muted small">Prix moyen</p>
                        <h3 class="text-success mb-0 fw-bold">
                            {{ number_format($userProducts->avg('price') ?? 0, 0, ',', ' ') }} FCFA
                        </h3>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="p-3 border rounded-3 dashboard-stat-box">
                        <p class="mb-1 text-muted small">Produit le moins cher</p>
                        <h3 class="text-warning mb-0 fw-bold">
                            {{ $userProducts->min('price') ? number_format($userProducts->min('price'), 0, ',', ' ') . ' FCFA' : '—' }}
                        </h3>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="p-3 border rounded-3 dashboard-stat-box">
                        <p class="mb-1 text-muted small">Produit le plus cher</p>
                        <h3 class="text-danger mb-0 fw-bold">
                            {{ $userProducts->max('price') ? number_format($userProducts->max('price'), 0, ',', ' ') . ' FCFA' : '—' }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="stats-modal-footer text-end mt-3">
            <button type="button" id="closeStatsBtnBottom" class="btn btn-sm btn-secondary">
                Fermer
            </button>
        </div>
    </div>
</div>

<style>
    .dashboard {
        background: #f5f5f7;
    }

    /* 🧡 EN-TÊTE */
    .dashboard-hero {
        border-radius: 20px;
        border: 1px solid #fed7e2;
        background: linear-gradient(135deg, #fff7f2, #fdf2ff);
        box-shadow: 0 18px 40px rgba(251, 113, 133, 0.25);
    }

    .dashboard-hero-layout {
        display: flex;
        flex-wrap: wrap;
        gap: 1.5rem;
        justify-content: space-between;
        align-items: flex-start;
    }

    .dashboard-hero-left {
        flex: 1 1 280px;
        min-width: 0;
    }

    .dashboard-hero-right {
        flex: 0 1 360px;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 0.5rem;
    }

    .dashboard-hero-badge {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        color: #fb7185;
        font-weight: 600;
    }

    .dashboard-hero-title {
        font-size: 1.7rem;
        font-weight: 700;
        color: #111827;
    }

    .dashboard-hero-brand {
        color: #fb7185;
    }

    .dashboard-hero-subtitle {
        font-size: 0.95rem;
        color: #4b5563;
    }

    .dashboard-hero-stat {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 6px 12px;
        border-radius: 999px;
        background: #fff;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.08);
    }

    .dashboard-hero-stat-label {
        font-size: 0.8rem;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .dashboard-hero-stat-value {
        font-size: 1rem;
        font-weight: 700;
        color: #111827;
    }

    .dashboard-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 999px;
        padding-inline: 16px;
        font-size: 0.9rem;
        white-space: nowrap;
    }

    /* Sections */
    .dashboard-section-card {
        border-radius: 18px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.06);
    }

    .dashboard-section-card .card-header {
        background: #ffffff;
        border-bottom: 1px solid #e5e7eb;
        border-radius: 18px 18px 0 0;
    }

    /* Produits récents : 3 par ligne */
    .dashboard-products-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.2rem;
    }

    @media (max-width: 992px) {
        .dashboard-products-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 576px) {
        .dashboard-products-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .dashboard-hero-right {
            align-items: flex-start;
        }
    }

    /* Cartes produits */
    .dashboard-product-card {
        border-radius: 14px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        background: #ffffff;
        display: flex;
        flex-direction: column;
    }

    .dashboard-product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 30px rgba(15, 23, 42, 0.14);
    }

    .dashboard-product-image-wrapper {
        height: 140px;
        background: #f3f4f6;
        overflow: hidden;
    }

    .dashboard-product-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
        display: block;
    }

    .dashboard-product-card:hover .dashboard-product-image {
        transform: scale(1.05);
    }

    .dashboard-price-chip {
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

    .dashboard-stat-box {
        background: #ffffff;
    }

    /* 🪟 Modal stats */
    .stats-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.45);
        display: none; /* caché par défaut */
        justify-content: center;
        align-items: center;
        z-index: 9999;
        padding: 1rem;
    }

    .stats-modal {
        background: #ffffff;
        border-radius: 18px;
        max-width: 800px;
        width: 100%;
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.25);
        padding: 1.25rem 1.5rem 1rem;
    }

    .stats-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #e5e7eb;
        padding-bottom: 0.5rem;
        margin-bottom: 0.75rem;
    }

    .btn-close-custom {
        background: transparent;
        border: none;
        font-size: 1.4rem;
        line-height: 1;
        cursor: pointer;
        color: #6b7280;
    }

    .btn-close-custom:hover {
        color: #111827;
    }

    .stats-modal-body {
        max-height: 60vh;
        overflow-y: auto;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const openBtn = document.getElementById('openStatsBtn');
        const modal = document.getElementById('statsModal');
        const closeTop = document.getElementById('closeStatsBtn');
        const closeBottom = document.getElementById('closeStatsBtnBottom');

        if (openBtn && modal) {
            openBtn.addEventListener('click', function () {
                modal.style.display = 'flex';
            });
        }

        function closeModal() {
            if (modal) {
                modal.style.display = 'none';
            }
        }

        if (closeTop) {
            closeTop.addEventListener('click', closeModal);
        }
        if (closeBottom) {
            closeBottom.addEventListener('click', closeModal);
        }

        // Fermer en cliquant sur le fond sombre
        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) {
                    closeModal();
                }
            });
        }
    });
</script>
@endsection
