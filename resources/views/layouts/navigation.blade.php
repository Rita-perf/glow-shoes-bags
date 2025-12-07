<!-- Ajoutez ceci dans la navigation -->
@if (Route::has('products.public'))
    <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
        <x-nav-link :href="route('products.public')" :active="request()->routeIs('products.public')">
            {{ __('Glow Shoes & Bags') }}
        </x-nav-link>
    </div>
@endif