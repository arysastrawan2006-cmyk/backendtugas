# Jawaban Latihan: Session dan Cookie

Kode lengkap ada di folder masing-masing. Dokumen ini memuat jawaban konseptual dan penjelasan.

---

## Latihan 1: Konsep Session

### Dasar: Temukan cookie session
Langkah: buka situs berbasis PHP (misalnya aplikasi `rbac/login.php` setelah login) → F12 → **Application** → **Cookies** → pilih domain.

Contoh hasil pengamatan (nilai bisa berbeda di komputer Anda):

| Name | Value | Expires | HttpOnly | SameSite |
|---|---|---|---|---|
| PHPSESSID | `k3p9q...` (string acak ±26 karakter) | Session | ✓ | Lax |

- **Nama**: `PHPSESSID` (nama bawaan PHP, bisa diubah lewat `session_name()`).
- **Nilai**: session ID acak. Isi data sebenarnya (username, role) ada di server, bukan di cookie.
- **Expires = Session**: cookie hilang ketika browser ditutup (karena `lifetime = 0`).

### Menengah: Klasifikasi data

| Data | Penyimpanan terbaik | Alasan |
|---|---|---|
| Tema gelap | **Cookie** | Preferensi tidak sensitif, perlu bertahan antar kunjungan, bisa dibaca sebelum login. |
| Isi keranjang | **Session** (tamu) / **Database** (user login) | Harga/jumlah tidak boleh dipercaya dari klien. Session cukup untuk sementara, database agar bertahan lintas perangkat. |
| Password | **Database (hash)** | Tidak boleh di session maupun cookie. Simpan hanya `password_hash()`. |
| Jumlah kunjungan | **Cookie** (kasar) atau **Database** (akurat) | Cookie mudah diubah pengguna dan tidak bisa dipercaya untuk data penting. Untuk statistik valid pakai database. |
| Role user | **Session** (diisi dari database saat login) | Role menentukan otorisasi, jadi tidak boleh bisa diubah pengguna. Jangan di cookie. |

### Tantangan: Mengapa keranjang tamu hilang saat browser ditutup, tetapi tetap ada setelah login?

**Keranjang tamu hilang:**
1. Saat tamu pertama kali mengunjungi situs, server membuat session ID dan menyimpan keranjang di `$_SESSION` (data di server).
2. Session ID dikirim ke browser sebagai cookie `PHPSESSID` dengan `Expires = Session` (tanpa tanggal kedaluwarsa).
3. Ketika browser ditutup, cookie tersebut dihapus oleh browser. Pada kunjungan berikutnya browser tidak membawa session ID lama, sehingga server membuat session baru yang kosong. Data keranjang lama masih ada di file session server sampai dibersihkan *garbage collector*, tetapi sudah tidak ada yang bisa mengaksesnya.

**Tetap ada setelah login:**
Pada saat login, aplikasi mengenali akun pengguna lalu **menyimpan keranjang ke database** yang terikat dengan `user_id` (atau menggabungkan keranjang session ke keranjang akun). Karena data ada di database, bukan hanya session, keranjang dapat dimuat kembali di sesi baru, bahkan dari perangkat lain.

Variasi lain: situs menyimpan keranjang tamu di cookie persisten (dengan `Expires`), sehingga bertahan saat browser ditutup. Mekanismenya: cookie dikirim ulang browser pada setiap request, jadi server bisa membaca isinya lagi.

---

## Latihan 2: Session Dasar

| Tingkat | File |
|---|---|
| Dasar: counter kunjungan + reset | `latihan2/counter.php` |
| Menengah: keranjang belanja | `latihan2/cart.php` |
| Tantangan: flash message | `latihan2/flash_login.php` |

Poin penting:
- **Counter**: `$_SESSION['hitung'] = ($_SESSION['hitung'] ?? 0) + 1;`. Tombol reset memakai POST lalu redirect (pola PRG) supaya refresh tidak mengulang reset.
- **Keranjang**: disimpan sebagai `$_SESSION['cart'][id_produk] = jumlah`. Harga selalu diambil dari katalog di server, bukan dari form.
- **Flash message**: pesan disimpan di `$_SESSION['flash']` saat login gagal, lalu di request berikutnya dibaca dan langsung di-`unset()`, sehingga hanya tampil sekali.

