<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Mahasiswa
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-lg rounded-xl p-6">

                <h3 class="text-2xl font-bold text-gray-700 mb-6">
                    Form Tambah Mahasiswa
                </h3>

                @if ($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-lg">
                        <ul class="list-disc ml-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('mahasiswa-data.store') }}" method="POST">

                    @csrf

                    <div class="mb-4">
                        <label class="block font-semibold mb-2">
                            NPM
                        </label>

                        <input
                            type="text"
                            name="npm"
                            value="{{ old('npm') }}"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500"
                            placeholder="Masukkan NPM">
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-2">
                            Nama Mahasiswa
                        </label>

                        <input
                            type="text"
                            name="nama"
                            value="{{ old('nama') }}"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500"
                            placeholder="Masukkan Nama Mahasiswa">
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-2">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500"
                            placeholder="Masukkan Email">
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-2">
                            Program Studi
                        </label>

                        <input
                            type="text"
                            name="prodi"
                            value="{{ old('prodi') }}"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500"
                            placeholder="Masukkan Program Studi">
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-2">
                            Semester
                        </label>

                        <input
                            type="number"
                            name="semester"
                            value="{{ old('semester') }}"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500"
                            placeholder="Masukkan Semester">
                    </div>

                    <div class="mb-6">
                        <label class="block font-semibold mb-2">
                            Alamat
                        </label>

                        <textarea
                            name="alamat"
                            rows="4"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500"
                            placeholder="Masukkan Alamat">{{ old('alamat') }}</textarea>
                    </div>

                    <div class="flex gap-3">

                        <button
                            type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">

                            Simpan

                        </button>

                        <a
                            href="{{ route('mahasiswa-data.index') }}"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg">

                            Kembali

                        </a>

                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>