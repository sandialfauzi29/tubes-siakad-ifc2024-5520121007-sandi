<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800">
                Tambah Data Dosen
            </h2>

            <a href="{{ route('dosen.index') }}"
                class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded-lg shadow">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white rounded-xl shadow-lg">

                <div class="border-b px-6 py-4">
                    <h3 class="text-xl font-bold text-gray-800">
                        Form Tambah Dosen
                    </h3>

                    <p class="text-gray-500 text-sm">
                        Lengkapi data dosen di bawah ini.
                    </p>
                </div>

                <div class="p-6">

                    @if ($errors->any())
                        <div class="mb-6 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-lg">
                            <ul class="list-disc ml-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('dosen.store') }}" method="POST">

                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div>
                                <label class="block mb-2 font-semibold text-gray-700">
                                    NIDN
                                </label>

                                <input
                                    type="text"
                                    name="nidn"
                                    value="{{ old('nidn') }}"
                                    placeholder="Masukkan NIDN"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-300 focus:outline-none">
                            </div>

                            <div>
                                <label class="block mb-2 font-semibold text-gray-700">
                                    Nama Dosen
                                </label>

                                <input
                                    type="text"
                                    name="nama"
                                    value="{{ old('nama') }}"
                                    placeholder="Masukkan Nama Dosen"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-300 focus:outline-none">
                            </div>

                            <div>
                                <label class="block mb-2 font-semibold text-gray-700">
                                    Email
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="Masukkan Email"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-300 focus:outline-none">
                            </div>

                            <div>
                                <label class="block mb-2 font-semibold text-gray-700">
                                    No HP
                                </label>

                                <input
                                    type="text"
                                    name="no_hp"
                                    value="{{ old('no_hp') }}"
                                    placeholder="Masukkan Nomor HP"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-300 focus:outline-none">
                            </div>

                        </div>

                        <div class="mt-6">

                            <label class="block mb-2 font-semibold text-gray-700">
                                Alamat
                            </label>

                            <textarea
                                name="alamat"
                                rows="5"
                                placeholder="Masukkan Alamat"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-300 focus:outline-none">{{ old('alamat') }}</textarea>

                        </div>

                        <div class="mt-8 flex gap-3">

                            <button
                                type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg shadow">

                                💾 Simpan Data

                            </button>

                            <a
                                href="{{ route('dosen.index') }}"
                                class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg shadow">

                                ❌ Batal

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>