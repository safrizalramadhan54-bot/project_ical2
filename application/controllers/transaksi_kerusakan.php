<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi_kerusakan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        chek_session();
        $this->load->library('upload');
    }

    // ================== LIST DATA ==================
    public function index() {
        $this->db->select('
            t.*, 
            k.nomor_kamar, 
            kat.nama_kategori, 
            p.nama as nama_petugas
        ');
        $this->db->from('transaksi_kerusakan t');
        $this->db->join('kamar k', 'k.id_kamar = t.id_kamar', 'left');
        $this->db->join('kategori_kerusakan kat', 'kat.id_kategori = t.id_kategori', 'left');
        $this->db->join('petugas_housekeeping p', 'p.id_petugas = t.id_petugas', 'left');
        $this->db->order_by('t.id_transaksi', 'DESC');
        $data['record'] = $this->db->get()->result();

        $this->template->load('template', 'transaksi_kerusakan/list', $data);
    }

    // ================== TAMBAH ==================
    public function tambah() {
        if ($this->input->post()) {

            $foto = null;

            if (!empty($_FILES['foto']['name'])) {
                $config['upload_path']   = './upload/kerusakan/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['max_size']      = 5120;
                $config['file_name']     = 'kerusakan_' . time() . '_' . rand(100,999);
                $this->upload->initialize($config);

                if ($this->upload->do_upload('foto')) {
                    $upload = $this->upload->data();
                    $foto = $upload['file_name'];
                } else {
                    $this->session->set_flashdata('error', $this->upload->display_errors());
                    redirect('transaksi_kerusakan/tambah');
                }
            }

            $this->db->insert('transaksi_kerusakan', [
                'id_kamar'     => $this->input->post('id_kamar'),
                'id_kategori'  => $this->input->post('id_kategori'),
                'nama_barang'  => $this->input->post('nama_barang'),
                'jumlah'       => $this->input->post('jumlah') ?: 1,
                'foto'         => $foto,
                'status'       => 'laporan_baru',
                'tanggal'      => date('Y-m-d'),
                'total_biaya'  => NULL
            ]);

            $this->session->set_flashdata('sukses', 'Laporan kerusakan berhasil dikirim!');
            redirect('transaksi_kerusakan');
        }

        $data['kamar']    = $this->db->get('kamar')->result();
        $data['kategori'] = $this->db->get('kategori_kerusakan')->result();
        $this->template->load('template', 'transaksi_kerusakan/tambah', $data);
    }

    // ================== EDIT ==================
    public function edit($id = null) {
        if (!$id) redirect('transaksi_kerusakan');

        if ($this->input->post()) {

            $data = [
                'id_kamar'    => $this->input->post('id_kamar'),
                'id_kategori' => $this->input->post('id_kategori'),
                'nama_barang' => $this->input->post('nama_barang'),
                'jumlah'      => $this->input->post('jumlah') ?: 1,
                'id_petugas'  => $this->input->post('id_petugas') ?: null,
                'status'      => $this->input->post('status'),
                'total_biaya' => $this->input->post('total_biaya')
                    ? str_replace(['.', ','], '', $this->input->post('total_biaya'))
                    : NULL
            ];

            if ($data['status'] === 'sudah_diperbaiki') {
                $data['tanggal_selesai'] = date('Y-m-d');
            }

            if (!empty($_FILES['foto_perbaikan']['name'])) {
                $config['upload_path']   = './upload/kerusakan/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['max_size']      = 5120;
                $config['file_name']     = 'perbaikan_' . time() . '_' . rand(100,999);
                $this->upload->initialize($config);

                if ($this->upload->do_upload('foto_perbaikan')) {
                    $upload = $this->upload->data();
                    $data['foto_perbaikan'] = $upload['file_name'];
                }
            }

            $this->db->where('id_transaksi', $id)->update('transaksi_kerusakan', $data);
            $this->session->set_flashdata('sukses', 'Data perbaikan berhasil diperbarui!');
            redirect('transaksi_kerusakan');
        }

        $data['row']      = $this->db->get_where('transaksi_kerusakan', ['id_transaksi' => $id])->row();
        $data['kamar']    = $this->db->get('kamar')->result();
        $data['kategori'] = $this->db->get('kategori_kerusakan')->result();
        $data['petugas']  = $this->db->get('petugas_housekeeping')->result();

        $this->template->load('template', 'transaksi_kerusakan/edit', $data);
    }

    // ================== HAPUS ==================
    public function hapus($id = null) {
        if (!$id) redirect('transaksi_kerusakan');

        $row = $this->db->get_where('transaksi_kerusakan', ['id_transaksi' => $id])->row();
        if ($row) {
            if ($row->foto && file_exists('./upload/kerusakan/'.$row->foto)) {
                unlink('./upload/kerusakan/'.$row->foto);
            }
            if ($row->foto_perbaikan && file_exists('./upload/kerusakan/'.$row->foto_perbaikan)) {
                unlink('./upload/kerusakan/'.$row->foto_perbaikan);
            }
        }

        $this->db->delete('transaksi_kerusakan', ['id_transaksi' => $id]);
        $this->session->set_flashdata('sukses', 'Data berhasil dihapus!');
        redirect('transaksi_kerusakan');
    }
}
