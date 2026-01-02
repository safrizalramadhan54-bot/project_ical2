<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH.'libraries/fpdf/fpdf.php';

class Laporan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        chek_session();
    }

    /* ===========================================================
                            HARIAN
       ===========================================================*/
    public function harian() {
        $tanggal = $this->input->get('tanggal') ?: date('Y-m-d');
        $data['tanggal'] = $tanggal;

        $data['record'] = $this->db->query(
            "SELECT r.kode_reservasi, t.nama_lengkap, k.nomor_kamar, 
                    m.nama_metode, p.jumlah_bayar, p.tgl_bayar
             FROM pembayaran p
             JOIN reservasi r ON p.id_reservasi = r.id_reservasi
             JOIN tamu t ON r.id_tamu = t.id_tamu
             LEFT JOIN kamar k ON r.id_kamar = k.id_kamar
             JOIN metode_pembayaran m ON p.id_metode = m.id_metode
             WHERE DATE(p.tgl_bayar)=? AND p.status='lunas'
             ORDER BY p.tgl_bayar DESC", [$tanggal]
        )->result();

        $data['total'] = $this->db->query(
            "SELECT COALESCE(SUM(jumlah_bayar),0) as tot
             FROM pembayaran
             WHERE DATE(tgl_bayar)=? AND status='lunas'", [$tanggal]
        )->row()->tot;

        if ($this->input->get('export') == 'pdf') {
            return $this->pdf_harian($data);
        }
        if ($this->input->get('export') == 'excel') {
            return $this->excel_harian($data);
        }

        $this->template->load('template','laporan/pendapatan_harian', $data);
    }

    /* ===========================================================
                            BULANAN (DETAIL TRANSAKSI)
       ===========================================================*/
    public function bulanan() {
        $bulan = $this->input->get('bulan') ?: date('Y-m');
        $data['bulan'] = $bulan;

        // Untuk view: summary per hari
        $data['summary'] = $this->db->query(
            "SELECT DATE(tgl_bayar) as tanggal, SUM(jumlah_bayar) as total_hari
             FROM pembayaran
             WHERE DATE_FORMAT(tgl_bayar,'%Y-%m')=? AND status='lunas'
             GROUP BY DATE(tgl_bayar)
             ORDER BY tanggal", [$bulan]
        )->result();

        // Untuk export PDF/Excel: detail transaksi
        $data['record'] = $this->db->query(
            "SELECT r.kode_reservasi, t.nama_lengkap, k.nomor_kamar, 
                    m.nama_metode, p.jumlah_bayar, p.tgl_bayar
             FROM pembayaran p
             JOIN reservasi r ON p.id_reservasi = r.id_reservasi
             JOIN tamu t ON r.id_tamu = t.id_tamu
             LEFT JOIN kamar k ON r.id_kamar = k.id_kamar
             JOIN metode_pembayaran m ON p.id_metode = m.id_metode
             WHERE DATE_FORMAT(p.tgl_bayar,'%Y-%m')=? AND p.status='lunas'
             ORDER BY p.tgl_bayar DESC", [$bulan]
        )->result();

        $data['total_bulan'] = $this->db->query(
            "SELECT COALESCE(SUM(jumlah_bayar),0) as tot
             FROM pembayaran
             WHERE DATE_FORMAT(tgl_bayar,'%Y-%m')=? AND status='lunas'", [$bulan]
        )->row()->tot;

        if ($this->input->get('export') == 'pdf') {
            return $this->pdf_bulanan($data);
        }
        if ($this->input->get('export') == 'excel') {
            return $this->excel_bulanan($data);
        }

        $this->template->load('template','laporan/pendapatan_bulanan', $data);
    }

    /* ===========================================================
                            PERIODE
       ===========================================================*/
    public function periode() {
        $data = ['dari'=>null, 'sampai'=>null, 'record'=>[], 'total'=>0];

        if ($this->input->post()) {
            $dari   = $this->input->post('dari');
            $sampai = $this->input->post('sampai');

            $data['dari']   = $dari;
            $data['sampai'] = $sampai;

            $data['record'] = $this->db->query(
                "SELECT r.kode_reservasi, t.nama_lengkap, k.nomor_kamar,
                        m.nama_metode, p.tgl_bayar, p.jumlah_bayar
                 FROM pembayaran p
                 JOIN reservasi r ON p.id_reservasi = r.id_reservasi
                 JOIN tamu t ON r.id_tamu = t.id_tamu
                 LEFT JOIN kamar k ON r.id_kamar = k.id_kamar
                 JOIN metode_pembayaran m ON p.id_metode = m.id_metode
                 WHERE p.tgl_bayar BETWEEN ? AND ?
                       AND p.status='lunas'
                 ORDER BY p.tgl_bayar",
                 [$dari.' 00:00:00', $sampai.' 23:59:59']
            )->result();

            $data['total'] = $this->db->query(
                "SELECT COALESCE(SUM(jumlah_bayar),0) as tot
                 FROM pembayaran 
                 WHERE tgl_bayar BETWEEN ? AND ? AND status='lunas'",
                 [$dari.' 00:00:00', $sampai.' 23:59:59']
            )->row()->tot;

            if ($this->input->post('export') == 'pdf') {
                return $this->pdf_periode($data);
            }
            if ($this->input->post('export') == 'excel') {
                return $this->excel_periode($data);
            }
        }

        $this->template->load('template','laporan/pendapatan_periode', $data);
    }

    /* ===========================================================
                        EXCEL EXPORT
       ===========================================================*/
    private function clear_buffer() {
        if (ob_get_length()) ob_end_clean();
    }

    private function excel_harian($d) {
        $this->clear_buffer();
        $filename = "Pendapatan_Harian_".$d['tanggal'].".xls";
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=$filename");

        echo "<table border='1'>
            <tr>
                <th>No</th><th>Kode</th><th>Nama</th><th>Kamar</th>
                <th>Metode</th><th>Jumlah</th><th>Tanggal</th>
            </tr>";

        $no=1;
        foreach ($d['record'] as $r) {
            echo "<tr>
                <td>$no</td>
                <td>$r->kode_reservasi</td>
                <td>$r->nama_lengkap</td>
                <td>$r->nomor_kamar</td>
                <td>$r->nama_metode</td>
                <td align='right'>".number_format($r->jumlah_bayar,0,',','.')."</td>
                <td>$r->tgl_bayar</td>
            </tr>";
            $no++;
        }

        echo "<tr><td colspan='5'><b>TOTAL</b></td><td align='right'><b>".number_format($d['total'],0,',','.')."</b></td><td></td></tr>";
        echo "</table>";
        exit;
    }

    private function excel_bulanan($d) {
        $this->clear_buffer();
        $filename = "Pendapatan_Bulanan_".$d['bulan'].".xls";
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=$filename");

        echo "<table border='1'>
            <tr>
                <th>No</th><th>Kode</th><th>Nama</th><th>Kamar</th>
                <th>Metode</th><th>Jumlah</th><th>Tanggal</th>
            </tr>";

        $no=1;
        foreach ($d['record'] as $r) {
            echo "<tr>
                <td>$no</td>
                <td>$r->kode_reservasi</td>
                <td>$r->nama_lengkap</td>
                <td>$r->nomor_kamar</td>
                <td>$r->nama_metode</td>
                <td align='right'>".number_format($r->jumlah_bayar,0,',','.')."</td>
                <td>$r->tgl_bayar</td>
            </tr>";
            $no++;
        }

        echo "<tr><td colspan='5'><b>TOTAL</b></td><td align='right'><b>".number_format($d['total_bulan'],0,',','.')."</b></td><td></td></tr>";
        echo "</table>";
        exit;
    }

    private function excel_periode($d) {
        $this->clear_buffer();
        $filename = "Pendapatan_Periode_".$d['dari']."_".$d['sampai'].".xls";
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=$filename");

        echo "<table border='1'>
            <tr>
                <th>No</th><th>Kode</th><th>Nama</th><th>Kamar</th>
                <th>Metode</th><th>Tanggal</th><th>Jumlah</th>
            </tr>";

        $no=1;
        foreach ($d['record'] as $r) {
            echo "<tr>
                <td>$no</td>
                <td>$r->kode_reservasi</td>
                <td>$r->nama_lengkap</td>
                <td>$r->nomor_kamar</td>
                <td>$r->nama_metode</td>
                <td>$r->tgl_bayar</td>
                <td align='right'>".number_format($r->jumlah_bayar,0,',','.')."</td>
            </tr>";
            $no++;
        }

        echo "<tr><td colspan='6'><b>TOTAL</b></td><td align='right'><b>".number_format($d['total'],0,',','.')."</b></td></tr>";
        echo "</table>";
        exit;
    }

    /* ===========================================================
                        PDF EXPORT (RAPIII!)
       ===========================================================*/

    private function pdf_header($pdf, $title) {
        $pdf->SetFont('Arial','B',16);
        $pdf->Cell(0,10,$title,0,1,'C');
        $pdf->Ln(5);
    }

    private function pdf_harian($d) {
        $pdf = new FPDF('P','mm','A4');
        $pdf->AddPage();
        $this->pdf_header($pdf, "Laporan Pendapatan Harian (".date('d-m-Y', strtotime($d['tanggal'])).")");

        // Header tabel
        $pdf->SetFont('Arial','B',10);
        $pdf->Cell(10, 8, 'No', 1, 0, 'C');
        $pdf->Cell(40, 8, 'Kode', 1, 0, 'C');
        $pdf->Cell(50, 8, 'Nama', 1, 0, 'C');
        $pdf->Cell(20, 8, 'Kamar', 1, 0, 'C');
        $pdf->Cell(30, 8, 'Metode', 1, 0, 'C');
        $pdf->Cell(30, 8, 'Jumlah', 1, 0, 'C');
        $pdf->Cell(30, 8, 'Tanggal', 1, 0, 'C');
        $pdf->Ln();

        // Isi tabel
        $pdf->SetFont('Arial','',10);
        $no = 1;
        foreach ($d['record'] as $r) {
            $pdf->Cell(10, 7, $no++, 1, 0, 'C');
            $pdf->Cell(40, 7, $r->kode_reservasi, 1);
            $pdf->Cell(50, 7, $r->nama_lengkap, 1);
            $pdf->Cell(20, 7, $r->nomor_kamar ?: '-', 1, 0, 'C');
            $pdf->Cell(30, 7, $r->nama_metode, 1, 0, 'C');
            $pdf->Cell(30, 7, number_format($r->jumlah_bayar,0,',','.'), 1, 0, 'R');
            $pdf->Cell(30, 7, date('d-m-Y H:i', strtotime($r->tgl_bayar)), 1, 0, 'C');
            $pdf->Ln();
        }

        // Total
        $pdf->SetFont('Arial','B',11);
        $pdf->Cell(180, 8, 'TOTAL', 1, 0, 'R');
        $pdf->Cell(30, 8, number_format($d['total'],0,',','.'), 1, 0, 'R');

        $pdf->Output("D", "Laporan_Pendapatan_Harian_".$d['tanggal'].".pdf");
    }

    private function pdf_bulanan($d) {
        $pdf = new FPDF('P','mm','A4');
        $pdf->AddPage();
        $this->pdf_header($pdf, "Laporan Pendapatan Bulanan (".date('F Y', strtotime($d['bulan'].'-01')).")");

        // Header tabel (sama seperti harian)
        $pdf->SetFont('Arial','B',10);
        $pdf->Cell(10, 8, 'No', 1, 0, 'C');
        $pdf->Cell(40, 8, 'Kode', 1, 0, 'C');
        $pdf->Cell(50, 8, 'Nama', 1, 0, 'C');
        $pdf->Cell(20, 8, 'Kamar', 1, 0, 'C');
        $pdf->Cell(30, 8, 'Metode', 1, 0, 'C');
        $pdf->Cell(30, 8, 'Jumlah', 1, 0, 'C');
        $pdf->Cell(30, 8, 'Tanggal', 1, 0, 'C');
        $pdf->Ln();

        // Isi
        $pdf->SetFont('Arial','',10);
        $no = 1;
        foreach ($d['record'] as $r) {
            $pdf->Cell(10, 7, $no++, 1, 0, 'C');
            $pdf->Cell(40, 7, $r->kode_reservasi, 1);
            $pdf->Cell(50, 7, $r->nama_lengkap, 1);
            $pdf->Cell(20, 7, $r->nomor_kamar ?: '-', 1, 0, 'C');
            $pdf->Cell(30, 7, $r->nama_metode, 1, 0, 'C');
            $pdf->Cell(30, 7, number_format($r->jumlah_bayar,0,',','.'), 1, 0, 'R');
            $pdf->Cell(30, 7, date('d-m-Y H:i', strtotime($r->tgl_bayar)), 1, 0, 'C');
            $pdf->Ln();
        }

        // Total
        $pdf->SetFont('Arial','B',11);
        $pdf->Cell(180, 8, 'TOTAL', 1, 0, 'R');
        $pdf->Cell(30, 8, number_format($d['total_bulan'],0,',','.'), 1, 0, 'R');

        $pdf->Output("D", "Laporan_Pendapatan_Bulanan_".$d['bulan'].".pdf");
    }

    private function pdf_periode($d) {
        $pdf = new FPDF('P','mm','A4');
        $pdf->AddPage();

        $this->pdf_header($pdf, "Laporan Pendapatan Periode (".$d['dari']." s/d ".$d['sampai'].")");

        $pdf->SetFont('Arial','B',10);
        $pdf->Cell(10, 8, 'No', 1, 0, 'C');
        $pdf->Cell(40, 8, 'Kode', 1, 0, 'C');
        $pdf->Cell(50, 8, 'Nama', 1, 0, 'C');
        $pdf->Cell(20, 8, 'Kamar', 1, 0, 'C');
        $pdf->Cell(30, 8, 'Metode', 1, 0, 'C');
        $pdf->Cell(30, 8, 'Tanggal', 1, 0, 'C');
        $pdf->Cell(30, 8, 'Jumlah', 1, 0, 'C');
        $pdf->Ln();

        $pdf->SetFont('Arial','',10);
        $no = 1;
        foreach ($d['record'] as $r) {
            $pdf->Cell(10, 7, $no++, 1, 0, 'C');
            $pdf->Cell(40, 7, $r->kode_reservasi, 1);
            $pdf->Cell(50, 7, $r->nama_lengkap, 1);
            $pdf->Cell(20, 7, $r->nomor_kamar ?: '-', 1, 0, 'C');
            $pdf->Cell(30, 7, $r->nama_metode, 1, 0, 'C');
            $pdf->Cell(30, 7, date('d-m-Y H:i', strtotime($r->tgl_bayar)), 1, 0, 'C');
            $pdf->Cell(30, 7, number_format($r->jumlah_bayar,0,',','.'), 1, 0, 'R');
            $pdf->Ln();
        }

        $pdf->SetFont('Arial','B',11);
        $pdf->Cell(180, 8, 'TOTAL', 1, 0, 'R');
        $pdf->Cell(30, 8, number_format($d['total'],0,',','.'), 1, 0, 'R');

        $pdf->Output("D", "Laporan_Periode_".$d['dari']."_".$d['sampai'].".pdf");
    }

}