<?php
class Model_roomservice extends CI_Model {

    function tampilkan() {
        return $this->db->get('menu_roomservice');
    }

    function simpan($data) {
        $this->db->insert('menu_roomservice', $data);
    }

    function get_one($id) {
        return $this->db->get_where('menu_roomservice', ['id_menu' => $id]);
    }

    function update($data, $id) {
        $this->db->where('id_menu', $id);
        $this->db->update('menu_roomservice', $data);
    }

    function hapus($id) {
        $this->db->where('id_menu', $id);
        $this->db->delete('menu_roomservice');
    }
}
?>
