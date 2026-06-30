<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Admin
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                <div class="bg-blue-600 text-white rounded-xl p-6 shadow">
                    <h3 class="text-lg">Data Dosen</h3>
                    <p class="text-4xl font-bold mt-3">
                        {{ \App\Models\Dosen::count() }}
                    </p>
                </div>

                <div class="bg-green-600 text-white rounded-xl p-6 shadow">
                    <h3 class="text-lg">Mahasiswa</h3>
                    <p class="text-4xl font-bold">0</p>
                </div>

                <div class="bg-yellow-500 text-white rounded-xl p-6 shadow">
                    <h3 class="text-lg">Mata Kuliah</h3>
                    <p class="text-4xl font-bold">0</p>
                </div>

                <div class="bg-red-500 text-white rounded-xl p-6 shadow">
                    <h3 class="text-lg">Jadwal</h3>
                    <p class="text-4xl font-bold">0</p>
                </div>

            </div>

            <div class="bg-white rounded-xl shadow mt-8 p-6">

                <h3 class="text-2xl font-bold mb-2">
                    Selamat Datang, {{ Auth::user()->name }}
                </h3>

                <p class="text-gray-600">
                    Selamat datang di Sistem Informasi Akademik.
                </p>

            </div>

        </div>
    </div>

</x-app-layout>