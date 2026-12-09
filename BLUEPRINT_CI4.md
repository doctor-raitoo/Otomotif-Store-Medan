# BLUEPRINT ARSITEKTUR & KONTRAK TEKNIS — SIM BENGKEL OTOMOTIF STORE MEDAN

**Stack:** CodeIgniter 4 (`^4.7`), PHP `^8.2`, MySQL/MariaDB (`db_bengkel_otomotif_store`), Dompdf / mPDF (PDF Export), Vanilla CSS3 + JS (Design System Minimalism + Bento Grid).  
**Pola Arsitektur:** Three-Tier Modular Monolith (`Controllers` -> `Services` -> `Repositories` -> `Models` + `Filters` + `Helpers`).

---

## 1. Arsitektur & Struktur Direktori Lengkap

### 1.1 Pola Alur Request (Three-Tier Modular Monolith)
```
HTTP Request
  └─> app/Filters/AuthFilter & RoleFilter (RBAC, Read-Only Guard PEMILIK, CSRF)
        └─> app/Controllers/* (Validasi Input HTTP, Session, Render View / JSON Response)
              └─> app/Services/* (Aturan Bisnis BR-01..BR-07, DB Transaction, Row Locking FOR UPDATE, Audit Log)
                    └─> app/Repositories/* (Query Builder, Join Kompleks, Locking Query)
                          └─> app/Models/* (Representasi 31 Tabel DB, allowedFields, Validation Rules)
                                └─> MySQL/MariaDB (db_bengkel_otomotif_store)
```

### 1.2 Struktur Direktori Lengkap (`app/` & `public/`)
```text
Otomotif_Store/
├── app/
│   ├── Config/
│   │   ├── Autoload.php               # Register helpers: ['url', 'form', 'auth', 'format', 'audit']
│   │   ├── Filters.php                # Alias 'auth', 'role', 'csrf', 'secureheaders'
│   │   ├── Routes.php                 # Matriks routing penuh per peran (lihat Bagian 4)
│   │   └── Services.php               # Dependency Injection container untuk Service & Repository
│   ├── Controllers/
│   │   ├── BaseController.php
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── Pelanggan/
│   │   │   ├── KendaraanController.php
│   │   │   ├── ReservasiController.php
│   │   │   ├── StatusServisController.php
│   │   │   ├── RiwayatServisController.php
│   │   │   └── KatalogController.php
│   │   ├── Kasir/
│   │   │   ├── PelangganAdminController.php
│   │   │   ├── AkunInternalController.php
│   │   │   ├── SlotReservasiController.php
│   │   │   ├── ReservasiAdminController.php
│   │   │   ├── AntreanController.php
│   │   │   ├── WorkOrderController.php
│   │   │   ├── EstimasiController.php
│   │   │   ├── InventarisController.php
│   │   │   ├── StokController.php
│   │   │   ├── TransaksiController.php
│   │   │   └── PembayaranController.php
│   │   ├── Mekanik/
│   │   │   ├── TugasController.php
│   │   │   ├── PemeriksaanController.php
│   │   │   ├── TindakanController.php
│   │   │   ├── KerusakanTambahanController.php
│   │   │   └── PermintaanBarangController.php
│   │   ├── Pemilik/
│   │   │   └── LaporanController.php
│   │   └── DokumenController.php      # Download PDF Invoice & Kuitansi, Preview Berkas
│   ├── Database/
│   │   └── Seeds/
│   │       ├── MasterSeeder.php       # Peran, PengaturanSistem, LayananServis, KategoriBarang
│   │       └── DemoSeeder.php         # 4 Akun Peran, Pelanggan, Kendaraan, Barang, Slot, WO Demo
│   ├── Filters/
│   │   ├── AuthFilter.php             # Cek session pengguna & status_aktif = 1
│   │   └── RoleFilter.php             # Cek peran_id + penguncian GET-only untuk PEMILIK
│   ├── Helpers/
│   │   ├── auth_helper.php            # current_user(), current_peran_id(), has_role()
│   │   ├── format_helper.php          # format_rupiah(), format_tanggal_id(), badge_status()
│   │   └── kode_helper.php            # generate_kode('PLG', ...), generate_nomor_dokumen('INV', ...)
│   ├── Libraries/
│   │   ├── PdfGenerator.php           # Wrapper Dompdf untuk Invoice & Kuitansi + Laporan Pemilik
│   │   └── UploadHandler.php          # Validasi MIME, simpan ke writable/uploads/, catat ke tabel berkas
│   ├── Models/                        # 31 Model (1:1 dengan tabel db_bengkel_otomotif_store.sql)
│   ├── Repositories/
│   │   ├── PenggunaRepository.php
│   │   ├── PelangganRepository.php
│   │   ├── KendaraanRepository.php
│   │   ├── SlotReservasiRepository.php
│   │   ├── ReservasiRepository.php
│   │   ├── AntreanRepository.php
│   │   ├── WorkOrderRepository.php
│   │   ├── PemeriksaanRepository.php
│   │   ├── EstimasiRepository.php
│   │   ├── BarangRepository.php
│   │   ├── PermintaanBarangRepository.php
│   │   ├── PergerakanStokRepository.php
│   │   ├── TransaksiRepository.php
│   │   ├── PembayaranRepository.php
│   │   ├── LaporanRepository.php
│   │   └── LogAktivitasRepository.php
│   ├── Services/
│   │   ├── AuthService.php
│   │   ├── AuditService.php
│   │   ├── PelangganService.php
│   │   ├── KendaraanService.php
│   │   ├── ReservasiService.php
│   │   ├── AntreanService.php
│   │   ├── WorkOrderService.php
│   │   ├── PemeriksaanService.php
│   │   ├── EstimasiService.php
│   │   ├── StokService.php
│   │   ├── TransaksiService.php
│   │   ├── PembayaranService.php
│   │   ├── DokumenService.php
│   │   └── LaporanService.php
│   └── Views/
│       ├── layouts/
│       │   ├── auth_layout.php
│       │   └── app_layout.php
│       ├── partials/
│       │   ├── sidebar.php
│       │   ├── topbar.php
│       │   ├── flash_messages.php
│       │   └── pagination.php
│       ├── auth/                      # login, register, forgot_password, reset_password
│       ├── pelanggan/                 # dashboard, kendaraan, reservasi, status_servis, riwayat, katalog, profil
│       ├── kasir/                     # dashboard, reservasi, slot, antrean, work_order, estimasi, inventaris, transaksi, pembayaran, pelanggan, akun_internal
│       ├── mekanik/                   # dashboard_wo, detail_wo (4 tab), profil
│       ├── pemilik/                   # dashboard, laporan_pendapatan, laporan_servis, laporan_persediaan, profil
│       └── pdf/                       # invoice_pdf.php, kuitansi_pdf.php, laporan_pendapatan_pdf.php, laporan_persediaan_pdf.php
└── public/
    └── assets/
        ├── css/
        │   ├── tokens.css             # Design tokens Figma
        │   ├── base.css               # Reset, typography Inter, utilities
        │   ├── components.css         # Buttons, badges, cards, tables, forms, modals
        │   └── layouts.css            # auth_layout, app_layout, sidebar, bento-grid, responsive
        └── js/
            ├── app.js                 # Sidebar toggle mobile, modal handler, CSRF fetch helper
            ├── charts.js              # Chart.js / SVG renderer untuk dashboard Pemilik
            └── pages/                 # JS spesifik halaman (reservasi slot, estimasi calc, POS kasir)
```

---

### 1.3 Pemetaan Lengkap 31 Model (`app/Models/*`)

Semua model mewarisi `CodeIgniter\Model`, menggunakan `$primaryKey = 'id'`, `$useAutoIncrement = true`, `$returnType = 'array'`.

