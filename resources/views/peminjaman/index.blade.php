@include('templates/sidenav')

  <!-- MAIN CONTENT -->
  <main class="flex-1 p-6 overflow-auto">
    <h2 class="text-sm font-medium text-gray-800 mb-3">Daftar Peminjaman Buku</h2>

    <div class="bg-white shadow-sm rounded-lg p-3">
      <table class="w-full border border-gray-200 text-xs">
        <thead class="bg-gray-50">
          <tr>
            <th class="p-2 text-left">No</th>
            <th class="p-2 text-left">Tanggal Pinjam</th>
            <th class="p-2 text-left">Lama Pinjam</th>
            <th class="p-2 text-left">Keterangan</th>
            <th class="p-2 text-left">Status</th>
            <th class="p-2 text-left">Dibuat</th>
            <th class="p-2 text-left">Diubah</th>
            <th class="p-2 text-left" colspan="2">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($peminjaman as $d)
            <tr class="bg-white hover:bg-gray-50 transition border-b border-gray-100">
              <td class="p-2">{{ $loop->iteration }}</td>
              <td class="p-2">{{ $d->tanggal_pinjam }}</td>
              <td class="p-2">{{ $d->lama_pinjam }}</td>
              <td class="p-2">{{ $d->keterangan }}</td>
              <td class="p-2">{{ $d->status }}</td>
              <td class="p-2">{{ $d->created_at }}</td>
              <td class="p-2">{{ $d->updated_at }}</td>
              <td class="p-2">
                <a href="{{ url('buku/'.$d->id.'/edit') }}">
                  <button class="px-2 py-1 text-xs bg-yellow-100 text-yellow-700 rounded hover:bg-yellow-200 transition">Edit</button>
                </a>
              </td>
              <td class="p-2">
                <form action="{{ url('buku/'.$d->id) }}" method="POST" style="display:inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" onclick="return confirm('Yakin hapus data ini?')"
                          class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded hover:bg-red-200 transition">
                    Hapus
                  </button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>

      <div class="mt-4">
        <a href="{{ url('buku/create') }}">
          <button class="px-3 py-1 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 transition">+ Tambah Peminjaman</button>
        </a>
      </div>
    </div>
  </main>
</div> 