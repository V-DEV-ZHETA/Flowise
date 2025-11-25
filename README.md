# FLOWISE - Website Kelola Keuangan Pribadi

FLOWISE adalah aplikasi web untuk mengelola keuangan pribadi yang dibangun menggunakan Laravel 12 dan Filament v3. Aplikasi ini membantu Anda mengelola pemasukan, pengeluaran, anggaran, hutang/tagihan, dan target keuangan dengan mudah.

## Fitur Utama

### 1. User Registration & Login
- Sistem registrasi dan login yang aman
- Email verification untuk keamanan akun
- Session management yang terintegrasi

### 2. Dashboard Overview
- **Total Pemasukan Bulan Ini** - Menampilkan semua pemasukan di bulan berjalan
- **Total Pengeluaran Bulan Ini** - Menampilkan semua pengeluaran di bulan berjalan
- **Saldo Bulan Ini** - Perhitungan otomatis pemasukan dikurangi pengeluaran
- **Saldo Total** - Saldo keseluruhan dari semua transaksi
- **Grafik Pemasukan vs Pengeluaran** - Visualisasi data 6 bulan terakhir
- **Ringkasan Anggaran** - Overview anggaran bulan ini dengan progress bar
- **Hutang & Tagihan Mendatang** - Daftar tagihan yang akan jatuh tempo

### 3. Manajemen Pemasukan (Income Management)
- Tambah, edit, dan hapus data pemasukan
- Kategorisasi pemasukan (Gaji, Bonus, Freelance, dll)
- Filter berdasarkan kategori dan tanggal
- Export data ke Excel/CSV
- Summary total pemasukan

### 4. Manajemen Pengeluaran (Expense Management)
- Tambah, edit, dan hapus data pengeluaran
- Kategorisasi pengeluaran (Makan, Transport, Tagihan, dll)
- Metode pembayaran (Cash, Transfer Bank, Kartu Kredit, dll)
- Filter berdasarkan kategori, metode pembayaran, dan tanggal
- Export data ke Excel/CSV
- Summary total pengeluaran
- Otomatis update budget spent ketika pengeluaran ditambahkan

### 5. Kategori (Categories)
- Manajemen kategori untuk pemasukan dan pengeluaran
- Custom icon dan warna untuk setiap kategori
- Membuat kategori baru langsung dari form income/expense

### 6. Anggaran (Budgeting)
- Set anggaran bulanan per kategori
- Monitoring penggunaan anggaran dengan progress bar
- Alert ketika anggaran hampir habis (>80%) atau melebihi (>100%)
- Filter berdasarkan tahun dan bulan

### 7. Hutang & Tagihan (Debts & Bills)
- Manajemen hutang dan tagihan
- Tracking tanggal jatuh tempo
- Status tracking (Belum Lunas, Lunas, Terlambat)
- Recurring bills (tagihan berulang)
- Notification untuk tagihan yang akan jatuh tempo
- Progress pembayaran untuk hutang cicilan

### 8. Target Keuangan (Financial Goals)
- Buat target keuangan dengan nama dan deskripsi
- Set target jumlah dan tanggal target
- Tracking progress dengan progress bar
- Status: Aktif, Selesai, Dibatalkan
- Menampilkan sisa jumlah yang perlu ditabung

### 9. Laporan Keuangan (Financial Reports)
- Export data pemasukan ke Excel/CSV
- Export data pengeluaran ke Excel/CSV
- Filter berdasarkan periode (tanggal)
- Summary otomatis

### 10. Keamanan
- Password hashing (bcrypt)
- Validasi input di semua form
- Session & cookie management
- Email verification
- User isolation (setiap user hanya melihat data mereka sendiri)

## Teknologi yang Digunakan

- **Backend**: Laravel 12
- **Admin Panel**: Filament v3
- **Database**: MySQL/PostgreSQL/SQLite (dapat dikonfigurasi)
- **Frontend**: Livewire 3, Tailwind CSS
- **Export**: Maatwebsite Excel

## Instalasi

1. Clone repository ini:
```bash
git clone <repository-url>
cd Flowise
```

2. Install dependencies:
```bash
composer install
npm install
```

3. Copy file environment:
```bash
cp .env.example .env
```

4. Generate application key:
```bash
php artisan key:generate
```

5. Konfigurasi database di file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=flowise
DB_USERNAME=root
DB_PASSWORD=
```

6. Konfigurasi email untuk verification di file `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@flowise.com"
MAIL_FROM_NAME="${APP_NAME}"
```

7. Run migrations:
```bash
php artisan migrate
```

8. Build assets:
```bash
npm run build
```

9. Start development server:
```bash
php artisan serve
```

10. Akses aplikasi di browser:
```
http://localhost:8000/admin
```

## Struktur Database

### Tables:
- `users` - Data pengguna
- `categories` - Kategori pemasukan/pengeluaran
- `incomes` - Data pemasukan
- `expenses` - Data pengeluaran
- `budgets` - Anggaran bulanan
- `debts` - Hutang dan tagihan
- `goals` - Target keuangan

## Penggunaan

1. **Registrasi**: Daftarkan akun baru di halaman `/admin/register`
2. **Verifikasi Email**: Cek email untuk verifikasi akun
3. **Login**: Login dengan akun yang sudah terverifikasi
4. **Setup Kategori**: Buat kategori untuk pemasukan dan pengeluaran
5. **Tambah Pemasukan**: Input pemasukan Anda
6. **Tambah Pengeluaran**: Input pengeluaran Anda
7. **Set Anggaran**: Tentukan anggaran untuk setiap kategori
8. **Monitor Dashboard**: Lihat ringkasan keuangan di dashboard
9. **Export Laporan**: Export data untuk analisis lebih lanjut

## Fitur Tambahan yang Dapat Dikembangkan

- Notifikasi email untuk budget alert
- Notifikasi email untuk due date tagihan
- Backup data otomatis
- Multi-currency support
- Rekonsiliasi bank
- Investment tracking
- Financial goals dengan recurring savings
- Laporan PDF dengan grafik

## Lisensi

Aplikasi ini menggunakan lisensi MIT.

## Author

Dibuat dengan ❤️ menggunakan Laravel dan Filament