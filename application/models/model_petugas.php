<?php
class Model_petugas extends CI_Model {

    function tampilkan() {
        return $this->db->get('petugas_housekeeping');
    }

    function get_one($id) {
        return $this->db->get_where('petugas_housekeeping', ['id_petugas' => $id]);
    }

    function simpan($data) {
        $this->db->insert('petugas_housekeeping', $data);
    }

    function update($data, $id) {
        $this->db->where('id_petugas', $id);
        $this->db->update('petugas_housekeeping', $data);
    }

    function hapus($id) {
        $this->db->where('id_petugas', $id);
        $this->db->delete('petugas_housekeeping');
    }
}
?>
