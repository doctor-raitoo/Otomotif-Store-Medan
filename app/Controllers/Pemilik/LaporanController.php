<?php

namespace App\Controllers\Pemilik;

use App\Controllers\BaseController;
use App\Libraries\PdfGenerator;
use App\Repositories\LaporanRepository;

class LaporanController extends BaseController
{
    public function __construct(protected LaporanRepository $repo = new LaporanRepository())
    {
    }

    public function pendapatan()
    {
        $start = (string) ($this->request->getGet('start') ?: date('Y-m-01'));
        $end = (string) ($this->request->getGet('end') ?: date('Y-m-d'));
        $metode = (string) ($this->request->getGet('metode') ?: 'SEMUA');

        $rows = $this->repo->getPendapatanVerified($start, $end, $metode);
        $total = array_sum(array_column($rows, 'jumlah_bayar'));
        $servis = array_sum(array_column(array_filter($rows, fn($r) => $r['jenis_transaksi'] === 'SERVIS'), 'jumlah_bayar'));
        $penjualan = $total - $servis;

        return view('pemilik/laporan_pendapatan', [
            'title'          => 'Laporan Pendapatan',
            'pageTitle'      => 'Laporan Pendapatan',
            'pageSubtitle'   => 'Hanya pembayaran yang sudah terverifikasi yang dihitung.',
            'activeMenu'     => 'pendapatan',
            'start'          => $start,
            'end'            => $end,
            'metode'         => $metode,
            'rows'           => $rows,
            'total'          => $total,
            'totalServis'    => $servis,
            'totalPenjualan' => $penjualan,
        ]);
    }

    public function servis()
    {
        $start = (string) ($this->request->getGet('start') ?: date('Y-m-01'));
        $end = (string) ($this->request->getGet('end') ?: date('Y-m-d'));

        return view('pemilik/laporan_servis', [
            'title'          => 'Laporan Pekerjaan Servis',
            'pageTitle'      => 'Laporan Pekerjaan Servis',
            'pageSubtitle'   => 'Rekapitulasi Work Order dan kinerja mekanik.',
            'activeMenu'     => 'servis',
            'start'          => $start,
            'end'            => $end,
            'rows'           => $this->repo->getLaporanServis($start, $end),
            'kinerjaMekanik' => $this->repo->getKinerjaMekanik(),
        ]);
    }

    public function persediaan()
    {
        $rows = $this->repo->getLaporanPersediaan();
        $nilaiPersediaan = 0.0;
        $menipis = 0;
        $habis = 0;
        foreach ($rows as $r) {
            $nilaiPersediaan += ((float) $r['harga_beli'] * (int) $r['stok_saat_ini']);
            if ((int) $r['stok_saat_ini'] <= 0) {
                $habis++;
            } elseif ((int) $r['stok_saat_ini'] <= (int) $r['stok_minimum']) {
                $menipis++;
            }
        }

        return view('pemilik/laporan_persediaan', [
            'title'           => 'Laporan Persediaan',
            'pageTitle'       => 'Laporan Persediaan Suku Cadang & Aksesoris',
            'pageSubtitle'    => 'Monitoring nilai persediaan, stok menipis, dan stok habis.',
            'activeMenu'      => 'persediaan',
            'rows'            => $rows,
            'nilaiPersediaan' => $nilaiPersediaan,
            'menipis'         => $menipis,
            'habis'           => $habis,
        ]);
    }

    public function eksporPdf(string $jenis)
    {
        $start = (string) ($this->request->getGet('start') ?: date('Y-m-01'));
        $end = (string) ($this->request->getGet('end') ?: date('Y-m-d'));
        $pdf = new PdfGenerator();

        return match ($jenis) {
            'pendapatan' => $pdf->stream('pdf/laporan_pendapatan_pdf', [
                'start' => $start,
                'end'   => $end,
                'rows'  => $this->repo->getPendapatanVerified($start, $end),
            ], "laporan-pendapatan-{$start}-{$end}.pdf"),
            'servis' => $pdf->stream('pdf/laporan_servis_pdf', [
                'start' => $start,
                'end'   => $end,
                'rows'  => $this->repo->getLaporanServis($start, $end),
            ], "laporan-servis-{$start}-{$end}.pdf"),
            'persediaan' => $pdf->stream('pdf/laporan_persediaan_pdf', [
                'rows' => $this->repo->getLaporanPersediaan(),
            ], 'laporan-persediaan-' . date('Y-m-d') . '.pdf'),
            default => throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(),
        };
    }
}
