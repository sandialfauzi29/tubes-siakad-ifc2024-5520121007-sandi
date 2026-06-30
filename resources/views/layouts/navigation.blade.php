<nav class="bg-slate-800 shadow-md border-b border-slate-700">

    <div class="max-w-7xl mx-auto px-6">

        <div class="flex items-center justify-between h-16">

            <!-- Logo -->
            <div class="flex items-center gap-10">

                <a href="{{ route('dashboard') }}"
                    class="text-2xl font-bold text-white tracking-wide">
                    🎓 Sistem Akademik
                </a>

                @if(Auth::user()->role == 'admin')

                <div class="flex items-center gap-6 text-sm font-medium">

                    <a href="{{ route('dashboard') }}"
                        class="text-gray-200 hover:text-blue-400 transition">
                        Dashboard
                    </a>

                    <a href="{{ route('dosen.index') }}"
                        class="text-gray-200 hover:text-blue-400 transition">
                        Data Dosen
                    </a>

                    <a href="{{ route('mahasiswa-data.index') }}"
                        class="text-gray-200 hover:text-blue-400 transition">
                        Data Mahasiswa
                    </a>

                    <a href="{{ route('mata-kuliah.index') }}"
                        class="text-gray-200 hover:text-blue-400 transition">
                        Mata Kuliah
                    </a>

                    <a href="{{ route('jadwal.index') }}"
                        class="text-gray-200 hover:text-blue-400 transition">
                        Jadwal
                    </a>

                    <a href="{{ route('krs.index') }}"
                        class="text-gray-200 hover:text-blue-400 transition">
                        KRS
                    </a>

                </div>

                @else

                <div class="flex items-center">

                    <a href="{{ route('mahasiswa.dashboard') }}"
                        class="text-gray-200 hover:text-blue-400 transition">
                        Dashboard
                    </a>

                </div>

                @endif

            </div>

            <!-- User -->
            <div class="flex items-center gap-4">

                <div class="text-right">

                    <p class="text-white font-semibold">
                        {{ Auth::user()->name }}
                    </p>

                    <p class="text-gray-300 text-xs">
                        {{ ucfirst(Auth::user()->role) }}
                    </p>

                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button
                        type="submit"
                        class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg text-white text-sm transition">
                        Logout
                    </button>

                </form>

            </div>

        </div>

    </div>

</nav>