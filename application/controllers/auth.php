<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Gak pake model_operator lagi → langsung query ke tabel users
    }

    // Halaman login (otomatis ke sini kalau belum login)
    public function index() {
        $this->login();
    }

    public function login() {
        // Kalau sudah login → langsung ke dashboard
        if ($this->session->userdata('status_login') === 'oke') {
            redirect('dashboard');
        }

        if ($this->input->post('submit')) {
            $username = $this->input->post('username');
            $password = md5($this->input->post('password')); // pakai md5 sesuai yang lama

            // Cek di tabel users
            $user = $this->db->get_where('users', array('username' => $username, 'password' => $password))->row_array();

            if ($user) {
                // Update last login
                $this->db->where('username', $username)
                         ->update('users', array('last_login' => date('Y-m-d H:i:s')));

                // Simpan session
                $this->session->set_userdata(array(
                    'status_login' => 'oke',
                    'user_id'      => $user['id'],
                    'username'     => $user['username'],
                    'nama_lengkap' => $user['nama_lengkap'],
                    'level'        => $user['level']
                ));

                $this->session->set_flashdata('sukses', 'Selamat datang kembali, '.$user['nama_lengkap'].'!');
                redirect('dashboard');
            } else {
                $this->session->set_flashdata('error', 'Username atau password salah!');
                redirect('Auth/login');
            }
        } else {
            $this->load->view('form_login');
        }
    }

    // Registrasi
    public function form_regis() {
        $this->load->view('form_regis');
    }

    public function regis() {
        if ($this->input->post('submit')) {
            $data = array(
                'nama_lengkap' => $this->input->post('nama_lengkap'),
                'username'     => $this->input->post('username'),
                'password'     => md5($this->input->post('password')),
                'level'        => 'resepsionis', // atau 'admin' kalau mau
                'last_login'   => date('Y-m-d H:i:s')
            );

            // Cek username sudah ada belum
            $cek = $this->db->get_where('users', array('username' => $data['username']))->num_rows();
            if ($cek > 0) {
                $this->session->set_flashdata('error', 'Username sudah digunakan!');
                redirect('auth/form_regis');
            }

            $this->db->insert('users', $data);
            $this->session->set_flashdata('sukses', 'Registrasi berhasil! Silakan login.');
            redirect('auth/login');
        } else {
            $this->load->view('form_regis');
        }
    }

    // Reset Password
    public function form_reset() {
        $this->load->view('form_reset');
    }

    public function reset_password() {
        if ($this->input->post('submit')) {
            $username = $this->input->post('username');
            $lama     = md5($this->input->post('password_lama'));
            $baru     = md5($this->input->post('password_baru'));

            $cek = $this->db->get_where('users', array('username' => $username, 'password' => $lama))->num_rows();

            if ($cek > 0) {
                $this->db->where('username', $username)
                         ->update('users', array('password' => $baru));
                $this->session->set_flashdata('sukses', 'Password berhasil diubah! Silakan login.');
                redirect('auth/login');
            } else {
                $this->session->set_flashdata('error', 'Username atau password lama salah!');
                redirect('auth/form_reset');
            }
        }
    }

    // Logout
    public function logout() {
        $this->session->sess_destroy();
        $this->session->set_flashdata('sukses', 'Anda berhasil logout.');
        redirect('auth/login');
    }
}