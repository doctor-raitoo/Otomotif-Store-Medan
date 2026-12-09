-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Waktu pembuatan: 24 Nov 2026 pada 15.53
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_bengkel_otomotif_store`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `antrean`
--

CREATE TABLE `antrean` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reservasi_id` bigint(20) UNSIGNED DEFAULT NULL,
  `pelanggan_id` bigint(20) UNSIGNED NOT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_antrean` date NOT NULL,
  `nomor_antrean` int(10) UNSIGNED NOT NULL,
  `jenis_antrean` enum('RESERVASI','WALK_IN') NOT NULL,
  `waktu_kedatangan` datetime DEFAULT NULL,
  `status_antrean` enum('MENUNGGU','DIPANGGIL','SEDANG_DILAYANI','SELESAI','DIBATALKAN') NOT NULL DEFAULT 'MENUNGGU',
  `urutan_prioritas` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang`
--

CREATE TABLE `barang` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kategori_barang_id` bigint(20) UNSIGNED NOT NULL,
  `kode_barang` varchar(30) NOT NULL,
  `nama_barang` varchar(150) NOT NULL,
  `jenis_barang` enum('SUKU_CADANG','AKSESORIS') NOT NULL,
  `merek` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga_beli` decimal(14,2) NOT NULL DEFAULT 0.00,
  `harga_jual` decimal(14,2) NOT NULL DEFAULT 0.00,
  `stok_saat_ini` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `stok_dialokasikan` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `stok_minimum` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `tampil_di_katalog` tinyint(1) NOT NULL DEFAULT 0,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp(),
  `diperbarui_pada` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `berkas`
--

CREATE TABLE `berkas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_berkas` varchar(255) NOT NULL,
  `lokasi_berkas` varchar(500) NOT NULL,
  `jenis_berkas` varchar(50) NOT NULL,
  `ukuran_berkas` bigint(20) UNSIGNED DEFAULT NULL,
  `ekstensi` varchar(20) NOT NULL,
  `diunggah_oleh` bigint(20) UNSIGNED DEFAULT NULL,
  `diunggah_pada` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_estimasi`
--

CREATE TABLE `detail_estimasi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `estimasi_id` bigint(20) UNSIGNED NOT NULL,
  `layanan_servis_id` bigint(20) UNSIGNED DEFAULT NULL,
  `barang_id` bigint(20) UNSIGNED DEFAULT NULL,
  `jenis_item` enum('JASA','BARANG') NOT NULL,
  `deskripsi_item` varchar(255) NOT NULL,
  `jumlah` decimal(12,2) NOT NULL,
  `harga_satuan` decimal(14,2) NOT NULL,
  `subtotal` decimal(14,2) NOT NULL
) ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_permintaan_barang`
--

CREATE TABLE `detail_permintaan_barang` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `permintaan_barang_id` bigint(20) UNSIGNED NOT NULL,
  `barang_id` bigint(20) UNSIGNED NOT NULL,
  `jumlah_diminta` int(10) UNSIGNED NOT NULL,
  `jumlah_diambil` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `jumlah_digunakan` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `jumlah_dikembalikan` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `catatan` text DEFAULT NULL
) ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaksi_id` bigint(20) UNSIGNED NOT NULL,
  `barang_id` bigint(20) UNSIGNED DEFAULT NULL,
  `layanan_servis_id` bigint(20) UNSIGNED DEFAULT NULL,
  `jenis_item` enum('JASA','BARANG','BIAYA_TAMBAHAN') NOT NULL,
  `deskripsi_item` varchar(255) NOT NULL,
  `jumlah` decimal(12,2) NOT NULL,
  `harga_satuan` decimal(14,2) NOT NULL,
  `subtotal` decimal(14,2) NOT NULL
) ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `estimasi_biaya`
--

CREATE TABLE `estimasi_biaya` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `work_order_id` bigint(20) UNSIGNED NOT NULL,
  `dibuat_oleh` bigint(20) UNSIGNED NOT NULL,
  `kode_estimasi` varchar(30) NOT NULL,
  `jenis_estimasi` enum('AWAL','TAMBAHAN') NOT NULL,
  `nomor_revisi` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `tanggal_estimasi` datetime NOT NULL DEFAULT current_timestamp(),
  `subtotal_jasa` decimal(14,2) NOT NULL DEFAULT 0.00,
  `subtotal_barang` decimal(14,2) NOT NULL DEFAULT 0.00,
  `total_estimasi` decimal(14,2) NOT NULL DEFAULT 0.00,
  `status` enum('DRAF','MENUNGGU_PERSETUJUAN','DISETUJUI','DITOLAK','DIGANTIKAN') NOT NULL DEFAULT 'DRAF',
  `disetujui_pada` datetime DEFAULT NULL,
  `ditolak_pada` datetime DEFAULT NULL
) ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `gambar_barang`
--

