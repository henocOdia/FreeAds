<nav class="bg-gray-100 px-6 py-4 flex justify-between items-center shadow">
    <div>
        <a href="{{ route('home') }}" class="text-xl font-bold">FreeAds</a>
    </div>

    <div class="flex items-center space-x-4">
        <a href="{{ route('advertisements.index') }}" class="text-gray-700 hover:text-blue-600 transition-colors">
            Annonces
        </a>
        
        @auth
            <a href="{{ route('advertisements.create') }}" class="text-gray-700 hover:text-blue-600 transition-colors">
                Créer une annonce
            </a>
            <a href="{{ route('advertisements.my') }}" class="text-gray-700 hover:text-blue-600 transition-colors">
                Mes annonces
            </a>
            <a href="{{ route('profile') }}" class="text-gray-700 hover:text-blue-600 transition-colors">
                Profil
            </a>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="text-red-500 hover:text-red-700 transition-colors">
                    Se déconnecter
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 transition-colors">
                Se connecter
            </a>
            <a href="{{ route('register') }}" class="text-gray-700 hover:text-blue-600 transition-colors">
                S'inscrire
            </a>
        @endauth
    </div>
</nav>