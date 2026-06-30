<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800">
                Data Dosen
            </h2>

            <a href="{{ route('dosen.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow">
                + Tambah Dosen
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-5 bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-lg overflow-hidden">

                <div class="flex justify-between items-center p-5 border-b">

                    <div>
                        <h3 class="text-xl font-bold">
                            Daftar Dosen
                        </h3>

                        <p class="text-gray-500 text-sm">
                            Kelola seluruh data dosen.
                        </p>
                    </div>

                    <input
                        type="text"
                        placeholder="Cari dosen..."
                        class="border rounded-lg px-4 py-2 w-64 focus:ring focus:ring-blue-200">

                </div>

                <div class="overflow-x-auto">

                    <table class="min-w-full">

                        <thead class="bg-slate-800 text-white">

                            <tr>

                                <th class="py-3 px-4 text-center">No</th>
                                <th class="py-3 px-4 text-left">NIDN</th>
                                <th class="py-3 px-4 text-left">Nama</th>
                                <th class="py-3 px-4 text-left">Email</th>
                                <th class="py-3 px-4 text-left">No HP</th>
                                <th class="py-3 px-4 text-center">Aksi</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($dosens as $dosen)

                                <tr class="border-b hover:bg-gray-50">

                                    <td class="py-3 px-4 text-center">
                                    {{ $dosens->firstItem() + $loop->index }}
                                    </td>

                                    <td class="py-3 px-4">
                                        {{ $dosen->nidn }}
                                    </td>

                                    <td class="py-3 px-4 font-medium">
                                        {{ $dosen->nama }}
                                    </td>

                                    <td class="py-3 px-4">
                                        {{ $dosen->email }}
                                    </td>

                                    <td class="py-3 px-4">
                                        {{ $dosen->no_hp }}
                                    </td>

                                    <td class="py-3 px-4">

                                        <div class="flex justify-center gap-2">

                                            <a href="{{ route('dosen.edit',$dosen->id) }}"
                                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">
                                                ✏ Edit
                                            </a>

                                            <form action="{{ route('dosen.destroy',$dosen->id) }}"
                                                method="POST">

                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    onclick="return confirm('Yakin ingin menghapus data ini?')"
                                                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">

                                                    🗑 Hapus

                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="6"
                                        class="py-8 text-center text-gray-500">

                                        Belum ada data dosen.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="p-5 border-t bg-gray-50">

                    {{ $dosens->links() }}

                </div>

            </div>

        </div>
    </div>

</x-app-layout>