| No | Model Class | Nama Tabel | PK | `allowedFields` (Persis Kolom SQL) | Relasi Foreign Key (FK) |
|---|---|---|---|---|---|
| 1 | `PeranModel` | `peran` | `id` | `nama_peran`, `keterangan`, `dibuat_pada` | Referenced by `pengguna.peran_id` |
| 2 | `PenggunaModel` | `pengguna` | `id` | `peran_id`, `nama`, `email`, `nomor_telepon`, `kata_sandi`, `status_aktif` | `peran_id` -> `peran(id)` |
| 3 | `PelangganModel` | `pelanggan` | `id` | `pengguna_id`, `kode_pelanggan`, `alamat`, `dibuat_pada` | `pengguna_id` -> `pengguna(id)` (UNIQUE) |
| 4 | `KaryawanModel` | `karyawan` | `id` | `pengguna_id`, `kode_karyawan`, `spesialisasi`, `dibuat_pada` | `pengguna_id` -> `pengguna(id)` (UNIQUE) |
| 5 | `KendaraanModel` | `kendaraan` | `id` | `pelanggan_id`, `nomor_polisi`, `merek`, `model`, `tahun_produksi`, `warna`, `jenis_transmisi` | `pelanggan_id` -> `pelanggan(id)` |
| 6 | `SlotReservasiModel` | `slot_reservasi` | `id` | `tanggal`, `waktu_mulai`, `waktu_selesai`, `kapasitas`, `status_aktif` | Referenced by `reservasi.slot_reservasi_id` |
| 7 | `ReservasiModel` | `reservasi` | `id` | `kode_reservasi`, `pelanggan_id`, `kendaraan_id`, `slot_reservasi_id`, `keluhan`, `status`, `dikonfirmasi_pada`, `dibatalkan_pada` | `pelanggan_id` -> `pelanggan(id)`; `(pelanggan_id, kendaraan_id)` -> `kendaraan(pelanggan_id, id)`; `slot_reservasi_id` -> `slot_reservasi(id)` |
| 8 | `AntreanModel` | `antrean` | `id` | `reservasi_id`, `pelanggan_id`, `kendaraan_id`, `tanggal_antrean`, `nomor_antrean`, `jenis_antrean`, `waktu_kedatangan`, `status_antrean`, `urutan_prioritas` | `reservasi_id` -> `reservasi(id)` (UNIQUE); `pelanggan_id` -> `pelanggan(id)`; `(pelanggan_id, kendaraan_id)` -> `kendaraan(pelanggan_id, id)` |
| 9 | `WorkOrderModel` | `work_order` | `id` | `kode_work_order`, `pelanggan_id`, `kendaraan_id`, `reservasi_id`, `antrean_id`, `jenis_pekerjaan`, `keluhan`, `status`, `dibuka_pada`, `dimulai_pada`, `selesai_pada`, `catatan` | `pelanggan_id` -> `pelanggan(id)`; `(pelanggan_id, kendaraan_id)` -> `kendaraan(pelanggan_id, id)`; `reservasi_id` -> `reservasi(id)` (UNIQUE); `antrean_id` -> `antrean(id)` (UNIQUE) |
| 10 | `PenugasanMekanikModel` | `penugasan_mekanik` | `id` | `work_order_id`, `karyawan_id`, `status_penugasan`, `ditugaskan_pada`, `selesai_pada` | `work_order_id` -> `work_order(id)`; `karyawan_id` -> `karyawan(id)` |
| 11 | `PemeriksaanModel` | `pemeriksaan` | `id` | `work_order_id`, `mekanik_id`, `tanggal_pemeriksaan`, `hasil_pemeriksaan`, `rekomendasi`, `catatan` | `work_order_id` -> `work_order(id)`; `mekanik_id` -> `karyawan(id)` |
| 12 | `TindakanServisModel` | `tindakan_servis` | `id` | `work_order_id`, `mekanik_id`, `deskripsi_tindakan`, `hasil_tindakan`, `tanggal_tindakan` | `work_order_id` -> `work_order(id)`; `mekanik_id` -> `karyawan(id)` |
| 13 | `KerusakanTambahanModel` | `kerusakan_tambahan` | `id` | `work_order_id`, `mekanik_id`, `deskripsi_kerusakan`, `rekomendasi_perbaikan`, `status_persetujuan`, `dicatat_pada` | `work_order_id` -> `work_order(id)`; `mekanik_id` -> `karyawan(id)` |
| 14 | `PermintaanBarangModel` | `permintaan_barang` | `id` | `work_order_id`, `mekanik_id`, `kode_permintaan`, `status`, `tanggal_permintaan`, `catatan` | `work_order_id` -> `work_order(id)`; `mekanik_id` -> `karyawan(id)` |
| 15 | `DetailPermintaanBarangModel` | `detail_permintaan_barang` | `id` | `permintaan_barang_id`, `barang_id`, `jumlah_diminta`, `jumlah_diambil`, `jumlah_digunakan`, `jumlah_dikembalikan`, `catatan` | `permintaan_barang_id` -> `permintaan_barang(id)`; `barang_id` -> `barang(id)` |
| 16 | `KategoriBarangModel` | `kategori_barang` | `id` | `nama_kategori`, `deskripsi` | Referenced by `barang.kategori_barang_id` |
| 17 | `BarangModel` | `barang` | `id` | `kategori_barang_id`, `kode_barang`, `nama_barang`, `jenis_barang`, `merek`, `deskripsi`, `harga_beli`, `harga_jual`, `stok_saat_ini`, `stok_dialokasikan`, `stok_minimum`, `status_aktif`, `tampil_di_katalog` | `kategori_barang_id` -> `kategori_barang(id)` |
| 18 | `GambarBarangModel` | `gambar_barang` | `id` | `barang_id`, `berkas_id`, `keterangan`, `gambar_utama`, `urutan_tampilan`, `diunggah_pada` *(Catatan: `barang_utama_id` adalah GENERATED ALWAYS column, JANGAN masukkan ke allowedFields)* | `barang_id` -> `barang(id)`; `berkas_id` -> `berkas(id)` |
| 19 | `PergerakanStokModel` | `pergerakan_stok` | `id` | `barang_id`, `jenis_pergerakan`, `jumlah`, `stok_sebelum`, `stok_sesudah`, `referensi_tipe`, `referensi_id`, `pengguna_id`, `pengguna_verifikasi_id`, `diverifikasi_pada`, `alasan`, `tanggal_pergerakan` | `barang_id` -> `barang(id)`; `pengguna_id` -> `pengguna(id)`; `pengguna_verifikasi_id` -> `pengguna(id)` |
| 20 | `LayananServisModel` | `layanan_servis` | `id` | `kode_layanan`, `nama_layanan`, `deskripsi`, `harga_standar`, `status_aktif` | Referenced by `detail_estimasi.layanan_servis_id` & `detail_transaksi.layanan_servis_id` |
| 21 | `EstimasiBiayaModel` | `estimasi_biaya` | `id` | `work_order_id`, `dibuat_oleh`, `kode_estimasi`, `jenis_estimasi`, `nomor_revisi`, `tanggal_estimasi`, `subtotal_jasa`, `subtotal_barang`, `total_estimasi`, `status`, `disetujui_pada`, `ditolak_pada` | `work_order_id` -> `work_order(id)`; `dibuat_oleh` -> `pengguna(id)` |
| 22 | `DetailEstimasiModel` | `detail_estimasi` | `id` | `estimasi_id`, `layanan_servis_id`, `barang_id`, `jenis_item`, `deskripsi_item`, `jumlah`, `harga_satuan`, `subtotal` | `estimasi_id` -> `estimasi_biaya(id)`; `layanan_servis_id` -> `layanan_servis(id)`; `barang_id` -> `barang(id)` |
| 23 | `PersetujuanEstimasiModel` | `persetujuan_estimasi` | `id` | `estimasi_id`, `pelanggan_id`, `keputusan`, `tanggal_keputusan`, `catatan` | `estimasi_id` -> `estimasi_biaya(id)` (UNIQUE); `pelanggan_id` -> `pelanggan(id)` |
| 24 | `TransaksiModel` | `transaksi` | `id` | `work_order_id`, `pelanggan_id`, `dibuat_oleh`, `kode_transaksi`, `jenis_transaksi`, `tanggal_transaksi`, `subtotal_jasa`, `subtotal_barang`, `biaya_tambahan`, `total_tagihan`, `total_dibayar`, `sisa_tagihan`, `status_pembayaran` | `work_order_id` -> `work_order(id)` (UNIQUE); `pelanggan_id` -> `pelanggan(id)`; `dibuat_oleh` -> `pengguna(id)` |
| 25 | `DetailTransaksiModel` | `detail_transaksi` | `id` | `transaksi_id`, `barang_id`, `layanan_servis_id`, `jenis_item`, `deskripsi_item`, `jumlah`, `harga_satuan`, `subtotal` | `transaksi_id` -> `transaksi(id)`; `barang_id` -> `barang(id)`; `layanan_servis_id` -> `layanan_servis(id)` |
| 26 | `PembayaranModel` | `pembayaran` | `id` | `transaksi_id`, `dicatat_oleh`, `diverifikasi_oleh`, `kode_pembayaran`, `jumlah_bayar`, `metode_pembayaran`, `status_pembayaran`, `nomor_referensi`, `bukti_pembayaran_berkas_id`, `tanggal_pembayaran`, `diverifikasi_pada`, `catatan_verifikasi` | `transaksi_id` -> `transaksi(id)`; `dicatat_oleh` -> `pengguna(id)`; `diverifikasi_oleh` -> `pengguna(id)`; `bukti_pembayaran_berkas_id` -> `berkas(id)` |
| 27 | `InvoiceModel` | `invoice` | `id` | `transaksi_id`, `nomor_invoice`, `tanggal_terbit`, `total_tagihan`, `berkas_id`, `dibuat_pada` | `transaksi_id` -> `transaksi(id)` (UNIQUE); `berkas_id` -> `berkas(id)` |
| 28 | `KuitansiPembayaranModel` | `kuitansi_pembayaran` | `id` | `pembayaran_id`, `nomor_kuitansi`, `tanggal_terbit`, `berkas_id`, `dibuat_pada` | `pembayaran_id` -> `pembayaran(id)` (UNIQUE); `berkas_id` -> `berkas(id)` |
| 29 | `LogAktivitasModel` | `log_aktivitas` | `id` | `pengguna_id`, `jenis_aktivitas`, `nama_entitas`, `id_entitas`, `data_sebelum`, `data_sesudah`, `alamat_ip`, `informasi_perangkat`, `waktu_aktivitas` | `pengguna_id` -> `pengguna(id)` (ON DELETE SET NULL) |
| 30 | `PengaturanSistemModel` | `pengaturan_sistem` | `id` | `nama_pengaturan`, `nilai_pengaturan`, `deskripsi`, `diperbarui_oleh` | `diperbarui_oleh` -> `pengguna(id)` (ON DELETE SET NULL) |
| 31 | `BerkasModel` | `berkas` | `id` | `nama_berkas`, `lokasi_berkas`, `jenis_berkas`, `ukuran_berkas`, `ekstensi`, `diunggah_oleh`, `diunggah_pada` | `diunggah_oleh` -> `pengguna(id)` (ON DELETE SET NULL) |

