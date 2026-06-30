<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800">
            Data Mata Kuliah
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-5 rounded-lg bg-green-100 border border-green-300 px-5 py-3 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-lg overflow-hidden">

                <div class="flex justify-between items-center p-6 border-b">

                    <div>
                        <h3 class="text-2xl font-bold text-gray-700">
                            Daftar Mata Kuliah
                        </h3>

                        <p class="text-gray-500 mt-1">
                            Kelola seluruh data mata kuliah.
                        </p>
                    </div>

                    <a href="{{ route('mata-kuliah.create') }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow">
                        + Tambah Mata Kuliah
                    </a>

                </div>

                <div class="overflow-x-auto">

                    <table class="min-w-full">

                        <thead class="bg-gray-100">

                            <tr>

                                <th class="px-5 py-3 border">No</th>
                                <th class="px-5 py-3 border">Kode MK</th>
                                <th class="px-5 py-3 border">Nama Mata Kuliah</th>
                                <th class="px-5 py-3 border">SKS</th>
                                <th class="px-5 py-3 border">Semester</th>
                                <th class="px-5 py-3 border text-center">Aksi</th>

                            </tr>

                        </thead>

                        <tbody>

                        @forelse($mataKuliahs as $mk)

                            <tr class="hover:bg-gray-50">

                                <td class="border px-5 py-3 text-center">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="border px-5 py-3">
                                    {{ $mk->kode_mk }}
                                </td>

                                <td class="border px-5 py-3 font-medium">
                                    {{ $mk->nama_mk }}
                                </td>

                                <td class="border px-5 py-3 text-center">
                                    {{ $mk->sks }}
                                </td>

                                <td class="border px-5 py-3 text-center">
                                    {{ $mk->semester }}
                                </td>

                                <td class="border px-5 py-3 text-center">

                                    <a href="{{ route('mata-kuliah.edit',$mk->id) }}"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-lg">

                                        Edit

                                    </a>

                                    <form action="{{ route('mata-kuliah.destroy',$mk->id) }}"
                                        method="POST"
                                        class="inline">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            onclick="return confirm('Yakin ingin menghapus data?')"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg">

                                            Hapus

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6"
                                    class="py-8 text-center text-gray-500">

                                    Belum ada data mata kuliah.

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="p-5">
                    {{ $mataKuliahs->links() }}
                </div>

            </div>

        </div>
    </div>

</x-app-layout>