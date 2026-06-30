<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Jadwal
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-lg rounded-xl p-6">

                <h3 class="text-2xl font-bold mb-6">
                    Form Tambah Jadwal
                </h3>

                @if ($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-300 text-red-700 rounded-lg p-4">
                        <ul class="list-disc ml-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('jadwal.store') }}" method="POST">

                    @csrf

                    <div class="mb-4">
                        <label class="block font-semibold mb-2">
                            Mata Kuliah
                        </label>

                        <select
                            name="mata_kuliah_id"
                            class="w-full border rounded-lg px-3 py-2">

                            <option value="">-- Pilih Mata Kuliah --</option>

                            @foreach($mata_kuliahs as $mk)
                                <option value="{{ $mk->id }}"
                                    {{ old('mata_kuliah_id') == $mk->id ? 'selected' : '' }}>
                                    {{ $mk->kode_mk }} - {{ $mk->nama_mk }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-2">
                            Dosen
                        </label>

                        <select
                            name="dosen_id"
                            class="w-full border rounded-lg px-3 py-2">

                            <option value="">-- Pilih Dosen --</option>

                            @foreach($dosens as $dosen)
                                <option value="{{ $dosen->id }}"
                                    {{ old('dosen_id') == $dosen->id ? 'selected' : '' }}>
                                    {{ $dosen->nama }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">

                        <div class="mb-4">
                            <label class="block font-semibold mb-2">
                                Hari
                            </label>

                            <select
                                name="hari"
                                class="w-full border rounded-lg px-3 py-2">

                                <option value="">-- Pilih Hari --</option>

                                @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $hari)
                                    <option value="{{ $hari }}"
                                        {{ old('hari') == $hari ? 'selected' : '' }}>
                                        {{ $hari }}
                                    </option>
                                @endforeach

                            </select>

                        </div>

                        <div class="mb-4">
                            <label class="block font-semibold mb-2">
                                Ruangan
                            </label>

                            <input
                                type="text"
                                name="ruangan"
                                value="{{ old('ruangan') }}"
                                class="w-full border rounded-lg px-3 py-2"
                                placeholder="Contoh: Lab Komputer">
                        </div>

                    </div>

                    <div class="grid grid-cols-2 gap-4">

                        <div class="mb-6">
                            <label class="block font-semibold mb-2">
                                Jam Mulai
                            </label>

                            <input
                                type="time"
                                name="jam_mulai"
                                value="{{ old('jam_mulai') }}"
                                class="w-full border rounded-lg px-3 py-2">
                        </div>

                        <div class="mb-6">
                            <label class="block font-semibold mb-2">
                                Jam Selesai
                            </label>

                            <input
                                type="time"
                                name="jam_selesai"
                                value="{{ old('jam_selesai') }}"
                                class="w-full border rounded-lg px-3 py-2">
                        </div>

                    </div>

                    <div class="flex gap-3">

                        <button
                            type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">

                            Simpan

                        </button>

                        <a
                            href="{{ route('jadwal.index') }}"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg">

                            Kembali

                        </a>

                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>