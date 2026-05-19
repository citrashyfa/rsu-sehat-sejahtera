<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bookingg extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }

    public function index() {
        $data['user_nama'] = $this->session->userdata('nama');
        $data['user_nik']  = $this->session->userdata('nik');
        $this->load->view('pasien/from_booking', $data);
    }

    public function simpan_pendaftaran() {
        // Ambil data dari form
        $data = [
            'poli'          => $this->input->post('poli'),
            'dokter'        => $this->input->post('dokter'),
            'kamar'         => $this->input->post('kamar'),
            'tgl_kunjungan' => $this->input->post('tgl_kunjungan'),
            'sesi'          => $this->input->post('sesi'),
            'pembayaran'    => $this->input->post('pembayaran'),
            'nomor_antrean' => 'A-' . rand(100, 999) // Generate antrean acak
        ];

        // Tampilkan halaman tiket dengan data di atas
        $this->load->view('pasien/tiket_antrean', $data);
    }
}