---

## Latihan: Sistem Pembatasan Akses Berbasis Role (RBAC)

Folder `rbac/`. Cara menjalankan:
1. Jalankan `db.sql` (membuat database `praktikum_session` dan tabel `users` dengan kolom `role`).
2. Buka `setup.php` satu kali di browser (membuat user `admin/admin123`, `editor/editor123`, `viewer/viewer123` dengan password ter-hash), lalu **hapus** `setup.php`.
3. Buka `login.php`.

Matriks akses (kebijakan: admin boleh membuka editor.php, dituliskan sebagai dokumentasi):

| Halaman | Admin | Editor | Viewer |
|---|:-:|:-:|:-:|
| beranda.php | ✓ | ✓ | ✓ |
| editor.php | ✓ | ✓ | ✗ |
| admin.php | ✓ | ✗ | ✗ |

Pembahasan, versi OOP (tantangan) ada di `rbac/auth.php`: `class Auth` dengan `wajibLogin()`, `wajibRole()`, dan `keluar()`. Pengecekan dilakukan di server pada **setiap** halaman, karena menyembunyikan menu saja tidak cukup.

Fitur keamanan yang sudah diterapkan: `password_hash/verify`, prepared statement, `session_regenerate_id(true)`, idle timeout 15 menit, batas absolut 8 jam, logout lengkap, cookie `HttpOnly` + `SameSite`, `use_strict_mode`, `use_only_cookies`, dan `htmlspecialchars` pada output.

---

## Latihan 3: Operasi Cookie

| Tingkat | File |
|---|---|
| Dasar: pilihan tema 30 hari + reset | `latihan3/tema.php`, `latihan3/halaman_lain.php` |
| Menengah: sapaan pengunjung | `latihan3/sapaan.php` |
| Tantangan: banner persetujuan 1 tahun | `latihan3/consent.php` |

Catatan: nilai cookie tema divalidasi dengan *whitelist* karena nilai cookie dikontrol pengguna. Nama pengunjung di-escape dengan `htmlspecialchars()`.

---

## Latihan 4: Eksperimen dan Timeout

### Dasar: Manipulasi di DevTools (jawaban analisis)
Setelah login, buka F12 → Application → Cookies.

1. **Mengubah nilai `PHPSESSID`** (misalnya menjadi `abc123`):
   - Browser mengirim session ID yang tidak dikenal server.
   - Dengan `session.use_strict_mode = 1`, server **menolak** ID yang tidak pernah dibuatnya dan membuat ID baru. Tanpa strict mode, PHP akan membuat session kosong dengan ID tersebut.
   - Hasil: `$_SESSION['login']` tidak ada, sehingga aplikasi mengalihkan ke `login.php`. Pengguna dianggap belum login.
2. **Menghapus cookie** `PHPSESSID`:
   - Request berikutnya tidak membawa session ID, server membuat session baru yang kosong, lalu pengguna dialihkan ke halaman login.
3. **Kesimpulan**: identitas login ada di server dan ditautkan lewat session ID. Menebak atau mengubah ID tidak memberi akses (ID acak panjang), tetapi **ID yang dicuri valid** akan memberi akses penuh. Karena itu `HttpOnly`, HTTPS, dan regenerate ID penting.

### Menengah: Idle timeout 2 menit
`latihan4/login.php` dan `latihan4/dashboard.php`. Batas `120` detik; jika terlampaui sesi dihancurkan dan pengguna diarahkan ke `login.php?expired=1`, yang menampilkan "Sesi Anda berakhir".

### Tantangan: Fingerprint sederhana
Diimplementasikan di `latihan4/dashboard.php`: hash `User-Agent` disimpan saat pertama kali, dibandingkan pada setiap request, jika berbeda maka logout paksa.

