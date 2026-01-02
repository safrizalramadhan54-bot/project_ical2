<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran extends CI_Controller {

    public function __construct() {
        parent::__construct();
        chek_session();
    }

    public function index() {
        // QUERY YANG BENAR & LENGKAP – SEMUA FIELD ADA!
        $data['record'] = $this->db->query("
            SELECT 
                r.id_reservasi,
                r.kode_reservasi,
                r.tgl_checkin,
                r.tgl_checkout,
                r.total_harga,
                t.nama_lengkap,
                t.no_telepon,
                k.nomor_kamar,
                tk.nama_tipe,
                p.jumlah_bayar,
                p.status AS status_bayar,
                p.foto_bukti,
                m.nama_metode
            FROM reservasi r
            LEFT JOIN tamu t ON r.id_tamu = t.id_tamu
            LEFT JOIN kamar k ON r.id_kamar = k.id_kamar
            LEFT JOIN tipe_kamar tk ON k.id_tipe = tk.id_tipe
            LEFT JOIN pembayaran p ON r.id_reservasi = p.id_reservasi
            LEFT JOIN metode_pembayaran m ON p.id_metode = m.id_metode
            ORDER BY r.tgl_reservasi DESC
        ")->result();

        $this->template->load('template', 'pembayaran/daftar', $data);
    }
}