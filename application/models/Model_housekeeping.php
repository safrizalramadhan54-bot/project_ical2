<?php
class Model_housekeeping extends CI_Model {

    function tampilkan() {
        $query = "SELECT h.*, 
                         k.nomor_kamar,
                         IFNULL(p.nama, '-') AS nama_petugas,
                         IFNULL(p.shift, '-') AS shift
                  FROM housekeeping h
                  JOIN kamar k ON h.id_kamar = k.id_kamar
                  LEFT JOIN petugas_housekeeping p ON h.id_petugas = p.id_petugas
                  ORDER BY h.id_hk DESC";

        return $this->db->query($query);
    }

    function get_one($id) {
        return $this->db->get_where('housekeeping', ['id_hk' => $id]);
    }

    function simpan($data) {
        $this->db->insert('housekeeping', $data);
    }

    function update($data, $id) {
        $this->db->where('id_hk', $id);
        $this->db->update('housekeeping', $data);
    }

    function hapus($id) {
        $this->db->where('id_hk', $id);
        $this->db->delete('housekeeping');
    }
}