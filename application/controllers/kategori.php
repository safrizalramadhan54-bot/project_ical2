<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Model_kategori');
    }

    public function index() {
        $data['record'] = $this->Model_kategori->tampilkan()->result();
        $this->template->load('template', 'kategori/list', $data);
    }

    public function tambah() {
        if(isset($_POST['submit'])) {
            $data = [
                'nama_kategori' => $this->input->post('nama_kategori')
            ];
            $this->Model_kategori->simpan($data);
            $this->session->set_flashdata('sukses', 'Kategori berhasil ditambahkan.');
            redirect('kategori');
        } else {
            $this->template->load('template', 'kategori/tambah');
        }
    }

    public function edit($id) {
        if(isset($_POST['submit'])) {
            $data = [
                'nama_kategori' => $this->input->post('nama_kategori')
            ];
            $this->Model_kategori->update($data, $id);
            $this->session->set_flashdata('sukses', 'Kategori berhasil diupdate.');
            redirect('kategori');
        } else {
            $data['row'] = $this->Model_kategori->get_one($id)->row_array();
            $this->template->load('template', 'kategori/edit', $data);
        }
    }

    public function hapus($id) {
        $this->Model_kategori->hapus($id);
        $this->session->set_flashdata('sukses', 'Kategori berhasil dihapus.');
        redirect('kategori');
    }
}
?>