> **Catatan Konvensi Timestamp Model:**  
> Tabel di MySQL sudah mendefinisikan `dibuat_pada` (`DEFAULT current_timestamp()`) dan `diperbarui_pada` (`ON UPDATE current_timestamp()`). Set `$useTimestamps = false` pada Model agar MySQL menangani timestamp otomatis secara konsisten, atau set `$useTimestamps = true` dengan `$createdField = 'dibuat_pada'` dan `$updatedField = 'diperbarui_pada'` hanya pada tabel yang memiliki kedua kolom tersebut. Disarankan `$useTimestamps = false` dan biarkan default MySQL bekerja.

---

## 2. Kontrak Method Service & Repository (Signature, Validasi & DB Transaction)

Setiap Service wajib menginjeksi `$db = \Config\Database::connect()` dan membungkus operasi multi-tabel dengan:
```php
$this->db->transBegin();
try {
    // ... query + FOR UPDATE + validasi ...
    if ($this->db->transStatus() === false) {
        throw new \RuntimeException('Database error.');
    }
    $this->db->transCommit();
} catch (\Throwable $e) {
    $this->db->transRollback();
    throw $e;
}
```

### 2.1 Auth & Audit (`AuthService`, `AuditService`, `PenggunaRepository`)

* **`PenggunaRepository`**:
  * `findByEmail(string $email): ?array` — `SELECT p.*, r.nama_peran FROM pengguna p JOIN peran r ON r.id = p.peran_id WHERE p.email = ? LIMIT 1`
  * `existsEmailOrPhone(string $email, string $nomorTelepon, ?int $excludeId = null): bool` — Cek keunikan `email` dan `nomor_telepon`.
  * `getNextKodePelanggan(): string` — `SELECT kode_pelanggan FROM pelanggan ORDER BY id DESC LIMIT 1 FOR UPDATE`, lalu increment format `PLG-0001`.
* **`AuthService`**:
  * `registerPelanggan(array $input): array`
    1. Validasi `email` & `nomor_telepon` unik via `existsEmailOrPhone()`. Tolak jika sudah terdaftar.
    2. Hash password dengan `password_hash($input['kata_sandi'], PASSWORD_ARGON2ID)` (NFR-02).
    3. `transBegin()`:
       - Insert `pengguna` (`peran_id = 1`, `status_aktif = 1`).
       - Generate `kode_pelanggan` (`PLG-XXXX`) dan insert `pelanggan` (`pengguna_id`, `kode_pelanggan`, `alamat`).
       - Catat ke `log_aktivitas` (`REGISTRASI_PELANGGAN`).
    4. `transCommit()`, kembalikan data user.
  * `attemptLogin(string $email, string $password): array`
    1. Ambil user via `findByEmail($email)`.
    2. Verifikasi `password_verify($password, $user['kata_sandi'])`.
    3. Verifikasi `(int) $user['status_aktif'] === 1`. Jika `0`, lempar `DomainException('Akun Anda dinonaktifkan. Hubungi Kasir/Admin.')`.
    4. Lengkapi session dengan `pelanggan_id` (jika `peran_id == 1`) atau `karyawan_id` (jika `peran_id in [2,3,4]`).
    5. Catat `LOGIN` ke `log_aktivitas` (termasuk `alamat_ip` & `informasi_perangkat`).
  * `toggleStatusAkunInternal(int $targetPenggunaId, bool $aktif, int $actorId): void`
    1. Update `pengguna.status_aktif`, catat `data_sebelum` & `data_sesudah` JSON ke `log_aktivitas` (NFR-08).
* **`AuditService`**:
  * `log(string $jenisAktivitas, string $namaEntitas, ?int $idEntitas, ?array $sebelum, ?array $sesudah, ?int $penggunaId = null): void` — Menyimpan JSON diff + IP + User-Agent ke `log_aktivitas`.

---

### 2.2 Reservasi, Kapasitas Slot & Prioritas Antrean (`ReservasiService`, `AntreanService` — BR-01, BR-02, BR-03, BR-07)

* **`SlotReservasiRepository`**:
  * `findByIdForUpdate(int $slotId): ?array` — `SELECT * FROM slot_reservasi WHERE id = ? FOR UPDATE`
  * `countActiveReservations(int $slotId): int` — `SELECT COUNT(*) FROM reservasi WHERE slot_reservasi_id = ? AND status IN ('MENUNGGU_KONFIRMASI', 'DIKONFIRMASI')`
