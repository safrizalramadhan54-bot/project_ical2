<?php
class Tamu extends CI_Controller {
    public function __construct() {
        parent::__construct();
        chek_session();
        $this->load->model('Model_tamu');
    }

    public function index() {
        $data['record'] = $this->Model_tamu->tampil_data();
        $this->template->load('template','tamu/lihat_data',$data);
    }

    public function post() {
        if(isset($_POST['submit'])){
            $data = array(
                'nik_atau_passport' => $this->input->post('nik'),
                'nama_lengkap'      => $this->input->post('nama_lengkap'),
                'no_telepon'        => $this->input->post('no_telepon'),
                'email'             => $this->input->post('email')
            );

            $this->Model_tamu->post($data);
            $this->session->set_flashdata('sukses','Data tamu berhasil ditambahkan!');
            redirect('tamu');
        } else {
            $this->template->load('template','tamu/form_input');
        }
    }

    public function edit($id = null) {
        // Jika submit → proses update
        if(isset($_POST['submit'])){
            $id = $this->input->post('id');

            $data = array(
                'nik_atau_passport' => $this->input->post('nik'),
                'nama_lengkap'      => $this->input->post('nama_lengkap'),
                'no_telepon'        => $this->input->post('no_telepon'),
                'email'             => $this->input->post('email')
            );

            $this->Model_tamu->edit($data, $id);
            $this->session->set_flashdata('sukses','Data tamu berhasil diubah!');
            redirect('tamu');
        } 
        // Jika tidak submit → tampilkan form_edit
        else {
            $data['record'] = $this->Model_tamu->get_one($id);

            if (!$data['record']) {
                show_404(); // kalau ID tidak ditemukan
            }

            $this->template->load('template','tamu/form_edit',$data);
        }
    }

    public function delete($id) {
        $this->Model_tamu->delete($id);
        $this->session->set_flashdata('sukses','Data tamu berhasil dihapus!');
        redirect('tamu');
    }
}
