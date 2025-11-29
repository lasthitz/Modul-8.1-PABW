<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Inventaris
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-800">

                    <form action="{{ route('inventaris.update', $item->id) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block mb-1">ID</label>
                            <input type="text" name="nama_barang" class="w-full rounded-md text-black"
                                   value="{{ $item->nama_barang }}" required>
                        </div>

                        <div>
                            <label class="block mb-1">Posisi</label>
                            <input type="text" name="kategori" class="w-full rounded-md text-black"
                                   value="{{ $item->kategori }}" required>
                        </div>

                        <div>
                            <label class="block mb-1">Gaji</label>
                            <input type="number" name="jumlah" class="w-full rounded-md text-black"
                                   value="{{ $item->jumlah }}" required>
                        </div>

                        <div>
                            <label class="block mb-1">Perusahaan</label>
                            <input type="text" name="kondisi" class="w-full rounded-md text-black"
                                   value="{{ $item->kondisi }}" required>
                        </div>

                        <div>
                            <label class="block mb-1">Lokasi</label>
                            <input type="text" name="lokasi" class="w-full rounded-md text-black"
                                   value="{{ $item->lokasi }}" required>
                        </div>

                        <div class="flex gap-2">
                            <button class="px-4 py-2 bg-blue-600 text-white rounded-md">
                                Update
                            </button>
                            <a href="{{ route('inventaris.index') }}"
                               class="px-4 py-2 bg-gray-500 text-white rounded-md">
                                Batal
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
