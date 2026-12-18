<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran_model extends CI_Model
{
    private $table = 'pembayaran';

    public function get_by_pesanan($pesanan_id)
    {
        return $this->db
            ->where('pesanan_id', $pesanan_id)
            ->get($this->table)
            ->row_array();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id_pembayaran, $data)
    {
        return $this->db
            ->where('id_pembayaran', $id_pembayaran)
            ->update($this->table, $data);
    }
}