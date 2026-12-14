# Panduan Penggunaan Aplikasi Website Desa Camplong II

Dokumen ini berisi panduan lengkap tentang cara menggunakan fitur-fitur yang tersedia di Website Desa Camplong II, baik dari sisi Warga (Publik) maupun dari sisi Administrator Desa.

---

## 👨‍👩‍👧‍👦 Bagian 1: Akses Warga (Publik)

Bagian ini dapat diakses oleh seluruh masyarakat tanpa perlu melakukan *login*.

### 1. Beranda & Informasi Desa
*   **Cara Akses:** Buka halaman utama website.
*   **Fungsi:** Melihat informasi terbaru, struktur organisasi, galeri desa, serta pengumuman APBDesa. Data pada halaman ini dimuat dengan sangat cepat berkat sistem *Caching*.

### 2. Membaca Berita Desa
*   **Cara Akses:** Pilih menu **Berita** di navigasi atas.
*   **Fungsi:** Warga dapat membaca artikel dan berita kegiatan terbaru yang diterbitkan oleh pemerintah desa.

### 3. Pengaduan Masyarakat
*   **Cara Akses:** Pilih menu **Pengaduan**.
*   **Fungsi:** Warga dapat melaporkan masalah, kerusakan fasilitas, atau kejadian di desa.
*   **Langkah:**
    1. Isi Nama Pelapor dan Nomor HP.
    2. Pilih Kategori dan isi detail Laporan.
    3. Unggah **Foto Bukti** kejadian (foto akan otomatis dioptimasi ke format WebP untuk menghemat kuota).
    4. Klik **Kirim Laporan**.

### 4. Layanan Mandiri (Pengajuan Surat)
*   **Cara Akses:** Pilih menu **Layanan Mandiri** dan pilih jenis surat (Misal: SKCK, Surat Keterangan Usaha, dll).
*   **Fungsi:** Mengajukan pembuatan surat administrasi desa secara *online*.
*   **Langkah:**
    1. Isi formulir data diri sesuai permintaan jenis surat.
    2. Masukkan **Nomor HP** yang aktif.
    3. Unggah file dokumen persyaratan (KTP, KK, dll).
    4. Bubuhkan **Tanda Tangan Digital** di kanvas yang disediakan.
    5. Klik **Kirim Pengajuan**. Warga akan mendapatkan "Kode Tracking" untuk mengecek status surat.

---

## 👨‍💻 Bagian 2: Akses Panel Admin

Panel Admin digunakan oleh Aparatur Desa untuk mengelola konten dan melayani pengajuan warga.
*   **Cara Akses:** Tambahkan `/login` di akhir alamat website (contoh: `domaindesa.com/login`).
*   **Role Tersedia:**
    *   **Admin:** Bisa mengelola Berita, Galeri, Pengajuan Surat, dan Pengaduan.
    *   **Super Admin:** Memiliki akses penuh, termasuk mengelola *Menu Navigasi*, *Halaman Statis*, dan *Manajemen Akun User/Aparatur*.

### 1. Kelola Pengajuan Surat (Layanan)
*   **Cara Akses:** Menu **Layanan Desa** > **Daftar Pengajuan**
*   **Fungsi:** Memproses surat yang diajukan warga.
*   **Langkah:**
    1. Buka detail pengajuan yang berstatus *Menunggu Antrean* (Pending).
    2. Periksa kelengkapan file syarat dan tanda tangan warga.
    3. Ubah status menjadi **Sedang Diproses** jika sedang diketik, atau **Selesai** jika surat sudah bisa diambil.
    4. Jika syarat kurang, ubah status menjadi **Ditolak** dan isi **Catatan Admin** (misal: "Foto KTP buram, harap ajukan ulang").

### 2. Kelola Pengaduan
*   **Cara Akses:** Menu **Pengaduan Masyarakat**
*   **Fungsi:** Menindaklanjuti laporan dari warga.
*   **Langkah:** Admin dapat melihat foto bukti laporan, memperbarui status penanganan (Proses/Selesai), dan menghapus laporan (Soft Delete).

### 3. Kelola Berita & Galeri
*   **Cara Akses:** Menu **Manajemen Konten** > **Berita** / **Galeri**
*   **Fungsi:** Mengunggah foto kegiatan dan menulis berita desa.
*   **Catatan:** Admin tidak perlu repot mengecilkan ukuran gambar sebelum *upload*. Sistem akan otomatis memotong ukuran gambar besar menjadi maksimal 1200px dan menjadikannya format WebP yang ringan. Menghapus berita juga otomatis menghapus file fotonya agar *storage* server tidak penuh.

### 4. Manajemen Menu & Halaman (Khusus Super Admin)
*   **Cara Akses:** Menu **Pengaturan Web** > **Menu Navigasi**
*   **Fungsi:** Mengubah struktur *dropdown* navigasi website tanpa perlu *coding*.
*   **Catatan Penting:** Perubahan pada struktur Menu baru akan muncul di *website* bagian depan jika Anda menekan tombol **Deploy / Sinkronisasi**.

### 5. Manajemen Akun (Khusus Super Admin)
*   **Cara Akses:** Menu **Pengaturan Web** > **Manajemen User**
*   **Fungsi:** Menambah akun aparat desa (Admin) yang baru atau mencabut akses Admin lama.

---

## 🔒 Catatan Keamanan & Teknis (Untuk IT/Developer)
*   **Anti-Spam:** Halaman Layanan Mandiri dan Pengaduan dilindungi oleh *Throttling* (batas maksimal submit per menit) untuk mencegah serangan *spam*.
*   **Data Retention:** Menghapus User, Pengajuan, atau Pengaduan dari Panel Admin **tidak akan menghapusnya secara permanen** dari database (menggunakan *Soft Deletes*). Data hanya disembunyikan dan tetap utuh untuk keperluan audit atau forensik.
*   **Caching:** Halaman beranda menyimpan data di memori (Cache). Jika Anda mengunggah Berita baru, butuh beberapa menit agar berita tersebut muncul di Beranda, atau Anda bisa menekan tombol *Clear Cache* jika disediakan.
