<nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="text-2xl font-bold">
                    <span class="text-skillbantu-dark">Skill</span>
                    <span class="text-gray-800">Bantu</span>
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-8">
                <a href="{{ route('home') }}"
                    class="text-gray-700 hover:text-skillbantu-dark transition duration-300 {{ request()->routeIs('home') ? 'text-skillbantu-dark font-semibold' : '' }}">
                    Home
                </a>
                <a href="{{ route('fitur') }}"
                    class="text-gray-700 hover:text-skillbantu-dark transition duration-300 {{ request()->routeIs('fitur') ? 'text-skillbantu-dark font-semibold' : '' }}">
                    Fitur
                </a>
                <a href="{{ route('tentang') }}"
                    class="text-gray-700 hover:text-skillbantu-dark transition duration-300 {{ request()->routeIs('tentang') ? 'text-skillbantu-dark font-semibold' : '' }}">
                    Tentang
                </a>
                <a href="{{ route('kontak') }}"
                    class="text-gray-700 hover:text-skillbantu-dark transition duration-300 {{ request()->routeIs('kontak') ? 'text-skillbantu-dark font-semibold' : '' }}">
                    Kontak
                </a>
            </div>

            <!-- CTA Button -->
            <div class="hidden md:block">
                <a href="#"
                    class="bg-skillbantu-dark text-white px-5 py-2 rounded-full hover:bg-skillbantu-medium transition duration-300">
                    Daftar Sekarang
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden">
                <button id="mobile-menu-button" class="text-gray-700 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden pb-4">
            <a href="{{ route('home') }}" class="block py-2 text-gray-700 hover:text-skillbantu-dark">Home</a>
            <a href="{{ route('fitur') }}" class="block py-2 text-gray-700 hover:text-skillbantu-dark">Fitur</a>
            <a href="{{ route('tentang') }}" class="block py-2 text-gray-700 hover:text-skillbantu-dark">Tentang</a>
            <a href="{{ route('kontak') }}" class="block py-2 text-gray-700 hover:text-skillbantu-dark">Kontak</a>
            <a href="#" class="block py-2 mt-2 bg-skillbantu-dark text-white text-center rounded-lg">Daftar Sekarang</a>
        </div>
    </div>
</nav>

<script>
const button = document.getElementById('mobile-menu-button');
const menu = document.getElementById('mobile-menu');
if (button) {
    button.addEventListener('click', () => {
        menu.classList.toggle('hidden');
    });
}
</script>