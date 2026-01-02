<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class HouseKeeping extends CI_Controller {

    public function index() {
        $this->db->select('h.*, k.nomor_kamar, p.nama AS nama_petugas, p.shift');
        $this->db->from('housekeeping h');
        $this->db->join('kamar k', 'k.id_kamar = h.id_kamar', 'left');
        $this->db->join('petugas_housekeeping p', 'p.id_petugas = h.id_petugas', 'left');
        $this->db->order_by('h.id_hk', 'DESC');
        $data['record'] = $this->db->get()->result();

        $this->template->load('template', 'housekeeping/list', $data);
    }

    public function tambah() {
        if ($_POST) {  // LANGSUNG CEK POST, GAK PAKE 'submit' lagi!
            $status = strtolower(trim($this->input->post('status')));
            if ($status == 'sedang' || $status == 'sedang dibersihkan') $status = 'sedang dibersihkan';
            elseif ($status == 'selesai' || $status == 'sudah dibersihkan') $status = 'sudah dibersihkan';
            else $status = 'perlu perbaikan';

            $this->db->insert('housekeeping', [
                'id_kamar'   => $this->input->post('id_kamar'),
                'id_petugas' => $this->input->post('id_petugas'),
                'status'     => $status,
                'keluhan'    => $this->input->post('keluhan'),
                'catatan'    => $this->input->post('catatan'),
                'tanggal'    => date('Y-m-d H:i:s')
            ]);

            $this->session->set_flashdata('sukses', 'Data berhasil disimpan!');
            redirect('HouseKeeping');
        }

        $data['kamar']   = $this->db->get('kamar')->result();
        $data['petugas'] = $this->db->get('petugas_housekeeping')->result();
        $this->template->load('template', 'housekeeping/tambah', $data);
    }

    public function edit($id) {
        if ($_POST) {  // SAMA: LANGSUNG CEK POST, GAK PERLU 'submit'
            $status = strtolower(trim($this->input->post('status')));
            if ($status == 'sedang' || $status == 'sedang dibersihkan') $status = 'sedang dibersihkan';
            elseif ($status == 'selesai' || $status == 'sudah dibersihkan') $status = 'sudah dibersihkan';
            else $status = 'perlu perbaikan';

            $this->db->where('id_hk', $id);
            $this->db->update('housekeeping', [
                'id_kamar'   => $this->input->post('id_kamar'),
                'id_petugas' => $this->input->post('id_petugas'),
                'status'     => $status,
                'keluhan'    => $this->input->post('keluhan'),
                'catatan'    => $this->input->post('catatan')
            ]);

            $this->session->set_flashdata('sukses', 'Data berhasil diupdate!');
            redirect('HouseKeeping');
        }

        $data['row']     = $this->db->get_where('housekeeping', ['id_hk' => $id])->row();
        $data['kamar']   = $this->db->get('kamar')->result();
        $data['petugas'] = $this->db->get('petugas_housekeeping')->result();
        $this->template->load('template', 'housekeeping/edit', $data);
    }

    public function hapus($id) {
        $this->db->delete('housekeeping', ['id_hk' => $id]);
        $this->session->set_flashdata('sukses', 'Data berhasil dihapus!');
        redirect('HouseKeeping');
    }
}