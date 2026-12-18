<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pesanan_produk_model extends CI_Model
{
    private $_table = "pesanan_produk";

    // Menambah pesanan produk
    public function tambah($data)
    {
        $this->db->insert($this->_table, $data);
        if ($this->db->affected_rows() == 1) {
            return $this->db->insert_id();
        }
        return false;
    }

    // Mengambil semua produk berdasarkan id_pesanan
    public function get_by_id_pesanan($id_pesanan)
    {
        $this->db->where('pesanan_id', $id_pesanan);
        $query = $this->db->get($this->_table);
        return $query->result_array();
    }
    public function get_detailpesanan($id_pesanan)
{
    $this->db->select('pesanan_produk.*, produk.nama as nama_produk, produk.harga');
    $this->db->from($this->_table);
    $this->db->join('produk', 'produk.id_produk=pesanan_produk.produk_id');
    $this->db->where('pesanan_produk.pesanan_id', $id_pesanan);
    return $this->db->get()->result_array();
}
}