* **`ReservasiService`**:
  * `buatReservasi(int $pelangganId, array $input): array` (BR-01)
    1. Validasi kepemilikan kendaraan: pastikan `kendaraan` dengan `id = $input['kendaraan_id']` memiliki `pelanggan_id === $pelangganId` (sesuai FK komposit `fk_reservasi_kendaraan`).
    2. `transBegin()`:
       - Lock baris slot: `$slot = $slotRepo->findByIdForUpdate($input['slot_reservasi_id'])`.
       - Pastikan `$slot['status_aktif'] == 1` dan tanggal slot `>= date('Y-m-d')`.
       - Hitung `$terisi = $slotRepo->countActiveReservations($slot['id'])`.
       - Jika `$terisi >= (int) $slot['kapasitas']`, rollback & lempar `DomainException('Kapasitas slot waktu ini telah penuh.')`.
       - Generate `kode_reservasi` (`RSV-YYYYMMDD-XXXX`).
       - Insert `reservasi` dengan `status = 'MENUNGGU_KONFIRMASI'`.
       - Catat `BUAT_RESERVASI` ke `log_aktivitas`.
    3. `transCommit()`.
  * `rescheduleReservasi(int $reservasiId, int $pelangganId, int $newSlotId): void` (BR-03)
    1. Validasi reservasi milik `$pelangganId` dan `status IN ('MENUNGGU_KONFIRMASI', 'DIKONFIRMASI')`.
    2. `transBegin()`:
       - Lock slot lama dan slot baru (`FOR UPDATE` urut berdasarkan `id ASC` untuk mencegah deadlock).
       - Cek kapasitas slot baru (`countActiveReservations($newSlotId) < kapasitas`).
       - Update `reservasi.slot_reservasi_id = $newSlotId`.
       - Catat `RESCHEDULE_RESERVASI` (`data_sebelum` & `data_sesudah`) ke `log_aktivitas`.
    3. `transCommit()`.
  * `batalkanReservasi(int $reservasiId, int $actorPenggunaId, ?int $pelangganId = null): void` (BR-03)
    1. Jika `$pelangganId !== null`, wajib validasi `reservasi.pelanggan_id === $pelangganId`.
    2. Pastikan `status IN ('MENUNGGU_KONFIRMASI', 'DIKONFIRMASI')`.
    3. Update `status = 'DIBATALKAN'`, `dibatalkan_pada = NOW()`. Catat `log_aktivitas`.
  * `ubahKapasitasSlot(int $slotId, int $kapasitasBaru, int $actorId): array` (BR-07)
    1. `transBegin()`: Lock slot `FOR UPDATE`.
    2. Hitung `$terisi = countActiveReservations($slotId)`.
    3. **Perlindungan BR-07**: Penurunan kapasitas TIDAK BOLEH otomatis membatalkan reservasi terkonfirmasi. Simpan `kapasitas = $kapasitasBaru`; jika `$kapasitasBaru < $terisi`, slot otomatis tampil `Penuh (Sisa 0)` dan menolak reservasi baru, namun mengembalikan warning info bahwa ada `$terisi` reservasi aktif yang tetap dipertahankan.
* **`AntreanService`**:
  * `daftarkanAntrean(string $jenisAntrean, int $pelangganId, int $kendaraanId, ?int $reservasiId = null): array` (BR-02)
    1. Validasi kepemilikan kendaraan (`pelanggan_id` cocok).
    2. Jika `RESERVASI`, pastikan `reservasi.status === 'DIKONFIRMASI'` dan belum punya entri di `antrean` (`uq_antrean_reservasi`).
    3. `transBegin()`:
       - Lock antrean hari ini: `SELECT COALESCE(MAX(nomor_antrean), 0) AS max_no FROM antrean WHERE tanggal_antrean = CURDATE() FOR UPDATE`.
       - Hitung `urutan_prioritas`:
         - `RESERVASI`: prioritas lebih tinggi (misal `100 + nomor_urut` atau berbasis jam slot mulai `HHMM`, sehingga selalu berada di atas `WALK_IN` yang dimulai dari `10000 + nomor_urut`).
       - Insert `antrean` (`status_antrean = 'MENUNGGU'`, `waktu_kedatangan = NOW()`).
    4. `transCommit()`.

---

### 2.3 Work Order & Estimasi Biaya Snapshot (`WorkOrderService`, `EstimasiService` — BR-04)

* **`WorkOrderService`**:
  * `buatWorkOrder(array $input, int $kasirPenggunaId): array`
    1. `transBegin()`:
       - Jika `$input['reservasi_id']` ada: lock baris `reservasi FOR UPDATE`, cek `work_order` dengan `reservasi_id` tersebut belum ada (`uq_work_order_reservasi`) — mencegah duplikasi WO aktif dari satu reservasi!
       - Validasi `(pelanggan_id, kendaraan_id)` valid.
       - Generate `kode_work_order` (`WO-YYYYMMDD-XXXX`).
       - Insert `work_order` (`status = 'MENUNGGU_PENUGASAN'`, `dibuka_pada = NOW()`).
       - Jika `$input['antrean_id']` ada, update `antrean.status_antrean = 'SEDANG_DILAYANI'`.
       - Jika `$input['mekanik_ids']` (array) diberikan sekaligus, panggil `tugaskanMekanik($woId, $input['mekanik_ids'])`.
    2. `transCommit()`.
  * `tugaskanMekanik(int $workOrderId, array $karyawanIds, int $actorId): void`
    1. Validasi setiap `karyawan_id` berstatus `peran_id = 3` (`MEKANIK`) & `status_aktif = 1`.
    2. Insert ke `penugasan_mekanik` (`status_penugasan = 'AKTIF'`).
    3. Jika `work_order.status === 'MENUNGGU_PENUGASAN'`, ubah menjadi `'MENUNGGU_PEMERIKSAAN'`.
  * `catatTindakanServis(int $workOrderId, int $mekanikKaryawanId, array $input): array` (**PENGUNCIAN KERAS BR-04**)
    1. Cek penugasan mekanik aktif pada WO tersebut.
    2. **HARD GUARD BR-04**: Query `estimasi_biaya` untuk `work_order_id` ini:
       - Wajib ada minimal satu estimasi (`jenis_estimasi = 'AWAL'`) dengan `status = 'DISETUJUI'` dan `work_order.status IN ('SIAP_DIKERJAKAN', 'DALAM_PENGERJAAN')`.
       - Jika belum ada estimasi yang disetujui pelanggan, **TOLAK** dengan `DomainException('Pekerjaan servis dikunci: Estimasi biaya awal belum disetujui oleh pelanggan.')`.
    3. Insert `tindakan_servis`, update `work_order.status = 'DALAM_PENGERJAAN'` (dan set `dimulai_pada = NOW()` jika masih NULL).
  * `laporkanKerusakanTambahan(int $workOrderId, int $mekanikKaryawanId, array $input): array`
    1. Insert `kerusakan_tambahan` (`status_persetujuan = 'MENUNGGU'`).
    2. Ubah `work_order.status = 'MENUNGGU_PERSETUJUAN_TAMBAHAN'`.
  * `selesaikanWorkOrder(int $workOrderId, int $kasirPenggunaId): void`
    1. Pastikan tidak ada `estimasi_biaya` berstatus `'MENUNGGU_PERSETUJUAN'`.
    2. Pastikan seluruh `permintaan_barang` pada WO ini sudah berstatus `'DIGUNAKAN'`, `'SELESAI'`, atau `'DITOLAK'` (tidak ada barang menggantung di `'DIAMBIL'` atau `'MENUNGGU_PENGEMBALIAN'`).
    3. Update `work_order.status = 'SELESAI'`, `selesai_pada = NOW()`.
    4. Jika ada `antrean_id`, update `antrean.status_antrean = 'SELESAI'`. Jika ada `reservasi_id`, update `reservasi.status = 'SELESAI'`.
    5. Update semua `penugasan_mekanik` aktif -> `'SELESAI'`, `selesai_pada = NOW()`.

