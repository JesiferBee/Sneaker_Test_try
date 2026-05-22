<!DOCTYPE html>
<html lang="en" class="bg-white text-neutral-900 antialiased">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOLE SOURCE // Sneaker Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;600;700&display=swap');
        body { font-family: 'Space Grotesk', sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between">

    <nav class="sticky top-0 z-50 w-full border-b border-neutral-200 bg-white/80 backdrop-blur-md">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-14 items-center justify-between gap-4">
                
                <a href="{{ route('sneakers.index') }}" class="text-xl font-bold tracking-tighter text-black">
                    SOLE<span class="text-neutral-500">SOURCE</span>
                </a>

                <div class="flex-1 max-w-md hidden md:block">
                    <form action="{{ route('sneakers.index') }}" method="GET" class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search models, SKUs..." class="w-full bg-neutral-100 border border-transparent py-1.5 pl-4 pr-10 text-xs focus:border-black focus:bg-white focus:outline-none transition-colors">
                        <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-400 hover:text-black">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </button>
                    </form>
                </div>

                <div class="flex items-center gap-6">
                    <div class="relative group">
                        <button class="text-xs font-semibold tracking-wide uppercase flex items-center gap-1 py-2">
                            Brands
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="absolute right-0 top-full hidden group-hover:block w-40 bg-white border border-neutral-200 shadow-xl p-1">
                            <a href="{{ route('sneakers.index') }}" class="block px-3 py-2 text-xs hover:bg-neutral-100">All Brands</a>
                            <a href="{{ route('sneakers.index', ['brand' => 'nike']) }}" class="block px-3 py-2 text-xs hover:bg-neutral-100">Nike</a>
                            <a href="{{ route('sneakers.index', ['brand' => 'adidas']) }}" class="block px-3 py-2 text-xs hover:bg-neutral-100">Adidas</a>
                            <a href="{{ route('sneakers.index', ['brand' => 'puma']) }}" class="block px-3 py-2 text-xs hover:bg-neutral-100">Puma</a>
                            <a href="{{ route('sneakers.index', ['brand' => 'new-balance']) }}" class="block px-3 py-2 text-xs hover:bg-neutral-100">New Balance</a>
                        </div>
                    </div>

                    <a href="#" class="relative p-1 text-neutral-900 hover:text-neutral-500 transition-colors">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        <span class="absolute -top-1 -right-1 flex h-4 w-4 items-center justify-center bg-black text-[9px] font-bold text-white rounded-full">3</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="border-t border-neutral-200 bg-neutral-50 py-8 text-center text-xs text-neutral-500">
        <p>&copy; {{ date('Y') }} SOLE SOURCE framework architecture. Built optimized for high scannability structural interfaces.</p>
    </footer>

</body>
</html>