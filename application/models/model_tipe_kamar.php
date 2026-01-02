<?php
class Model_tipe_kamar extends CI_Model{
    
    function tampildata(){
        return $this->db->get('tipe_kamar');
    }
    
    function get_one($id){
        $param = array('id_tipe'=>$id);
        return $this->db->get_where('tipe_kamar',$param);
    }
}