<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        chek_session();
    }

    public function index() {
        // Statistik dasar
        $data['tipe_kamar'] = $this->db->get('tipe_kamar')->num_rows();
        $data['total_kamar'] = $this->db->get('kamar')->num_rows();
        $data['total_tamu'] = $this->db->get('tamu')->num_rows();

        // Reservasi hari ini — PAKAI KOLOM YANG BENAR: tgl_reservasi
        $this->db->where('DATE(tgl_reservasi)', date('Y-m-d'));
        $data['reservasi_hari_ini'] = $this->db->get('reservasi')->num_rows();

        $this->template->load('template', 'dashboard', $data);
    }
}