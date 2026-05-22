@extends('layout')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-start">
        
        <div class="flex flex-col gap-4">
            <div class="w-full aspect-square bg-neutral-100 overflow-hidden border border-neutral-200">
                <img id="mainDisplayFrame" src="{{ $product->primary_image }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
            </div>
            
            <div class="grid grid-cols-4 gap-2">
                <button onclick="document.getElementById('mainDisplayFrame').src='{{ $product->primary_image }}'" class="aspect-square border border-neutral-300 bg-neutral-100 p-1 hover:border-black focus:border-black transition-colors">
                    <img src="{{ $product->primary_image }}" alt="Primary Thumbnail View" class="w-full h-full object-cover">
                </button>
                @if($product->secondary_image)
                <button onclick="document.getElementById('mainDisplayFrame').src='{{ $product->secondary_image }}'" class="aspect-square border border-neutral-200 bg-neutral-100 p-1 hover:border-black focus:border-black transition-colors">
                    <img src="{{ $product->secondary_image }}" alt="Alternate Angle Thumbnail View" class="w-full h-full object-cover">
                </button>
                @endif
            </div>
        </div>

        <div class="md:sticky md:top-24 space-y-6">
            <div>
                <span class="text-xs uppercase tracking-widest font-black text-neutral-400">{{ $product->brand->name }}</span>
                <h1 class="text-3xl font-bold tracking-tighter uppercase text-neutral-900 mt-1">{{ $product->name }}</h1>
                <p class="text-xl font-mono font-bold text-neutral-800 mt-2">${{ number_format($product->price, 2) }}</p>
                <p class="text-xs text-neutral-400 font-mono mt-1">SKU: {{ $product->sku }}</p>
            </div>

            <hr class="border-neutral-200">

            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-neutral-400 mb-2">Description</h3>
                <p class="text-xs text-neutral-600 leading-relaxed">{{ $product->description }}</p>
            </div>

            <form action="#" method="POST" class="space-y-6">
                @csrf
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-neutral-900">Select US Men's Size</h3>
                        <span class="text-[11px] text-neutral-400 underline cursor-pointer">Size Guide</span>
                    </div>
                    
                    <div class="grid grid-cols-4 gap-2">
                        @foreach($product->stocks as $stock)
                        <label class="relative border border-neutral-200 text-center py-3 text-xs cursor-pointer hover:border-black transition-colors flex flex-col justify-center items-center group">
                            <input type="radio" name="selected_size" value="{{ $stock->size }}" class="absolute opacity-0 pointer-events-none peer" required>
                            <span class="font-bold peer-checked:text-black">{{ $stock->size }}</span>
                            <span class="text-[9px] text-neutral-400 font-mono mt-0.5 block">({{ $stock->quantity }} left)</span>
                            
                            <div class="absolute inset-0 border-2 border-transparent peer-checked:border-black pointer-events-none"></div>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-neutral-400 mb-2">Selected Colorway Variant</h3>
                    <div class="flex gap-2">
                        <span class="inline-block h-6 w-6 rounded-full border border-neutral-400 bg-neutral-900 p-0.5 ring-2 ring-black" title="Default Core"></span>
                        <span class="inline-block h-6 w-6 rounded-full border border-neutral-200 bg-neutral-200 p-0.5" title="Alternate Mix (Sold Out)"></span>
                    </div>
                </div>

                <button type="submit" class="w-full bg-neutral-950 text-white py-4 text-xs font-bold uppercase tracking-widest hover:bg-neutral-800 transition-colors focus:outline-none focus:ring-2 focus:ring-neutral-950 focus:ring-offset-2">
                    Add To Bag
                </button>
            </form>
            
            <div class="bg-neutral-50 p-4 border border-neutral-200 space-y-2">
                <div class="flex items-center gap-3 text-xs">
                    <svg class="h-4 w-4 text-neutral-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Free express shipping on domestic orders above $150.</span>
                </div>
                <div class="flex items-center gap-3 text-xs">
                    <svg class="h-4 w-4 text-neutral-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.253 8H18"/></svg>
                    <span>100% authenticated marketplace inventory guarantee matrix.</span>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection