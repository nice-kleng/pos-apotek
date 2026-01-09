# Ringkasan Sistem POS & Kasir Apotek Berbasis Web

## Deskripsi Umum

Sistem POS (Point of Sale) dan Kasir Apotek berbasis web ini dirancang untuk membantu pengelolaan operasional apotek secara terintegrasi dan efisien. Sistem mencakup proses penjualan, pembelian, manajemen data obat, supplier, serta pelaporan, dengan antarmuka modern dan mudah digunakan.

Backend sistem akan dibangun menggunakan **Laravel 11** sebagai framework utama dan **Filament v3** sebagai admin panel untuk mempercepat pengembangan serta memastikan konsistensi UI/UX.

## Tujuan Sistem

* Mempermudah proses transaksi penjualan di apotek
* Mengelola data obat dan stok secara akurat
* Mendukung pencatatan pembelian dari supplier
* Menyediakan laporan yang informatif dan mudah diakses
* Meningkatkan efisiensi kerja kasir dan admin

## Teknologi yang Digunakan

* **Framework Backend**: Laravel 11
* **Admin Panel / Backend UI**: Filament v3
* **Basis Data**: MySQL / PostgreSQL (opsional)
* **Frontend**: Blade + Filament Components
* **Export / Import Data**: Excel / CSV
* **Cetak Dokumen**: PDF / Thermal Printer

## Fitur Utama Sistem

### 1. Dashboard

* Ringkasan penjualan harian, mingguan, dan bulanan
* Informasi stok obat
* Statistik pembelian dan penjualan
* Grafik dan indikator performa

### 2. Penjualan (POS / Kasir)

* Transaksi penjualan obat
* Pencarian obat berdasarkan nama atau kode
* Perhitungan otomatis total dan kembalian
* Dukungan diskon dan pajak (opsional)
* Cetak struk transaksi

### 3. Pembelian

* Pencatatan pembelian obat dari supplier
* Update stok otomatis
* Riwayat pembelian

### 4. Master Barang (Obat)

* Manajemen data obat (nama, kategori, harga, stok, tanggal kadaluarsa)
* Kode obat / barcode
* Status aktif / nonaktif

### 5. Import & Export Master Barang

* Import data obat dari file Excel / CSV
* Export data obat untuk backup atau laporan

### 6. Supplier

* Manajemen data supplier
* Riwayat transaksi pembelian per supplier

### 7. Laporan

* Laporan penjualan
* Laporan pembelian
* Laporan stok obat
* Filter berdasarkan tanggal dan periode

### 8. Cetak Dokumen

* Cetak struk penjualan
* Cetak invoice pembelian

### 9. Manajemen User, Role & Permission

* Sistem multi-role: **Manager**, **Admin**, dan **Kasir**
* Manajemen user melalui Filament Panel
* Pengaturan role dan permission menggunakan **filament-shield v3**
* Kontrol akses berbasis permission untuk setiap resource, page, dan action

## Role & Hak Akses

### 1. Manager

* Akses penuh ke dashboard dan laporan
* Melihat seluruh data penjualan dan pembelian
* Monitoring stok dan performa apotek
* Tidak terlibat langsung dalam transaksi kasir (opsional)

### 2. Admin

* Mengelola master data (obat, supplier)
* Mengelola pembelian
* Import & export data
* Mengelola user dan role
* Akses laporan operasional

### 3. Kasir

* Akses modul POS / penjualan
* Melakukan transaksi penjualan
* Cetak struk
* Akses terbatas ke data (read-only jika diperlukan)

## Manfaat Sistem

* Proses operasional apotek lebih cepat dan rapi
* Data tersimpan terpusat dan aman
* Mengurangi kesalahan pencatatan manual
* Mudah dikembangkan dan di-maintain

## Catatan Pengembangan

Sistem dirancang modular sehingga dapat dikembangkan lebih lanjut, seperti:

* Integrasi barcode scanner
* Manajemen batch & expired date
* Multi cabang apotek
* Integrasi akuntansi

---

Dokumen ini merupakan ringkasan awal sebagai acuan perancangan dan pengembangan sistem POS dan Kasir Apotek berbasis web.