CREATE TABLE `gambar_barang` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `barang_id` bigint(20) UNSIGNED NOT NULL,
  `berkas_id` bigint(20) UNSIGNED NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `gambar_utama` tinyint(1) NOT NULL DEFAULT 0,
  `urutan_tampilan` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `diunggah_pada` datetime NOT NULL DEFAULT current_timestamp(),
  `barang_utama_id` bigint(20) UNSIGNED GENERATED ALWAYS AS (case when `gambar_utama` = 1 then `barang_id` else NULL end) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `invoice`
--

CREATE TABLE `invoice` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaksi_id` bigint(20) UNSIGNED NOT NULL,
  `nomor_invoice` varchar(50) NOT NULL,
  `tanggal_terbit` datetime NOT NULL DEFAULT current_timestamp(),
  `total_tagihan` decimal(14,2) NOT NULL,
  `berkas_id` bigint(20) UNSIGNED DEFAULT NULL,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `karyawan`
--

CREATE TABLE `karyawan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pengguna_id` bigint(20) UNSIGNED NOT NULL,
  `kode_karyawan` varchar(30) NOT NULL,
  `spesialisasi` varchar(100) DEFAULT NULL,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_barang`
--

CREATE TABLE `kategori_barang` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp(),
  `diperbarui_pada` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kendaraan`
--

CREATE TABLE `kendaraan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pelanggan_id` bigint(20) UNSIGNED NOT NULL,
  `nomor_polisi` varchar(20) NOT NULL,
  `merek` varchar(100) NOT NULL,
  `model` varchar(100) NOT NULL,
  `tahun_produksi` year(4) DEFAULT NULL,
  `warna` varchar(50) DEFAULT NULL,
  `jenis_transmisi` varchar(30) DEFAULT NULL,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp(),
  `diperbarui_pada` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kerusakan_tambahan`
--

CREATE TABLE `kerusakan_tambahan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `work_order_id` bigint(20) UNSIGNED NOT NULL,
  `mekanik_id` bigint(20) UNSIGNED NOT NULL,
  `deskripsi_kerusakan` text NOT NULL,
  `rekomendasi_perbaikan` text NOT NULL,
  `status_persetujuan` enum('MENUNGGU','DISETUJUI','DITOLAK') NOT NULL DEFAULT 'MENUNGGU',
  `dicatat_pada` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kuitansi_pembayaran`
--

CREATE TABLE `kuitansi_pembayaran` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pembayaran_id` bigint(20) UNSIGNED NOT NULL,
  `nomor_kuitansi` varchar(50) NOT NULL,
  `tanggal_terbit` datetime NOT NULL DEFAULT current_timestamp(),
  `berkas_id` bigint(20) UNSIGNED DEFAULT NULL,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `layanan_servis`
--

CREATE TABLE `layanan_servis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_layanan` varchar(30) NOT NULL,
  `nama_layanan` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga_standar` decimal(14,2) NOT NULL DEFAULT 0.00,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp(),
  `diperbarui_pada` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `log_aktivitas`
--

