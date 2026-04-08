<nav class="bg-[#121212] border-b border-[#D4AF37]/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            {{-- Logo and Desktop Navigation --}}
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <img src="{{ asset('storage/motorcycles/logo.png') }}" alt="MotoAndy logo" class="w-10 h-10 object-cover rounded-lg" />
                    <span class="text-white font-bold text-lg">MotoAndy</span>
                </a>

                {{-- Desktop Navigation Links --}}
                <div class="hidden md:flex ml-10 space-x-8">
                    <a href="{{ route('home') }}" 
                       class="text-gray-300 hover:text-[#D4AF37] px-3 py-2 text-sm font-medium transition-colors duration-300 {{ request()->routeIs('home') ? 'text-[#D4AF37] border-b-2 border-[#D4AF37]' : '' }}">
                        Home
                    </a>
                    <a href="{{ route('motorcycles.index') }}" 
                       class="text-gray-300 hover:text-[#D4AF37] px-3 py-2 text-sm font-medium transition-colors duration-300 {{ request()->routeIs('motorcycles.*') ? 'text-[#D4AF37] border-b-2 border-[#D4AF37]' : '' }}">
                        Motorcycles
                    </a>
                    <a href="{{ route('about') }}" 
                       class="text-gray-300 hover:text-[#D4AF37] px-3 py-2 text-sm font-medium transition-colors duration-300 {{ request()->routeIs('about') ? 'text-[#D4AF37] border-b-2 border-[#D4AF37]' : '' }}">
                        About
                    </a>
                    <a href="{{ route('contact') }}" 
                       class="text-gray-300 hover:text-[#D4AF37] px-3 py-2 text-sm font-medium transition-colors duration-300 {{ request()->routeIs('contact') ? 'text-[#D4AF37] border-b-2 border-[#D4AF37]' : '' }}">
                        Contact
                    </a>
                    
                    @auth
                        <a href="{{ route('cart.view') }}" 
                           class="text-gray-300 hover:text-[#D4AF37] px-3 py-2 text-sm font-medium transition-colors duration-300 {{ request()->routeIs('cart.*') ? 'text-[#D4AF37] border-b-2 border-[#D4AF37]' : '' }}">
                            Cart
                        </a>
                        <a href="{{ route('orders.index') }}" 
                           class="text-gray-300 hover:text-[#D4AF37] px-3 py-2 text-sm font-medium transition-colors duration-300 {{ request()->routeIs('orders.*') ? 'text-[#D4AF37] border-b-2 border-[#D4AF37]' : '' }}">
                            Orders
                        </a>
                    @endauth
                </div>
            </div>

            {{-- Desktop Right Side Actions --}}
            <div class="hidden md:flex items-center space-x-4">
                @auth
                    <a href="{{ route('dashboard') }}" 
                       class="inline-flex items-center gap-2 text-gray-300 hover:text-[#D4AF37] font-medium px-4 py-2 rounded-lg hover:bg-[#D4AF37]/10 transition-colors duration-300 {{ request()->routeIs('dashboard') ? 'text-[#D4AF37] bg-[#D4AF37]/10' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
                        </svg>
                        <span class="text-sm">Dashboard</span>
                    </a>
                    
                    <div class="flex items-center space-x-3">
                        <span class="text-gray-300 font-medium">
                            {{ Auth::user()->name }}
                        </span>
                        
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" 
                                    class="text-gray-300 hover:text-[#D4AF37] font-medium transition-colors duration-300">
                                Logout
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" 
                       class="text-gray-300 hover:text-[#D4AF37] font-medium transition-colors duration-300">
                        Login
                    </a>
                    <a href="{{ route('register') }}" 
                       class="bg-[#D4AF37] text-[#121212] hover:bg-[#D4AF37]/90 font-medium px-4 py-2 rounded-lg transition-colors duration-300">
                        Register
                    </a>
                @endauth
            </div>

            {{-- Mobile menu button --}}
            <div class="md:hidden">
                <button type="button" 
                        id="mobile-menu-button"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-300 hover:text-[#D4AF37] hover:bg-[#D4AF37]/10 focus:outline-none transition-colors duration-300"
                        aria-controls="mobile-menu"
                        aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <svg class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg class="hidden h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile menu, hidden by default --}}
    <div class="hidden md:hidden" id="mobile-menu">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <a href="{{ route('home') }}" 
               class="text-gray-300 hover:text-[#D4AF37] hover:bg-[#D4AF37]/10 block px-3 py-2 rounded-md text-base font-medium transition-colors duration-300 {{ request()->routeIs('home') ? 'text-[#D4AF37] bg-[#D4AF37]/10' : '' }}">
                Home
            </a>
            <a href="{{ route('motorcycles.index') }}" 
               class="text-gray-300 hover:text-[#D4AF37] hover:bg-[#D4AF37]/10 block px-3 py-2 rounded-md text-base font-medium transition-colors duration-300 {{ request()->routeIs('motorcycles.*') ? 'text-[#D4AF37] bg-[#D4AF37]/10' : '' }}">
                Motorcycles
            </a>
            <a href="{{ route('about') }}" 
               class="text-gray-300 hover:text-[#D4AF37] hover:bg-[#D4AF37]/10 block px-3 py-2 rounded-md text-base font-medium transition-colors duration-300 {{ request()->routeIs('about') ? 'text-[#D4AF37] bg-[#D4AF37]/10' : '' }}">
                About
            </a>
            <a href="{{ route('contact') }}" 
               class="text-gray-300 hover:text-[#D4AF37] hover:bg-[#D4AF37]/10 block px-3 py-2 rounded-md text-base font-medium transition-colors duration-300 {{ request()->routeIs('contact') ? 'text-[#D4AF37] bg-[#D4AF37]/10' : '' }}">
                Contact
            </a>
            
            @auth
                <a href="{{ route('cart.view') }}" 
                   class="text-gray-300 hover:text-[#D4AF37] hover:bg-[#D4AF37]/10 block px-3 py-2 rounded-md text-base font-medium transition-colors duration-300 {{ request()->routeIs('cart.*') ? 'text-[#D4AF37] bg-[#D4AF37]/10' : '' }}">
                    Cart
                </a>
                <a href="{{ route('orders.index') }}" 
                   class="text-gray-300 hover:text-[#D4AF37] hover:bg-[#D4AF37]/10 block px-3 py-2 rounded-md text-base font-medium transition-colors duration-300 {{ request()->routeIs('orders.*') ? 'text-[#D4AF37] bg-[#D4AF37]/10' : '' }}">
                    Orders
                </a>
                <a href="{{ route('dashboard') }}" 
                   class="text-gray-300 hover:text-[#D4AF37] hover:bg-[#D4AF37]/10 block px-3 py-2 rounded-md text-base font-medium transition-colors duration-300 {{ request()->routeIs('dashboard') ? 'text-[#D4AF37] bg-[#D4AF37]/10' : '' }}">
                    Dashboard
                </a>
                
                <div class="px-3 py-2">
                    <div class="text-gray-300 text-sm font-medium">{{ Auth::user()->name }}</div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" 
                                class="text-gray-300 hover:text-[#D4AF37] text-sm font-medium mt-1 transition-colors duration-300">
                            Logout
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" 
                   class="text-gray-300 hover:text-[#D4AF37] hover:bg-[#D4AF37]/10 block px-3 py-2 rounded-md text-base font-medium transition-colors duration-300">
                    Login
                </a>
                <a href="{{ route('register') }}" 
                   class="bg-[#D4AF37] text-[#121212] hover:bg-[#D4AF37]/90 block px-3 py-2 rounded-md text-base font-medium text-center transition-colors duration-300">
                    Register
                </a>
            @endauth
        </div>
    </div>
</nav>

<script>
    // Mobile menu toggle functionality
    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIconOpen = mobileMenuButton.querySelector('.block');
        const menuIconClose = mobileMenuButton.querySelector('.hidden');
        
        mobileMenuButton.addEventListener('click', function() {
            const isExpanded = mobileMenuButton.getAttribute('aria-expanded') === 'true';
            
            // Toggle menu visibility
            mobileMenu.classList.toggle('hidden');
            
            // Toggle button state
            mobileMenuButton.setAttribute('aria-expanded', !isExpanded);
            
            // Toggle icons
            menuIconOpen.classList.toggle('hidden');
            menuIconClose.classList.toggle('hidden');
        });
        
        // Close mobile menu when clicking a link
        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function() {
                mobileMenu.classList.add('hidden');
                mobileMenuButton.setAttribute('aria-expanded', 'false');
                menuIconOpen.classList.remove('hidden');
                menuIconClose.classList.add('hidden');
            });
        });
    });
</script>
