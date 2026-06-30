<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Mahasiswa
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-lg rounded-xl p-6">

                <h2 class="text-2xl font-bold text-gray-700 mb-6">
                    Selamat Datang
                </h2>

                @if($mahasiswa)

                    <table class="table-auto w-full">

                        <tr>
                            <td class="font-semibold w-40 py-2">NPM</td>
                            <td>{{ $mahasiswa->npm }}</td>
                        </tr>

                        <tr>
                            <td class="font-semibold py-2">Nama</td>
                            <td>{{ $mahasiswa->nama }}</td>
                        </tr>

                        <tr>
                            <td class="font-semibold py-2">Email</td>
                            <td>{{ $mahasiswa->email }}</td>
                        </tr>

                        <tr>
                            <td class="font-semibold py-2">Prodi</td>
                            <td>{{ $mahasiswa->prodi }}</td>
                        </tr>

                        <tr>
                            <td class="font-semibold py-2">Semester</td>
                            <td>{{ $mahasiswa->semester }}</td>
                        </tr>

                        <tr>
                            <td class="font-semibold py-2">Alamat</td>
                            <td>{{ $mahasiswa->alamat }}</td>
                        </tr>

                    </table>

                @else

                    <div class="bg-red-100 border border-red-300 text-red-700 rounded-lg p-4">
                        Data mahasiswa belum terhubung dengan akun yang login.
                    </div>

                @endif

            </div>

        </div>
    </div>

</x-app-layout>