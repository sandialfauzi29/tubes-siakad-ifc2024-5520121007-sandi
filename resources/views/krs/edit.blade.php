<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit KRS
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-lg rounded-xl p-6">

                <h3 class="text-2xl font-bold text-gray-700 mb-6">
                    Form Edit KRS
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

                <form action="{{ route('krs.update', $krs->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label class="block font-semibold mb-2">
                            Mahasiswa
                        </label>

                        <select
                            name="mahasiswa_id"
                            class="w-full border rounded-lg px-3 py-2">

                            @foreach($mahasiswas as $mahasiswa)

                                <option
                                    value="{{ $mahasiswa->id }}"
                                    {{ old('mahasiswa_id', $krs->mahasiswa_id) == $mahasiswa->id ? 'selected' : '' }}>

                                    {{ $mahasiswa->npm }} - {{ $mahasiswa->nama }}

                                </option>

                            @endforeach

                        </select>
                    </div>

                    <div class="mb-5">

                        <label class="block font-semibold mb-2">
                            Jadwal
                        </label>

                        <select
                            name="jadwal_id"
                            class="w-full border rounded-lg px-3 py-2">

                            @foreach($jadwals as $jadwal)

                                <option
                                    value="{{ $jadwal->id }}"
                                    {{ old('jadwal_id', $krs->jadwal_id) == $jadwal->id ? 'selected' : '' }}>

                                    {{ $jadwal->mataKuliah->nama_mk }}
                                    |
                                    {{ $jadwal->dosen->nama }}
                                    |
                                    {{ $jadwal->hari }}
                                    |
                                    {{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="flex gap-3">

                        <button
                            type="submit"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded-lg">

                            Update

                        </button>

                        <a
                            href="{{ route('krs.index') }}"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg">

                            Kembali

                        </a>

                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>