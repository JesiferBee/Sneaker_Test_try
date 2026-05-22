@extends('layout')

@section('content')
<div class="w-full">
    
    <section class="bg-neutral-950 py-12 text-white overflow-hidden">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between mb-6">
                <div>
                    <span class="text-xs uppercase tracking-widest text-neutral-400 font-bold block mb-1">Live Inventory Releases</span>
                    <h2 class="text-3xl font-bold tracking-tighter uppercase sm:text-4xl">Trending Drops</h2>
                </div>
                <div class="text-xs text-neutral-400 tracking-wider">Scroll &rarr;</div>
            </div>
            
            <div class="flex gap-4 overflow-x-auto pb-4 no-scrollbar snap-x">
                @foreach($featuredProducts as $featured)
                <div class="w-72 shrink-0 bg-neutral-900 border border-neutral-800 snap-start p-3 hover:border-neutral-700 transition-all">
                    <div class="w-full h-40 bg-neutral-800 mb-3 overflow-hidden relative">
                        <img src="{{ $featured->primary_image }}" alt="{{ $featured->name }}" class="w-full h-full object-cover">
                        <span class="absolute top-2 left-2 bg-white text-black text-[9px] font-bold px-1.5 py-0.5 uppercase tracking-wide">
                            {{ $featured->brand->name }}
                        </span>
                    </div>
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <h3 class="text-sm font-bold tracking-tight truncate w-48">{{ $featured->name }}</h3>
                            <p class="text-xs text-neutral-400 font-mono mt-0.5">${{ number_format($featured->price, 2) }}</p>
                        </div>
                        <a href="{{ route('sneakers.show', $featured->slug) }}" class="bg-white text-black text-xs px-2.5 py-1.5 font-bold uppercase tracking-tight hover:bg-neutral-200 transition-colors">
                            View
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-8">
            
            <div class="w-full lg:w-48 shrink-0">
                <form action="{{ route('sneakers.index') }}" method="GET" id="filterForm" class="space-y-6">
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider border-b border-neutral-200 pb-2 mb-3">Brands</h3>
                        <div class="space-y-2">
                            @foreach($brands as $b)
                            <label class="flex items-center gap-2 text-xs font-medium cursor-pointer">
                                <input type="radio" name="brand" value="{{ $b->slug }}" onchange="document.getElementById('filterForm').submit()" {{ request('brand') == $b->slug ? 'checked' : '' }} class="accent-black">
                                <span class="{{ request('brand') == $b->slug ? 'font-bold' : '' }}">{{ $b->name }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider border-b border-neutral-200 pb-2 mb-3">US Size</h3>
                        <div class="grid grid-cols-4 gap-1">
                            @foreach(['7', '8', '9', '10', '11', '12', '13'] as $sz)
                            <label class="border {{ request('size') == $sz ? 'border-black bg-black text-white font-bold' : 'border-neutral-200 hover:border-black' }} text-center py-1.5 text-xs cursor-pointer transition-colors">
                                <input type="radio" name="size" value="{{ $sz }}" onchange="document.getElementById('filterForm').submit()" class="hidden" {{ request('size') == $sz ? 'checked' : '' }}>
                                {{ $sz }}
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider border-b border-neutral-200 pb-2 mb-3">Price Tier</h3>
                        <div class="space-y-2">
                            @foreach(['0-100' => 'Under $100', '100-200' => '$100 - $200', '200-500' => '$200+'] as $key => $lbl)
                            <label class="flex items-center gap-2 text-xs font-medium cursor-pointer">
                                <input type="radio" name="price_range" value="{{ $key }}" onchange="document.getElementById('filterForm').submit()" {{ request('price_range') == $key ? 'checked' : '' }} class="accent-black">
                                <span class="{{ request('price_range') == $key ? 'font-bold' : '' }}">{{ $lbl }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    @if(request()->anyFilled(['brand', 'size', 'price_range', 'search']))
                    <a href="{{ route('sneakers.index') }}" class="block text-center border border-black bg-white text-black py-2 text-xs font-bold uppercase tracking-tight hover:bg-neutral-50 transition-colors">
                        Clear All Filters
                    </a>
                    @endif
                </form>
            </div>

            <div class="flex-1">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-4 gap-y-8">
                    @forelse($products as $product)
                    <div class="group relative flex flex-col justify-between">
                        <a href="{{ route('sneakers.show', $product->slug) }}" class="block">
                            <div class="relative w-full aspect-square bg-neutral-100 overflow-hidden mb-3">
                                <img src="{{ $product->primary_image }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition-opacity duration-300 group-hover:opacity-0">
                                @if($product->secondary_image)
                                <img src="{{ $product->secondary_image }}" alt="{{ $product->name }} Alternate View" class="absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                                @endif
                            </div>
                            
                            <p class="text-[11px] uppercase tracking-wider font-bold text-neutral-400">{{ $product->brand->name }}</p>
                            <h3 class="text-sm font-bold tracking-tight text-neutral-900 mt-0.5">{{ $product->name }}</h3>
                            <p class="text-xs font-mono font-bold text-neutral-700 mt-1">${{ number_format($product->price, 2) }}</p>
                        </a>
                        
                        <div class="mt-3">
                            <a href="{{ route('sneakers.show', $product->slug) }}" class="w-full block text-center bg-neutral-900 text-white py-2 text-xs font-bold uppercase tracking-tighter opacity-0 group-hover:opacity-100 transition-opacity focus:opacity-100">
                                Quick View
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full py-16 text-center">
                        <p class="text-sm text-neutral-500">No matching sneaker products found inside the current filter pipeline criteria.</p>
                    </div>
                    @endforelse
                </div>

                <div class="mt-12 border-t border-neutral-200 pt-6">
                    {{ $products->links() }}
                </div>
            </div>

        </div>
    </section>
</div>
@endsection