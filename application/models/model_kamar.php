<?php
class Model_kamar extends CI_Model{
    
    function tampildata(){
        $this->db->select('k.*, t.nama_tipe, t.harga_malam');
        $this->db->from('kamar k');
        $this->db->join('tipe_kamar t', 'k.id_tipe = t.id_tipe');
        return $this->db->get();
    }
    
    function get_one($id){
        $param = array('id_kamar'=>$id);
        return $this->db->get_where('kamar',$param);
    }
    
    function get_tipe_kamar(){
        return $this->db->get('tipe_kamar')->result();
    }
}