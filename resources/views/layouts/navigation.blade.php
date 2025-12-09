<!-- resources/views/layouts/navigation.blade.php -->

<nav class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <!-- Liens de navigation -->
            <div class="hidden sm:flex sm:space-x-8">
                @if (Route::has('products.public'))
                    <x-nav-link :href="route('products.public')" :active="request()->routeIs('products.public')">
                        {{ __('Glow Shoes & Bags') }}
                    </x-nav-link>
                @endif
            </div>

            <!-- Boutons Connexion / Déconnexion -->
            <div class="flex items-center space-x-4">
                @auth
                    <!-- Déconnexion -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-shop-outline">
                            Déconnexion
                        </button>
                    </form>
                @else
                    <!-- Connexion -->
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="btn-shop-primary">
                            Connexion
                        </a>
                    @endif
                @endauth
            </div>

            <!-- Menu mobile (optionnel) -->
            <div class="-mr-2 flex items-center sm:hidden">
                <!-- Ici tu peux ajouter le bouton burger pour mobile si nécessaire -->
            </div>
        </div>
    </div>
</nav>
