<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tipe_kamar extends CI_Controller {

    public function __construct() {
        parent::__construct();
        chek_session();
    }

    public function index() {
        $data['record'] = $this->db->get('tipe_kamar');
        $this->template->load('template','tipe_kamar/lihat_data',$data);
    }

    public function post() {
        if(isset($_POST['submit'])){
            $data = array(
                'nama_tipe'       => $this->input->post('nama_tipe'),
                'harga_malam'     => $this->input->post('harga_malam'),
                'maks_dewasa'     => $this->input->post('maks_dewasa'),
                'maks_anakanak'   => $this->input->post('maks_anakanak'),
                'fasilitas'       => $this->input->post('fasilitas')
            );

            $this->db->insert('tipe_kamar',$data);
            $this->session->set_flashdata('sukses','Tipe kamar berhasil ditambahkan!');
            redirect('tipe_kamar');
        } else {
            $this->template->load('template','tipe_kamar/form_input');
        }
    }

    public function edit() {
        if(isset($_POST['submit'])){
            $id = $this->input->post('id');

            $data = array(
                'nama_tipe'       => $this->input->post('nama_tipe'),
                'harga_malam'     => $this->input->post('harga_malam'),
                'maks_dewasa'     => $this->input->post('maks_dewasa'),
                'maks_anakanak'   => $this->input->post('maks_anakanak'),
                'fasilitas'       => $this->input->post('fasilitas')
            );

            $this->db->where('id_tipe',$id)->update('tipe_kamar',$data);
            $this->session->set_flashdata('sukses','Tipe kamar berhasil diubah!');
            redirect('tipe_kamar');

        } else {
            $id = $this->uri->segment(3);
            $data['record'] = $this->db->get_where('tipe_kamar',array('id_tipe'=>$id))->row_array();
            $this->template->load('template','tipe_kamar/form_edit',$data);
        }
    }

    public function delete($id) {
        $this->db->where('id_tipe',$id)->delete('tipe_kamar');
        $this->session->set_flashdata('sukses','Tipe kamar berhasil dihapus!');
        redirect('tipe_kamar');
    }
}
