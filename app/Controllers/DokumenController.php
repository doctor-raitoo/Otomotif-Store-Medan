<?php

namespace App\Controllers;

use App\Libraries\PdfGenerator;
use App\Models\BerkasModel;
use App\Models\InvoiceModel;
use App\Models\KuitansiPembayaranModel;
use App\Repositories\TransaksiRepository;

class DokumenController extends BaseController
{
    public function invoicePdf(int $invoiceId)
    {
        $inv = (new InvoiceModel())->find($invoiceId);
        if (! $inv) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Invoice tidak ditemukan.');
        }

        $detail = (new TransaksiRepository())->findDetail((int) $inv['transaksi_id']);
        if (current_peran_id() === 1 && (int) $detail['pelanggan_id'] !== current_pelanggan_id()) {
            return $this->response->setStatusCode(403)->setBody('Akses ditolak.');
        }

        return (new PdfGenerator())->stream('pdf/invoice_pdf', [
            'invoice' => $inv,
            'trx'     => $detail,
        ], $inv['nomor_invoice'] . '.pdf');
    }

    public function kuitansiPdf(int $kuitansiId)
    {
        $kwt = (new KuitansiPembayaranModel())->find($kuitansiId);
        if (! $kwt) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kuitansi tidak ditemukan.');
        }

        $db = \Config\Database::connect();
        $pembayaran = $db->table('pembayaran pb')
            ->select('pb.*, t.kode_transaksi, t.pelanggan_id, t.total_tagihan, p.nama AS nama_pelanggan')
            ->join('transaksi t', 't.id = pb.transaksi_id')
            ->join('pelanggan pl', 'pl.id = t.pelanggan_id', 'left')
            ->join('pengguna p', 'p.id = pl.pengguna_id', 'left')
            ->where('pb.id', (int) $kwt['pembayaran_id'])
            ->get()
            ->getRowArray();

        if (current_peran_id() === 1 && (int) $pembayaran['pelanggan_id'] !== current_pelanggan_id()) {
            return $this->response->setStatusCode(403)->setBody('Akses ditolak.');
        }

        return (new PdfGenerator())->stream('pdf/kuitansi_pdf', [
            'kuitansi'   => $kwt,
            'pembayaran' => $pembayaran,
        ], $kwt['nomor_kuitansi'] . '.pdf');
    }

    public function viewBerkas(int $berkasId)
    {
        $berkas = (new BerkasModel())->find($berkasId);
        if (! $berkas) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $fullPath = WRITEPATH . $berkas['lokasi_berkas'];
        if (! is_file($fullPath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        return $this->response
            ->setHeader('Content-Type', mime_content_type($fullPath) ?: 'application/octet-stream')
            ->setBody(file_get_contents($fullPath));
    }
}
