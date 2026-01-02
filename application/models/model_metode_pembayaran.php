<?php
class Model_metode_pembayaran extends CI_Model {
    
    function tampildata() {
        return $this->db->get('metode_pembayaran');
    }
    
    function get_one($id) {
        return $this->db->get_where('metode_pembayaran', ['id_metode' => $id]);
    }
}
