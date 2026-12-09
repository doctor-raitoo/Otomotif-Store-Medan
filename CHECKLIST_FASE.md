# CHECKLIST FASE IMPLEMENTASI — SIM BENGKEL OTOMOTIF STORE MEDAN

Dokumen ini adalah panduan eksekusi berurutan (**6 Fase**) bagi AI agent eksekutor berdasarkan kontrak pada [BLUEPRINT_CI4.md](file:///e:/Project%20Kampus/Project%20Rhadit/Otomotif_Store/BLUEPRINT_CI4.md). Setiap fase harus lulus **Kriteria Verifikasi** sebelum melanjutkan ke fase berikutnya.

---

## Fase 1: Fondasi, Database, 31 Models, Design System & Autentikasi

### Daftar File Konkret
- [x] Konfigurasi environment & database: `.env` (`database.default.database = db_bengkel_otomotif_store`, `app.baseURL`)
- [x] Dependency PDF: jalankan `composer require dompdf/dompdf`
- [x] Konfigurasi CI4:
  - [x] `app/Config/Autoload.php` (daftarkan helpers `['url', 'form', 'auth', 'format', 'kode']`)
  - [x] `app/Config/Filters.php` (daftarkan alias `auth` & `role`, aktifkan `csrf`)
  - [x] `app/Config/Services.php` (daftarkan seluruh Service & Repository)
- [x] Helpers & Libraries:
  - [x] `app/Helpers/auth_helper.php`
  - [x] `app/Helpers/format_helper.php`
  - [x] `app/Helpers/kode_helper.php`
  - [x] `app/Libraries/UploadHandler.php`
  - [x] `app/Libraries/PdfGenerator.php`
- [x] Filters:
  - [x] `app/Filters/AuthFilter.php`
  - [x] `app/Filters/RoleFilter.php` (termasuk blokir method non-`GET` untuk `peran_id = 2` kecuali `/logout` & `/profil`)
- [x] 31 Model (`app/Models/*` sesuai tabel 1.3 di `BLUEPRINT_CI4.md`):
  - [x] `PeranModel.php`, `PenggunaModel.php`, `PelangganModel.php`, `KaryawanModel.php`, `KendaraanModel.php`
  - [x] `SlotReservasiModel.php`, `ReservasiModel.php`, `AntreanModel.php`, `WorkOrderModel.php`
  - [x] `PenugasanMekanikModel.php`, `PemeriksaanModel.php`, `TindakanServisModel.php`, `KerusakanTambahanModel.php`
  - [x] `PermintaanBarangModel.php`, `DetailPermintaanBarangModel.php`, `KategoriBarangModel.php`, `BarangModel.php`, `GambarBarangModel.php`, `PergerakanStokModel.php`
  - [x] `LayananServisModel.php`, `EstimasiBiayaModel.php`, `DetailEstimasiModel.php`, `PersetujuanEstimasiModel.php`
  - [x] `TransaksiModel.php`, `DetailTransaksiModel.php`, `PembayaranModel.php`, `InvoiceModel.php`, `KuitansiPembayaranModel.php`
  - [x] `LogAktivitasModel.php`, `PengaturanSistemModel.php`, `BerkasModel.php`
- [x] Repository & Service Inti:
  - [x] `app/Repositories/PenggunaRepository.php`
  - [x] `app/Repositories/LogAktivitasRepository.php`
  - [x] `app/Services/AuditService.php`
  - [x] `app/Services/AuthService.php`
- [x] Seeders:
  - [x] `app/Database/Seeds/InitialDataSeeder.php` (4 `peran`, `pengaturan_sistem`, `layanan_servis`, `kategori_barang`, 4 akun uji, kendaraan, barang, slot 7 hari)
- [x] Design System & Layout Views:
  - [x] `public/assets/css/tokens.css`, `base.css`, `components.css`, `layouts.css`
  - [x] `public/assets/js/app.js`
  - [x] `app/Views/layouts/auth_layout.php`, `app_layout.php`
  - [x] `app/Views/partials/sidebar.php`, `flash_messages.php`
- [x] Auth Controller & Views:
  - [x] `app/Controllers/AuthController.php`
  - [x] `app/Views/auth/login.php`, `register.php`, `forgot_password.php`, `reset_password.php`, `profil.php`

### Kriteria Verifikasi Fase 1
- [x] Import `_docs/db_bengkel_otomotif_store.sql` berhasil tanpa error (31 tabel terbentuk).
- [x] `php spark db:seed InitialDataSeeder` berjalan sukses tanpa duplicate key error.
- [x] Registrasi pelanggan baru menghasilkan `pengguna` (`peran_id = 1`, `kata_sandi` Argon2id), `pelanggan` (`PLG-XXXX`), dan entry di `log_aktivitas`.
- [x] Login untuk ke-4 peran mengarahkan ke dashboard masing-masing; akun dengan `status_aktif = 0` ditolak; `RoleFilter` memblokir akses lintas peran (HTTP 403).

---

## Fase 2: Pelanggan, Kendaraan, Slot Reservasi & Antrean Prioritas (BR-01, BR-02, BR-03, BR-07)

### Daftar File Konkret
- [x] Repositories:
  - [x] `app/Repositories/PelangganRepository.php`
  - [x] `app/Repositories/KendaraanRepository.php`
  - [x] `app/Repositories/SlotReservasiRepository.php`
  - [x] `app/Repositories/ReservasiRepository.php`
  - [x] `app/Repositories/AntreanRepository.php`
- [x] Services:
  - [x] `app/Services/PelangganService.php`
  - [x] `app/Services/KendaraanService.php`
  - [x] `app/Services/ReservasiService.php` (`FOR UPDATE` pada `slot_reservasi`, reschedule, pembatalan, perlindungan penurunan kapasitas BR-07)
  - [x] `app/Services/AntreanService.php` (prioritas `RESERVASI` di atas `WALK_IN`)
- [x] Controllers & Views Pelanggan:
  - [x] `app/Controllers/Pelanggan/KendaraanController.php` + `app/Views/pelanggan/kendaraan.php`
  - [x] `app/Controllers/Pelanggan/ReservasiController.php` + `app/Views/pelanggan/reservasi.php`
  - [x] `app/Controllers/Pelanggan/KatalogController.php` + `app/Views/pelanggan/katalog.php`
- [x] Controllers & Views Kasir/Admin:
  - [x] `app/Controllers/Kasir/PelangganAdminController.php` + `app/Views/kasir/pelanggan.php`
  - [x] `app/Controllers/Kasir/AkunInternalController.php` + `app/Views/kasir/akun_internal.php`
  - [x] `app/Controllers/Kasir/SlotReservasiController.php` + `app/Views/kasir/slot_reservasi.php`
  - [x] `app/Controllers/Kasir/ReservasiAdminController.php` + `app/Views/kasir/reservasi.php`
  - [x] `app/Controllers/Kasir/AntreanController.php` + `app/Views/kasir/antrean.php`

### Kriteria Verifikasi Fase 2
- [x] Pelanggan hanya bisa melihat/mengubah kendaraan miliknya sendiri.
- [x] Reservasi melebihi `slot_reservasi.kapasitas` ditolak oleh `ReservasiService::buatReservasi` (BR-01).
- [x] Reschedule & pembatalan memperbarui ketersediaan kapasitas slot (BR-03).
- [x] Penurunan `kapasitas` oleh Kasir/Admin di bawah jumlah reservasi aktif TIDAK membatalkan reservasi yang sudah ada (BR-07).
- [x] Daftar antrean menampilkan `RESERVASI` di atas `WALK_IN` sesuai `urutan_prioritas` (BR-02).

---

## Fase 3: Work Order, Penugasan Multi-Mekanik, Pemeriksaan & Estimasi Snapshot (BR-04)

### Daftar File Konkret
- [x] Repositories:
  - [x] `app/Repositories/WorkOrderRepository.php`
  - [x] `app/Repositories/PemeriksaanRepository.php`
  - [x] `app/Repositories/EstimasiRepository.php`
- [x] Services:
  - [x] `app/Services/WorkOrderService.php` (anti-duplikasi WO per reservasi, multi-mekanik, hard guard BR-04)
  - [x] `app/Services/PemeriksaanService.php`
  - [x] `app/Services/EstimasiService.php` (snapshot `deskripsi_item` & `harga_satuan`, revisi, estimasi `TAMBAHAN`, persetujuan pelanggan)
- [x] Controllers & Views:
  - [x] `app/Controllers/Kasir/WorkOrderController.php` + `app/Views/kasir/work_order.php` & `work_order_detail.php`
  - [x] `app/Controllers/Kasir/EstimasiController.php` + `app/Views/kasir/estimasi_form.php`
  - [x] `app/Controllers/Mekanik/TugasController.php` + `app/Views/mekanik/dashboard_wo.php` & `detail_wo.php` (4 tab)
  - [x] `app/Controllers/Mekanik/PemeriksaanController.php`
  - [x] `app/Controllers/Mekanik/TindakanController.php`
  - [x] `app/Controllers/Mekanik/KerusakanTambahanController.php`
  - [x] `app/Controllers/Pelanggan/StatusServisController.php` + `app/Views/pelanggan/status_servis.php`

### Kriteria Verifikasi Fase 3
- [x] Satu reservasi tidak dapat menghasilkan dua Work Order aktif (`uq_work_order_reservasi`).
- [x] Mekanik bisa mencatat `pemeriksaan`, tetapi sistem **menolak keras** pencatatan `tindakan_servis` jika `estimasi_biaya` `AWAL` belum berstatus `DISETUJUI` (BR-04).
- [x] Mengubah `harga_standar` pada `layanan_servis` atau `harga_jual` pada `barang` TIDAK mengubah `harga_satuan` di `detail_estimasi` historis.
- [x] Pelaporan `kerusakan_tambahan` memicu `estimasi_biaya` `TAMBAHAN` dan tampil sebagai banner kuning persetujuan di akun pelanggan.

---

## Fase 4: Inventaris & Stok Suku Cadang Dua Tahap (BR-05)

### Daftar File Konkret
- [x] Repositories:
  - [x] `app/Repositories/BarangRepository.php`
  - [x] `app/Repositories/PermintaanBarangRepository.php`
  - [x] `app/Repositories/PergerakanStokRepository.php`
- [x] Services:
  - [x] `app/Services/StokService.php` (`PENGAMBILAN` -> `stok_dialokasikan`; `PEMAKAIAN` -> potong `stok_saat_ini` & `stok_dialokasikan`; `PENGEMBALIAN` -> verifikasi Kasir/Admin; penyesuaian & stok awal)
- [x] Controllers & Views:
  - [x] `app/Controllers/Kasir/InventarisController.php` + `app/Views/kasir/inventaris.php` (termasuk upload gambar barang ke `berkas` & `gambar_barang`)
  - [x] `app/Controllers/Kasir/StokController.php` + `app/Views/kasir/stok_pergerakan.php`
  - [x] `app/Controllers/Mekanik/PermintaanBarangController.php` (terintegrasi di Tab Suku Cadang `detail_wo.php`)

### Kriteria Verifikasi Fase 4
- [x] Saat Mekanik mencatat `PENGAMBILAN`, `barang.stok_dialokasikan` bertambah sementara `barang.stok_saat_ini` **tidak berubah** (BR-05).
- [x] Saat Mekanik konfirmasi `PEMAKAIAN`, `stok_saat_ini` dan `stok_dialokasikan` berkurang dalam 1 transaksi, dan `pergerakan_stok` mencatat `stok_sebelum` serta `stok_sesudah`.
- [x] Jumlah `digunakan + dikembalikan` yang melebihi `jumlah_diambil` ditolak oleh service.
- [x] Pengembalian barang melepaskan `stok_dialokasikan` hanya setelah diverifikasi Kasir/Admin.

---

## Fase 5: Transaksi, Pembayaran, Verifikasi & PDF Invoice/Kuitansi

### Daftar File Konkret
- [x] Repositories:
  - [x] `app/Repositories/TransaksiRepository.php`
  - [x] `app/Repositories/PembayaranRepository.php`
- [x] Services:
  - [x] `app/Services/TransaksiService.php` (kalkulasi dari jasa disetujui + `jumlah_digunakan` aktual, anti-transaksi ganda per WO, penjualan langsung)
  - [x] `app/Services/PembayaranService.php` (auto-verify `CASH`, upload bukti & verifikasi manual `BANK_TRANSFER`/`QRIS`, kalkulasi `total_dibayar` & `sisa_tagihan`)
  - [x] `app/Services/DokumenService.php` (generate nomor `INV-YYYY-XXXX` & `KWT-YYYY-XXXX`, render PDF via `PdfGenerator`, simpan metadata ke `berkas`)
- [x] Controllers & Views:
  - [x] `app/Controllers/Kasir/TransaksiController.php` + `app/Views/kasir/transaksi.php` (tampilan master-detail 3-kolom sesuai `Transaksi & Pembayaran.png`)
  - [x] `app/Controllers/Kasir/PembayaranController.php`
  - [x] `app/Controllers/Pelanggan/RiwayatServisController.php` + `app/Views/pelanggan/riwayat_servis.php`
  - [x] `app/Controllers/DokumenController.php`
  - [x] `app/Views/pdf/invoice_pdf.php`, `kuitansi_pdf.php`

### Kriteria Verifikasi Fase 5
- [x] Pembuatan transaksi dari WO menghitung barang berdasarkan `jumlah_digunakan` aktual (bukan estimasi awal), dan menolak pembuatan transaksi kedua untuk WO yang sama.
- [x] Pembayaran `CASH` langsung berstatus `TERVERIFIKASI` & menerbitkan `kuitansi_pembayaran`.
- [x] Pembayaran `BANK_TRANSFER`/`QRIS` berstatus `MENUNGGU_VERIFIKASI` hingga diverifikasi Kasir/Admin pada panel detail kanan.
- [x] Download PDF Invoice (`/dokumen/invoice/{id}/pdf`) dan Kuitansi (`/dokumen/kuitansi/{id}/pdf`) menghasilkan file PDF valid dan hanya bisa diakses pemilik transaksi atau staf berwenang.

---

## Fase 6: Dashboard, Laporan Pemilik (Read-Only), Audit & Uji Akhir

### Daftar File Konkret
- [x] Repositories & Services:
  - [x] `app/Repositories/LaporanRepository.php` (agregasi pendapatan hanya dari `pembayaran.status_pembayaran = 'TERVERIFIKASI'`, kinerja mekanik, stok menipis/habis)
  - [x] `app/Services/LaporanService.php`
- [x] Controllers & Views:
  - [x] `app/Controllers/DashboardController.php` (pelanggan, kasir, pemilik)
  - [x] `app/Views/pelanggan/dashboard.php`, `app/Views/kasir/dashboard.php`, `app/Views/pemilik/dashboard.php`
  - [x] `app/Controllers/Pemilik/LaporanController.php`
  - [x] `app/Views/pemilik/laporan_pendapatan.php`, `laporan_servis.php`, `laporan_persediaan.php`
  - [x] `app/Views/pdf/laporan_pendapatan_pdf.php`, `laporan_servis_pdf.php`, `laporan_persediaan_pdf.php`

### Kriteria Verifikasi Fase 6
- [x] Jalankan `php spark routes` — seluruh route dari matriks Bagian 4 `BLUEPRINT_CI4.md` terdaftar tanpa konflik.
- [x] Verifikasi `PEMILIK` hanya dapat mengakses rute `GET`; percobaan `POST` ke rute operasional mengembalikan HTTP 403.
- [x] Pendapatan pada Dashboard & Laporan Pendapatan Pemilik hanya menghitung `pembayaran` berstatus `TERVERIFIKASI`.
- [x] Ekspor PDF laporan Pemilik (`/pemilik/ekspor-pdf/pendapatan`, `servis`, `persediaan`) berjalan lancar.
- [x] Uji responsivitas UI pada viewport Desktop (`1280px+`) dan Mobile (`375px`) memastikan sidebar collapse dan tabel/kartu Bento Grid tetap terbaca rapi.
