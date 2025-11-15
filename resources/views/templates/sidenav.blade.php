@vite('resources/css/app.css')

<div class="flex h-screen bg-gray-100 text-gray-700 text-sm">

    <!-- SIDEBAR -->
    <aside id="sidebar"
        class="flex flex-col items-start w-64 bg-gray-50 border-r border-gray-200 p-4 transition-all duration-300 ease-in-out">
        <!-- header + toggle -->
        <div class="w-full flex items-center justify-between">
            <h2 class="text-sm font-semibold text-gray-700">Menu</h2>
            <button id="toggleBtn" aria-label="Toggle sidebar" aria-expanded="true"
                class="p-1 rounded hover:bg-gray-200 focus:outline-none">
                <!-- simple chevron icon -->
                <svg id="chev" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        </div>

        <!-- Foto administrator/petugas -->
        <div class="mt-4 w-full flex flex-col items-center">
            @php
                // contoh: user punya kolom "foto" berisi nama file di tabel users
                $foto = isset($user) && $user->foto ? 'images/' . $user->foto : 'images/admin.png';
            @endphp

            <img src="{{ asset($foto) }}" alt="Foto Administrator"
                class="w-20 h-20 rounded-full object-cover shadow-sm border border-gray-200">

            <p class="mt-2 text-xs font-medium text-gray-700">
                {{ $user->name ?? (auth()->user()->name ?? 'Adhika Dipta') }}
            </p>
            <p class="mt-1 text-xs text-gray-500">
                {{ $user->role ?? (auth()->user()->role ?? 'Administrator') }}
            </p>
        </div>


        <!-- nav -->
        <nav class="mt-6 w-full">
            <ul class="space-y-1 w-full">
                </li>

                <li>
                    <a href="{{ url('buku') }}"
                        class="flex items-center gap-3 py-2 px-2 rounded hover:bg-gray-200 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-600 flex-shrink-0"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M4 4v15" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M20 2H8a2 2 0 0 0-2 2v15" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span class="sidebar-label text-xs text-gray-700">Daftar Buku</span>
                    </a>
                </li>

                <li>
                    <a href="{{ url('anggota') }}"
                        class="flex items-center gap-3 py-2 px-2 rounded hover:bg-gray-200 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-600 flex-shrink-0"
                            fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>

                        <span class="sidebar-label text-xs text-gray-700">anggota</span>
                    </a>
                </li>

                <li>
                    <a href="{{ url('peminjaman') }}"
                        class="flex items-center gap-3 py-2 px-2 rounded hover:bg-gray-200 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-600 flex-shrink-0"
                            fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>

                        <span class="sidebar-label text-xs text-gray-700">peminjaman</span>
                    </a>
                </li>

                <li>
                    <a href="{{ url('sirkulasi') }}"
                        class="flex items-center gap-3 py-2 px-2 rounded hover:bg-gray-200 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                        </svg>


                        <span class="sidebar-label text-xs text-gray-700">sirkulasi</span>
                    </a>
                </li>

                <li>
                    <a href="{{ url('rak') }}"
                        class="flex items-center gap-3 py-2 px-2 rounded hover:bg-gray-200 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-600 flex-shrink-0"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="7" height="7" rx="1" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <rect x="14" y="3" width="7" height="7" rx="1" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <rect x="14" y="14" width="7" height="7" rx="1" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                        <span class="sidebar-label text-xs text-gray-700">Rak Buku</span>
                    </a>
                </li>

                <li>
                    <a href="{{ url('logout') }}"
                        class="flex items-center gap-3 py-2 px-2 rounded hover:bg-red-100 hover:text-red-700 transition text-xs text-gray-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-600 flex-shrink-0"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 16l4-4m0 0l-4-4m4 4H7" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M7 8v8" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span class="sidebar-label text-xs">Logout</span>
                    </a>
                </li>
            </ul>
        </nav>
    </aside>

    <!-- TOGGLE SCRIPT -->
    <script>
        (function() {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('toggleBtn');
            const labels = document.querySelectorAll('.sidebar-label');
            const chev = document.getElementById('chev');

            // awal: expanded (w-64). saat toggle: switch antara w-64 dan w-20
            toggleBtn.addEventListener('click', () => {
                const collapsed = sidebar.classList.toggle('w-20');
                sidebar.classList.toggle('w-64');

                // sembunyikan label teks saat collapsed
                labels.forEach(l => l.classList.toggle('hidden'));

                // rotate chevron direction
                if (collapsed) {
                    chev.style.transform = 'rotate(180deg)';
                    toggleBtn.setAttribute('aria-expanded', 'false');
                } else {
                    chev.style.transform = 'rotate(0deg)';
                    toggleBtn.setAttribute('aria-expanded', 'true');
                }
            });
        })();
    </script>
