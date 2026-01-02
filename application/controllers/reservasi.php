<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reservasi extends CI_Controller {

    public function __construct() {
        parent::__construct();
        chek_session();
        $this->load->library('upload');

        // Pastikan folder uploads/bukti ada dan writable
        if (!is_dir('./uploads/bukti')) {
            mkdir('./uploads/bukti', 0777, true);
        }
    }

    // ==========================================
    // LIST DATA
    // ==========================================
    public function index() {

        $data['record'] = $this->db->query("
            SELECT 
                r.*,

                t.nama_lengkap,
                t.no_telepon,

                k.nomor_kamar,
                tk.nama_tipe,
                tk.harga_malam,

                paket.nama_paket,
                paket.jenis_paket,
                paket.harga_paket,
                paket.butuh_kamar,

                p.status AS status_pembayaran,
                p.foto_bukti,

                r.jumlah_malam AS malam_awal,
                r.tambahan_malam,
                r.biaya_tambahan,
                r.total_harga

            FROM reservasi r
            LEFT JOIN tamu t ON t.id_tamu = r.id_tamu
            LEFT JOIN kamar k ON k.id_kamar = r.id_kamar
            LEFT JOIN tipe_kamar tk ON k.id_tipe = tk.id_tipe
            LEFT JOIN paket ON paket.id_paket = r.id_paket
            LEFT JOIN pembayaran p ON p.id_reservasi = r.id_reservasi
            ORDER BY r.tgl_reservasi DESC
        ")->result();

        $this->template->load('template', 'reservasi/daftar', $data);
    }

    // ==========================================
    // TAMBAH DATA RESERVASI (SUDAH AMAN DARI ERROR UPLOAD)
    // ==========================================
    public function tambah() {

        if ($this->input->post('submit')) {

            $id_metode = $this->input->post('id_metode');
            $id_paket  = $this->input->post('id_paket');
            $id_kamar  = $this->input->post('id_kamar');
            $foto_bukti = null; // default null

            // ===== Ambil harga & butuh kamar paket =====
            $paket = $this->db->get_where('paket', ['id_paket' => $id_paket])->row();
            $harga_paket = $paket ? (float)$paket->harga_paket : 0;
            $butuh_kamar = $paket ? (int)$paket->butuh_kamar : 0;

            // ===== Ambil harga kamar =====
            $harga_malam = 0;
            if ($butuh_kamar == 1 && $id_kamar) {
                $kamar = $this->db->query("
                    SELECT tk.harga_malam 
                    FROM kamar k 
                    JOIN tipe_kamar tk ON k.id_tipe = tk.id_tipe
                    WHERE k.id_kamar = ?
                ", [$id_kamar])->row();
                $harga_malam = $kamar ? (float)$kamar->harga_malam : 0;
            }

            // ===== Hitung malam =====
            $checkin  = $this->input->post('tgl_checkin');
            $checkout = $this->input->post('tgl_checkout');
            $malam_awal = max(0, (strtotime($checkout) - strtotime($checkin)) / 86400);

            // ===== Logika TOTAL =====
            if ($butuh_kamar == 1) {
                $total = $harga_paket + ($malam_awal * $harga_malam);
            } else {
                $total = $harga_paket;
                $id_kamar = null;
            }

            // ===== Upload bukti pembayaran (HANYA jika bukan tunai) =====
            $metode = $this->db->get_where('metode_pembayaran', ['id_metode' => $id_metode])->row();
            $nama_metode = $metode ? strtolower($metode->nama_metode) : '';

            if (strpos($nama_metode, 'tunai') === false) {
                // Wajib upload untuk non-tunai
                if (empty($_FILES['foto_bukti']['name'])) {
                    $this->session->set_flashdata('error', 'Bukti pembayaran wajib diupload untuk metode non-tunai.');
                    redirect('reservasi/tambah');
                }

                $config['upload_path']   = './uploads/bukti/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['max_size']      = 3072; // 3MB
                $config['file_name']     = 'bukti_' . time() . '_' . rand(100, 999);

                $this->upload->initialize($config);

                if ($this->upload->do_upload('foto_bukti')) {
                    $upload_data = $this->upload->data();
                    $foto_bukti = $upload_data['file_name']; // PASTI string
                } else {
                    $this->session->set_flashdata('error', 'Gagal upload bukti: ' . strip_tags($this->upload->display_errors()));
                    redirect('reservasi/tambah');
                }
            }
            // Jika tunai → $foto_bukti tetap null

            // ===== Simpan Reservasi =====
            $kode = "RSV" . date('YmdHis') . rand(100,999);

            $this->db->trans_start();

            $this->db->insert('reservasi', [
                'kode_reservasi'   => $kode,
                'id_tamu'          => $this->input->post('id_tamu'),
                'id_kamar'         => $id_kamar,
                'id_paket'         => $id_paket,
                'tgl_checkin'      => $checkin,
                'tgl_checkout'     => $checkout,
                'jumlah_malam'     => $malam_awal,
                'tambahan_malam'   => 0,
                'biaya_tambahan'   => 0,
                'total_harga'      => $total,
                'tgl_reservasi'    => date('Y-m-d H:i:s'),
                'status_reservasi' => 'pending'
            ]);

            $id_reservasi = $this->db->insert_id();

            // Insert pembayaran → $foto_bukti pasti string atau null
            $this->db->insert('pembayaran', [
                'id_reservasi' => $id_reservasi,
                'id_metode'    => $id_metode,
                'jumlah_bayar' => $total,
                'status'       => 'lunas',
                'foto_bukti'   => $foto_bukti,
                'tgl_bayar'    => date('Y-m-d H:i:s')
            ]);

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                $this->session->set_flashdata('error', 'Gagal menyimpan reservasi.');
            } else {
                $this->session->set_flashdata('sukses', 'Reservasi berhasil disimpan.');
            }

            redirect('reservasi');
        }

        // ============== LOAD FORM ==============
        $data['tamu']   = $this->db->get('tamu')->result();
        $data['paket']  = $this->db->get('paket')->result();
        $data['metode'] = $this->db->get('metode_pembayaran')->result();

        $data['kamar'] = $this->db->query("
            SELECT k.*, tk.nama_tipe, tk.harga_malam, tk.fasilitas
            FROM kamar k 
            JOIN tipe_kamar tk ON k.id_tipe = tk.id_tipe
            WHERE k.status_kamar = 'tersedia'
        ")->result();

        $this->template->load('template','reservasi/tambah',$data);
    }

    // ==========================================
    // EDIT DATA RESERVASI (SUDAH DIPERBAIKI SEBELUMNYA)
    // ==========================================
    public function edit($id) {

        if ($this->input->post('submit')) {

            $id_paket  = $this->input->post('id_paket');
            $id_kamar  = $this->input->post('id_kamar');
            $tambahan  = (int)$this->input->post('tambahan_malam');

            // Ambil data reservasi lama
            $reservasi_lama = $this->db->get_where('reservasi', ['id_reservasi' => $id])->row();
            $malam_awal = (int)$reservasi_lama->jumlah_malam;

            $checkin = $this->input->post('tgl_checkin');
            $total_malam = $malam_awal + $tambahan;
            $checkout_baru = date('Y-m-d', strtotime($checkin . " + " . $total_malam . " days"));

            // Info paket
            $paket = $this->db->get_where('paket', ['id_paket' => $id_paket])->row();
            $harga_paket = $paket ? (float)$paket->harga_paket : 0;
            $butuh_kamar = $paket ? (int)$paket->butuh_kamar : 0;

            // Harga kamar
            $harga_malam_kamar = 0;
            $biaya_tambahan = 0;
            if ($butuh_kamar == 1 && $id_kamar) {
                $kamar = $this->db->query("
                    SELECT tk.harga_malam 
                    FROM kamar k 
                    JOIN tipe_kamar tk ON k.id_tipe = tk.id_tipe
                    WHERE k.id_kamar = ?
                ", [$id_kamar])->row();
                $harga_malam_kamar = $kamar ? (float)$kamar->harga_malam : 0;
                $biaya_tambahan = $tambahan * $harga_malam_kamar;
            } else {
                $id_kamar = null;
            }

            // Total harga
            $total_harga = $butuh_kamar == 1 ? $harga_paket + ($total_malam * $harga_malam_kamar) : $harga_paket;

            // Update reservasi
            $this->db->where('id_reservasi', $id)->update('reservasi', [
                'id_tamu'        => $this->input->post('id_tamu'),
                'id_kamar'       => $id_kamar,
                'id_paket'       => $id_paket,
                'tgl_checkin'    => $checkin,
                'tgl_checkout'   => $checkout_baru,
                'jumlah_malam'   => $malam_awal,
                'tambahan_malam' => $tambahan,
                'biaya_tambahan' => $biaya_tambahan,
                'total_harga'    => $total_harga
            ]);

            // Update jumlah bayar
            $this->db->where('id_reservasi', $id)->update('pembayaran', [
                'jumlah_bayar' => $total_harga
            ]);

            $this->session->set_flashdata('sukses', 'Reservasi berhasil diperbarui.');
            redirect('reservasi');
        }

        // LOAD DATA LAMA
        $data['r'] = $this->db->query("
            SELECT r.*, p.foto_bukti, p.id_metode
            FROM reservasi r
            LEFT JOIN pembayaran p ON p.id_reservasi = r.id_reservasi
            WHERE r.id_reservasi = ?
        ",[$id])->row();

        $data['tamu']   = $this->db->get('tamu')->result();
        $data['paket']  = $this->db->get('paket')->result();
        $data['metode'] = $this->db->get('metode_pembayaran')->result();
        $data['kamar']  = $this->db->query("
            SELECT k.*, tk.nama_tipe, tk.harga_malam 
            FROM kamar k 
            JOIN tipe_kamar tk ON k.id_tipe = tk.id_tipe
        ")->result();

        $this->template->load('template', 'reservasi/edit', $data);
    }

    // ==========================================
    // HAPUS BUKTI
    // ==========================================
    public function hapus_bukti($id) {
        $p = $this->db->get_where('pembayaran', ['id_reservasi'=>$id])->row();

        if ($p && $p->foto_bukti && file_exists('./uploads/bukti/'.$p->foto_bukti)) {
            unlink('./uploads/bukti/'.$p->foto_bukti);
        }

        $this->db->where('id_reservasi',$id)->update('pembayaran', ['foto_bukti'=>null]);

        $this->session->set_flashdata('sukses','Foto bukti berhasil dihapus.');
        redirect('reservasi/edit/'.$id);
    }

    // ==========================================
    // HAPUS DATA
    // ==========================================
    public function hapus($id) {

        $p = $this->db->get_where('pembayaran', ['id_reservasi'=>$id])->row();
        if ($p && $p->foto_bukti && file_exists('./uploads/bukti/'.$p->foto_bukti)) {
            unlink('./uploads/bukti/'.$p->foto_bukti);
        }

        $this->db->delete('pembayaran', ['id_reservasi'=>$id]);
        $this->db->delete('reservasi', ['id_reservasi'=>$id]);

        $this->session->set_flashdata('sukses','Reservasi berhasil dihapus.');
        redirect('reservasi');
    }

}