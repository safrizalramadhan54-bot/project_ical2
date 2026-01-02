<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kamar extends CI_Controller {

    public function __construct() {
        parent::__construct();
        chek_session();
    }

    public function index() {
        // INI YANG WAJIB ADA: JOIN BIAR HARGA_MALAM KELUAR!
        $this->db->select('k.*, t.nama_tipe, t.harga_malam');
        $this->db->from('kamar k');
        $this->db->join('tipe_kamar t', 'k.id_tipe = t.id_tipe', 'left');
        $data['record'] = $this->db->get();

        $this->template->load('template', 'kamar/lihat_data', $data);
    }

    public function post() {
        if(isset($_POST['submit'])){
            $data = array(
                'nomor_kamar' => $this->input->post('nomor_kamar'),
                'id_tipe'     => $this->input->post('id_tipe'),
                'lantai'      => $this->input->post('lantai'),
                'status'      => $this->input->post('status')
            );
            $this->db->insert('kamar',$data);
            $this->session->set_flashdata('sukses','Kamar berhasil ditambahkan!');
            redirect('kamar');
        } else {
            $data['tipe_kamar'] = $this->db->get('tipe_kamar')->result();
            $this->template->load('template','kamar/form_input',$data);
        }
    }

    public function edit($id=null) {
        if(isset($_POST['submit'])){
            $data = array(
                'nomor_kamar' => $this->input->post('nomor_kamar'),
                'id_tipe'     => $this->input->post('id_tipe'),
                'lantai'      => $this->input->post('lantai'),
                'status'      => $this->input->post('status')
            );
            $this->db->where('id_kamar',$this->input->post('id'))->update('kamar',$data);
            $this->session->set_flashdata('sukses','Kamar berhasil diubah!');
            redirect('kamar');
        } else {
            $data['record'] = $this->db->get_where('kamar',array('id_kamar'=>$id))->row_array();
            $data['tipe_kamar'] = $this->db->get('tipe_kamar')->result();
            $this->template->load('template','kamar/form_edit',$data);
        }
    }

    public function delete($id) {
        $this->db->where('id_kamar',$id)->delete('kamar');
        $this->session->set_flashdata('sukses','Kamar berhasil dihapus!');
        redirect('kamar');
    }
}