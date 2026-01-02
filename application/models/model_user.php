<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_user extends CI_Model {

    public function cek_login($username, $password) {
        $this->db->where('username', $username);
        $this->db->where('password', MD5($password));
        $query = $this->db->get('users');
        
        if($query->num_rows() == 1) {
            return $query->row_array();
        } else {
            return false;
        }
    }

    public function update_last_login($username) {
        $this->db->where('username', $username);
        $this->db->update('users', array('last_login' => date('Y-m-d H:i:s')));
    }
}