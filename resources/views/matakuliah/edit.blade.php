<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Mata Kuliah</h2>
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

                    <form action="{{ route('matakuliah.update', $matakuliah->id) }}" method="POST" class="edu-form">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="edu-label" for="kode_mk">Kode MK</label>
                            <input id="kode_mk" type="text" name="kode_mk" value="{{ old('kode_mk', $matakuliah->kode_mk) }}" required class="edu-input">
                        </div>

                        <div>
                            <label class="edu-label" for="nama_mk">Nama MK</label>
                            <input id="nama_mk" type="text" name="nama_mk" value="{{ old('nama_mk', $matakuliah->nama_mk) }}" required class="edu-input">
                        </div>

                        <div>
                            <label class="edu-label" for="sks">SKS</label>
                            <input id="sks" type="number" name="sks" value="{{ old('sks', $matakuliah->sks) }}" required class="edu-input">
                        </div>

                        <div class="edu-actions">
                            <button type="submit" class="edu-btn-primary">Update</button>
                            <a href="{{ route('matakuliah.index') }}" class="edu-btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
