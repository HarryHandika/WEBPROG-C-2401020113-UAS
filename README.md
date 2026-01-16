# Nama: Kadek Hery Yusa Handika
# NIM: 2401020113

# Sistem Manajemen Perpustakaan

Aplikasi buat mengelola perpustakaan. Fiturnya ada peminjaman dan pengembalian buku.
---

## Fitur Utama

### Manajemen User & Autentikasi
- **Sistem Autentikasi**: Login, Register, Logout dengan keamanan password terenkripsi
- **Role-based Access Control (RBAC)**: Dua peran utama - Manager dan Member
- **Manajemen Profil**: Edit informasi akun dan hapus akun

### Manajemen Buku (khusus buat para Manager)
- **Tambah Buku**: Input judul, penulis, ISBN, dan jumlah salinan
- **Edit Buku**: Perbarui informasi buku yang sudah ada
- **Hapus Buku**: Hapus buku dari sistem
- **Lihat Daftar Buku**: Semua user dapat melihat daftar buku

### Sistem Peminjaman
- **Pinjam Buku**: Member dapat meminjam buku (maksimum 1 salinan per buku)
- **Batas Waktu**: Peminjaman berlaku selama 2 minggu
- **Kembalikan Buku**: Proses pengembalian dengan pencatatan tanggal
- **Cek Ketersediaan**: Sistem otomatis menghitung salinan yang tersedia

### Dashboard & Monitoring
- **Halaman Utama**: Statistik total buku, member aktif, dan peminjaman aktif
- **Daftar Peminjaman**: Manager dapat melihat semua peminjaman, member hanya melihat miliknya

---

Si manager bisa:
   - Menambah, edit, dan hapus buku
   - Melihat semua peminjaman
   - Mengembalikan buku atas nama member manapun
   - Mengakses semua fitur administratif

Si member bisa:
   - Melihat daftar buku
   - Meminjam buku (jika tersedia)
   - Melihat riwayat peminjaman
   - Mengedit profil sendiri
   - Mengembalikan buku yang dipinjam

Alur Peminjaman Buku
1. Member login ke sistem
2. Buka halaman **Books** untuk melihat daftar buku
3. Klik tombol **Pinjam** pada buku yang diinginkan
4. Sistem akan memvalidasi ketersediaan
5. Jika berhasil, buku tercatat sebagai dipinjam
6. Member harus mengembalikan dalam waktu 2 minggu
7. Klik tombol **Kembalikan** untuk mengembalikan buku

---

Terima Kasih, dan mohon maaf jika ada kesalahan 🙏