CREATE TABLE `log_aktivitas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pengguna_id` bigint(20) UNSIGNED DEFAULT NULL,
  `jenis_aktivitas` varchar(100) NOT NULL,
  `nama_entitas` varchar(100) DEFAULT NULL,
  `id_entitas` bigint(20) UNSIGNED DEFAULT NULL,
  `data_sebelum` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`data_sebelum`)),
  `data_sesudah` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`data_sesudah`)),
  `alamat_ip` varchar(45) DEFAULT NULL,
  `informasi_perangkat` varchar(255) DEFAULT NULL,
  `waktu_aktivitas` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pengguna_id` bigint(20) UNSIGNED NOT NULL,
  `kode_pelanggan` varchar(30) NOT NULL,
  `alamat` text DEFAULT NULL,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaksi_id` bigint(20) UNSIGNED NOT NULL,
  `dicatat_oleh` bigint(20) UNSIGNED NOT NULL,
  `diverifikasi_oleh` bigint(20) UNSIGNED DEFAULT NULL,
  `kode_pembayaran` varchar(30) NOT NULL,
  `jumlah_bayar` decimal(14,2) NOT NULL,
  `metode_pembayaran` enum('CASH','BANK_TRANSFER','QRIS') NOT NULL,
  `status_pembayaran` enum('MENUNGGU_VERIFIKASI','TERVERIFIKASI','DITOLAK') NOT NULL DEFAULT 'MENUNGGU_VERIFIKASI',
  `nomor_referensi` varchar(100) DEFAULT NULL,
  `bukti_pembayaran_berkas_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tanggal_pembayaran` datetime NOT NULL DEFAULT current_timestamp(),
  `diverifikasi_pada` datetime DEFAULT NULL,
  `catatan_verifikasi` text DEFAULT NULL
) ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pemeriksaan`
--

CREATE TABLE `pemeriksaan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `work_order_id` bigint(20) UNSIGNED NOT NULL,
  `mekanik_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_pemeriksaan` datetime NOT NULL DEFAULT current_timestamp(),
  `hasil_pemeriksaan` text NOT NULL,
  `rekomendasi` text DEFAULT NULL,
  `catatan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengaturan_sistem`
--

CREATE TABLE `pengaturan_sistem` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_pengaturan` varchar(100) NOT NULL,
  `nilai_pengaturan` text DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `diperbarui_oleh` bigint(20) UNSIGNED DEFAULT NULL,
  `diperbarui_pada` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengguna`
--

CREATE TABLE `pengguna` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `peran_id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `nomor_telepon` varchar(20) NOT NULL,
  `kata_sandi` varchar(255) NOT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp(),
  `diperbarui_pada` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `penugasan_mekanik`
--

CREATE TABLE `penugasan_mekanik` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `work_order_id` bigint(20) UNSIGNED NOT NULL,
  `karyawan_id` bigint(20) UNSIGNED NOT NULL,
  `status_penugasan` enum('AKTIF','SELESAI','DIBATALKAN') NOT NULL DEFAULT 'AKTIF',
  `ditugaskan_pada` datetime NOT NULL DEFAULT current_timestamp(),
  `selesai_pada` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `peran`
--

CREATE TABLE `peran` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_peran` varchar(50) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `peran`
--

INSERT INTO `peran` (`id`, `nama_peran`, `keterangan`, `dibuat_pada`) VALUES
(1, 'PELANGGAN', 'Pengguna yang menggunakan layanan bengkel', '2026-11-24 21:50:27'),
(2, 'PEMILIK', 'Pemilik bengkel', '2026-11-24 21:50:27'),
(3, 'MEKANIK', 'Karyawan yang menangani pekerjaan servis', '2026-11-24 21:50:27'),
(4, 'KASIR_ADMIN', 'Karyawan yang mengelola operasional dan transaksi', '2026-11-24 21:50:27');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pergerakan_stok`
--

CREATE TABLE `pergerakan_stok` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `barang_id` bigint(20) UNSIGNED NOT NULL,
  `jenis_pergerakan` enum('STOK_AWAL','PENYESUAIAN_MASUK','PENYESUAIAN_KELUAR','PENGAMBILAN','PEMAKAIAN','PENGEMBALIAN','PENJUALAN_LANGSUNG') NOT NULL,
  `jumlah` int(10) UNSIGNED NOT NULL,
  `stok_sebelum` int(10) UNSIGNED NOT NULL,
  `stok_sesudah` int(10) UNSIGNED NOT NULL,
  `referensi_tipe` varchar(50) DEFAULT NULL,
  `referensi_id` bigint(20) UNSIGNED DEFAULT NULL,
  `pengguna_id` bigint(20) UNSIGNED NOT NULL,
  `pengguna_verifikasi_id` bigint(20) UNSIGNED DEFAULT NULL,
  `diverifikasi_pada` datetime DEFAULT NULL,
  `alasan` text DEFAULT NULL,
  `tanggal_pergerakan` datetime NOT NULL DEFAULT current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `permintaan_barang`
--

CREATE TABLE `permintaan_barang` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `work_order_id` bigint(20) UNSIGNED NOT NULL,
  `mekanik_id` bigint(20) UNSIGNED NOT NULL,
  `kode_permintaan` varchar(30) NOT NULL,
  `status` enum('DIMINTA','DISETUJUI','DIAMBIL_SEBAGIAN','DIAMBIL','DIGUNAKAN_SEBAGIAN','DIGUNAKAN','MENUNGGU_PENGEMBALIAN','SELESAI','DITOLAK') NOT NULL DEFAULT 'DIMINTA',
  `tanggal_permintaan` datetime NOT NULL DEFAULT current_timestamp(),
  `catatan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `persetujuan_estimasi`