* **`EstimasiService`**:
  * `buatEstimasi(int $workOrderId, string $jenisEstimasi, array $items, int $kasirPenggunaId): array` (BR-04)
    1. Pastikan sudah ada minimal 1 record di `pemeriksaan` untuk WO ini (untuk estimasi `AWAL`), atau record `kerusakan_tambahan` (untuk `TAMBAHAN`).
    2. `transBegin()`:
       - Hitung `nomor_revisi` (`MAX(nomor_revisi) + 1` untuk `(work_order_id, jenis_estimasi)`).
       - Jika ada estimasi sebelumnya berstatus `'DRAF'` atau `'MENUNGGU_PERSETUJUAN'`, tandai sebagai `'DIGANTIKAN'`.
       - Loop `$items`:
         - Jika `jenis_item === 'JASA'`: ambil `layanan_servis` dari DB, **salin `nama_layanan` ke `deskripsi_item` dan `harga_standar` ke `harga_satuan` sebagai SNAPSHOT historis** (NFR-31).
         - Jika `jenis_item === 'BARANG'`: ambil `barang` dari DB, **salin `nama_barang` ke `deskripsi_item` dan `harga_jual` ke `harga_satuan` sebagai SNAPSHOT historis**.
         - Hitung `subtotal = jumlah * harga_satuan`.
       - Hitung `subtotal_jasa`, `subtotal_barang`, `total_estimasi`.
       - Insert `estimasi_biaya` (`status = 'MENUNGGU_PERSETUJUAN'`), insert batch `detail_estimasi`.
       - Update `work_order.status = ($jenisEstimasi === 'AWAL') ? 'MENUNGGU_PERSETUJUAN' : 'MENUNGGU_PERSETUJUAN_TAMBAHAN'`.
    3. `transCommit()`.
  * `prosesPersetujuanPelanggan(int $estimasiId, int $pelangganId, string $keputusan, ?string $catatan): void` (BR-04)
    1. Validasi kepemilikan WO atas `$pelangganId` dan `estimasi_biaya.status === 'MENUNGGU_PERSETUJUAN'`.
    2. `transBegin()`:
       - Insert `persetujuan_estimasi` (`estimasi_id`, `pelanggan_id`, `keputusan` = `'DISETUJUI'|'DITOLAK'`, `catatan`).
       - Update `estimasi_biaya.status = $keputusan` dan `disetujui_pada` / `ditolak_pada = NOW()`.
       - Jika `DISETUJUI`:
         - Jika `jenis_estimasi === 'TAMBAHAN'`, update `kerusakan_tambahan.status_persetujuan = 'DISETUJUI'`.
         - Update `work_order.status = 'SIAP_DIKERJAKAN'` (jika belum pernah dimulai) atau `'DALAM_PENGERJAAN'` (jika sudah ada tindakan sebelumnya).
       - Jika `DITOLAK`:
         - Jika `jenis_estimasi === 'TAMBAHAN'`, update `kerusakan_tambahan.status_persetujuan = 'DITOLAK'`, dan kembalikan `work_order.status` ke `'DALAM_PENGERJAAN'` jika pekerjaan utama tetap jalan, atau `'DIBATALKAN'` bila estimasi awal ditolak dan pelanggan membatalkan servis.
       - Catat ke `log_aktivitas`.
    3. `transCommit()`.

---

### 2.4 Stok Suku Cadang Dua Tahap (`StokService`, `BarangRepository` — BR-05)

* **`StokService`**:
  * `ajukanPermintaan(int $workOrderId, int $mekanikKaryawanId, array $items, ?string $catatan): array`
    - Insert `permintaan_barang` (`status = 'DIMINTA'`), insert `detail_permintaan_barang` (`jumlah_diminta`). Belum mengubah `barang`.
  * `catatPengambilan(int $permintaanId, array $itemsDiambil, int $penggunaId): void` (**Tahap 1: Alokasi**)
    1. `transBegin()`:
       - Lock baris `barang FOR UPDATE` untuk setiap `barang_id`.
       - Cek stok tersedia bebas: `($barang['stok_saat_ini'] - $barang['stok_dialokasikan']) >= $qtyAmbil`. Jika kurang, lempar `DomainException`.
       - **BR-05**: JANGAN kurangi `stok_saat_ini`! Hanya tambah `barang.stok_dialokasikan = stok_dialokasikan + $qtyAmbil`.
       - Update `detail_permintaan_barang.jumlah_diambil += $qtyAmbil`.
       - Catat `pergerakan_stok` (`jenis_pergerakan = 'PENGAMBILAN'`, `jumlah = $qtyAmbil`, `stok_sebelum = $stokSaatIni`, `stok_sesudah = $stokSaatIni`).
       - Update `permintaan_barang.status` (`'DIAMBIL'` atau `'DIAMBIL_SEBAGIAN'`).
    2. `transCommit()`.
  * `konfirmasiPemakaian(int $permintaanId, array $itemsDigunakan, int $penggunaId): void` (**Tahap 2: Pemotongan Aktual**)
    1. `transBegin()`:
       - Untuk setiap item: validasi `($detail['jumlah_digunakan'] + $qtyPakai + $detail['jumlah_dikembalikan']) <= $detail['jumlah_diambil']` (BR-05).
       - Lock `barang FOR UPDATE`.
       - Kurangi keduanya dalam satu transaksi:
         - `stok_sebelum = $barang['stok_saat_ini']`
         - `stok_sesudah = $stok_sebelum - $qtyPakai`
         - Update `barang`: `stok_saat_ini = $stok_sesudah`, `stok_dialokasikan = stok_dialokasikan - $qtyPakai`.
       - Update `detail_permintaan_barang.jumlah_digunakan += $qtyPakai`.
       - Catat `pergerakan_stok` (`jenis_pergerakan = 'PEMAKAIAN'`, `stok_sebelum`, `stok_sesudah`, `referensi_tipe = 'WORK_ORDER'`, `referensi_id = $workOrderId`).
       - Update `permintaan_barang.status = 'DIGUNAKAN'` (atau `'DIGUNAKAN_SEBAGIAN'`).
    2. `transCommit()`.
  * `catatPengembalianMekanik(int $permintaanId, array $itemsKembali): void`
    - Validasi `($detail['jumlah_digunakan'] + $detail['jumlah_dikembalikan'] + $qtyKembali) <= $detail['jumlah_diambil']`.
    - Update `detail_permintaan_barang.jumlah_dikembalikan += $qtyKembali`, set `permintaan_barang.status = 'MENUNGGU_PENGEMBALIAN'`.
  * `verifikasiPengembalianKasir(int $permintaanId, int $kasirPenggunaId): void` (**Verifikasi Kasir/Admin**)
    1. `transBegin()`:
       - Lock `barang FOR UPDATE` untuk setiap item yang memiliki `jumlah_dikembalikan > 0` yang belum diverifikasi.
       - Lepas alokasi: `barang.stok_dialokasikan = stok_dialokasikan - $qtyKembali` (`stok_saat_ini` tetap karena sebelumnya tidak pernah dipotong saat pengambilan).
       - Catat `pergerakan_stok` (`jenis_pergerakan = 'PENGEMBALIAN'`, `stok_sebelum = stok_saat_ini`, `stok_sesudah = stok_saat_ini`, `pengguna_verifikasi_id = $kasirPenggunaId`, `diverifikasi_pada = NOW()`).
       - Update `permintaan_barang.status = 'SELESAI'`.
    2. `transCommit()`.
  * `catatPergerakanManual(int $barangId, string $jenis, int $jumlah, string $alasan, int $penggunaId, ?string $refTipe = null, ?int $refId = null): void`
    - Menangani `'STOK_AWAL'`, `'PENYESUAIAN_MASUK'`, `'PENYESUAIAN_KELUAR'`, dan `'PENJUALAN_LANGSUNG'`.
    - Lock `barang FOR UPDATE`, hitung `stok_sebelum` & `stok_sesudah`, tolak jika hasil `< 0`, update `barang.stok_saat_ini`, insert `pergerakan_stok`, dan catat `log_aktivitas`.

---

### 2.5 Transaksi, Verifikasi Pembayaran & Dokumen (`TransaksiService`, `PembayaranService`, `DokumenService`)

* **`TransaksiService`**:
  * `buatTransaksiDariWorkOrder(int $workOrderId, float $biayaTambahan, int $kasirPenggunaId): array`
    1. `transBegin()`:
       - Lock `work_order FOR UPDATE`. Pastikan `status === 'SELESAI'` dan belum ada transaksi (`uq_transaksi_work_order`).
       - Ambil seluruh `detail_estimasi` dari `estimasi_biaya` yang `status = 'DISETUJUI'` khusus `jenis_item = 'JASA'` -> masukkan ke item transaksi jasa.
       - **KALKULASI PEMAKAIAN AKTUAL**: Ambil seluruh `detail_permintaan_barang` pada WO ini yang `jumlah_digunakan > 0` (join `barang` untuk harga jual, atau gunakan harga snapshot dari `detail_estimasi` jika item barang sama) -> hitung berdasarkan **`jumlah_digunakan` aktual**, BUKAN angka estimasi awal!
       - Hitung `subtotal_jasa`, `subtotal_barang`, `total_tagihan = subtotal_jasa + subtotal_barang + biaya_tambahan`, `sisa_tagihan = total_tagihan`.
       - Insert `transaksi` (`jenis_transaksi = 'SERVIS'`, `status_pembayaran = 'BELUM_DIBAYAR'`) + batch `detail_transaksi`.
       - Terbitkan `invoice` otomatis (`INV-YYYY-XXXX`) dan generate PDF via `DokumenService`.
    2. `transCommit()`.
  * `buatTransaksiPenjualanLangsung(array $items, ?int $pelangganId, int $kasirPenggunaId): array`
    - Untuk penjualan aksesoris/suku cadang walk-in (`jenis_transaksi = 'PENJUALAN_LANGSUNG'`).
    - Dalam satu DB transaction: buat `transaksi` + `detail_transaksi`, panggil `StokService::catatPergerakanManual(..., 'PENJUALAN_LANGSUNG', ...)`, dan terbitkan `invoice`.
