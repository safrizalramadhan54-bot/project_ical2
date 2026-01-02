<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Roomservice extends CI_Controller {
    public function __construct() {
        parent::__construct();
        chek_session();
        $this->load->model('Model_roomservice');
    }

    public function index() {
        $data['record'] = $this->Model_roomservice->tampilkan()->result();
        $this->template->load('template','roomservice/list',$data);
    }

    public function tambah() {
        if(isset($_POST['submit'])){
            $data = [
                'nama_menu' => $this->input->post('nama_menu'),
                'harga'     => $this->input->post('harga'),
                'kategori'  => $this->input->post('kategori')
            ];
            $this->Model_roomservice->simpan($data);
            $this->session->set_flashdata('sukses','Menu berhasil ditambahkan!');
            redirect('roomservice');
        } else {
            $this->template->load('template','roomservice/tambah');
        }
    }

    public function edit($id) {
        if(isset($_POST['submit'])){
            $data = [
                'nama_menu' => $this->input->post('nama_menu'),
                'harga'     => $this->input->post('harga'),
                'kategori'  => $this->input->post('kategori')
            ];
            $this->Model_roomservice->update($data, $id);
            $this->session->set_flashdata('sukses','Menu berhasil diupdate!');
            redirect('roomservice');
        } else {
            $data['row'] = $this->Model_roomservice->get_one($id)->row_array();
            $this->template->load('template','roomservice/edit',$data);
        }
    }

    public function hapus($id) {
        $this->Model_roomservice->hapus($id);
        $this->session->set_flashdata('sukses','Menu berhasil dihapus!');
        redirect('roomservice');
    }
}