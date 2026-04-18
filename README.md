# 👥 HR System — Laravel

Selamat datang di repository HR System! Aplikasi ini merupakan aplikasi berbasis web yang dirancang untuk mempermudah pengelolaan data karyawan dan absensi secara digital, efisien, dan modern.

---

## 🌐 Tentang Aplikasi

Aplikasi ini dibangun menggunakan framework **Laravel** dengan memanfaatkan **Eloquent ORM** untuk manajemen database yang lebih optimal. Tampilan web ini menggunakan tema **Dark Mode** dengan accent warna violet yang memberikan kesan modern, bersih, dan nyaman digunakan.

---

## ⚙️ Fungsi Utama

Aplikasi ini memiliki beberapa fitur fungsional, antara lain:

- **Manajemen Data Karyawan** : Melakukan operasi CRUD (Create, Read, Update, Delete) pada data karyawan perusahaan.
- **Manajemen Data Absensi** : Mencatat dan mengelola kehadiran karyawan dengan status Hadir, Izin, Sakit, atau Alpha.
- **Relasi Data** : Data absensi terhubung langsung dengan data karyawan menggunakan relasi Eloquent (`hasMany` / `belongsTo`).
- **Search / Pencarian** : Memudahkan pencarian data karyawan maupun absensi berdasarkan nama.
- **Pagination** : Navigasi data yang rapi sehingga aplikasi tetap ringan meski data bertambah banyak.
- **Navigasi Antar Halaman** : Tombol shortcut dari halaman Karyawan langsung ke data absensi karyawan tersebut.

---

## 🖥️ Tampilan Halaman

### 1. Halaman Data Karyawan
![Halaman Karyawan](resources/IndexKaryawan.png)

Halaman ini menampilkan seluruh daftar karyawan yang terdaftar di sistem. Terdapat fitur:
- **Search** untuk mencari karyawan berdasarkan nama
- Tombol **Tambah Karyawan** untuk menambah data baru
- Tombol **Absensi** untuk langsung melihat riwayat absensi karyawan tersebut
- Tombol **Edit** untuk mengubah data karyawan
- Tombol **Hapus** untuk menghapus data karyawan

---

### 2. Halaman Tambah Karyawan
![Tambah Karyawan](resources/TambahKaryawan.png)

Halaman ini digunakan untuk menambahkan data karyawan baru ke dalam sistem. Pengguna mengisi:
- **Nama** karyawan
- **Posisi** atau jabatan karyawan

---

### 3. Halaman Edit Karyawan
![Edit Karyawan](resources/EditKaryawan.png)

Halaman ini digunakan untuk mengubah data karyawan yang sudah ada. Form akan otomatis terisi dengan data karyawan yang dipilih sehingga pengguna cukup mengubah bagian yang perlu diperbarui.

---

### 4. Halaman Data Absensi
![Halaman Absensi](resources/IndexAbsensi.png)

Halaman ini menampilkan seluruh rekap kehadiran karyawan hasil join antara tabel `karyawan` dan tabel `absensis`. Terdapat fitur:
- **Search** untuk mencari absensi berdasarkan nama karyawan
- **Pagination** untuk navigasi data per halaman
- Badge status kehadiran berwarna: **Hadir** (hijau), **Izin** (kuning), **Sakit** (biru), **Alpha** (merah)
- Tombol **Hapus** untuk menghapus data absensi

---

### 5. Halaman Tambah Absensi
![Tambah Absensi](resources/TambahAbsensi.png)

Halaman ini digunakan untuk mencatat kehadiran karyawan. Pengguna mengisi:
- **Karyawan** yang hadir (dropdown)
- **Tanggal** absensi
- **Status** kehadiran (Hadir / Izin / Sakit / Alpha)
- **Keterangan** tambahan (opsional)

---

## 👤 Pembuat

| Nama | Kelas |
|------|-------|
| Rafif Akbar Maliq Firdaus | XI-RPL-3 |

*Tugas Mata Pelajaran Pemrograman Web — 2026*