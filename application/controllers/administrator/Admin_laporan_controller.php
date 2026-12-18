<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_laporan_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_admin_logged_in();
        $this->load->model('pesanan_model');
    }

    public function index()
    {
        $data['tgl_mulai'] = $this->input->post('tgl_mulai');
        $data['tgl_akhir'] = $this->input->post('tgl_akhir');
        $data['list_laporan'] = [];

        if (!empty($data['tgl_mulai']) && !empty($data['tgl_akhir'])) {
            $data['list_laporan'] = $this->pesanan_model->get_laporan_between($data['tgl_mulai'], $data['tgl_akhir']);
        }

        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/laporan/index', $data);
        $this->load->view('administrator/templates/footer');
    }
}
