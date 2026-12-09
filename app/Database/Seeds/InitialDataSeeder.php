<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialDataSeeder extends Seeder
{
    public function run()
    {
        $db = $this->db;
        $db->transBegin();

        try {
            // 1. Pastikan 4 peran ada
            $roles = [
                ['id' => 1, 'nama_peran' => 'PELANGGAN', 'keterangan' => 'Pengguna yang menggunakan layanan bengkel'],
                ['id' => 2, 'nama_peran' => 'PEMILIK', 'keterangan' => 'Pemilik bengkel'],
                ['id' => 3, 'nama_peran' => 'MEKANIK', 'keterangan' => 'Karyawan yang menangani pekerjaan servis'],
                ['id' => 4, 'nama_peran' => 'KASIR_ADMIN', 'keterangan' => 'Karyawan yang mengelola operasional dan transaksi'],
            ];
            foreach ($roles as $r) {
                $exists = $db->table('peran')->where('id', $r['id'])->get()->getRowArray();
                if (! $exists) {
                    $db->table('peran')->insert($r);
                }
            }

            // 2. Pengaturan Sistem
            $settings = [
                ['nama_pengaturan' => 'nama_bengkel', 'nilai_pengaturan' => 'Otomotif Store Medan', 'deskripsi' => 'Nama resmi bengkel'],
                ['nama_pengaturan' => 'alamat_bengkel', 'nilai_pengaturan' => 'Jl. Jamin Ginting No. 142, Medan', 'deskripsi' => 'Alamat operasional bengkel'],
                ['nama_pengaturan' => 'telepon_bengkel', 'nilai_pengaturan' => '061-8214567', 'deskripsi' => 'Nomor telepon bengkel'],
                ['nama_pengaturan' => 'kapasitas_slot_default', 'nilai_pengaturan' => '4', 'deskripsi' => 'Kapasitas default per slot reservasi'],
            ];
            foreach ($settings as $s) {
                if (! $db->table('pengaturan_sistem')->where('nama_pengaturan', $s['nama_pengaturan'])->get()->getRowArray()) {
                    $db->table('pengaturan_sistem')->insert($s);
                }
            }

            // 3. 4 Akun Uji Utama (password: password123)
            $hash = password_hash('password123', PASSWORD_ARGON2ID);
            $users = [
                [
                    'peran_id' => 1, 'nama' => 'Budi Santoso', 'email' => 'pelanggan@otomotif.test',
                    'nomor_telepon' => '081260001001', 'kata_sandi' => $hash, 'status_aktif' => 1,
                    'profile_type' => 'pelanggan', 'kode' => 'PLG-0001', 'extra' => 'Jl. Setia Budi No. 45, Medan',
                ],
                [
                    'peran_id' => 2, 'nama' => 'Hendri Tanjung', 'email' => 'pemilik@otomotif.test',
                    'nomor_telepon' => '081260001002', 'kata_sandi' => $hash, 'status_aktif' => 1,
                    'profile_type' => 'karyawan', 'kode' => 'KRY-0001', 'extra' => 'Pemilik Usaha',
                ],
                [
                    'peran_id' => 3, 'nama' => 'Rudi Hartono', 'email' => 'mekanik@otomotif.test',
                    'nomor_telepon' => '081260001003', 'kata_sandi' => $hash, 'status_aktif' => 1,
                    'profile_type' => 'karyawan', 'kode' => 'KRY-0002', 'extra' => 'Mesin & CVT Matic',
                ],
                [
                    'peran_id' => 4, 'nama' => 'Sari Lubis', 'email' => 'admin@otomotif.test',
                    'nomor_telepon' => '081260001004', 'kata_sandi' => $hash, 'status_aktif' => 1,
                    'profile_type' => 'karyawan', 'kode' => 'KRY-0003', 'extra' => 'Kasir & Administrasi',
                ],
                [
                    'peran_id' => 3, 'nama' => 'Dedi Saragih', 'email' => 'dedi.mekanik@otomotif.test',
                    'nomor_telepon' => '081260001005', 'kata_sandi' => $hash, 'status_aktif' => 1,
                    'profile_type' => 'karyawan', 'kode' => 'KRY-0004', 'extra' => 'Kelistrikan & Injeksi',
                ],
            ];

            $adminPenggunaId = null;
            $pelangganId = null;

            foreach ($users as $u) {
                $existing = $db->table('pengguna')->where('email', $u['email'])->get()->getRowArray();
                if (! $existing) {
                    $db->table('pengguna')->insert([
                        'peran_id'      => $u['peran_id'],
                        'nama'          => $u['nama'],
                        'email'         => $u['email'],
                        'nomor_telepon' => $u['nomor_telepon'],
                        'kata_sandi'    => $u['kata_sandi'],
                        'status_aktif'  => $u['status_aktif'],
                    ]);
                    $uid = (int) $db->insertID();
                    if ($u['profile_type'] === 'pelanggan') {
                        $db->table('pelanggan')->insert([
                            'pengguna_id'    => $uid,
                            'kode_pelanggan' => $u['kode'],
                            'alamat'         => $u['extra'],
                        ]);
                        $pelangganId = (int) $db->insertID();
                    } else {
                        $db->table('karyawan')->insert([
                            'pengguna_id'   => $uid,
                            'kode_karyawan' => $u['kode'],
                            'spesialisasi'  => $u['extra'],
                        ]);
                    }
                    if ($u['email'] === 'admin@otomotif.test') {
                        $adminPenggunaId = $uid;
                    }
                } else {
                    $uid = (int) $existing['id'];
                    if ($u['email'] === 'admin@otomotif.test') {
                        $adminPenggunaId = $uid;
                    }
                    if ($u['email'] === 'pelanggan@otomotif.test') {
                        $plg = $db->table('pelanggan')->where('pengguna_id', $uid)->get()->getRowArray();
                        $pelangganId = $plg ? (int) $plg['id'] : null;
                    }
                }
            }

            // 4. Kendaraan awal untuk Budi Santoso
            if ($pelangganId) {
                $vehicles = [
                    [
                        'pelanggan_id' => $pelangganId, 'nomor_polisi' => 'BK 4521 AB',
                        'merek' => 'Honda', 'model' => 'Vario 150', 'tahun_produksi' => 2021,
                        'warna' => 'Hitam Doff', 'jenis_transmisi' => 'Matic',
                    ],
                    [
                        'pelanggan_id' => $pelangganId, 'nomor_polisi' => 'BK 8830 CD',
                        'merek' => 'Toyota', 'model' => 'Avanza', 'tahun_produksi' => 2019,
                        'warna' => 'Putih', 'jenis_transmisi' => 'Manual',
                    ],
                ];
                foreach ($vehicles as $v) {
                    if (! $db->table('kendaraan')->where('nomor_polisi', $v['nomor_polisi'])->get()->getRowArray()) {
                        $db->table('kendaraan')->insert($v);
                    }
                }
            }

            // 5. Kategori Barang
            $categories = [
                ['nama_kategori' => 'Oli & Pelumas', 'deskripsi' => 'Oli mesin motor, mobil, dan gardan'],
                ['nama_kategori' => 'Sistem Rem & Kaki', 'deskripsi' => 'Kampas rem, cakram, dan suspensi'],
                ['nama_kategori' => 'CVT & Transmisi', 'deskripsi' => 'Roller, V-Belt, dan kampas ganda'],
                ['nama_kategori' => 'Helm & Riding Gear', 'deskripsi' => 'Helm dan perlengkapan berkendara'],
                ['nama_kategori' => 'Aksesoris Kendaraan', 'deskripsi' => 'Cover motor, karpet mobil, dan aksesoris'],
            ];
            $catMap = [];
            foreach ($categories as $c) {
                $row = $db->table('kategori_barang')->where('nama_kategori', $c['nama_kategori'])->get()->getRowArray();
                if (! $row) {
                    $db->table('kategori_barang')->insert($c);
                    $catMap[$c['nama_kategori']] = (int) $db->insertID();
                } else {
                    $catMap[$c['nama_kategori']] = (int) $row['id'];
                }
            }

            // 6. Layanan Servis
            $services = [
                ['kode_layanan' => 'SRV-001', 'nama_layanan' => 'Ganti Oli & Filter Oli', 'deskripsi' => 'Penggantian oli mesin dan pembersihan/penggantian filter oli', 'harga_standar' => 45000, 'status_aktif' => 1],
                ['kode_layanan' => 'SRV-002', 'nama_layanan' => 'Servis Berkala / Tune-Up', 'deskripsi' => 'Pemeriksaan menyeluruh mesin, busi, injeksi/karburator, dan filter udara', 'harga_standar' => 95000, 'status_aktif' => 1],
                ['kode_layanan' => 'SRV-003', 'nama_layanan' => 'Servis Rem Depan & Belakang', 'deskripsi' => 'Pembersihan kaliper dan penggantian kampas rem', 'harga_standar' => 50000, 'status_aktif' => 1],
                ['kode_layanan' => 'SRV-004', 'nama_layanan' => 'Servis CVT Matic Lengkap', 'deskripsi' => 'Bongkar pasang, pembersihan rumah CVT, dan pelumasan pulley', 'harga_standar' => 75000, 'status_aktif' => 1],
                ['kode_layanan' => 'SRV-005', 'nama_layanan' => 'Pengecekan Kelistrikan & Aki', 'deskripsi' => 'Diagnosa sistem pengisian, aki, dan lampu', 'harga_standar' => 60000, 'status_aktif' => 1],
            ];
            foreach ($services as $srv) {
                if (! $db->table('layanan_servis')->where('kode_layanan', $srv['kode_layanan'])->get()->getRowArray()) {
                    $db->table('layanan_servis')->insert($srv);
                }
            }

            // 7. Barang (Suku Cadang & Aksesoris)
            $items = [
                [
                    'kategori_barang_id' => $catMap['Oli & Pelumas'], 'kode_barang' => 'SP-001',
                    'nama_barang' => 'Oli Mesin Matic 0.8L MPX2', 'jenis_barang' => 'SUKU_CADANG',
                    'merek' => 'AHM Oil', 'deskripsi' => 'Oli resmi motor matic 0.8 liter',
                    'harga_beli' => 48000, 'harga_jual' => 65000, 'stok_saat_ini' => 35, 'stok_dialokasikan' => 0,
                    'stok_minimum' => 10, 'status_aktif' => 1, 'tampil_di_katalog' => 1,
                ],
                [
                    'kategori_barang_id' => $catMap['Oli & Pelumas'], 'kode_barang' => 'SP-002',
                    'nama_barang' => 'Filter Oli Mesin Standar', 'jenis_barang' => 'SUKU_CADANG',
                    'merek' => 'Honda Genuine', 'deskripsi' => 'Filter oli mesin presisi tinggi',
                    'harga_beli' => 22000, 'harga_jual' => 35000, 'stok_saat_ini' => 24, 'stok_dialokasikan' => 0,
                    'stok_minimum' => 8, 'status_aktif' => 1, 'tampil_di_katalog' => 0,
                ],
                [
                    'kategori_barang_id' => $catMap['Sistem Rem & Kaki'], 'kode_barang' => 'SP-003',
                    'nama_barang' => 'Kampas Rem Depan Cakram Vario', 'jenis_barang' => 'SUKU_CADANG',
                    'merek' => 'Nissin', 'deskripsi' => 'Kampas rem depan non-asbestos',
                    'harga_beli' => 45000, 'harga_jual' => 75000, 'stok_saat_ini' => 6, 'stok_dialokasikan' => 0,
                    'stok_minimum' => 8, 'status_aktif' => 1, 'tampil_di_katalog' => 0,
                ],
                [
                    'kategori_barang_id' => $catMap['CVT & Transmisi'], 'kode_barang' => 'SP-004',
                    'nama_barang' => 'Roller CVT Set Vario 150', 'jenis_barang' => 'SUKU_CADANG',
                    'merek' => 'Daytona', 'deskripsi' => 'Set 6 pcs roller CVT tahan panas',
                    'harga_beli' => 65000, 'harga_jual' => 95000, 'stok_saat_ini' => 14, 'stok_dialokasikan' => 0,
                    'stok_minimum' => 5, 'status_aktif' => 1, 'tampil_di_katalog' => 0,
                ],
                [
                    'kategori_barang_id' => $catMap['Helm & Riding Gear'], 'kode_barang' => 'AK-001',
                    'nama_barang' => 'Helm Full Face Hitam Doff', 'jenis_barang' => 'AKSESORIS',
                    'merek' => 'KYT', 'deskripsi' => 'Helm full face SNI double visor warna hitam doff',
                    'harga_beli' => 380000, 'harga_jual' => 485000, 'stok_saat_ini' => 10, 'stok_dialokasikan' => 0,
                    'stok_minimum' => 3, 'status_aktif' => 1, 'tampil_di_katalog' => 1,
                ],
                [
                    'kategori_barang_id' => $catMap['Aksesoris Kendaraan'], 'kode_barang' => 'AK-002',
                    'nama_barang' => 'Cover Motor Anti Air Premium', 'jenis_barang' => 'AKSESORIS',
                    'merek' => 'Urban', 'deskripsi' => 'Pelindung motor waterproof UV protection',
                    'harga_beli' => 80000, 'harga_jual' => 120000, 'stok_saat_ini' => 18, 'stok_dialokasikan' => 0,
                    'stok_minimum' => 5, 'status_aktif' => 1, 'tampil_di_katalog' => 1,
                ],
                [
                    'kategori_barang_id' => $catMap['Aksesoris Kendaraan'], 'kode_barang' => 'AK-003',
                    'nama_barang' => 'Karpet Mobil Universal 5D', 'jenis_barang' => 'AKSESORIS',
                    'merek' => 'Otoproject', 'deskripsi' => 'Karpet mobil anti slip mudah dibersihkan',
                    'harga_beli' => 195000, 'harga_jual' => 275000, 'stok_saat_ini' => 8, 'stok_dialokasikan' => 0,
                    'stok_minimum' => 3, 'status_aktif' => 1, 'tampil_di_katalog' => 1,
                ],
            ];
            foreach ($items as $item) {
                $row = $db->table('barang')->where('kode_barang', $item['kode_barang'])->get()->getRowArray();
                if (! $row) {
                    $db->table('barang')->insert($item);
                    $bid = (int) $db->insertID();
                    if ($adminPenggunaId) {
                        $db->table('pergerakan_stok')->insert([
                            'barang_id'        => $bid,
                            'jenis_pergerakan' => 'STOK_AWAL',
                            'jumlah'           => $item['stok_saat_ini'],
                            'stok_sebelum'     => 0,
                            'stok_sesudah'     => $item['stok_saat_ini'],
                            'referensi_tipe'   => 'SEEDER',
                            'pengguna_id'      => $adminPenggunaId,
                            'alasan'           => 'Stok awal sistem Otomotif Store Medan',
                        ]);
                    }
                }
            }

            // 8. Slot Reservasi 7 Hari ke Depan
            $timeSlots = [
                ['08:00:00', '09:00:00'],
                ['09:00:00', '10:00:00'],
                ['10:00:00', '11:00:00'],
                ['11:00:00', '12:00:00'],
                ['13:00:00', '14:00:00'],
                ['14:00:00', '15:00:00'],
            ];
            for ($d = 0; $d < 7; $d++) {
                $tgl = date('Y-m-d', strtotime("+{$d} days"));
                foreach ($timeSlots as $ts) {
                    $exists = $db->table('slot_reservasi')
                        ->where('tanggal', $tgl)
                        ->where('waktu_mulai', $ts[0])
                        ->where('waktu_selesai', $ts[1])
                        ->get()
                        ->getRowArray();
                    if (! $exists) {
                        $db->table('slot_reservasi')->insert([
                            'tanggal'       => $tgl,
                            'waktu_mulai'   => $ts[0],
                            'waktu_selesai' => $ts[1],
                            'kapasitas'     => 4,
                            'status_aktif'  => 1,
                        ]);
                    }
                }
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaction failed in InitialDataSeeder');
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }
}
