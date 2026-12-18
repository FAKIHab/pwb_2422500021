<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pesanan_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('keranjang_model');
        $this->load->model('keranjang_produk_model');
        $this->load->model('produk_model');
        $this->load->model('produk_gambar_model');
        $this->load->model('pesanan_model');
        $this->load->model('pesanan_produk_model');
        $this->load->model('Pembayaran_model', 'pembayaran_model');
        $this->load->model('pengiriman_model');
        if (!$this->session->has_userdata('pelanggan_login')) {
            redirect('login');
            die;
        }
    }

    public function index()
    {
        // ambil id pelanggan dari session
        $pelanggan_id = $this->session->userdata('id');
        // cek apakah ada pesanan yang sudah dibuat oleh pelanggan tersebut
        $pesanan = $this->pesanan_model->get_by_pelanggan($pelanggan_id);
        if (!$pesanan) {
            $this->session->set_flashdata('message', '<div class="alert alert-info">Anda belum memiliki pesanan.</div>');
            redirect('keranjang');
            return;
        }

        $data['pesanan'] = [];
        foreach ($pesanan as $item) {
            $id_pesanan = $item['id_pesanan'];
            $item['pembayaran'] = $this->pembayaran_model->get_by_pesanan($id_pesanan);
            $item['status_pembayaran'] = $item['pembayaran'] ? $item['pembayaran']['status'] : null;
            $item['pengiriman'] = $this->pengiriman_model->get_by_pesanan($item['id_pesanan']);
            $pesanan_produk = $this->pesanan_produk_model->get_by_id_pesanan($id_pesanan);
            $produk_data = [];
            foreach ($pesanan_produk as $produk_item) {
                $produk = $this->produk_model->get_by_id($produk_item['produk_id']);
                if ($produk) {
                    // ambil gambar produk
                    $gambar_produk = $this->produk_gambar_model->get_by_produk_id($produk_item['produk_id']);
                    $produk_item['harga'] = $produk['harga'];
                    $produk_item['nama_produk'] = $produk['nama'];
                    $produk_item['gambar'] = !empty($gambar_produk) ? base_url('uploads/produk/' . $gambar_produk[0]['nama_gambar']) : null;
                    $produk_data[] = $produk_item;
                }
            }
            $item['produk'] = $produk_data;
            $data['pesanan'][] = $item;
        }
        $this->load->view('ecom/template/header');
        $this->load->view('ecom/pesanan', $data);
        $this->load->view('ecom/template/footer');
    }

    public function tambah_pesanan()
    {
        $pelanggan_id = $this->session->userdata('id');
        $id_keranjang = $this->input->post('keranjang_id');
        // cek apakah ada id keranjang di table keranjang dan apakah id keranjang tersebut milik pelanggan yang login
        $keranjang = $this->keranjang_model->getKeranjangByIdAndPelanggan($id_keranjang, $pelanggan_id);
        if (!$keranjang) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Keranjang tidak ditemukan.</div>');
            redirect('keranjang');
            return;
        }
        
// jika ada, ambil semau data keranjang produk berdasarkan id keranjang
$keranjang_produk = $this->keranjang_produk_model->get_by_keranjang($id_keranjang);
// input data pesanan
$data_pesanan = [
    'pelanggan_id' => $pelanggan_id,
    'tanggal_pesanan' => date('Y-m-d H:i:s'),
    'total_pesanan' => $keranjang['total'],
];

$id_pesanan = $this->pesanan_model->tambah($data_pesanan);
if (!$id_pesanan) {
    $this->session->set_flashdata('message', '<div class="alert alert-danger">Gagal menambahkan pesanan.</div>');
    redirect('keranjang');
    return;
}

// data produk disini isinya pesanan_id, produk_id dan jumlah.
// $data_produk = [];
foreach ($keranjang_produk as $item) {
    $data_produk = [
        'pesanan_id' => $id_pesanan,
        'produk_id' => $item['produk_id'],
        'jumlah' => $item['jumlah'],
    ];
    // update stok produk
    $produk = $this->produk_model->get_by_id($item['produk_id']);
    if ($produk) {
        $stok_baru = $produk['stok'] - $item['jumlah'];
        if ($stok_baru < 0) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Stok produk tidak cukup.</div>');
            redirect('keranjang');
            return;
        }
        $this->produk_model->ubah(['stok' => $stok_baru], $item['produk_id']);
    }
    // input data pesanan produk
    $this->pesanan_produk_model->tambah($data_produk);
}

// hapus keranjang
$this->keranjang_model->hapus($id_keranjang);
// hapus juga keranjang produk
$this->keranjang_produk_model->hapus($id_keranjang);
$this->session->set_flashdata('message', '<div class="alert alert-success">Pesanan berhasil dibuat.</div>');
redirect('pesanan');
}

}
