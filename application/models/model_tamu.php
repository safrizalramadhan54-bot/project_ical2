<?php
class Model_tamu extends CI_Model {

    // Ambil semua data tamu
    function tampil_data() {
        return $this->db->get('tamu');
    }

    // Tambah tamu baru
    function post($data) {
        $this->db->insert('tamu', $data);
    }

    // Ambil satu data berdasarkan ID
    function get_one($id) {
        return $this->db->get_where('tamu', ['id_tamu' => $id])->row_array();
    }

    // Update data tamu
    function edit($data, $id) {
        $this->db->where('id_tamu', $id);
        $this->db->update('tamu', $data);
    }

    // Hapus tamu
    function delete($id) {
        $this->db->where('id_tamu', $id);
        $this->db->delete('tamu');
    }
}