--

CREATE TABLE `persetujuan_estimasi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `estimasi_id` bigint(20) UNSIGNED NOT NULL,
  `pelanggan_id` bigint(20) UNSIGNED NOT NULL,
  `keputusan` enum('DISETUJUI','DITOLAK') NOT NULL,
  `tanggal_keputusan` datetime NOT NULL DEFAULT current_timestamp(),
  `catatan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `reservasi`
--

CREATE TABLE `reservasi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_reservasi` varchar(30) NOT NULL,
  `pelanggan_id` bigint(20) UNSIGNED NOT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `slot_reservasi_id` bigint(20) UNSIGNED NOT NULL,
  `keluhan` text NOT NULL,
  `status` enum('MENUNGGU_KONFIRMASI','DIKONFIRMASI','DITOLAK','DIBATALKAN','SELESAI','TIDAK_HADIR') NOT NULL DEFAULT 'MENUNGGU_KONFIRMASI',
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp(),
  `dikonfirmasi_pada` datetime DEFAULT NULL,
  `dibatalkan_pada` datetime DEFAULT NULL,
  `diperbarui_pada` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `slot_reservasi`
--

CREATE TABLE `slot_reservasi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `waktu_mulai` time NOT NULL,
  `waktu_selesai` time NOT NULL,
  `kapasitas` int(10) UNSIGNED NOT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp(),
  `diperbarui_pada` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tindakan_servis`
--

CREATE TABLE `tindakan_servis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `work_order_id` bigint(20) UNSIGNED NOT NULL,
  `mekanik_id` bigint(20) UNSIGNED NOT NULL,
  `deskripsi_tindakan` text NOT NULL,
  `hasil_tindakan` text DEFAULT NULL,
  `tanggal_tindakan` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `work_order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `pelanggan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `dibuat_oleh` bigint(20) UNSIGNED NOT NULL,
  `kode_transaksi` varchar(30) NOT NULL,
  `jenis_transaksi` enum('SERVIS','PENJUALAN_LANGSUNG') NOT NULL,
  `tanggal_transaksi` datetime NOT NULL DEFAULT current_timestamp(),
  `subtotal_jasa` decimal(14,2) NOT NULL DEFAULT 0.00,
  `subtotal_barang` decimal(14,2) NOT NULL DEFAULT 0.00,
  `biaya_tambahan` decimal(14,2) NOT NULL DEFAULT 0.00,
  `total_tagihan` decimal(14,2) NOT NULL DEFAULT 0.00,
  `total_dibayar` decimal(14,2) NOT NULL DEFAULT 0.00,
  `sisa_tagihan` decimal(14,2) NOT NULL DEFAULT 0.00,
  `status_pembayaran` enum('BELUM_DIBAYAR','DIBAYAR_SEBAGIAN','LUNAS') NOT NULL DEFAULT 'BELUM_DIBAYAR'
) ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `work_order`
--

CREATE TABLE `work_order` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_work_order` varchar(30) NOT NULL,
  `pelanggan_id` bigint(20) UNSIGNED NOT NULL,
  `kendaraan_id` bigint(20) UNSIGNED NOT NULL,
  `reservasi_id` bigint(20) UNSIGNED DEFAULT NULL,
  `antrean_id` bigint(20) UNSIGNED DEFAULT NULL,
  `jenis_pekerjaan` enum('RESERVASI','WALK_IN') NOT NULL,
  `keluhan` text NOT NULL,
  `status` enum('MENUNGGU_PENUGASAN','MENUNGGU_PEMERIKSAAN','DALAM_PEMERIKSAAN','MENUNGGU_PERSETUJUAN','SIAP_DIKERJAKAN','DALAM_PENGERJAAN','MENUNGGU_SUKU_CADANG','MENUNGGU_PERSETUJUAN_TAMBAHAN','MENUNGGU_PEMERIKSAAN_AKHIR','SELESAI','DIBATALKAN') NOT NULL DEFAULT 'MENUNGGU_PENUGASAN',
  `dibuka_pada` datetime NOT NULL DEFAULT current_timestamp(),
  `dimulai_pada` datetime DEFAULT NULL,
  `selesai_pada` datetime DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp(),
  `diperbarui_pada` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `antrean`
