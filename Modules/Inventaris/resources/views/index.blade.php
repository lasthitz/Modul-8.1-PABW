<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Lowongan Pekerjaan
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <h3 class="text-lg font-semibold mb-4">Lowongan</h3>

                    <a href="{{ route('inventaris.create') }}"
                       class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded-md">
                        Tambah Data
                    </a>

                    <table class="min-w-full text-sm text-left text-gray-200">
                        <thead class="border-b border-gray-700">
                            <tr>
                                <th class="px-3 py-2">ID</th>
                                <th class="px-3 py-2">Posisi</th>
                                <th class="px-3 py-2">Gaji</th>
                                <th class="px-3 py-2">Perusahaan</th>
                                <th class="px-3 py-2">Lokasi</th>
                                <th class="px-3 py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($inventaris as $item)
                                <tr class="border-b border-gray-700">
                                    <td class="px-3 py-2">{{ $item->nama_barang }}</td>
                                    <td class="px-3 py-2">{{ $item->kategori }}</td>
                                    <td class="px-3 py-2">{{ $item->jumlah }}</td>
                                    <td class="px-3 py-2">{{ $item->kondisi }}</td>
                                    <td class="px-3 py-2">{{ $item->lokasi }}</td>
                                    <td class="px-3 py-2">
                                        <a href="{{ route('inventaris.edit', $item->id) }}"
                                           class="px-3 py-1 text-xs bg-yellow-500 text-white rounded">
                                            Edit
                                        </a>

                                        <form action="{{ route('inventaris.destroy', $item->id) }}"
                                              method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="px-3 py-1 text-xs bg-red-600 text-white rounded"
                                                    onclick="return confirm('Hapus data?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-3 py-4 text-center text-gray-400">
                                        Belum ada data
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
