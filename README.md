# SLB ABCD LELEANI 2 LATUHALAT — Native PHP + TailwindCSS

Aplikasi sekolah bertema disabilitas dengan 3 role:
- **Admin**
- **Guru**
- **Orang Tua**

Fitur utama:
- Landing page (aksesibel, tema Tailwind)
- Login (tanpa menu daftar — akun dibuat oleh admin)
- Role-based dashboard (Admin/Guru/Orang Tua)
- **Admin**: kelola pengguna (admin/guru/ortu), kelas, siswa, dan enrollment
- **Guru**: kelas saya, pelajaran (mapel), absensi, nilai
- **Orang Tua**: pantau kelas, absensi, dan nilai anak

## Cara Setup (MySQL)
1. Buat database: `CREATE DATABASE slb_abc_leleani2 CHARACTER SET utf8mb4;`
2. Import schema: `mysql -u root -p slb_abc_leleani2 < install.sql`
3. Duplikat `.env.example` menjadi `.env` dan isi sesuai kredensial DB Anda.
4. Taruh project ini di folder web server Anda (misal: `htdocs/slb-abc-leleani2`).
5. Akses `http://localhost/slb-abc-leleani2/`.
6. Login admin default:
   - **Username:** `admin`
   - **Password:** `admin123` (ubah setelah login)

> Tailwind via CDN (tanpa build). Untuk produksi, disarankan proses build Tailwind.


## Seed Data (opsional)
Jalankan setelah `install.sql` untuk mengisi 15 data contoh per entitas:
```bash
mysql -u root -p slb_abc_leleani2 < seeds.sql
```
Semua akun yang ditambahkan via seed memakai password: `admin123`.
