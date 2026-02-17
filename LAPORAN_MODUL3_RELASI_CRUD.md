# Laporan Modul 3: Relasi Database dan CRUD Multi-Tabel

## 1. Skema Database (ERD)

```text
+------------------------+            +-----------------------------+
|      matakuliahs       | 1        N |          mahasiswas         |
+------------------------+------------+-----------------------------+
| id (PK)                |<-----------| matakuliah_id (FK)          |
| kode_mk (UNIQUE)       |            | id (PK)                     |
| nama_mk                |            | nim (UNIQUE)                |
| sks                    |            | nama                        |
| created_at             |            | kelas                       |
| updated_at             |            | created_at                  |
|                        |            | updated_at                  |
+------------------------+            +-----------------------------+
```

Relasi:
- Satu `matakuliah` dapat dimiliki banyak `mahasiswas` (`hasMany`).
- Satu `mahasiswa` hanya terkait ke satu `matakuliah` (`belongsTo`).

## 2. Implementasi Relasi Eloquent

- `app/Models/Matakuliah.php`
  - `mahasiswas(): hasMany(Mahasiswa::class, 'matakuliah_id')`
- `app/Models/Mahasiswa.php`
  - `matakuliah(): belongsTo(Matakuliah::class)`

## 3. CRUD Lengkap Mata Kuliah

CRUD Mata Kuliah diimplementasikan pada:
- Controller: `app/Http/Controllers/MatakuliahController.php`
- Views:
  - `resources/views/matakuliah/index.blade.php`
  - `resources/views/matakuliah/create.blade.php`
  - `resources/views/matakuliah/edit.blade.php`
  - `resources/views/matakuliah/show.blade.php`
- Route: `Route::resource('matakuliah', MatakuliahController::class);`

Fungsi yang tersedia:
- `index`: menampilkan daftar mata kuliah.
- `create`: form tambah mata kuliah.
- `store`: simpan data baru dengan validasi.
- `show`: menampilkan mahasiswa yang mengambil mata kuliah tersebut.
- `edit`: form ubah data mata kuliah.
- `update`: simpan perubahan data dengan validasi.
- `destroy`: hapus data mata kuliah.

## 4. Fitur Tugas No. 2 (Lihat Mahasiswa per Mata Kuliah)

Pada halaman daftar mata kuliah, tersedia tombol `Lihat Mahasiswa`.
Saat diklik, sistem menuju halaman detail mata kuliah dan menampilkan daftar mahasiswa yang mengambil mata kuliah tersebut menggunakan relasi `hasMany`.

Alur:
1. User buka daftar mata kuliah (`/matakuliah`).
2. User klik `Lihat Mahasiswa`.
3. Controller menjalankan:
   - `public function show(Matakuliah $matakuliah)`
   - mengambil data `$matakuliah->mahasiswas()`.
4. Data ditampilkan pada view `matakuliah/show.blade.php`.

## 5. Catatan Pengujian

Langkah uji:
1. Jalankan `php artisan migrate:fresh`.
2. Tambahkan beberapa data mata kuliah.
3. Tambahkan data mahasiswa dan pilih mata kuliah dari dropdown.
4. Buka halaman daftar mata kuliah lalu klik `Lihat Mahasiswa` pada salah satu mata kuliah.
5. Pastikan mahasiswa yang tampil sesuai relasi.
