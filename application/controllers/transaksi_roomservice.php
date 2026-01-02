<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi_roomservice extends CI_Controller {

    public function __construct() {
        parent::__construct();
        chek_session();
        $this->load->model('Model_transaksi_roomservice');
    }

    // ================== LIST ==================
    public function index() {
        $data['record'] = $this->Model_transaksi_roomservice->tampilkan()->result();
        $this->template->load('template','transaksi_roomservice/list',$data);
    }

    // ================== TAMBAH ==================
    public function tambah() {

        // FORM SUBMIT (CI3)
        if ($this->input->post()) {

            $id_menu = $this->input->post('id_menu');
            $jumlah  = $this->input->post('jumlah');

            if (!$id_menu) {
                $this->session->set_flashdata('error','Menu belum dipilih!');
                redirect('transaksi_roomservice/tambah');
            }

            // GET DATA MENU
            $menu = $this->db->get_where('menu_roomservice', [
                'id_menu' => $id_menu
            ])->row();

            if (!$menu) {
                $this->session->set_flashdata('error','Data menu tidak ditemukan!');
                redirect('transaksi_roomservice/tambah');
            }

            // DATA DISIMPAN
            $data = [
                'id_kamar'  => $this->input->post('id_kamar') ?: null,
                'id_menu'   => $id_menu,
                'jumlah'    => $jumlah,
                'total'     => $menu->harga * $jumlah,
                'tgl_pesan' => date('Y-m-d H:i:s')
            ];

            $this->Model_transaksi_roomservice->simpan($data);

            $this->session->set_flashdata('sukses','Pesanan berhasil ditambahkan!');
            redirect('transaksi_roomservice');
        }

        // LOAD DATA DROPDOWN
        $data['menu']  = $this->db->get('menu_roomservice')->result();
        $data['kamar'] = $this->db->get('kamar')->result();

        $this->template->load('template','transaksi_roomservice/tambah',$data);
    }

    // ================== EDIT ==================
    public function edit($id) {

        if ($this->input->post()) {

            $id_menu = $this->input->post('id_menu');
            $jumlah  = $this->input->post('jumlah');

            if (!$id_menu) {
                $this->session->set_flashdata('error','Menu belum dipilih!');
                redirect('transaksi_roomservice/edit/'.$id);
            }

            $menu = $this->db->get_where('menu_roomservice', [
                'id_menu' => $id_menu
            ])->row();

            if (!$menu) {
                $this->session->set_flashdata('error','Menu tidak ditemukan!');
                redirect('transaksi_roomservice/edit/'.$id);
            }

            $data = [
                'id_kamar' => $this->input->post('id_kamar') ?: null,
                'id_menu'  => $id_menu,
                'jumlah'   => $jumlah,
                'total'    => $menu->harga * $jumlah
            ];

            $this->Model_transaksi_roomservice->update($data,$id);

            $this->session->set_flashdata('sukses','Pesanan berhasil diupdate!');
            redirect('transaksi_roomservice');
        }

        $data['row']   = $this->db->get_where('transaksi_roomservice', [
            'id_transaksi' => $id
        ])->row();

        $data['menu']  = $this->db->get('menu_roomservice')->result();
        $data['kamar'] = $this->db->get('kamar')->result();

        $this->template->load('template','transaksi_roomservice/edit',$data);
    }

    // ================== HAPUS ==================
    public function hapus($id) {
        $this->db->delete('transaksi_roomservice',['id_transaksi'=>$id]);
        $this->session->set_flashdata('sukses','Pesanan berhasil dihapus!');
        redirect('transaksi_roomservice');
    }
}
