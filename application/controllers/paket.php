<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Paket extends CI_Controller {

    public function __construct() {
        parent::__construct();
        chek_session();
        $this->load->model('Model_paket');
    }

    public function index() {
        $data['record'] = $this->Model_paket->tampildata();
        $this->template->load('template','paket/lihat_data',$data);
    }

    public function post() {
        if($this->input->post('submit')){

            $data = [
                'nama_paket'   => $this->input->post('nama_paket'),
                'jenis_paket'  => $this->input->post('jenis_paket'),
                'deskripsi'    => $this->input->post('deskripsi'),
                'harga_paket'  => $this->input->post('harga_paket'),
                'butuh_kamar'  => $this->input->post('butuh_kamar'),
                'durasi_hari'  => $this->input->post('durasi_hari'),
                'status'       => 'aktif'
            ];

            $this->db->insert('paket',$data);
            $this->session->set_flashdata('sukses','Paket berhasil ditambahkan!');
            redirect('paket');

        } else {
            $this->template->load('template','paket/form_input');
        }
    }

    public function edit($id) {
        if($this->input->post('submit')){

            $data = [
                'nama_paket'   => $this->input->post('nama_paket'),
                'jenis_paket'  => $this->input->post('jenis_paket'),
                'deskripsi'    => $this->input->post('deskripsi'),
                'harga_paket'  => $this->input->post('harga_paket'),
                'butuh_kamar'  => $this->input->post('butuh_kamar'),
                'durasi_hari'  => $this->input->post('durasi_hari'),
                'status'       => $this->input->post('status')
            ];

            $this->db->where('id_paket',$this->input->post('id'))->update('paket',$data);
            $this->session->set_flashdata('sukses','Paket berhasil diubah!');
            redirect('paket');

        } else {
            $data['record'] = $this->db->get_where('paket',['id_paket'=>$id])->row_array();
            $this->template->load('template','paket/form_edit',$data);
        }
    }

    public function delete($id) {
        $this->db->where('id_paket',$id)->delete('paket');
        $this->session->set_flashdata('sukses','Paket berhasil dihapus!');
        redirect('paket');
    }
}