* **`PembayaranService`**:
  * `catatPembayaran(int $transaksiId, array $input, ?UploadedFile $buktiFile, int $kasirPenggunaId): array`
    1. `transBegin()`:
       - Lock `transaksi FOR UPDATE`. Validasi `jumlah_bayar > 0` dan `jumlah_bayar <= sisa_tagihan`.
       - Jika `metode_pembayaran === 'CASH'`:
         - Set `status_pembayaran = 'TERVERIFIKASI'`, `diverifikasi_oleh = $kasirPenggunaId`, `diverifikasi_pada = NOW()`.
       - Jika `metode_pembayaran IN ('BANK_TRANSFER', 'QRIS')`:
         - Wajib upload `$buktiFile` (simpan ke `berkas` via `UploadHandler`), set `status_pembayaran = 'MENUNGGU_VERIFIKASI'`.
       - Insert `pembayaran`.
       - Jika `TERVERIFIKASI`, panggil `recalculateTransaksi($transaksiId)` dan terbitkan `kuitansi_pembayaran` (`KWT-YYYY-XXXX`).
    2. `transCommit()`.
  * `verifikasiPembayaran(int $pembayaranId, string $keputusan, ?string $catatan, int $kasirPenggunaId): void`
    1. `transBegin()`:
       - Lock `pembayaran FOR UPDATE`. Pastikan `status_pembayaran === 'MENUNGGU_VERIFIKASI'`.
       - Update `status_pembayaran` menjadi `'TERVERIFIKASI'` atau `'DITOLAK'`, isi `diverifikasi_oleh`, `diverifikasi_pada = NOW()`, `catatan_verifikasi`.
       - Jika `'TERVERIFIKASI'`, panggil `recalculateTransaksi($pembayaran['transaksi_id'])` dan terbitkan `kuitansi_pembayaran` (`KWT-YYYY-XXXX`) + PDF via `DokumenService`.
       - Catat ke `log_aktivitas`.
    2. `transCommit()`.
  * `recalculateTransaksi(int $transaksiId): void`
    - Hitung `SUM(jumlah_bayar)` dari `pembayaran WHERE transaksi_id = ? AND status_pembayaran = 'TERVERIFIKASI'`.
    - Update `transaksi.total_dibayar`, `sisa_tagihan = total_tagihan - total_dibayar`, dan `status_pembayaran`:
      - `0` -> `'BELUM_DIBAYAR'`
      - `0 < total_dibayar < total_tagihan` -> `'DIBAYAR_SEBAGIAN'`
      - `total_dibayar >= total_tagihan` -> `'LUNAS'`

---

## 3. Matriks State Machine (ENUM Database)

### 3.1 `reservasi.status`
| Dari Status | Ke Status yang Diizinkan | Aktor | Dilarang |
|---|---|---|---|
| `MENUNGGU_KONFIRMASI` | `DIKONFIRMASI`, `DITOLAK` | Kasir/Admin | Langsung ke `SELESAI` / `TIDAK_HADIR` |
| `MENUNGGU_KONFIRMASI` | `DIBATALKAN` | Pelanggan / Kasir | - |
| `DIKONFIRMASI` | `SELESAI`, `TIDAK_HADIR`, `DIBATALKAN` | Kasir/Admin | Kembali ke `MENUNGGU_KONFIRMASI` |
| `DIKONFIRMASI` | `DIBATALKAN` | Pelanggan | Mengubah status jika sudah `SELESAI` |
| `DITOLAK`, `DIBATALKAN`, `SELESAI`, `TIDAK_HADIR` | *(Terminal State)* | - | Semua transisi keluar dilarang |

### 3.2 `work_order.status`
| Dari Status | Ke Status yang Diizinkan | Syarat / Guard |
|---|---|---|
| `MENUNGGU_PENUGASAN` | `MENUNGGU_PEMERIKSAAN`, `DIBATALKAN` | Minimal 1 mekanik ditugaskan untuk ke `MENUNGGU_PEMERIKSAAN` |
| `MENUNGGU_PEMERIKSAAN` | `DALAM_PEMERIKSAAN`, `DIBATALKAN` | Mekanik mulai memeriksa |
| `DALAM_PEMERIKSAAN` | `MENUNGGU_PERSETUJUAN`, `DIBATALKAN` | Minimal 1 record `pemeriksaan` & `estimasi_biaya` `AWAL` |
| `MENUNGGU_PERSETUJUAN` | `SIAP_DIKERJAKAN`, `DIBATALKAN` | Pelanggan menyetujui/menolak estimasi awal |
| `SIAP_DIKERJAKAN` | `DALAM_PENGERJAAN`, `MENUNGGU_SUKU_CADANG` | Estimasi awal `DISETUJUI` (Hard Guard BR-04) |
| `DALAM_PENGERJAAN` | `MENUNGGU_SUKU_CADANG`, `MENUNGGU_PERSETUJUAN_TAMBAHAN`, `MENUNGGU_PEMERIKSAAN_AKHIR` | Mekanik bekerja / lapor kerusakan tambahan |
| `MENUNGGU_SUKU_CADANG` | `DALAM_PENGERJAAN` | Suku cadang telah diambil mekanik |
| `MENUNGGU_PERSETUJUAN_TAMBAHAN` | `DALAM_PENGERJAAN`, `DIBATALKAN` | Pelanggan memutuskan estimasi tambahan |
| `MENUNGGU_PEMERIKSAAN_AKHIR` | `SELESAI`, `DALAM_PENGERJAAN` | Kasir/Admin verifikasi akhir + stok barang selesai |
| `SELESAI`, `DIBATALKAN` | *(Terminal State)* | Tidak dapat diubah lagi |

### 3.3 `estimasi_biaya.status`
| Dari Status | Ke Status yang Diizinkan | Dilarang |
|---|---|---|
| `DRAF` | `MENUNGGU_PERSETUJUAN`, `DIGANTIKAN` | Langsung `DISETUJUI` tanpa diajukan |
| `MENUNGGU_PERSETUJUAN` | `DISETUJUI`, `DITOLAK`, `DIGANTIKAN` | Kembali ke `DRAF` |
| `DISETUJUI`, `DITOLAK`, `DIGANTIKAN` | *(Terminal State)* | Perubahan revisi harus membuat record baru (`nomor_revisi + 1`) |

### 3.4 `permintaan_barang.status`
| Dari Status | Ke Status yang Diizinkan | Keterangan |
|---|---|---|
| `DIMINTA` | `DISETUJUI`, `DITOLAK` | Persetujuan ketersediaan |
| `DISETUJUI` | `DIAMBIL_SEBAGIAN`, `DIAMBIL` | Tahap 1: menambah `stok_dialokasikan` |
| `DIAMBIL_SEBAGIAN`, `DIAMBIL` | `DIGUNAKAN_SEBAGIAN`, `DIGUNAKAN`, `MENUNGGU_PENGEMBALIAN` | Tahap 2: memotong `stok_saat_ini` & `stok_dialokasikan` |
| `DIGUNAKAN_SEBAGIAN` | `MENUNGGU_PENGEMBALIAN`, `DIGUNAKAN` | Sisa dikembalikan mekanik |
| `DIGUNAKAN`, `MENUNGGU_PENGEMBALIAN` | `SELESAI` | Kasir/Admin verifikasi pengembalian |
| `SELESAI`, `DITOLAK` | *(Terminal State)* | - |

### 3.5 `pembayaran.status_pembayaran`
| Dari Status | Ke Status yang Diizinkan | Keterangan |
|---|---|---|
| *(Baru - CASH)* | `TERVERIFIKASI` | Auto-verified oleh Kasir/Admin |
| *(Baru - TRANSFER/QRIS)* | `MENUNGGU_VERIFIKASI` | Wajib melampirkan bukti bayar |
| `MENUNGGU_VERIFIKASI` | `TERVERIFIKASI`, `DITOLAK` | Verifikasi manual Kasir/Admin |
| `TERVERIFIKASI`, `DITOLAK` | *(Terminal State)* | Tidak dapat diubah; jika salah input buat pembayaran baru |

