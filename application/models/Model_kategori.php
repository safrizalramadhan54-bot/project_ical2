<?php
class Model_kategori extends CI_Model {

    function tampilkan() {
        return $this->db->get('kategori_kerusakan');
    }

    function get_one($id) {
        return $this->db->get_where('kategori_kerusakan', ['id_kategori' => $id]);
    }

    function simpan($data) {
        $this->db->insert('kategori_kerusakan', $data);
    }

    function update($data, $id) {
        $this->db->where('id_kategori', $id);
        $this->db->update('kategori_kerusakan', $data);
    }

    function hapus($id) {
        $this->db->where('id_kategori', $id);
        $this->db->delete('kategori_kerusakan');
    }
}
?>
