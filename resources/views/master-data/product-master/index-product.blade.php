<x-app-layout>
  <x-slot name="header">
    <h2 class="text-xl font-semibold leading-tight text-gray-800">
      {{ __('Dashboard') }}
    </h2>
    <p class="text-sm text-gray-500">Manajemen Data Produk</p>
  </x-slot>

  <div class="container p-6 mx-auto">
    {{-- 🔔 Pesan Sukses & Error --}}
    <div class="overflow-x-auto">
      @if (session('success'))
        <div class="mb-4 rounded-lg bg-green-50 p-4 text-green-500 border border-green-200">
          {{ session('success') }}
        </div>
      @elseif (session('error'))
        <div class="mb-4 rounded-lg bg-red-50 p-4 text-red-500 border border-red-200">
          {{ session('error') }}
        </div>
      @endif
    </div>

    {{-- 🔹 Header + Tombol Aksi --}}
    <div class="flex items-center justify-between mb-4">
      <h3 class="text-lg font-semibold text-gray-700">Daftar Produk</h3>
      <div class="space-x-2">
        
        {{-- 🟢 Tombol Export PDF (route diperbaiki) --}}
        <a href="{{ route('product-export-pdf') }}">
          <button
            class="px-4 py-2 bg-gray-800 text-white rounded-lg shadow-md hover:bg-black transition-all duration-200">
            ⬇ Export PDF
          </button>
        </a>

        {{-- 🟢 Tombol Export Excel --}}
        <a href="{{ route('product-export') }}">
          <button
            class="px-4 py-2 text-white bg-gradient-to-r from-blue-500 to-indigo-600 rounded-lg shadow-md hover:from-blue-600 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-blue-400 transition-all duration-200">
            ⬇️ Export Excel
          </button>
        </a>
        {{-- 🟢 Tombol Export JPG --}}
        <a href="{{ route('product-export-jpg') }}">
  <button
    class="px-4 py-2 bg-gradient-to-r from-yellow-500 to-amber-600 text-white rounded-lg shadow-md hover:from-yellow-600 hover:to-amber-700 transition-all duration-200">
    🖼️ Export JPG
  </button>
