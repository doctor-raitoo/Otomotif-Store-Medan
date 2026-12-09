<?php

namespace App\Services;

use App\Repositories\LaporanRepository;

class LaporanService
{
    public function __construct(protected LaporanRepository $repo = new LaporanRepository())
    {
    }

    public function getOwnerDashboardData(): array
    {
        $startMonth = date('Y-m-01');
        $endMonth = date('Y-m-t');
        $payments = $this->repo->getPendapatanVerified($startMonth, $endMonth);

        $totalPendapatan = array_sum(array_column($payments, 'jumlah_bayar'));
        $servisBulanIni = count(array_filter(
            $this->repo->getLaporanServis($startMonth, $endMonth),
            fn($wo) => $wo['status'] === 'SELESAI'
        ));
        $avgServis = $servisBulanIni > 0 ? ($totalPendapatan / $servisBulanIni) : 0;

        $db = \Config\Database::connect();
        $pelangganBaru = $db->table('pelanggan')
            ->where('DATE(dibuat_pada) >=', $startMonth)
            ->countAllResults();

        $stokList = $this->repo->getLaporanPersediaan();
        $stokMenipis = count(array_filter($stokList, fn($b) => (int) $b['stok_saat_ini'] > 0 && (int) $b['stok_saat_ini'] <= (int) $b['stok_minimum']));
        $stokHabis = count(array_filter($stokList, fn($b) => (int) $b['stok_saat_ini'] <= 0));

        return [
            'totalPendapatan'    => $totalPendapatan,
            'servisSelesai'      => $servisBulanIni,
            'avgServis'          => $avgServis,
            'pelangganBaru'      => $pelangganBaru,
            'pendapatanBulanan'  => $this->repo->getPendapatanBulanan((int) date('Y')),
            'layananTerlaris'    => $this->repo->getLayananTerlaris(5),
            'kinerjaMekanik'     => $this->repo->getKinerjaMekanik(),
            'totalJenisBarang'   => count($stokList),
            'stokMenipis'        => $stokMenipis,
            'stokHabis'          => $stokHabis,
        ];
    }
}