---

## 4. Matriks Routing & RBAC (`app/Config/Routes.php` & `RoleFilter`)

Konstanta Peran (`peran.id`):
- `1` = `PELANGGAN`
- `2` = `PEMILIK` (**KETAT: Hanya `GET` / Read-Only di seluruh rute operasional & laporan; `POST`/`PUT`/`DELETE` ditolak HTTP 403 kecuali `POST /logout` & `POST /profil` sendiri**)
- `3` = `MEKANIK`
- `4` = `KASIR_ADMIN`

| Group / Prefix | HTTP Method | URI | Controller::Method | Filter & Role (`peran_id`) |
|---|---|---|---|---|
| **Public / Auth** | `GET` | `/` | `AuthController::redirectHome` | Public / Auth |
| | `GET, POST` | `/login` | `AuthController::login` / `attemptLogin` | Guest |
| | `GET, POST` | `/register` | `AuthController::register` / `attemptRegister` | Guest |
| | `GET, POST` | `/lupa-kata-sandi` | `AuthController::forgotPassword` / `sendReset` | Guest |
| | `GET, POST` | `/reset-kata-sandi/(:any)` | `AuthController::resetPassword` / `processReset` | Guest |
| | `POST` | `/logout` | `AuthController::logout` | `auth` (`1,2,3,4`) |
| | `GET, POST` | `/profil` | `AuthController::profil` / `updateProfil` | `auth` (`1,2,3,4`) |
| **Pelanggan (`/pelanggan`)** | `GET` | `/pelanggan/dashboard` | `DashboardController::pelanggan` | `auth, role:1` |
| | `GET, POST` | `/pelanggan/kendaraan` | `Pelanggan\KendaraanController::index` / `store` | `auth, role:1` |
| | `POST` | `/pelanggan/kendaraan/(:num)/update` | `Pelanggan\KendaraanController::update/$1` | `auth, role:1` |
| | `GET, POST` | `/pelanggan/reservasi` | `Pelanggan\ReservasiController::index` / `store` | `auth, role:1` |
| | `GET` | `/pelanggan/reservasi/slots` | `Pelanggan\ReservasiController::availableSlots` (JSON) | `auth, role:1` |
| | `POST` | `/pelanggan/reservasi/(:num)/reschedule` | `Pelanggan\ReservasiController::reschedule/$1` | `auth, role:1` |
| | `POST` | `/pelanggan/reservasi/(:num)/batal` | `Pelanggan\ReservasiController::cancel/$1` | `auth, role:1` |
| | `GET` | `/pelanggan/status-servis` | `Pelanggan\StatusServisController::index` | `auth, role:1` |
| | `POST` | `/pelanggan/estimasi/(:num)/keputusan` | `Pelanggan\StatusServisController::keputusanEstimasi/$1` | `auth, role:1` |
| | `GET` | `/pelanggan/riwayat-servis` | `Pelanggan\RiwayatServisController::index` | `auth, role:1` |
| | `GET` | `/pelanggan/katalog` | `Pelanggan\KatalogController::index` | `auth, role:1` |
| **Mekanik (`/mekanik`)** | `GET` | `/mekanik/work-order` | `Mekanik\TugasController::index` | `auth, role:3` |
| | `GET` | `/mekanik/work-order/(:num)` | `Mekanik\TugasController::detail/$1` | `auth, role:3` |
| | `POST` | `/mekanik/work-order/(:num)/pemeriksaan` | `Mekanik\PemeriksaanController::store/$1` | `auth, role:3` |
| | `POST` | `/mekanik/work-order/(:num)/tindakan` | `Mekanik\TindakanController::store/$1` | `auth, role:3` |
| | `POST` | `/mekanik/work-order/(:num)/kerusakan-tambahan` | `Mekanik\KerusakanTambahanController::store/$1` | `auth, role:3` |
| | `POST` | `/mekanik/work-order/(:num)/selesai-pengerjaan` | `Mekanik\TugasController::tandaiSiapPeriksaAkhir/$1` | `auth, role:3` |
| | `POST` | `/mekanik/permintaan-barang` | `Mekanik\PermintaanBarangController::store` | `auth, role:3` |
| | `POST` | `/mekanik/permintaan-barang/(:num)/ambil` | `Mekanik\PermintaanBarangController::ambil/$1` | `auth, role:3` |
| | `POST` | `/mekanik/permintaan-barang/(:num)/pakai` | `Mekanik\PermintaanBarangController::pakai/$1` | `auth, role:3` |
| | `POST` | `/mekanik/permintaan-barang/(:num)/kembali` | `Mekanik\PermintaanBarangController::kembali/$1` | `auth, role:3` |
| **Kasir/Admin (`/kasir`)** | `GET` | `/kasir/dashboard` | `DashboardController::kasir` | `auth, role:4` |
| | `GET, POST` | `/kasir/pelanggan` | `Kasir\PelangganAdminController::index` / `store` | `auth, role:4` |
| | `POST` | `/kasir/pelanggan/(:num)/kendaraan` | `Kasir\PelangganAdminController::storeKendaraan/$1` | `auth, role:4` |
| | `GET, POST` | `/kasir/akun-internal` | `Kasir\AkunInternalController::index` / `store` | `auth, role:4` |
| | `POST` | `/kasir/akun-internal/(:num)/toggle` | `Kasir\AkunInternalController::toggleStatus/$1` | `auth, role:4` |
| | `GET, POST` | `/kasir/slot-reservasi` | `Kasir\SlotReservasiController::index` / `store` | `auth, role:4` |
| | `POST` | `/kasir/slot-reservasi/(:num)/kapasitas` | `Kasir\SlotReservasiController::updateKapasitas/$1` | `auth, role:4` |
| | `GET` | `/kasir/reservasi` | `Kasir\ReservasiAdminController::index` | `auth, role:4` |
| | `POST` | `/kasir/reservasi/(:num)/konfirmasi` | `Kasir\ReservasiAdminController::konfirmasi/$1` | `auth, role:4` |
| | `POST` | `/kasir/reservasi/(:num)/tolak` | `Kasir\ReservasiAdminController::tolak/$1` | `auth, role:4` |
| | `GET, POST` | `/kasir/antrean` | `Kasir\AntreanController::index` / `storeWalkIn` | `auth, role:4` |
| | `POST` | `/kasir/antrean/(:num)/panggil` | `Kasir\AntreanController::panggil/$1` | `auth, role:4` |
| | `GET, POST` | `/kasir/work-order` | `Kasir\WorkOrderController::index` / `store` | `auth, role:4` |
| | `GET` | `/kasir/work-order/(:num)` | `Kasir\WorkOrderController::detail/$1` | `auth, role:4` |
| | `POST` | `/kasir/work-order/(:num)/tugaskan` | `Kasir\WorkOrderController::tugaskanMekanik/$1` | `auth, role:4` |
| | `POST` | `/kasir/work-order/(:num)/selesai` | `Kasir\WorkOrderController::selesai/$1` | `auth, role:4` |
| | `GET, POST` | `/kasir/estimasi/(:num)` | `Kasir\EstimasiController::form/$1` / `store/$1` | `auth, role:4` |
| | `GET, POST` | `/kasir/inventaris` | `Kasir\InventarisController::index` / `store` | `auth, role:4` |
| | `POST` | `/kasir/inventaris/(:num)/update` | `Kasir\InventarisController::update/$1` | `auth, role:4` |
| | `POST` | `/kasir/stok/penyesuaian` | `Kasir\StokController::penyesuaian` | `auth, role:4` |
| | `POST` | `/kasir/stok/verifikasi-kembali/(:num)` | `Kasir\StokController::verifikasiPengembalian/$1` | `auth, role:4` |
| | `GET` | `/kasir/transaksi` | `Kasir\TransaksiController::index` | `auth, role:4` |
| | `POST` | `/kasir/transaksi/wo/(:num)` | `Kasir\TransaksiController::buatDariWo/$1` | `auth, role:4` |
| | `POST` | `/kasir/transaksi/penjualan-langsung` | `Kasir\TransaksiController::penjualanLangsung` | `auth, role:4` |
| | `POST` | `/kasir/pembayaran/(:num)` | `Kasir\PembayaranController::catat/$1` | `auth, role:4` |
| | `POST` | `/kasir/pembayaran/(:num)/verifikasi` | `Kasir\PembayaranController::verifikasi/$1` | `auth, role:4` |
| **Pemilik (`/pemilik`) — READ-ONLY** | `GET` | `/pemilik/dashboard` | `DashboardController::pemilik` | `auth, role:2` |
| | `GET` | `/pemilik/laporan-pendapatan` | `Pemilik\LaporanController::pendapatan` | `auth, role:2` |
| | `GET` | `/pemilik/laporan-servis` | `Pemilik\LaporanController::servis` | `auth, role:2` |
| | `GET` | `/pemilik/laporan-persediaan` | `Pemilik\LaporanController::persediaan` | `auth, role:2` |
| | `GET` | `/pemilik/ekspor-pdf/(pendapatan\|servis\|persediaan)` | `Pemilik\LaporanController::eksporPdf/$1` | `auth, role:2` |
| **Dokumen Bersama** | `GET` | `/dokumen/invoice/(:num)/pdf` | `DokumenController::invoicePdf/$1` | `auth, role:1,2,4` *(cek ownership jika role 1)* |
| | `GET` | `/dokumen/kuitansi/(:num)/pdf` | `DokumenController::kuitansiPdf/$1` | `auth, role:1,2,4` *(cek ownership jika role 1)* |
| | `GET` | `/dokumen/berkas/(:num)` | `DokumenController::viewBerkas/$1` | `auth, role:1,2,3,4` |