**Kelemahan:**
- `User-Agent` mudah dipalsukan. Penyerang yang mencuri session ID bisa menyalin `User-Agent` korban, sehingga proteksi bisa dilewati.
- Header ini tidak dirahasiakan dan banyak dikirim ke situs pihak ketiga; bagi penyerang yang bisa melihat lalu lintas, nilainya mudah diketahui.
- *False positive*: update browser otomatis mengubah `User-Agent`, sehingga pengguna sah ikut ter-logout.
- Banyak pengguna memakai browser yang sama, sehingga fingerprint ini tidak unik.
- Menggunakan alamat IP juga bermasalah (pindah jaringan Wi-Fi ↔ seluler, proxy/NAT).
- Kesimpulan: boleh sebagai lapisan tambahan, **bukan pengganti** HTTPS, HttpOnly, dan regenerate ID.

---

## Latihan 5: Audit Keamanan

Kode asli: `latihan5/rentan.php`. Versi perbaikan: `latihan5/aman.php`.

| # | Celah | Ancaman | Perbaikan |
|---|---|---|---|
| 1 | Kredensial *hard-coded* (`admin`/`123`) dan password plaintext, perbandingan `==` | Siapa pun yang punya akses kode tahu password; password lemah mudah ditebak; `==` longgar (type juggling). | Simpan `password_hash()` di database, cek dengan `password_verify()`, gunakan prepared statement. |
| 2 | Tidak ada `session_regenerate_id(true)` setelah login | **Session fixation**: penyerang yang memaksakan ID-nya ikut login. | `session_regenerate_id(true)` setelah login berhasil; aktifkan `use_strict_mode`. |
| 3 | Role disimpan di cookie (`role=admin`) | **Manipulasi cookie / privilege escalation**: pengguna ubah di DevTools jadi admin. | Simpan role di `$_SESSION` (diisi dari database). |
| 4 | Cookie tanpa `HttpOnly`/`Secure`/`SameSite`, umur 1 tahun | Dicuri lewat XSS, disadap di HTTP, rentan CSRF; masa berlaku panjang memperbesar jendela serangan. | Atribut pengaman, umur seperlunya; session cookie memakai `lifetime=0`. |
| 5 | XSS: `$_GET['nama']` langsung di-`echo` | Penyerang menyisipkan `<script>` yang mencuri cookie/token atau memanipulasi halaman. | `htmlspecialchars($x, ENT_QUOTES, 'UTF-8')`. |
| 6 | `$_POST['user']`/`['pass']` diakses tanpa `isset`/validasi | *Undefined index* (warning), bocornya informasi error, input tak tervalidasi. | `$_POST['user'] ?? ''`, `trim`, validasi. |
| 7 | Tidak ada pengaturan sesi aman, timeout, dan logout | Sesi tidak pernah kedaluwarsa, ID bisa bocor lewat URL. | `session_set_cookie_params`, `use_only_cookies`, timeout idle/absolut, logout lengkap. |
| 8 | Tidak ada pembatasan percobaan login | *Brute force* password. | Batasi percobaan (rate limiting) dan tunda setelah gagal berulang (saran tambahan). |

Celah 1 sampai 6 sudah mencukupi syarat minimal 5 celah; 7 dan 8 adalah temuan tambahan.

---

## Latihan Akhir: Counter Login dengan Cookie

`cookie_counter/counter.php`. Hitungan disimpan di cookie `login_count` selama 30 hari; nilai dibaca, di-cast ke `(int)`, ditambah 1, lalu cookie diperbarui sebelum ada `echo`.

### Tantangan: bandingkan dengan database per user
Versi database sudah ada di aplikasi RBAC: kolom `login_count` di tabel `users`, ditambah 1 setiap login sukses (`rbac/proses_login.php`) dan ditampilkan di `rbac/admin.php`.

| Aspek | Cookie | Database per user |
|---|---|---|
| Keamanan | Rendah: pengguna bisa mengubah nilai ke angka berapa pun lewat DevTools. | Tinggi: nilai dikelola server, tidak bisa diubah klien. |
| Akurasi | Terikat ke **browser**, bukan ke akun. Ganti browser/perangkat atau hapus cookie, hitungan mulai dari 1 lagi. Satu browser yang dipakai banyak akun tercampur. | Terikat ke **akun**, akurat lintas browser dan perangkat, bertahan walau cookie dihapus. |
| Cocok untuk | Statistik kasar atau preferensi. | Data yang penting dan perlu dipercaya. |
