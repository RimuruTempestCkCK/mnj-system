# Management System

Sistem manajemen laporan harian yang komprehensif untuk mengelola data penjualan, kinerja karyawan, dan analisis bisnis secara real-time.

![Dashboard](https://img.shields.io/badge/Version-1.0.0-blue)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-00758F)

## ✨ Fitur Utama

### 📊 Dashboard
- **Statistik Real-time** - Ringkasan laporan total, revenue, profit bulanan
- **Grafik Interaktif** - Visualisasi data dengan Chart.js
  - Trend Revenue & Profit (30 hari terakhir)
  - Invite & Bablast Activity
  - Kinerja Karyawan
  - Revenue per Perusahaan
- **Recent Reports** - Tabel laporan terbaru dengan quick action buttons

### 📝 Input Laporan
- Form lengkap untuk input laporan harian
- **Laporan Marketing** - Data per karyawan (Revenue, Invite, Bablast, Social Media Share)
- **Laporan Penjualan** - Data per perusahaan (Nett Profit, Revenue, Buku Cetak)
- Mode **Edit** - Ubah laporan yang sudah ada
- Auto-calculate totals

### 📋 Riwayat Laporan
- Daftar semua laporan harian
- Filter berdasarkan bulan
- Quick preview dengan badge informasi
- Action: Lihat, Edit, Hapus

### 🆕 Laporan Harian (Filter Advanced)
- Filter tanggal  
- Filter per karyawan
- Tampilan detail per staff per tanggal

### 💰 Laporan Omset Harian
- Monitoring revenue harian
- Filter tanggal & perusahaan
- Summary cards (Total Revenue, Nett Profit, Buku Cetak)
- Data terstruktur per perusahaan per hari

### 👥 Kinerja Karyawan
- Analisis performa marketing team
- Filter per bulan
- Metrik: Revenue, Invite, Bablast, Social Media Performance
- Ranking berdasarkan revenue

### 🔐 Sistem Autentikasi
- Login dengan username & password
- Session management
- Security password hashing (bcrypt)
- Role-based access (Admin/User)

### 📤 Share WhatsApp
- Generate teks laporan otomatis dari data
- Copy to clipboard
- Format terstruktur dengan breakdown per staff & perusahaan

## 📋 Daftar Staff Marketing

| Key | Nama | Editor | Editor Nama |
|-----|------|--------|------------|
| mimi | Mimi - SII | dhea | Dhea |
| ulya | Ulya - Submit | dila | Dila |
| sarianti | Sarianti - Nexus | - | - |
| windi | Windi - Felicia | - | - |
| mila | Mila - Simu | - | - |
| nala | Nala / PBI | - | - |

## 🏢 Daftar Perusahaan

- Bravo Press
- PBI
- LEI
- Gemilang
- DPB
- Langsung Terbit
- Luminary Press
- Nulis Hemat
- Menara

## 📊 Field Marketing

| Field | Keterangan |
|-------|-----------|
| revenue | Revenue |
| invite | Invite |
| bablast | Bablast |
| issn_free | ISSN Free |
| share_fb_grup | Share FB Grup |
| share_fb_story | Share FB Story |
| share_feed_fb | Share Feed FB |
| share_tiktok | Share TikTok |
| share_ig_story | Share IG Story |
| share_feed_ig | Share Feed IG |
| share_wag | Share WAG |
| share_story_wa | Share Story WA |

## 🛠️ Persyaratan Sistem

- **PHP** 7.4 atau lebih tinggi
- **MySQL** 5.7 atau lebih tinggi
- **Apache** dengan mod_rewrite
- **Browser** modern (Chrome, Firefox, Safari, Edge)

## 💾 Instalasi

### 1. Setup Database

```bash
# Import schema ke MySQL
mysql -u root -p laporan_harian < config/auth_schema.sql
```

### 2. Konfigurasi Database

Edit file `config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        
define('DB_PASS', '');            
define('DB_NAME', 'laporan_harian');
```

### 3. Konfigurasi Aplikasi

Edit file `config/app.php`:

```php
define('BASE_URL', '/mnj-system'); // Sesuaikan dengan path server Anda
define('APP_NAME', 'Management System');
define('APP_VERSION', '1.0.0');
```

### 4. Struktur Folder

Pastikan folder sudah ter-copy lengkap:

```
mnj-system/
├── assets/
│   ├── css/
│   │   └── main.css
│   └── js/
│       └── main.js
├── config/
│   ├── app.php
│   ├── auth.php
│   ├── auth_schema.sql
│   └── database.php
├── includes/
│   ├── header.php
│   └── footer.php
├── pages/
│   ├── detail.php
│   ├── form.php
│   ├── kinerja.php
│   ├── laporan-hari.php
│   ├── laporan-omset.php
│   ├── login.php
│   ├── logout.php
│   └── riwayat.php
├── api/
│   └── delete.php
├── index.php
├── debug-check.php
└── README.md
```

### 5. Akses Aplikasi

1. Buka browser: `http://localhost/mnj-system`
2. Login dengan:
   - **Username**: `admin`
   - **Password**: `admin`

> ⚠️ **Penting**: Ganti password default setelah login pertama!

## 🔑 Akun Default

- Username: `admin`
- Password: `admin`
- Role: `admin`

## 📱 Navigasi Aplikasi

### Sidebar Menu

```
📊 DASHBOARD
    Dashboard - Ringkasan & Grafik
    
📝 MENU
   📋 Input Laporan - Form input laporan baru
   📖 Riwayat Laporan - Daftar laporan dengan filter bulan
   👥 Kinerja Karyawan - Performa staff berdasarkan data
   
📊 LAPORAN
   📅 Laporan Harian - Filter tanggal & karyawan
   💰 Omset Harian - Filter tanggal & perusahaan
```

## 🎯 Penggunaan Dasar

### Input Laporan Baru

1. Klik **"Input Laporan Baru"** di dashboard atau sidebar
2. **Isi Informasi Laporan**
   - Pilih Tanggal
   - Pilih Hari
3. **Isi Data Marketing** - Untuk setiap staff masukkan data:
   - Revenue, Invite, Bablast
   - Social Media shares (FB, TikTok, IG, WAG)
4. **Isi Data Penjualan** - Untuk setiap perusahaan:
   - Nett Profit
   - Revenue
   - Buku Cetak (optional)
5. Klik **"Simpan"**

### Lihat Detail Laporan

1. Dari dashboard atau riwayat, klik **"Lihat"**
2. Tampilan detail dengan 3 tab:
   - **Tim Marketing** - Ringkasan per staff
   - **Laporan Penjualan** - Detail per perusahaan + summary
   - **Copy WhatsApp** - Teks untuk dikirim ke WhatsApp

### Edit Laporan

1. Klik **"Edit"** pada laporan yang ingin diubah
2. Form akan pre-filled dengan data lama
3. Update data sesuai kebutuhan
4. Klik **"Perbarui"**

### Filter Data

#### Laporan Harian
- Filter berdasarkan **Tanggal**
- Filter berdasarkan **Karyawan**
- Kombinasi keduanya

#### Omset Harian
- Filter berdasarkan **Tanggal**
- Filter berdasarkan **Perusahaan**

#### Riwayat Laporan
- Filter berdasarkan **Bulan**

#### Kinerja Karyawan
- Filter berdasarkan **Bulan**
- Ranking otomatis berdasarkan revenue

### Export WhatsApp

1. Buka detail laporan
2. Klik tab **"Copy WhatsApp"**
3. Klik button **"Salin ke Clipboard"**
4. Paste ke WhatsApp atau group chat

## 🎨 Desain & Template

- **Responsive Design** - Optimal di desktop, tablet, mobile
- **Modern UI** - Clean interface dengan Playfair Display + Plus Jakarta Sans fonts
- **Color Scheme**:
  - Primary Blue: `#4e73df`
  - Success Green: `#34c77b`
  - Warning Orange: `#f79f1f`
  - Danger Red: `#e05c5c`
- **Dark Sidebar** - Easy on the eyes
- **Light Cards** - Content focus

## 📈 Charts & Visualisasi

Dashboard menggunakan **Chart.js 3.9.1** untuk visualisasi data:

### Chart Types

1. **Line Chart** - Trend Revenue & Profit
2. **Bar Chart** - Invite & Bablast, Staff Performance
3. **Doughnut Chart** - Revenue Distribution

### Data Range

Semua chart menampilkan data **30 hari terakhir** untuk analisis trend yang relevan.

## 🔄 Database Schema Summary

### Main Tables

- `laporan_harian` - Header laporan (tanggal, hari)
- `laporan_marketing` - Data marketing per staff per laporan
- `laporan_penjualan` - Data penjualan per perusahaan per laporan
- `laporan_editor` - Tugas editor (optional)
- `users` - User authentication

### Views

- `v_summary_harian` - Summary view laporan harian dengan total agregasi

## 🔒 Security

- ✅ Password hashing dengan bcrypt
- ✅ SQL escape untuk prevent injection
- ✅ Session-based authentication
- ✅ Access control dengan `Auth::requireLogin()`
- ⚠️ TODO: CSRF tokens
- ⚠️ TODO: Input validation enhancement

## 🚀 Performance Tips

1. **Database Indexing** - Create index pada tanggal, staff, perusahaan
```sql
CREATE INDEX idx_laporan_tanggal ON laporan_harian(tanggal);
CREATE INDEX idx_marketing_staff ON laporan_marketing(nama_staff);
CREATE INDEX idx_penjualan_perusahaan ON laporan_penjualan(perusahaan);
```

2. **Query Optimization** - Gunakan prepared statements
3. **Caching** - Consider output caching untuk dashboard

## 📝 API Endpoints

### Delete Laporan

```
GET /api/delete.php?id={laporan_id}
```

Menghapus laporan dan semua data terkait:
- laporan_harian
- laporan_marketing
- laporan_editor
- laporan_penjualan

## 🐛 Troubleshooting

### Login Gagal
- Pastikan MySQL running
- Check database credentials di `config/database.php`
- Verify user ada di tabel `users`

### Chart Tidak Tampil
- Check internet connection (Chart.js via CDN)
- Verify browser console untuk errors
- Pastikan data ada di database (30 hari terakhir)

### Data Tidak Muncul
- Check tanggal laporan sudah ter-input
- Verify database tidak kosong
- Check user permissions

### Error 404
- Verify `BASE_URL` di `config/app.php`
- Check folder structure
- Enable Apache mod_rewrite

## 📚 Resources

- [Chart.js Documentation](https://www.chartjs.org/)
- [PHP MySQLi](https://www.php.net/manual/en/book.mysqli.php)
- [Bootstrap CSS](https://getbootstrap.com/)

## 📄 Lisensi

Proprietary - Management System v1.0.0

## 👨‍💻 Support & Maintenance

Untuk pertanyaan atau issue:
1. Check database connection
2. Verify all files ter-copy dengan benar
3. Check error logs di browser console
4. Verify direktori permissions

## 🗓️ Changelog

### v1.0.0 (2026-04-13)
- ✨ Initial release
- 📊 Dashboard dengan 4 charts
- 📝 Form input laporan lengkap
- 👥 Kinerja karyawan tracking
- 📋 Riwayat laporan dengan filter
- 🆕 Laporan Harian (filter advanced)
- 💰 Laporan Omset Harian
- 🔐 Authentication system
- 📤 WhatsApp export

---

**Version**: 1.0.0  
**Last Updated**: April 13, 2026  
**Maintained by**: IT Team