---

## 5. Spesifikasi Design System & Komponen UI Figma

### 5.1 Token CSS (`public/assets/css/tokens.css`)
Mengadopsi sistem desain **Minimalism + Bento Grid · Hitam, Merah, Putih** dari Figma High-Fidelity UI:
```css
:root {
  /* Warna Utama */
  --color-black: #0A0A0A;
  --color-ink: #171717;
  --color-white: #FFFFFF;
  --color-red: #DC2626;
  --color-red-dark: #B91C1C;
  --color-red-tint: #FEF2F2;

  /* Skala Gray */
  --color-gray-700: #374151;
  --color-gray-500: #6B7280;
  --color-gray-400: #9CA3AF;
  --color-gray-300: #D1D5DB;
  --color-gray-200: #E5E7EB;
  --color-gray-100: #F3F4F6;
  --color-gray-50: #F9FAFB;

  /* Status Semantik */
  --color-success-bg: #ECFDF5;
  --color-success-text: #065F46;
  --color-warning-bg: #FFFBEB;
  --color-warning-text: #92400E;

  /* Tipografi */
  --font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
  --text-display: 48px;
  --text-h1: 32px;
  --text-h2: 24px;
  --text-h3: 18px;
  --text-body: 14px;
  --text-label: 11px;

  /* Layout & Spacing */
  --sidebar-width: 250px;
  --radius-sm: 6px;
  --radius-md: 10px;
  --radius-lg: 14px;
}
```

### 5.2 Struktur Layout Desktop & Responsif
1. **`app/Views/layouts/auth_layout.php` (Split-Screen 50/50):**
   * Panel Kiri (`--color-black`): Logo "Otomotif Store MEDAN", tagline Display/48 putih + aksen merah, serta 3 kartu fitur bawah (*Reservasi online*, *Status real-time*, *Invoice digital*). Tersembunyi pada viewport `< 768px` (hanya header ringkas).
   * Panel Kanan (`--color-white`): Form terpusat (max-width `420px`) untuk Login, Registrasi, Lupa Kata Sandi, dan Reset Kata Sandi.
2. **`app/Views/layouts/app_layout.php` (Sidebar 250px + Bento Grid 12-Kolom):**
   * **Sidebar Kiri (`250px`, fixed, background `--color-black`):** Logo + Badge Peran, daftar menu navigasi (item aktif berlatar `--color-red` / aksen border kiri merah + badge angka notifikasi merah), dan footer profil user (avatar inisial, nama, peran, tombol logout). Pada mobile (`< 1024px`), menjadi off-canvas drawer dengan tombol hamburger di topbar.
   * **Area Konten Utama (`--color-gray-50`):** Topbar (judul halaman `H1/32`, search/filter, bell notifikasi, CTA utama) + **Bento Grid 12-kolom** (`display: grid; grid-template-columns: repeat(12, 1fr); gap: 16px;`) untuk kartu KPI, tabel, dan panel detail.

### 5.3 Komponen Layar per Peran
* **Pelanggan (`role:1`)**:
  * *Dasbor*: Kartu status WO aktif (gelap/aksen merah), kartu reservasi mendatang, Bento KPI (Total Pengeluaran, Servis Selesai, Kendaraan Terdaftar), tabel riwayat terakhir.
  * *Kendaraan Saya*: Grid kartu kendaraan (`nomor_polisi`, merek/model, transmisi) + modal/form tambah & ubah.
  * *Reservasi*: Stepper 4 langkah (Pilih Kendaraan -> Pilih Tanggal -> Grid Slot Waktu menampilkan `Sisa X dari Y` -> Keluhan).
  * *Status Servis*: Progress stepper horizontal 6 tahap + Banner Peringatan Kuning (`Perlu persetujuan Anda`) dengan tabel rincian estimasi & tombol `Setujui` / `Tolak`.
  * *Riwayat Servis & Katalog*: Filter per kendaraan/tahun + panel detail invoice & tombol `Unduh Invoice (PDF)`; Grid 4-kolom Katalog Aksesoris dengan badge `Tersedia` / `Promo`.
* **Mekanik (`role:3`)**:
  * *Daftar Work Order*: Kartu WO prioritas hari ini dengan badge status & tombol `Buka Detail Pekerjaan`.
  * *Detail Work Order (4 Tab Terstruktur)*:
    1. **Tab Pemeriksaan**: Form hasil pemeriksaan, rekomendasi, catatan + daftar riwayat pemeriksaan.
    2. **Tab Tindakan Servis**: Terkunci (*disabled* + alert banner) jika estimasi awal belum `DISETUJUI`; jika terbuka, berisi log tindakan bertimestamp & form tambah tindakan + tombol `Selesai Pengerjaan`.
    3. **Tab Kerusakan Tambahan**: Form lapor temuan kerusakan + rekomendasi perbaikan -> dikirim ke Kasir/Admin.
    4. **Tab Suku Cadang**: Form ajukan permintaan barang + daftar permintaan dengan alur tombol 2 tahap (`Ambil` -> `Konfirmasi Pemakaian Aktual` -> `Kembalikan Sisa`).
* **Kasir/Admin (`role:4`)**:
  * *Dasbor & Operasional*: Bento KPI, antrean prioritas (`RESERVASI` di atas `WALK_IN`), manajemen slot & WO, penyusun estimasi biaya (jasa + barang).
  * *Transaksi & Pembayaran (Master-Detail 3-Kolom sesuai `Transaksi & Pembayaran.png`)*:
    - Filter tabs (`Semua`, `Perlu verifikasi · N`, `Terverifikasi`, `Servis`, `Penjualan langsung`).
    - Tabel kiri/tengah daftar transaksi + tombol `Penjualan Langsung`.
    - **Panel Detail Kanan**: Rincian invoice terpilih, preview gambar bukti transfer/QRIS, nominal tagihan vs diterima, dan tombol aksi `Verifikasi` (merah) / `Tolak` (outlined).
* **Pemilik (`role:2` — Read-Only)**:
  * *Dasbor Pemilik*: Badge `Akses hanya baca`, 4 Bento KPI (Pendapatan bulan berjalan berlatar merah, Servis Selesai, Rata-rata/Servis, Pelanggan Baru), **Grafik Garis Pendapatan Bulanan**, **Grafik Batang Horizontal Layanan Terlaris**, dan **Tabel Kinerja Mekanik** (jumlah selesai & rata-rata durasi).
  * *Laporan Pendapatan, Servis & Persediaan*: Filter rentang tanggal & metode bayar, grafik batang harian, breakdown Tunai/Transfer/QRIS, tabel stok menipis/habis, dan tombol `Ekspor PDF`.
