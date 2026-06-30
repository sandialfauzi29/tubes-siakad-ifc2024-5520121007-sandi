<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Dosen
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6">

                <table class="table-auto w-full">
                    <tr>
                        <td class="font-bold w-40">NIDN</td>
                        <td>: {{ $dosen->nidn }}</td>
                    </tr>

                    <tr>
                        <td class="font-bold">Nama</td>
                        <td>: {{ $dosen->nama }}</td>
                    </tr>

                    <tr>
                        <td class="font-bold">Email</td>
                        <td>: {{ $dosen->email }}</td>
                    </tr>

                    <tr>
                        <td class="font-bold">No HP</td>
                        <td>: {{ $dosen->no_hp }}</td>
                    </tr>

                    <tr>
                        <td class="font-bold">Alamat</td>
                        <td>: {{ $dosen->alamat }}</td>
                    </tr>
                </table>

                <div class="mt-6">
                    <a href="{{ route('dosen.index') }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded">
                        Kembali
                    </a>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>