--
ALTER TABLE `antrean`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_antrean_nomor` (`tanggal_antrean`,`nomor_antrean`),
  ADD UNIQUE KEY `uq_antrean_reservasi` (`reservasi_id`),
  ADD KEY `idx_antrean_pelanggan` (`pelanggan_id`),
  ADD KEY `idx_antrean_status_tanggal` (`tanggal_antrean`,`status_antrean`),
  ADD KEY `fk_antrean_kendaraan` (`pelanggan_id`,`kendaraan_id`);

--
-- Indeks untuk tabel `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_barang` (`kode_barang`),
  ADD KEY `idx_barang_kategori` (`kategori_barang_id`),
  ADD KEY `idx_barang_jenis` (`jenis_barang`),
  ADD KEY `idx_barang_katalog` (`jenis_barang`,`status_aktif`,`tampil_di_katalog`);

--
-- Indeks untuk tabel `berkas`
--
ALTER TABLE `berkas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_berkas_pengguna` (`diunggah_oleh`);

--
-- Indeks untuk tabel `detail_estimasi`
--
ALTER TABLE `detail_estimasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_detail_estimasi` (`estimasi_id`),
  ADD KEY `fk_detail_estimasi_layanan` (`layanan_servis_id`),
  ADD KEY `fk_detail_estimasi_barang` (`barang_id`);

--
-- Indeks untuk tabel `detail_permintaan_barang`
--
ALTER TABLE `detail_permintaan_barang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_detail_permintaan` (`permintaan_barang_id`),
  ADD KEY `idx_detail_barang` (`barang_id`);

--
-- Indeks untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_detail_transaksi` (`transaksi_id`),
  ADD KEY `fk_detail_transaksi_barang` (`barang_id`),
  ADD KEY `fk_detail_transaksi_layanan` (`layanan_servis_id`);

--
-- Indeks untuk tabel `estimasi_biaya`
--
ALTER TABLE `estimasi_biaya`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_estimasi` (`kode_estimasi`),
  ADD UNIQUE KEY `uq_estimasi_revisi` (`work_order_id`,`jenis_estimasi`,`nomor_revisi`),
  ADD KEY `idx_estimasi_work_order` (`work_order_id`),
  ADD KEY `fk_estimasi_pembuat` (`dibuat_oleh`);

--
-- Indeks untuk tabel `gambar_barang`
--
ALTER TABLE `gambar_barang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_gambar_utama` (`barang_utama_id`),
  ADD KEY `idx_gambar_barang` (`barang_id`),
  ADD KEY `fk_gambar_berkas` (`berkas_id`);

--
-- Indeks untuk tabel `invoice`
--
ALTER TABLE `invoice`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transaksi_id` (`transaksi_id`),
  ADD UNIQUE KEY `nomor_invoice` (`nomor_invoice`),
  ADD KEY `fk_invoice_berkas` (`berkas_id`);

--
-- Indeks untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pengguna_id` (`pengguna_id`),
  ADD UNIQUE KEY `kode_karyawan` (`kode_karyawan`);

--
-- Indeks untuk tabel `kategori_barang`
--
ALTER TABLE `kategori_barang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_kategori` (`nama_kategori`);

--
-- Indeks untuk tabel `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nomor_polisi` (`nomor_polisi`),
  ADD UNIQUE KEY `uq_kendaraan_pelanggan_id` (`pelanggan_id`,`id`),
  ADD KEY `idx_kendaraan_pelanggan` (`pelanggan_id`);

--
-- Indeks untuk tabel `kerusakan_tambahan`
--
ALTER TABLE `kerusakan_tambahan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_kerusakan_work_order` (`work_order_id`),
  ADD KEY `fk_kerusakan_mekanik` (`mekanik_id`);

--
-- Indeks untuk tabel `kuitansi_pembayaran`
--
ALTER TABLE `kuitansi_pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pembayaran_id` (`pembayaran_id`),
  ADD UNIQUE KEY `nomor_kuitansi` (`nomor_kuitansi`),
  ADD KEY `fk_kuitansi_berkas` (`berkas_id`);

--
-- Indeks untuk tabel `layanan_servis`
--
ALTER TABLE `layanan_servis`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_layanan` (`kode_layanan`);

