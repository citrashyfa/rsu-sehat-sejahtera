<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library(['form_validation', 'session']);
        $this->load->helper('url');
        $this->load->database();
    }

    public function login() {
        if ($this->session->userdata('logged_in')) {
            redirect('bookingg');
        }
        $this->load->view('auth/login');
    }

    public function register() {
        $this->load->view('auth/register');
    }

    public function register_process() {
        // Ambil data dari input form
        $username_input = $this->input->post('username');
        $email_input = $this->input->post('email');

        // LOGIC PENGAMAN: Jika input username kosong, gunakan bagian depan email sebagai username
        // Ini untuk mencegah error "Column username cannot be null"
        if (empty($username_input)) {
            $username_input = explode('@', $email_input)[0]; 
        }

        $data = [
            'nama'     => $this->input->post('nama'),
            'nik'      => $this->input->post('nik'),
            'username' => $username_input, // Sudah dipastikan tidak NULL
            'email'    => $email_input,
            'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
            'role'     => 'pasien' 
        ];

        // Simpan ke database
        $simpan = $this->db->insert('users', $data);

        if ($simpan) {
            $this->session->set_flashdata('success', 'Akun berhasil dibuat! Silakan login.');
            redirect('auth/login');
        } else {
            $this->session->set_flashdata('error', 'Gagal mendaftar, coba lagi.');
            redirect('auth/register');
        }
    }

    public function login_process() {
        $identity = $this->input->post('identity');
        $password = $this->input->post('password');

        $user = $this->db->group_start()
                        ->where('email', $identity)
                        ->or_where('username', $identity)
                        ->or_where('nik', $identity)
                     ->group_end()
                     ->get('users')->row_array();

        if ($user && password_verify($password, $user['password'])) {
            $this->session->set_userdata([
                'user_id'   => $user['id'],
                'nama'      => $user['nama'],
                'nik'       => $user['nik'],
                'role'      => $user['role'],
                'logged_in' => TRUE
            ]);
            redirect('bookingg');
        } else {
            $this->session->set_flashdata('error', 'Username/NIK atau Password salah!');
            redirect('auth/login');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}