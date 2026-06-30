<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data KRS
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
                            Daftar KRS
                        </h3>

                        <p class="text-gray-500 text-sm">
                            Data pengambilan mata kuliah mahasiswa.
                        </p>
                    </div>

                    <a href="{{ route('krs.create') }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">

                        + Tambah KRS

                    </a>

                </div>

                <div class="overflow-x-auto">

                    <table class="min-w-full">

                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-4 py-3">No</th>
                                <th class="border px-4 py-3">Mahasiswa</th>
                                <th class="border px-4 py-3">Mata Kuliah</th>
                                <th class="border px-4 py-3">Dosen</th>
                                <th class="border px-4 py-3">Hari</th>
                                <th class="border px-4 py-3">Jam</th>
                                <th class="border px-4 py-3">Ruangan</th>
                                <th class="border px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                        @forelse($krs as $item)

                            <tr class="hover:bg-gray-50">

                                <td class="border px-4 py-3 text-center">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="border px-4 py-3">
                                    {{ $item->mahasiswa->nama }}
                                </td>

                                <td class="border px-4 py-3">
                                    {{ $item->jadwal->mataKuliah->nama_mk }}
                                </td>

                                <td class="border px-4 py-3">
                                    {{ $item->jadwal->dosen->nama }}
                                </td>

                                <td class="border px-4 py-3">
                                    {{ $item->jadwal->hari }}
                                </td>

                                <td class="border px-4 py-3">
                                    {{ $item->jadwal->jam_mulai }}
                                    -
                                    {{ $item->jadwal->jam_selesai }}
                                </td>

                                <td class="border px-4 py-3">
                                    {{ $item->jadwal->ruangan }}
                                </td>

                                <td class="border px-4 py-3 text-center">

                                    <a href="{{ route('krs.edit',$item->id) }}"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">

                                        Edit

                                    </a>

                                    <form action="{{ route('krs.destroy',$item->id) }}"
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

                                <td colspan="8" class="text-center py-6 text-gray-500">
                                    Belum ada data KRS.
                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="p-4">
                    {{ $krs->links() }}
                </div>

            </div>

        </div>
    </div>
</x-app-layout>