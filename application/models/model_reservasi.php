<?php
class Model_reservasi extends CI_Model {

    // ============================
    // LIST DATA
    // ============================
    function tampildata(){

        $this->db->select("
            r.*,

            t.nama_lengkap,
            t.no_telepon,

            k.nomor_kamar,
            tk.nama_tipe,
            k.harga_malam,

            paket.nama_paket,
            paket.jenis_paket,
            paket.harga_paket,

            COALESCE(p.status,'Belum Bayar') AS status_pembayaran,
            p.foto_bukti,

            r.jumlah_malam AS malam_awal,
            r.tambahan_malam,
            r.total_harga
        ");

        $this->db->from("reservasi r");

        $this->db->join("tamu t", "t.id_tamu = r.id_tamu", "left");
        $this->db->join("kamar k", "k.id_kamar = r.id_kamar", "left");
        $this->db->join("tipe_kamar tk", "tk.id_tipe = k.id_tipe", "left");
        $this->db->join("paket", "paket.id_paket = r.id_paket", "left");

        // Ambil pembayaran terbaru
        $this->db->join("
            (SELECT id_reservasi, MAX(id_pembayaran) AS last_id 
             FROM pembayaran GROUP BY id_reservasi) pm",
            "pm.id_reservasi = r.id_reservasi", "left"
        );

        $this->db->join("pembayaran p", "p.id_pembayaran = pm.last_id", "left");

        $this->db->order_by("r.id_reservasi", "DESC");

        return $this->db->get();
    }


    // ============================
    // GET BY ID
    // ============================
    function get_by_id($id){
        return $this->db->query("
            SELECT 
                r.*,

                t.nama_lengkap,
                t.no_telepon,

                k.nomor_kamar,
                k.harga_malam,
                tk.nama_tipe,

                paket.nama_paket,
                paket.jenis_paket,
                paket.harga_paket,

                r.jumlah_malam AS malam_awal,
                r.tambahan_malam,
                r.total_harga,

                p.id_metode,
                COALESCE(p.status,'Belum Bayar') AS status_pembayaran,
                p.foto_bukti

            FROM reservasi r

            LEFT JOIN tamu t ON t.id_tamu = r.id_tamu
            LEFT JOIN kamar k ON k.id_kamar = r.id_kamar
            LEFT JOIN tipe_kamar tk ON tk.id_tipe = k.id_tipe
            LEFT JOIN paket ON paket.id_paket = r.id_paket

            LEFT JOIN (
                SELECT id_reservasi, MAX(id_pembayaran) AS last_id
                FROM pembayaran GROUP BY id_reservasi
            ) pm ON pm.id_reservasi = r.id_reservasi

            LEFT JOIN pembayaran p ON p.id_pembayaran = pm.last_id

            WHERE r.id_reservasi = ?
        ", [$id])->row();
    }


    // ============================
    // INSERT RESERVASI (AUTO HITUNG)
    // ============================
    function insert_reservasi($data){

        // Hitung malam
        $ci = strtotime($data['tgl_checkin']);
        $co = strtotime($data['tgl_checkout']);
        $malam = ($co - $ci) / 86400;
        if ($malam < 0) $malam = 0;

        // Harga kamar
        $kamar = $this->db->get_where("kamar", [
            "id_kamar" => $data['id_kamar']
        ])->row();

        $harga_kamar = $kamar ? (int)$kamar->harga_malam : 0;

        // Harga paket
        $paket = $this->db->get_where("paket", [
            "id_paket" => $data['id_paket']
        ])->row();

        $harga_paket = $paket ? (int)$paket->harga_paket : 0;

        // TOTAL FINAL
        $total = ($malam * $harga_kamar) + $harga_paket;

        // SIMPAN
        $insert = [
            "id_tamu"        => $data['id_tamu'],
            "id_kamar"       => $data['id_kamar'],
            "id_paket"       => $data['id_paket'],
            "tgl_checkin"    => $data['tgl_checkin'],
            "tgl_checkout"   => $data['tgl_checkout'],
            "jumlah_malam"   => $malam,
            "tambahan_malam" => 0,
            "total_harga"    => $total,
            "tgl_reservasi"  => date("Y-m-d H:i:s"),
            "status_reservasi" => "pending"
        ];

        $this->db->insert("reservasi", $insert);
        return $this->db->insert_id();
    }


    // ============================
    // UPDATE RESERVASI
    // ============================
    function update_reservasi($id, $data){

        // Hitung malam
        $ci = strtotime($data['tgl_checkin']);
        $co = strtotime($data['tgl_checkout']);
        $malam = ($co - $ci) / 86400;
        if ($malam < 0) $malam = 0;

        // Harga kamar
        $kamar = $this->db->get_where("kamar", [
            "id_kamar" => $data['id_kamar']
        ])->row();

        $harga_kamar = $kamar ? (int)$kamar->harga_malam : 0;

        // Harga paket
        $paket = $this->db->get_where("paket", [
            "id_paket" => $data['id_paket']
        ])->row();

        $harga_paket = $paket ? (int)$paket->harga_paket : 0;

        // TOTAL = paket + kamar × malam + tambahan malam
        $total = $harga_paket + ($malam * $harga_kamar) + ($data['tambahan_malam'] * $harga_kamar);

        $update = [
            "id_tamu"        => $data['id_tamu'],
            "id_kamar"       => $data['id_kamar'],
            "id_paket"       => $data['id_paket'],
            "tgl_checkin"    => $data['tgl_checkin'],
            "tgl_checkout"   => $data['tgl_checkout'],
            "jumlah_malam"   => $malam,
            "tambahan_malam" => $data['tambahan_malam'],
            "total_harga"    => $total
        ];

        $this->db->where("id_reservasi", $id);
        return $this->db->update("reservasi", $update);
    }

}
