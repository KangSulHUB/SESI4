<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Mahasiswa</h2>
    </x-slot>

    <div class="edu-shell">
        <div class="edu-wrap max-w-3xl">
            <div class="edu-card">
                <div class="edu-card-body">
                    @if ($errors->any())
                        <div class="edu-alert-error">
                            <ul class="list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('mahasiswa.store') }}" method="POST" class="edu-form">
                        @csrf

                        <div>
                            <label class="edu-label" for="nim">NIM</label>
                            <input id="nim" type="text" name="nim" value="{{ old('nim') }}" required class="edu-input">
                        </div>

                        <div>
                            <label class="edu-label" for="nama">Nama</label>
                            <input id="nama" type="text" name="nama" value="{{ old('nama') }}" required class="edu-input">
                        </div>

                        <div>
                            <label class="edu-label" for="kelas">Kelas</label>
                            <input id="kelas" type="text" name="kelas" value="{{ old('kelas') }}" required class="edu-input">
                        </div>

                        <div>
                            <label class="edu-label" for="matakuliah_id">Mata Kuliah</label>
                            <select id="matakuliah_id" name="matakuliah_id" required class="edu-input">
                                <option value="">-- Pilih Mata Kuliah --</option>
                                @foreach($data_mk as $mk)
                                    <option value="{{ $mk->id }}" @selected(old('matakuliah_id') == $mk->id)>{{ $mk->nama_mk }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="edu-actions">
                            <button type="submit" class="edu-btn-primary">Simpan Mahasiswa</button>
                            <a href="{{ route('mahasiswa.index') }}" class="edu-btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
