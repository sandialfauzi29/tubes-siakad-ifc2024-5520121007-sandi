<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800">
            Tambah Mata Kuliah
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-lg rounded-xl p-8">

                <h3 class="text-2xl font-bold text-gray-700 mb-6">
                    Form Tambah Mata Kuliah
                </h3>

                @if ($errors->any())
                    <div class="mb-5 bg-red-100 border border-red-300 rounded-lg p-4 text-red-700">
                        <ul class="list-disc ml-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('mata-kuliah.store') }}" method="POST">

                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <label class="block font-semibold mb-2">
                                Kode Mata Kuliah
                            </label>

                            <input
                                type="text"
                                name="kode_mk"
                                value="{{ old('kode_mk') }}"
                                placeholder="Contoh : IF101"
                                class="w-full border rounded-lg px-4 py-3">
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">
                                Nama Mata Kuliah
                            </label>

                            <input
                                type="text"
                                name="nama_mk"
                                value="{{ old('nama_mk') }}"
                                placeholder="Masukkan nama mata kuliah"
                                class="w-full border rounded-lg px-4 py-3">
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">
                                SKS
                            </label>

                            <input
                                type="number"
                                name="sks"
                                value="{{ old('sks') }}"
                                placeholder="3"
                                class="w-full border rounded-lg px-4 py-3">
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">
                                Semester
                            </label>

                            <input
                                type="number"
                                name="semester"
                                value="{{ old('semester') }}"
                                placeholder="1"
                                class="w-full border rounded-lg px-4 py-3">
                        </div>

                    </div>

                    <div class="flex gap-3 mt-8">

                        <button
                            type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg shadow">

                            Simpan

                        </button>

                        <a href="{{ route('mata-kuliah.index') }}"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg shadow">

                            Kembali

                        </a>

                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>