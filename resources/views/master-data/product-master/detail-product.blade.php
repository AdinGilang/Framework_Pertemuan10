<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Product Detail') }}
    </h2>
    <p class="text-sm text-gray-500">Menampilkan informasi detail produk</p>
  </x-slot>

  <div class="py-10 bg-gray-50 min-h-screen">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
      {{-- Card utama --}}
      <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
        
        {{-- Tombol Back (seperti versi awal) --}}
        <a href="{{ route('product-index') }}" 
           class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded inline-block">
          ← Back
        </a>

        {{-- Nama produk --}}
        <h1 class="text-2xl font-semibold text-gray-800 mt-6 mb-4">
          {{ $product->product_name }}
        </h1>

        {{-- Detail produk --}}
        <div class="space-y-2 text-gray-700">
          <p><strong>ID:</strong> {{ $product->id }}</p>
          <p><strong>Unit:</strong> {{ $product->unit }}</p>
          <p><strong>Type:</strong> {{ $product->type }}</p>
          <p><strong>Information:</strong> {{ $product->information }}</p>
          <p><strong>Quantity:</strong> {{ $product->qty }}</p>
          <p><strong>Producer:</strong> {{ $product->producer }}</p>
        </div>
      </div>
    </div>
  </div>
</x-app-layout>
