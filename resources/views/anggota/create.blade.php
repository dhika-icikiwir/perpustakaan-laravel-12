@include('templates/sidenav')

<!-- MAIN CONTENT -->
<main class="flex-1 p-6 overflow-auto">
  <h2 class="text-sm font-medium text-gray-800 mb-3">Tambah Anggota Baru</h2>

  <div class="bg-white shadow-sm rounded-lg p-5">
    <form action="{{ route('anggota.store') }}" method="POST" class="text-sm">
      @csrf

      <div class="grid grid-cols-2 gap-4">
        <!-- Kode Anggota -->
        <div>
          <label class="block text-gray-700 mb-1">Kode Anggota:</label>
          <input type="text" name="kode_anggota" 
                 class="w-full border border-gray-300 rounded p-2 focus:outline-none focus:ring-1 focus:ring-gray-400">
        </div>

        <!-- Nama -->
        <div>
          <label class="block text-gray-700 mb-1">Nama:</label>
          <input type="text" name="nama" 
                 class="w-full border border-gray-300 rounded p-2 focus:outline-none focus:ring-1 focus:ring-gray-400">
        </div>

        <!-- Jenis Kelamin -->
        <div>
          <label class="block text-gray-700 mb-1">Jenis Kelamin:</label>
          <select name="jenis_kelamin" 
                  class="w-full border border-gray-300 rounded p-2 focus:outline-none focus:ring-1 focus:ring-gray-400">
            <option value="">-- Pilih Jenis Kelamin --</option>
            <option value="laki laki">laki laki</option>
            <option value="perempuan">perempuan</option>
          </select>
        </div>

        <!-- Tempat Lahir -->
        <div>
          <label class="block text-gray-700 mb-1">Tempat Lahir:</label>
          <input type="text" name="tempat_lahir" 
                 class="w-full border border-gray-300 rounded p-2 focus:outline-none focus:ring-1 focus:ring-gray-400">
        </div>

        <!-- Tanggal Lahir -->
        <div>
          <label class="block text-gray-700 mb-1">Tanggal Lahir:</label>
          <input type="date" name="tanggal_lahir" 
                 class="w-full border border-gray-300 rounded p-2 focus:outline-none focus:ring-1 focus:ring-gray-400">
        </div>

        <!-- Telepon -->
        <div>
          <label class="block text-gray-700 mb-1">No Telepon:</label>
          <input type="number" name="telepon" 
                 class="w-full border border-gray-300 rounded p-2 focus:outline-none focus:ring-1 focus:ring-gray-400">
        </div>

        <!-- Alamat -->
        <div class="col-span-2">
          <label class="block text-gray-700 mb-1">Alamat:</label>
          <textarea name="alamat" rows="2"
                    class="w-full border border-gray-300 rounded p-2 focus:outline-none focus:ring-1 focus:ring-gray-400"></textarea>
        </div>
      </div>

      <!-- Tombol -->
      <div class="mt-5 flex gap-2">
        <button type="submit" 
                class="px-4 py-2 bg-gray-700 text-white text-sm rounded hover:bg-gray-800 transition">
          Simpan
        </button>

        <a href="{{ url('anggota') }}">
          <button type="button" 
                  class="px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded hover:bg-gray-300 transition">
            Batal
          </button>
        </a>
      </div>
    </form>
  </div>
</main>
