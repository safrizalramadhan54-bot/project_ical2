<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_paket extends CI_Model {

    function tampildata(){
        return $this->db->order_by('id_paket','DESC')->get('paket');
    }

}
