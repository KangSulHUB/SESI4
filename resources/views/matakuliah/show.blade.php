<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mahasiswa Mata Kuliah</h2>
    </x-slot>

    <div class="edu-shell">
        <div class="edu-wrap">
            <div class="edu-card">
                <div class="edu-card-body">
                    <p class="mb-4 text-lg font-semibold text-slate-700">
                        Mata Kuliah: {{ $matakuliah->nama_mk }}
                    </p>

                    <div class="edu-table-wrap">
                        <table class="edu-table">
                            <thead>
                                <tr>
                                    <th>NIM</th>
                                    <th>Nama Mahasiswa</th>
                                    <th>Kelas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($mahasiswas as $mhs)
                                    <tr>
                                        <td>{{ $mhs->nim }}</td>
                                        <td>{{ $mhs->nama }}</td>
                                        <td>{{ $mhs->kelas }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3">Belum ada mahasiswa yang mengambil mata kuliah ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="edu-actions mt-5">
                        <a href="{{ route('matakuliah.index') }}" class="edu-btn-secondary">Kembali ke Daftar MK</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
