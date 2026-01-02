<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Petugas extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Model_petugas');
    }

    public function index() {
        $data['record'] = $this->Model_petugas->tampilkan()->result();
        $this->template->load('template', 'petugas/list', $data);
    }

    public function tambah() {
        if(isset($_POST['submit'])) {

            $data = [
                'nama'  => $this->input->post('nama'),
                'shift' => $this->input->post('shift')
            ];

            $this->Model_petugas->simpan($data);

            // FIX: tambahkan notifikasi
            $this->session->set_flashdata('sukses', 'Petugas berhasil ditambahkan!');
            redirect('petugas');

        } else {
            $this->template->load('template', 'petugas/tambah');
        }
    }

    public function edit($id) {
        if(isset($_POST['submit'])) {

            $data = [
                'nama'  => $this->input->post('nama'),
                'shift' => $this->input->post('shift')
            ];

            $this->Model_petugas->update($data, $id);

            // FIX: tambahkan notifikasi
            $this->session->set_flashdata('sukses', 'Data petugas berhasil diupdate!');
            redirect('petugas');

        } else {
            $data['row'] = $this->Model_petugas->get_one($id)->row_array();
            $this->template->load('template', 'petugas/edit', $data);
        }
    }

    public function hapus($id) {
        $this->Model_petugas->hapus($id);

        // FIX: tambahkan notifikasi
        $this->session->set_flashdata('sukses', 'Petugas berhasil dihapus!');
        redirect('petugas');
    }
}
