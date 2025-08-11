# **File Manager System - Dokumentasi Penggunaan**

## **Deskripsi Sistem**
Sistem **File Manager** adalah aplikasi berbasis web yang dibangun menggunakan **PHP Native** dan **MySQL** untuk mengelola file secara terpusat. Sistem ini memiliki fitur manajemen file, riwayat aktivitas, dan kontrol akses berdasarkan peran pengguna (admin, direktur, kepala divisi, dan karyawan).

---

## **Informasi Login Default**
Berikut adalah akun default untuk login ke sistem:

| **Role**         | **Username** | **Password** | **Hak Akses**                          |
|------------------|-------------|-------------|----------------------------------------|
| **Admin**        | `admin`     | `12345`     | Full access (kelola user & semua file) |
| **Direktur**     | `direktur1` | `password`  | Lihat semua file                       |
| **Kepala Divisi**| `kadiv1`    | `password`  | Kelola file divisinya                  |
| **Karyawan**     | `karyawan1` | `password`  | Upload & kelola file sendiri           |

> **Catatan:**  
> - Password default untuk semua user (kecuali admin) adalah **`password`**  
> - Disarankan untuk mengganti password setelah login pertama kali.

---

## **Fitur & Tata Cara Penggunaan**

### **1. Login**
- Buka halaman login (`login.php`).
- Masukkan **username** dan **password**.
- Sistem akan mengarahkan ke **dashboard** sesuai role.

### **2. Dashboard**
- **Admin**:
  - Melihat statistik semua aktivitas pengguna.
  - Akses ke **Kelola User**.
- **Direktur**:
  - Melihat laporan file seluruh divisi.
- **Kepala Divisi/Karyawan**:
  - Melihat statistik file pribadi.

### **3. Manajemen File (`file_manager.php`)**
#### **Upload File**
1. Klik tombol **"Upload"**.
2. Pilih file dari komputer.
3. Tambahkan deskripsi (opsional).
4. Klik **"Submit"**.

#### **Edit/Hapus File**
- **Edit**: Klik ikon pensil (hanya untuk file milik sendiri).
- **Hapus**: Klik ikon tong sampah (file akan dihapus permanen).

#### **Pencarian File**
- Gunakan kolom search untuk mencari file berdasarkan nama.

### **4. Riwayat Aktivitas (`file_history.php`)**
- Menampilkan log aktivitas (upload/edit/hapus).
- Bisa difilter berdasarkan tanggal.

### **5. Kelola User (Hanya Admin)**
- **Tambah User**:  
  - Buka **`admin/users.php`** → Klik **"Tambah User"**.
  - Isi data (username, password, role, dll).
- **Edit/Hapus User**:  
  - Gunakan tombol aksi di tabel user.

---

## **Hak Akses Berdasarkan Role**
| **Aksi**            | **Admin** | **Direktur** | **Kepala Divisi** | **Karyawan** |
|---------------------|----------|-------------|------------------|-------------|
| Upload File         | ✅       | ❌          | ✅               | ✅          |
| Edit File           | ✅       | ❌          | ✅ (divisinya)   | ✅ (miliknya)|
| Hapus File          | ✅       | ❌          | ✅ (divisinya)   | ✅ (miliknya)|
| Lihat Semua File    | ✅       | ✅          | ❌               | ❌          |
| Kelola User         | ✅       | ❌          | ❌               | ❌          |

---

## **Instalasi**
1. **Import Database**  
   - Jalankan file SQL (`file_manager_db.sql`) di phpMyAdmin.

2. **Konfigurasi Koneksi Database**  
   - Edit file `includes/db.php`:
     ```php
     $host = 'localhost';
     $db   = 'file_manager_db';
     $user = 'username_db'; // Ganti dengan username MySQL Anda
     $pass = 'password_db'; // Ganti dengan password MySQL Anda
     ```

3. **Upload ke Server**  
   - Salin semua file ke folder `htdocs` (XAMPP) atau direktori web server.

4. **Akses Aplikasi**  
   - Buka browser → ketik:  
     ```
     http://localhost/nama_folder/
     ```

---

## **Panduan Keamanan**
1. **Ganti Password Default**  
   - Setelah login pertama, segera ganti password di menu profil.

2. **Batasi Akses**  
   - Pastikan hanya user terdaftar yang bisa login.

3. **Backup Database**  
   - Lakukan backup berkala via phpMyAdmin.

---

## **Dukungan & Troubleshooting**
- **Error Koneksi Database**: Periksa `db.php` dan pastikan MySQL aktif.
- **Upload Gagal**: Cek izin folder `uploads/` (harus writable).
- **Lupa Password**: Admin bisa reset password user via `admin/users.php`.

---

**© 2024 - File Manager System**  
Dibuat dengan PHP, MySQL, dan Bootstrap 5.  
Kontak: [info@iyepsyepna.my.id]
