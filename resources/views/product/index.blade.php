@extends('layouts.app')

@section('title', 'Katalog Produk')

@section('content')
<div class="container mx-auto px-4 py-12">
    <h1 class="text-3xl font-semibold mb-8 text-center">Katalog Produk</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
        @foreach($products as $product)
            <div class="bg-white shadow-lg rounded-lg overflow-hidden border">
                {{-- Gambar Produk --}}
                <a href="{{ route('product.show', $product->slug) }}">
                    <img src="{{ asset('storage/' . $product->main_image) }}" alt="{{ $product->name }}" class="w-full h-80 object-cover">
                </a>

                <div class="p-4">
                    {{-- Nama Produk --}}
                    <h2 class="text-lg font-bold mb-1">{{ strtoupper($product->name) }}</h2>
                    
                    {{-- Harga --}}
                    <p class="text-gray-700 mb-2">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

                    {{-- Ukuran --}}
                    <div class="flex gap-2 mb-2">
                        <span class="border px-3 py-1 text-sm">35 ML</span>
                        <span class="border px-3 py-1 text-sm">50 ML</span>
                    </div>

                    {{-- Label Kategori --}}
                    <div class="flex gap-2 mb-4">
                        @if($product->is_new)
                            <span class="bg-yellow-400 text-xs font-semibold px-2 py-1 rounded">New</span>
                        @endif
                        @if($product->is_best_seller)
                            <span class="bg-yellow-700 text-white text-xs font-semibold px-2 py-1 rounded">Best Seller</span>
                        @endif
                    </div>

                    {{-- Tombol Tambah ke Keranjang --}}
                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full bg-yellow-600 hover:bg-yellow-700 text-white font-medium py-2 rounded transition">
                            Tambahkan Ke Keranjang
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
