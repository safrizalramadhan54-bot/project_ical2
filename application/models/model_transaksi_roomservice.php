<?php
class Model_transaksi_roomservice extends CI_Model {

    function tampilkan() {

        $sql = "SELECT 
                    t.*,
                    m.nama_menu,
                    m.harga,
                    IFNULL(k.nomor_kamar,'Walk-in') AS nomor_kamar
                FROM transaksi_roomservice t
                LEFT JOIN menu_roomservice m ON m.id_menu = t.id_menu
                LEFT JOIN kamar k ON k.id_kamar = t.id_kamar
                ORDER BY t.id_transaksi DESC";

        return $this->db->query($sql);
    }

    function simpan($data) {
        $this->db->insert('transaksi_roomservice', $data);
    }

    function update($data, $id) {
        $this->db->where('id_transaksi', $id);
        $this->db->update('transaksi_roomservice', $data);
    }
}