</a>


        {{-- Tombol Tambah Produk --}}
        <a href="{{ route('product-create') }}">
          <button
            class="px-4 py-2 text-white bg-gradient-to-r from-green-500 to-emerald-600 rounded-lg shadow-md hover:from-green-600 hover:to-emerald-700 focus:outline-none focus:ring-2 focus:ring-green-400 transition-all duration-200">
            + Tambah Produk
          </button>
        </a>
      </div>
    </div>

    {{-- 🔍 Form Search --}}
    <form method="GET" action="{{ route('product-index') }}" class="mb-4 flex items-center">
      <input type="text" name="search" value="{{ request('search') }}"
             placeholder="Cari produk..."
             class="w-1/4 rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
      <button type="submit"
              class="ml-2 rounded-lg bg-gray-800 px-4 py-2 text-white shadow-lg hover:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-600">
        Cari
      </button>
    </form>

    {{-- 🧾 Tabel Data --}}
    <div class="overflow-x-auto bg-white rounded-lg shadow">
      <table class="min-w-full border border-gray-200">
        {{-- 🔽 Header dengan Sorting --}}
        <thead>
          <tr class="bg-gray-100 text-left text-gray-700">
            <th class="px-4 py-2 border">
              <a href="{{ route('product-index', ['sort' => 'id', 'order' => ($sortField == 'id' && $sortOrder == 'asc') ? 'desc' : 'asc']) }}"
                 class="flex items-center">
                ID
                @if ($sortField == 'id')
                  @if ($sortOrder == 'asc')
                    🔼
                  @else
                    🔽
                  @endif
                @endif
              </a>
            </th>
            <th class="px-4 py-2 border">
              <a href="{{ route('product-index', ['sort' => 'product_name', 'order' => ($sortField == 'product_name' && $sortOrder == 'asc') ? 'desc' : 'asc', 'search' => request('search')]) }}"
                 class="flex items-center">
                Product Name
                @if ($sortField == 'product_name')
                  @if ($sortOrder == 'asc')
                    🔼
                  @else
                    🔽
                  @endif
                @endif
              </a>
            </th>
            <th class="px-4 py-2 border">Unit</th>
            <th class="px-4 py-2 border">
              <a href="{{ route('product-index', ['sort' => 'type', 'order' => ($sortField == 'type' && $sortOrder == 'asc') ? 'desc' : 'asc', 'search' => request('search')]) }}"
                 class="flex items-center">
                Type
                @if ($sortField == 'type')
                  @if ($sortOrder == 'asc')
                    🔼
                  @else
                    🔽
                  @endif
                @endif
              </a>
            </th>
            <th class="px-4 py-2 border">Information</th>
            <th class="px-4 py-2 border">
              <a href="{{ route('product-index', ['sort' => 'qty', 'order' => ($sortField == 'qty' && $sortOrder == 'asc') ? 'desc' : 'asc', 'search' => request('search')]) }}"
                 class="flex items-center">
                Qty
                @if ($sortField == 'qty')
                  @if ($sortOrder == 'asc')
                    🔼
                  @else
                    🔽
                  @endif
                @endif
              </a>
            </th>
            <th class="px-4 py-2 border">
              <a href="{{ route('product-index', ['sort' => 'producer', 'order' => ($sortField == 'producer' && $sortOrder == 'asc') ? 'desc' : 'asc', 'search' => request('search')]) }}"
                 class="flex items-center">
                Producer
                @if ($sortField == 'producer')
                  @if ($sortOrder == 'asc')
                    🔼
                  @else
                    🔽
                  @endif
                @endif
              </a>
            </th>
            <th class="px-4 py-2 border text-center">Aksi</th>
          </tr>
        </thead>

        {{-- 🟢 Tabel Data --}}
        <tbody>
          @forelse ($data as $item)
          <tr class="bg-white border-b hover:bg-gray-50 transition">
            <td class="px-4 py-2 border">{{ $item->id }}</td>
            <td class="px-4 py-2 border">
              <a href="{{ route('product-detail', $item->id) }}" 
                 class="text-blue-600 hover:text-blue-800 hover:underline transition">
                {{ $item->product_name }}
              </a>
            </td>
            <td class="px-4 py-2 border">{{ $item->unit }}</td>
            <td class="px-4 py-2 border">{{ $item->type }}</td>
            <td class="px-4 py-2 border">{{ $item->information }}</td>
            <td class="px-4 py-2 border">{{ $item->qty }}</td>
            <td class="px-4 py-2 border">{{ $item->producer }}</td>
            <td class="px-4 py-2 text-center border space-x-2">
              {{-- Tombol Edit --}}
              <a href="{{ route('product-edit', $item->id) }}"
                class="inline-flex items-center px-3 py-1 text-sm font-medium text-white bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 rounded-md shadow-md transition-all duration-200 focus:ring-2 focus:ring-blue-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1 text-white" fill="none"
                  viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 4h2m-1 0v16m-6-6h12" />
                </svg>
                Edit
              </a>

              {{-- Tombol Hapus --}}
              <button onclick="confirmDelete({{ $item->id }}, '{{ route('product-destroy', $item->id) }}')"
                class="inline-flex items-center px-3 py-1 text-sm font-medium text-white bg-gradient-to-r from-rose-500 to-red-600 hover:from-rose-600 hover:to-red-700 rounded-md shadow-md transition-all duration-200 focus:ring-2 focus:ring-red-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1 text-white" fill="none"
                  viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M6 18L18 6M6 6l12 12" />
                </svg>
                Hapus
              </button>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="8" class="text-center py-6 text-gray-500">
              🔍 Tidak ada produk ditemukan
              @if (request('search'))
                untuk kata kunci: <strong>"{{ request('search') }}"</strong>
              @endif
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>

      {{-- 🔢 Pagination --}}
      <div class="mt-4 px-4 pb-4">
        {{ $data->appends(['search' => request('search'), 'sort' => $sortField, 'order' => $sortOrder])->links() }}
      </div>
    </div>
  </div>

  {{-- 🔥 SweetAlert Konfirmasi Hapus --}}
  <script>
    function confirmDelete(id, deleteUrl) {
      Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Data produk ini akan dihapus secara permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          let form = document.createElement('form');
          form.method = 'POST';
          form.action = deleteUrl;

          let csrfInput = document.createElement('input');
          csrfInput.type = 'hidden';
          csrfInput.name = '_token';
          csrfInput.value = '{{ csrf_token() }}';
          form.appendChild(csrfInput);

          let methodInput = document.createElement('input');
          methodInput.type = 'hidden';
          methodInput.name = '_method';
          methodInput.value = 'DELETE';
          form.appendChild(methodInput);

          document.body.appendChild(form);
          form.submit();
        }
      });
    }
  </script>
</x-app-layout>
