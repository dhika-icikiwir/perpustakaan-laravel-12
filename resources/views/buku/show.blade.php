@include('templates/sidenav')

<!-- MAIN CONTENT -->
<main class="flex-1 p-6 overflow-auto">
    <h2 class="text-sm font-medium text-gray-800 mb-4">Detail Buku</h2>

    <div class="bg-white shadow-sm rounded-lg p-4 text-sm">
        <table class="w-full border border-gray-200 text-left text-xs">
            <tr class="border-b">
                <th class="p-2 w-1/4 bg-gray-50">Kode Buku</th>
                <td class="p-2">{{ $buku->kode_buku }}</td>
            </tr>
            <tr class="border-b">
                <th class="p-2 bg-gray-50">Judul</th>
                <td class="p-2">{{ $buku->judul }}</td>
            </tr>
            <tr class="border-b">
                <th class="p-2 bg-gray-50">Penulis</th>
                <td class="p-2">{{ $buku->penulis }}</td>
            </tr>
            <tr class="border-b">
                <th class="p-2 bg-gray-50">Penerbit</th>
                <td class="p-2">{{ $buku->penerbit }}</td>
            </tr>
            <tr class="border-b">
                <th class="p-2 bg-gray-50">Tahun Terbit</th>
                <td class="p-2">{{ $buku->tahun_terbit }}</td>
            </tr>
            <tr class="border-b">
                <th class="p-2 bg-gray-50">Stok</th>
                <td class="p-2">{{ $buku->stok }}</td>
            </tr>
            <tr class="border-b">
                <th class="p-2 bg-gray-50">Kategori</th>
                <td class="p-2">{{ $buku->kategori }}</td>
            </tr>
            <tr class="border-b">
                <th class="p-2 bg-gray-50">Rak</th>
                <td class="p-2">{{ $buku->rak }}</td>
            </tr>
            <tr class="border-b">
                <th class="p-2 bg-gray-50">Dibuat Pada</th>
                <td class="p-2">{{ $buku->created_at }}</td>
            </tr>
            <tr>
                <th class="p-2 bg-gray-50">Diperbarui Pada</th>
                <td class="p-2">{{ $buku->updated_at }}</td>
            </tr>
        </table>

        <div class="mt-4">

            <div class="flex gap-3 mt-6 no-print">
                <button onclick="window.print()"
                    class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600 transition">
                    🖨️ Print
                </button>
                <a href="{{ route('buku.index') }}">
                    <button class="px-3 py-1 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 transition">
                        ← Kembali ke Daftar Buku
                    </button>
                </a>
            </div>
        </div>
</main>
</div>
