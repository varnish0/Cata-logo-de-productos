<!DOCTYPE html>
<html lang="en" class="bg-[#050505] text-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NOUR NUE - @yield('title', 'Minimalist Elegance')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    html {
        scroll-behavior: smooth;
    }
        .fade-enter {
            opacity: 0;
            transform: translateY(10px);
        }
        .fade-enter-active {
            transition: opacity 0.5s ease-out, transform 0.5s ease-out;
        }
        .fade-enter-to {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body x-data="{show:true}" x-show="show" x-transition:enter="fade-enter" x-transition:enter-start="fade-enter" x-transition:enter-end="fade-enter-to" class="antialiased selection:bg-white selection:text-black min-h-screen flex flex-col">
    <header class="w-full py-8 px-6 md:px-12 flex justify-between items-center border-b border-white/10 sticky top-0 bg-[#050505]/90 backdrop-blur-sm z-50" x-data="{open:false}">
        <a href="/" class="text-2xl font-bold tracking-widest uppercase">
            NOUR NUE
        </a>
        <!-- Mobile menu button -->
        <button @click="open = !open" class="md:hidden text-gray-400 hover:text-white transition" aria-label="Toggle menu">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
        </button>
        <nav :class="{'block': open, 'hidden': !open}" class="hidden md:flex gap-8 text-sm tracking-widest uppercase text-gray-400">
            <a href="#" class="hover:text-white transition-colors duration-300">Collections</a>
            <a href="#" class="hover:text-white transition-colors duration-300">Journal</a>
            <a href="#" class="hover:text-white transition-colors duration-300">Cart (0)</a>
        </nav>
    </header>

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="w-full py-12 border-t border-white/10 mt-20 text-center text-sm text-gray-500 tracking-widest uppercase">
        <p>&copy; {{ date('Y') }} NOUR NUE. All rights reserved.</p>
    </footer>
</body>
</html>