--
-- Indeks untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_log_pengguna` (`pengguna_id`),
  ADD KEY `idx_log_entitas` (`nama_entitas`,`id_entitas`),
  ADD KEY `idx_log_waktu` (`waktu_aktivitas`);

--
-- Indeks untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pengguna_id` (`pengguna_id`),
  ADD UNIQUE KEY `kode_pelanggan` (`kode_pelanggan`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_pembayaran` (`kode_pembayaran`),
  ADD KEY `idx_pembayaran_transaksi` (`transaksi_id`),
  ADD KEY `idx_pembayaran_status` (`status_pembayaran`),
  ADD KEY `fk_pembayaran_pencatat` (`dicatat_oleh`),
  ADD KEY `fk_pembayaran_verifikator` (`diverifikasi_oleh`),
  ADD KEY `fk_pembayaran_berkas` (`bukti_pembayaran_berkas_id`);

--
-- Indeks untuk tabel `pemeriksaan`
--
ALTER TABLE `pemeriksaan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pemeriksaan_work_order` (`work_order_id`),
  ADD KEY `idx_pemeriksaan_mekanik` (`mekanik_id`);

--
-- Indeks untuk tabel `pengaturan_sistem`
--
ALTER TABLE `pengaturan_sistem`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_pengaturan` (`nama_pengaturan`),
  ADD KEY `fk_pengaturan_pengguna` (`diperbarui_oleh`);

--
-- Indeks untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_pengguna_peran` (`peran_id`);

--
-- Indeks untuk tabel `penugasan_mekanik`
--
ALTER TABLE `penugasan_mekanik`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_penugasan_work_order` (`work_order_id`),
  ADD KEY `idx_penugasan_karyawan` (`karyawan_id`);

--
-- Indeks untuk tabel `peran`
--
ALTER TABLE `peran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_peran` (`nama_peran`);

--
-- Indeks untuk tabel `pergerakan_stok`
--
ALTER TABLE `pergerakan_stok`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pergerakan_barang` (`barang_id`),
  ADD KEY `idx_pergerakan_tanggal` (`tanggal_pergerakan`),
  ADD KEY `idx_pergerakan_referensi` (`referensi_tipe`,`referensi_id`),
  ADD KEY `fk_pergerakan_pengguna` (`pengguna_id`),
  ADD KEY `fk_pergerakan_verifikator` (`pengguna_verifikasi_id`);

--
-- Indeks untuk tabel `permintaan_barang`
--
ALTER TABLE `permintaan_barang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_permintaan` (`kode_permintaan`),
  ADD KEY `idx_permintaan_work_order` (`work_order_id`),
  ADD KEY `idx_permintaan_mekanik` (`mekanik_id`);

--
-- Indeks untuk tabel `persetujuan_estimasi`
--
ALTER TABLE `persetujuan_estimasi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_persetujuan_estimasi` (`estimasi_id`),
  ADD KEY `fk_persetujuan_pelanggan` (`pelanggan_id`);

--
-- Indeks untuk tabel `reservasi`
--
ALTER TABLE `reservasi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_reservasi` (`kode_reservasi`),
  ADD KEY `idx_reservasi_pelanggan` (`pelanggan_id`),
  ADD KEY `idx_reservasi_slot_status` (`slot_reservasi_id`,`status`),
  ADD KEY `fk_reservasi_kendaraan` (`pelanggan_id`,`kendaraan_id`);

--
-- Indeks untuk tabel `slot_reservasi`
--
ALTER TABLE `slot_reservasi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_slot_jadwal` (`tanggal`,`waktu_mulai`,`waktu_selesai`);

--
-- Indeks untuk tabel `tindakan_servis`
--
ALTER TABLE `tindakan_servis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_tindakan_work_order` (`work_order_id`),
  ADD KEY `idx_tindakan_mekanik` (`mekanik_id`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_transaksi` (`kode_transaksi`),
  ADD UNIQUE KEY `uq_transaksi_work_order` (`work_order_id`),
  ADD KEY `idx_transaksi_pelanggan` (`pelanggan_id`),
  ADD KEY `idx_transaksi_tanggal` (`tanggal_transaksi`),
  ADD KEY `idx_transaksi_jenis` (`jenis_transaksi`),
  ADD KEY `fk_transaksi_pembuat` (`dibuat_oleh`);

--
-- Indeks untuk tabel `work_order`
--
ALTER TABLE `work_order`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_work_order` (`kode_work_order`),
  ADD UNIQUE KEY `uq_work_order_reservasi` (`reservasi_id`),
  ADD UNIQUE KEY `uq_work_order_antrean` (`antrean_id`),
  ADD KEY `idx_work_order_pelanggan` (`pelanggan_id`),
  ADD KEY `idx_work_order_kendaraan` (`kendaraan_id`),
  ADD KEY `idx_work_order_status` (`status`),
  ADD KEY `fk_work_order_kendaraan` (`pelanggan_id`,`kendaraan_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `antrean`
--
ALTER TABLE `antrean`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `barang`
--
ALTER TABLE `barang`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `berkas`
--
ALTER TABLE `berkas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `detail_estimasi`
--
ALTER TABLE `detail_estimasi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `detail_permintaan_barang`
--
ALTER TABLE `detail_permintaan_barang`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `estimasi_biaya`
--
ALTER TABLE `estimasi_biaya`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `gambar_barang`
--
ALTER TABLE `gambar_barang`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `invoice`
--
ALTER TABLE `invoice`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kategori_barang`
--
ALTER TABLE `kategori_barang`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kendaraan`
--
ALTER TABLE `kendaraan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kerusakan_tambahan`
--
ALTER TABLE `kerusakan_tambahan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kuitansi_pembayaran`
--
ALTER TABLE `kuitansi_pembayaran`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `layanan_servis`
--
ALTER TABLE `layanan_servis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pemeriksaan`
--
ALTER TABLE `pemeriksaan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pengaturan_sistem`
--
ALTER TABLE `pengaturan_sistem`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `penugasan_mekanik`
--
ALTER TABLE `penugasan_mekanik`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `peran`
--
ALTER TABLE `peran`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `pergerakan_stok`
--
ALTER TABLE `pergerakan_stok`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `permintaan_barang`
--
ALTER TABLE `permintaan_barang`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `persetujuan_estimasi`
--
ALTER TABLE `persetujuan_estimasi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `reservasi`
--
ALTER TABLE `reservasi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `slot_reservasi`
--
ALTER TABLE `slot_reservasi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `tindakan_servis`
--
ALTER TABLE `tindakan_servis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `work_order`
--
ALTER TABLE `work_order`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `antrean`
--
ALTER TABLE `antrean`
  ADD CONSTRAINT `fk_antrean_kendaraan` FOREIGN KEY (`pelanggan_id`,`kendaraan_id`) REFERENCES `kendaraan` (`pelanggan_id`, `id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_antrean_pelanggan` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_antrean_reservasi` FOREIGN KEY (`reservasi_id`) REFERENCES `reservasi` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `barang`
--
ALTER TABLE `barang`
  ADD CONSTRAINT `fk_barang_kategori` FOREIGN KEY (`kategori_barang_id`) REFERENCES `kategori_barang` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `berkas`
--
ALTER TABLE `berkas`
  ADD CONSTRAINT `fk_berkas_pengguna` FOREIGN KEY (`diunggah_oleh`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `detail_estimasi`
--
ALTER TABLE `detail_estimasi`
  ADD CONSTRAINT `fk_detail_estimasi` FOREIGN KEY (`estimasi_id`) REFERENCES `estimasi_biaya` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detail_estimasi_barang` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detail_estimasi_layanan` FOREIGN KEY (`layanan_servis_id`) REFERENCES `layanan_servis` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `detail_permintaan_barang`
--
ALTER TABLE `detail_permintaan_barang`
  ADD CONSTRAINT `fk_detail_barang` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detail_permintaan` FOREIGN KEY (`permintaan_barang_id`) REFERENCES `permintaan_barang` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD CONSTRAINT `fk_detail_transaksi` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detail_transaksi_barang` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detail_transaksi_layanan` FOREIGN KEY (`layanan_servis_id`) REFERENCES `layanan_servis` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `estimasi_biaya`
--
ALTER TABLE `estimasi_biaya`
  ADD CONSTRAINT `fk_estimasi_pembuat` FOREIGN KEY (`dibuat_oleh`) REFERENCES `pengguna` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_estimasi_work_order` FOREIGN KEY (`work_order_id`) REFERENCES `work_order` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `gambar_barang`
--
ALTER TABLE `gambar_barang`
  ADD CONSTRAINT `fk_gambar_barang` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_gambar_berkas` FOREIGN KEY (`berkas_id`) REFERENCES `berkas` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `invoice`
--
ALTER TABLE `invoice`
  ADD CONSTRAINT `fk_invoice_berkas` FOREIGN KEY (`berkas_id`) REFERENCES `berkas` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_invoice_transaksi` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  ADD CONSTRAINT `fk_karyawan_pengguna` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD CONSTRAINT `fk_kendaraan_pelanggan` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `kerusakan_tambahan`
--
ALTER TABLE `kerusakan_tambahan`
  ADD CONSTRAINT `fk_kerusakan_mekanik` FOREIGN KEY (`mekanik_id`) REFERENCES `karyawan` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kerusakan_work_order` FOREIGN KEY (`work_order_id`) REFERENCES `work_order` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `kuitansi_pembayaran`
--
ALTER TABLE `kuitansi_pembayaran`
  ADD CONSTRAINT `fk_kuitansi_berkas` FOREIGN KEY (`berkas_id`) REFERENCES `berkas` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kuitansi_pembayaran` FOREIGN KEY (`pembayaran_id`) REFERENCES `pembayaran` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD CONSTRAINT `fk_log_pengguna` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD CONSTRAINT `fk_pelanggan_pengguna` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_berkas` FOREIGN KEY (`bukti_pembayaran_berkas_id`) REFERENCES `berkas` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pembayaran_pencatat` FOREIGN KEY (`dicatat_oleh`) REFERENCES `pengguna` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pembayaran_transaksi` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pembayaran_verifikator` FOREIGN KEY (`diverifikasi_oleh`) REFERENCES `pengguna` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pemeriksaan`
--
ALTER TABLE `pemeriksaan`
  ADD CONSTRAINT `fk_pemeriksaan_mekanik` FOREIGN KEY (`mekanik_id`) REFERENCES `karyawan` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pemeriksaan_work_order` FOREIGN KEY (`work_order_id`) REFERENCES `work_order` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pengaturan_sistem`
--
ALTER TABLE `pengaturan_sistem`
  ADD CONSTRAINT `fk_pengaturan_pengguna` FOREIGN KEY (`diperbarui_oleh`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  ADD CONSTRAINT `fk_pengguna_peran` FOREIGN KEY (`peran_id`) REFERENCES `peran` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `penugasan_mekanik`
--
ALTER TABLE `penugasan_mekanik`
  ADD CONSTRAINT `fk_penugasan_karyawan` FOREIGN KEY (`karyawan_id`) REFERENCES `karyawan` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_penugasan_work_order` FOREIGN KEY (`work_order_id`) REFERENCES `work_order` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pergerakan_stok`
--
ALTER TABLE `pergerakan_stok`
  ADD CONSTRAINT `fk_pergerakan_barang` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pergerakan_pengguna` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pergerakan_verifikator` FOREIGN KEY (`pengguna_verifikasi_id`) REFERENCES `pengguna` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `permintaan_barang`
--
ALTER TABLE `permintaan_barang`
  ADD CONSTRAINT `fk_permintaan_mekanik` FOREIGN KEY (`mekanik_id`) REFERENCES `karyawan` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_permintaan_work_order` FOREIGN KEY (`work_order_id`) REFERENCES `work_order` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `persetujuan_estimasi`
--
ALTER TABLE `persetujuan_estimasi`
  ADD CONSTRAINT `fk_persetujuan_estimasi` FOREIGN KEY (`estimasi_id`) REFERENCES `estimasi_biaya` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_persetujuan_pelanggan` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `reservasi`
--
ALTER TABLE `reservasi`
  ADD CONSTRAINT `fk_reservasi_kendaraan` FOREIGN KEY (`pelanggan_id`,`kendaraan_id`) REFERENCES `kendaraan` (`pelanggan_id`, `id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reservasi_pelanggan` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reservasi_slot` FOREIGN KEY (`slot_reservasi_id`) REFERENCES `slot_reservasi` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tindakan_servis`
--
ALTER TABLE `tindakan_servis`
  ADD CONSTRAINT `fk_tindakan_mekanik` FOREIGN KEY (`mekanik_id`) REFERENCES `karyawan` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_tindakan_work_order` FOREIGN KEY (`work_order_id`) REFERENCES `work_order` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `fk_transaksi_pelanggan` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_transaksi_pembuat` FOREIGN KEY (`dibuat_oleh`) REFERENCES `pengguna` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_transaksi_work_order` FOREIGN KEY (`work_order_id`) REFERENCES `work_order` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `work_order`
--
ALTER TABLE `work_order`
  ADD CONSTRAINT `fk_work_order_antrean` FOREIGN KEY (`antrean_id`) REFERENCES `antrean` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_work_order_kendaraan` FOREIGN KEY (`pelanggan_id`,`kendaraan_id`) REFERENCES `kendaraan` (`pelanggan_id`, `id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_work_order_pelanggan` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_work_order_reservasi` FOREIGN KEY (`reservasi_id`) REFERENCES `reservasi` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
