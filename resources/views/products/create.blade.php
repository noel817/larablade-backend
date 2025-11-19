<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Produk') }}
        </h2>
    </x-slot>

    <div class="py-12 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <form action="{{ route('products.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label for="name" class="block font-medium">Nama Produk</label>
                    <input type="text" name="name" id="name" class="border w-full rounded p-2" required>
                </div>

                <div class="mb-4">
                    <label for="price" class="block font-medium">Harga</label>
                    <input type="number" name="price" id="price" class="border w-full rounded p-2" required>
                </div>

                <div class="mb-4">
                    <label for="stock" class="block font-medium">Stok</label>
                    <input type="number" name="stock" id="stock" class="border w-full rounded p-2" required>
                </div>

                <div class="mb-4">
                    <label for="description" class="block font-medium">Deskripsi</label>
                    <textarea name="description" id="description" class="border w-full rounded p-2"></textarea>
                </div>

                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Simpan
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
