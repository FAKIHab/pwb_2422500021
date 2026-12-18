<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pesanan_model extends CI_Model
{
    private $_table = "pesanan";

    // Menampilkan semua pesanan
    public function get_all()
    {
        $query = $this->db->get($this->_table);
        return $query->result_array();
    }

    // Mengambil detail pesanan berdasarkan id_pesanan
    public function get_by_id($id_pesanan)
    {
        $this->db->where('id_pesanan', $id_pesanan);
        $query = $this->db->get($this->_table);
        return $query->row_array();
    }

    // Mengambil semua pesanan berdasarkan pelanggan_id
    public function get_by_pelanggan($pelanggan_id)
    {
        $this->db->where('pelanggan_id', $pelanggan_id);
        $this->db->order_by('id_pesanan', 'DESC');
        $query = $this->db->get($this->_table);
        return $query->result_array();
    }
    public function get_all_psnpel()
{
    $this->db->select('pesanan.*, pelanggan.nama_pelanggan, pelanggan.email');
    $this->db->from($this->_table);
    $this->db->join('pelanggan', 'pelanggan.id_pelanggan=pesanan.pelanggan_id');
    $this->db->order_by('pesanan.tanggal_pesanan', 'DESC');
    return $this->db->get()->result_array();
}

    // Laporan penjualan between dua tanggal
    public function get_laporan_between($tgl_mulai, $tgl_akhir)
    {
        $this->db->select('pesanan.*, pelanggan.nama_pelanggan');
        $this->db->from($this->_table);
        $this->db->join('pelanggan', 'pelanggan.id_pelanggan=pesanan.pelanggan_id');
        $this->db->where('pesanan.tanggal_pesanan >=', $tgl_mulai . ' 00:00:00');
        $this->db->where('pesanan.tanggal_pesanan <=', $tgl_akhir . ' 23:59:59');
        $this->db->order_by('pesanan.tanggal_pesanan', 'ASC');
        return $this->db->get()->result_array();
    }

    // tambah pesanan
    public function tambah($data)
    {
        $this->db->insert($this->_table, $data);
        if ($this->db->affected_rows() == 1) {
            return $this->db->insert_id();
        }
        return false;
    }
}
