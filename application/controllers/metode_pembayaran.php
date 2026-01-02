<?php
class Metode_pembayaran extends CI_Controller {

    public function __construct() {
        parent::__construct();
        chek_session();
        $this->load->model('Model_metode_pembayaran');
    }

    public function index() {
        $data['record'] = $this->Model_metode_pembayaran->tampildata();
        $this->template->load('template','metode_pembayaran/lihat_data',$data);
    }

    public function post() {
        if (isset($_POST['submit'])) {

            $data = array(
                'nama_metode'      => $this->input->post('nama_metode'),
                'memerlukan_bukti' => $this->input->post('memerlukan_bukti') ? 1 : 0
            );

            $this->db->insert('metode_pembayaran', $data);

            $this->session->set_flashdata('sukses','Metode pembayaran berhasil ditambahkan!');
            redirect('metode_pembayaran');

        } else {
            $this->template->load('template','metode_pembayaran/form_input');
        }
    }

    public function edit($id) {

        // Ambil data berdasar ID
        $query = $this->Model_metode_pembayaran->get_one($id);

        if ($query->num_rows() == 0) {
            echo "DATA TIDAK DITEMUKAN!";
            exit;
        }

        $data['row'] = $query->row_array();

        // Jika tombol submit ditekan
        if (isset($_POST['submit'])) {

            $update = array(
                'nama_metode'      => $this->input->post('nama_metode'),
                'memerlukan_bukti' => $this->input->post('memerlukan_bukti') ? 1 : 0
            );

            $this->db->where('id_metode', $id);
            $this->db->update('metode_pembayaran', $update);

            $this->session->set_flashdata('sukses','Metode pembayaran berhasil diperbarui!');
            redirect('metode_pembayaran');
        }

        // Tampilkan form edit
        $this->template->load('template','metode_pembayaran/form_edit',$data);
    }

    public function delete($id) {
        $this->db->where('id_metode', $id);
        $this->db->delete('metode_pembayaran');

        $this->session->set_flashdata('sukses','Metode pembayaran berhasil dihapus!');
        redirect('metode_pembayaran');
    }
}
