<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Mahasiswa
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 rounded-lg bg-green-100 border border-green-300 px-4 py-3 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-lg rounded-xl overflow-hidden">

                <div class="flex justify-between items-center px-6 py-4 border-b">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-700">
                            Daftar Mahasiswa
                        </h3>
                        <p class="text-gray-500 text-sm">
                            Data mahasiswa yang terdaftar.
                        </p>
                    </div>

                    <a href="{{ route('mahasiswa-data.create') }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                        + Tambah Mahasiswa
                    </a>
                </div>

                <div class="overflow-x-auto">

                    <table class="min-w-full">

                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 border">No</th>
                                <th class="px-4 py-3 border">NPM</th>
                                <th class="px-4 py-3 border">Nama</th>
                                <th class="px-4 py-3 border">Email</th>
                                <th class="px-4 py-3 border">Prodi</th>
                                <th class="px-4 py-3 border">Semester</th>
                                <th class="px-4 py-3 border text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($mahasiswas as $mahasiswa)

                            <tr class="hover:bg-gray-50">

                                <td class="border px-4 py-3 text-center">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="border px-4 py-3">
                                    {{ $mahasiswa->npm }}
                                </td>

                                <td class="border px-4 py-3">
                                    {{ $mahasiswa->nama }}
                                </td>

                                <td class="border px-4 py-3">
                                    {{ $mahasiswa->email }}
                                </td>

                                <td class="border px-4 py-3">
                                    {{ $mahasiswa->prodi }}
                                </td>

                                <td class="border px-4 py-3 text-center">
                                    {{ $mahasiswa->semester }}
                                </td>

                                <td class="border px-4 py-3 text-center">

                                    <a href="{{ route('mahasiswa-data.edit', $mahasiswa->id) }}"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                        Edit
                                    </a>

                                    <form action="{{ route('mahasiswa-data.destroy', $mahasiswa->id) }}"
                                        method="POST"
                                        class="inline">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            onclick="return confirm('Yakin ingin menghapus data?')"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">

                                            Hapus

                                        </button>

                                    </form>

                                </td>

                            </tr>

                            @empty

                            <tr>
                                <td colspan="7" class="text-center py-6 text-gray-500">
                                    Belum ada data mahasiswa.
                                </td>
                            </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>