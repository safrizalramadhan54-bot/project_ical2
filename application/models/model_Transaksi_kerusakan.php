<?php
class Model_transaksi_kerusakan extends CI_Model {

    function tampilkan() {
        $this->db->select('t.*, k.nama_kategori');
        $this->db->from('transaksi_kerusakan t');
        $this->db->join('kategori_kerusakan k', 'k.id_kategori = t.id_kategori');
        return $this->db->get();
    }

    function get_one($id) {
        $this->db->select('t.*, k.nama_kategori');
        $this->db->from('transaksi_kerusakan t');
        $this->db->join('kategori_kerusakan k', 'k.id_kategori = t.id_kategori');
        $this->db->where('t.id_transaksi', $id);
        return $this->db->get();
    }

    function simpan($data) {
        $this->db->insert('transaksi_kerusakan', $data);
    }

    function update($data, $id) {
        $this->db->where('id_transaksi', $id);
        $this->db->update('transaksi_kerusakan', $data);
    }

    function hapus($id) {
        $this->db->where('id_transaksi', $id);
        $this->db->delete('transaksi_kerusakan');
    }
}
?>
