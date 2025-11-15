@include('templates/sidenav')

<!-- MAIN CONTENT -->
<main class="flex-1 p-6 overflow-auto">
    <h2 class="text-sm font-medium text-gray-800 mb-3">Ubah Data Buku</h2>

    <div class="bg-white shadow-sm rounded-lg p-5">
        <form action="{{ url('buku/' . $buku->id) }}" method="POST" class="text-sm">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <!-- Kode Anggota -->
                <div>
                    <label class="block text-gray-700 mb-1">Kode Buku:</label>
                    <input type="text" name="kode_buku" value="{{ $buku->kode_buku }}"
                        class="w-full border border-gray-300 rounded p-2 focus:outline-none focus:ring-1 focus:ring-gray-400">
                </div>

                <!-- Nama -->
                <div>
                    <label class="block text-gray-700 mb-1">Judul:</label>
                    <input type="text" name="judul" value="{{ $buku->judul }}"
                        class="w-full border border-gray-300 rounded p-2 focus:outline-none focus:ring-1 focus:ring-gray-400">
                </div>

                <div>
                    <label class="block text-gray-700 mb-1">Penulis:</label>
                    <input type="text" name="penulis" value="{{ $buku->penulis }}"
                        class="w-full border border-gray-300 rounded p-2 focus:outline-none focus:ring-1 focus:ring-gray-400">
                </div>

                <div>
                    <label class="block text-gray-700 mb-1">Penerbit:</label>
                    <input type="text" name="penerbit" value="{{ $buku->penerbit }}"
                        class="w-full border border-gray-300 rounded p-2 focus:outline-none focus:ring-1 focus:ring-gray-400">
                </div>

                <div>
                    <label class="block text-gray-700 mb-1">Tahun Terbit:</label>
                    <input type="text" name="tahun_terbit" value="{{ $buku->tahun_terbit }}"
                        class="w-full border border-gray-300 rounded p-2 focus:outline-none focus:ring-1 focus:ring-gray-400">
                </div>

                <div>
                    <label class="block text-gray-700 mb-1">Stok:</label>
                    <input type="text" name="stok" value="{{ $buku->stok }}"
                        class="w-full border border-gray-300 rounded p-2 focus:outline-none focus:ring-1 focus:ring-gray-400">
                </div>

                <div>
                    <label class="block text-gray-700 mb-1">Kategori:</label>
                    <input type="text" name="kategori" value="{{ $buku->kategori }}"
                        class="w-full border border-gray-300 rounded p-2 focus:outline-none focus:ring-1 focus:ring-gray-400">
                </div>

                <div>
                    <label class="block text-gray-700 mb-1">Rak Buku:</label>
                    <input type="text" name="rak" value="{{ $buku->rak }}"
                        class="w-full border border-gray-300 rounded p-2 focus:outline-none focus:ring-1 focus:ring-gray-400">
                </div>

                <!-- Tombol -->
                <div class="mt-5 flex gap-2">
                    <button type="submit"
                        class="px-4 py-2 bg-gray-700 text-white text-sm rounded hover:bg-gray-800 transition">
                        Simpan
                    </button>

                    <a href="{{ url('buku') }}">
                        <button type="button"
                            class="px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded hover:bg-gray-300 transition">
                            Batal
                        </button>
                    </a>
                </div>
        </form>
    </div>
</main>
