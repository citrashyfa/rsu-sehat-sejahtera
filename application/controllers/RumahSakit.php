<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class RumahSakit extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Memastikan helper URL aktif untuk base_url()
        $this->load->helper('url');
    }

    public function index() {
        $data['title'] = "Beranda - RSU Sehat Sejahtera";
        $this->load->view('layout/header', $data);
        $this->load->view('beranda');
        $this->load->view('layout/footer');
    }

    // --- FUNGSI PROFIL & TENTANG KAMI ---

    public function profil() {
        $data['title'] = "Profil - RSU Sehat Sejahtera";
        $this->load->view('layout/header', $data);
        $this->load->view('tentang/profil');
        $this->load->view('layout/footer');
    }

    public function visi_misi() {
        $data['title'] = "Visi & Misi - RSU Sehat Sejahtera";
        $this->load->view('layout/header', $data);
        $this->load->view('tentang/visi_misi');
        $this->load->view('layout/footer');
    }

    public function struktur() {
        $data['title'] = "Struktur Organisasi - RSU Sehat Sejahtera";
        $this->load->view('layout/header', $data);
        $this->load->view('tentang/struktur');
        $this->load->view('layout/footer');
    }

    public function fasilitas() {
        $data['title'] = "Fasilitas Umum - RSU Sehat Sejahtera";
        $this->load->view('layout/header', $data);
        $this->load->view('tentang/fasilitas');
        $this->load->view('layout/footer');
    }

    // --- FUNGSI LAYANAN ---

    public function rawat_jalan() {
        $data['title'] = "Rawat Jalan - RSU Sehat Sejahtera";
        $this->load->view('layout/header', $data);
        $this->load->view('layanan/rawat_jalan');
        $this->load->view('layout/footer');
    }

    public function rawat_inap() {
        $data['title'] = "Rawat Inap - RSU Sehat Sejahtera";
        $this->load->view('layout/header', $data);
        $this->load->view('layanan/rawat_inap');
        $this->load->view('layout/footer');
    }

    public function ketersediaan_kamar() {
        $data['title'] = "Ketersediaan Kamar - RSU Sehat Sejahtera";
        $this->load->view('layout/header', $data);
        $this->load->view('layanan/ketersediaan_kamar');
        $this->load->view('layout/footer');
    }

    public function igd() {
        $data['title'] = "IGD 24 Jam - RSU Sehat Sejahtera";
        $this->load->view('layout/header', $data);
        $this->load->view('layanan/igd_24jam');
        $this->load->view('layout/footer');
    }

    public function laboratorium() {
        $data['title'] = "Laboratorium - RSU Sehat Sejahtera";
        $this->load->view('layout/header', $data);
        $this->load->view('layanan/laboratorium');
        $this->load->view('layout/footer');
    }

    public function radiologi() {
        $data['title'] = "Radiologi - RSU Sehat Sejahtera";
        $this->load->view('layout/header', $data);
        $this->load->view('layanan/radiologi');
        $this->load->view('layout/footer');
    }

    // --- FUNGSI JADWAL DOKTER (PER SPESIALIS) ---

    public function profil_dokter() {
        $data['title'] = "Jadwal Spesialis Jantung - RSU Sehat Sejahtera";
        $this->load->view('layout/header', $data);
        $this->load->view('tenaga_medis/profil_dokter');
        $this->load->view('layout/footer');
    }

    public function jadwal_jantung() {
        $data['title'] = "Jadwal Spesialis Jantung - RSU Sehat Sejahtera";
        $this->load->view('layout/header', $data);
        $this->load->view('tenaga_medis/spesialis_jantung');
        $this->load->view('layout/footer');
    }

    public function jadwal_anak() {
        $data['title'] = "Jadwal Spesialis Anak - RSU Sehat Sejahtera";
        $this->load->view('layout/header', $data);
        $this->load->view('tenaga_medis/spesialis_anak');
        $this->load->view('layout/footer');
    }

    public function jadwal_bedah() {
        $data['title'] = "Jadwal Spesialis Bedah - RSU Sehat Sejahtera";
        $this->load->view('layout/header', $data);
        $this->load->view('tenaga_medis/spesialis_bedah');
        $this->load->view('layout/footer');
    }

    // --- FUNGSI SEMUA JADWAL DOKTER (20 POLI LENGKAP) ---

    public function semua_jadwal() {
        $data['title'] = "Semua Jadwal Dokter & Poli - RSU Sehat Sejahtera";
        $this->load->view('layout/header', $data);
        $this->load->view('tenaga_medis/semua_jadwal_dokter');
        $this->load->view('layout/footer');
    }

    // --- FUNGSI INFORMASI LAIN ---

    public function berita_kesehatan() {
        $data['title'] = "Berita Kesehatan - RSU Sehat Sejahtera";
        $this->load->view('layout/header', $data);
        $this->load->view('informasi_lain/berita_kesehatan');
        $this->load->view('layout/footer');
    }

    public function alur_pendaftaran() {
        $data['title'] = "Alur Pendaftaran - RSU Sehat Sejahtera";
        $this->load->view('layout/header', $data);
        $this->load->view('informasi_lain/alur_pendaftaran');
        $this->load->view('layout/footer');
    }

    public function panduan_pasien() {
        $data['title'] = "Panduan Pasien - RSU Sehat Sejahtera";
        $this->load->view('layout/header', $data);
        $this->load->view('informasi_lain/panduan_pasien');
        $this->load->view('layout/footer');
    }

    public function kerjasama_asuransi() {
        $data['title'] = "Kerjasama Asuransi - RSU Sehat Sejahtera";
        $this->load->view('layout/header', $data);
        $this->load->view('informasi_lain/kerjasama_asuransi');
        $this->load->view('layout/footer');
    }

    public function karir() {
        $data['title'] = "Karir & Peluang Kerja - RSU Sehat Sejahtera";
        $this->load->view('layout/header', $data);
        $this->load->view('informasi_lain/karir');
        $this->load->view('layout/footer');
    }

    public function hubungi_kami() {
        $data['title'] = "Hubungi Kami - RSU Sehat Sejahtera";
        $this->load->view('layout/header', $data);
        $this->load->view('informasi_lain/hubungi_kami');
        $this->load->view('layout/footer');
    }

    // --- FUNGSI AUTH & SUPPORT (TAMBAHKAN DI SINI) ---

    public function login() {
        $data['title'] = "Login - RSU Sehat Sejahtera";
        $this->load->view('layout/header', $data); // Pakai header agar navbar tetap muncul
        $this->load->view('auth/login');
        $this->load->view('layout/footer');
    }

    public function register() {
        $data['title'] = "Daftar Pasien - RSU Sehat Sejahtera";
        $this->load->view('layout/header', $data);
        $this->load->view('auth/register');
        $this->load->view('layout/footer');
    }

    public function support() {
        $data['title'] = "Pusat Bantuan - RSU Sehat Sejahtera";
        $this->load->view('layout/header', $data);
        $this->load->view('auth/support');
        $this->load->view('layout/footer');
    }

    public function alur_bpjs() {
    // Ini akan memanggil file view yang akan kita buat nanti
    $this->load->view('alur_bpjs_view'); 
    }

    public function form_booking($nama_kamar) {
    // Nama variabel $nama_kamar akan diambil dari URL
    $data['judul'] = "Booking Kamar " . str_replace('-', ' ', $nama_kamar);
    $data['nama_kamar'] = $nama_kamar;

    // Pastikan path view benar: nama_folder/nama_file
    $this->load->view('layout/header', $data);
    $this->load->view('rumahsakit/form_booking', $data);
    $this->load->view('layout/footer');
    }

    public function proses_booking() {
    // 1. Tangkap data dari Form dengan pengamanan ekstra
    $data = [
        'nama_pasien' => $this->input->post('nama_pasien', true),
        'nik'         => $this->input->post('nik', true),
        'whatsapp'    => $this->input->post('hp', true),
        'tgl_masuk'   => $this->input->post('tgl_masuk', true),
        'catatan'     => $this->input->post('pesan', true),
        'kamar'       => $this->input->post('nama_kamar', true)
    ];

    // 2. Simpan ke Database
    $simpan = $this->db->insert('booking', $data);

    if ($simpan) {
        $nama = $data['nama_pasien'];
        $kamar = $data['kamar'];
        $redirect_url = base_url('rumahsakit/ketersediaan_kamar');
        
        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <title>Konfirmasi Reservasi</title>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script src='https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js'></script>
            <link href='https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700&display=swap' rel='stylesheet'>
            <style>
                body { 
                    font-family: 'Plus Jakarta Sans', sans-serif; 
                    background: #002347; /* Sesuai tema Royal Navy */
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    height: 100vh;
                    margin: 0;
                }
                .swal2-popup {
                    border-radius: 30px !important;
                    padding: 2rem !important;
                }
                .swal2-title {
                    color: #002347 !important;
                    font-weight: 800 !important;
                }
            </style>
        </head>
        <body>
            <script>
                // Efek Perayaan (Confetti) Emas
                var duration = 3 * 1000;
                var animationEnd = Date.now() + duration;
                var defaults = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 0 };

                function randomInRange(min, max) {
                    return Math.random() * (max - min) + min;
                }

                var interval = setInterval(function() {
                    var timeLeft = animationEnd - Date.now();
                    if (timeLeft <= 0) return clearInterval(interval);
                    var particleCount = 50 * (timeLeft / duration);
                    confetti(Object.assign({}, defaults, { particleCount, origin: { x: randomInRange(0.1, 0.3), y: Math.random() - 0.2 } }));
                    confetti(Object.assign({}, defaults, { particleCount, origin: { x: randomInRange(0.7, 0.9), y: Math.random() - 0.2 } }));
                }, 250);

                // Tampilkan SweetAlert Mewah
                Swal.fire({
                    title: 'ALHAMDULILLAH!',
                    html: `
                        <div style='text-align: center; padding: 10px;'>
                            <p style='font-size: 1.1rem; color: #64748b; margin-bottom: 20px;'>
                                Jazakumullah Khairan, pendaftaran telah kami terima.
                            </p>
                            <div style='background: #f1f5f9; padding: 20px; border-radius: 20px; border-left: 5px solid #c5a059;'>
                                <p style='margin: 0; font-size: 0.9rem; color: #475569;'>Nama Pasien:</p>
                                <p style='margin: 5px 0 15px; font-weight: 700; color: #002347; font-size: 1.2rem;'>$nama</p>
                                
                                <p style='margin: 0; font-size: 0.9rem; color: #475569;'>Ruangan:</p>
                                <p style='margin: 5px 0 0; font-weight: 700; color: #065f46;'>$kamar</p>
                            </div>
                            <p style='margin-top: 20px; font-size: 0.85rem; color: #94a3b8;'>
                                Petugas admin akan segera menghubungi nomor WhatsApp Anda.
                            </p>
                        </div>
                    `,
                    icon: 'success',
                    iconColor: '#c5a059',
                    background: '#ffffff',
                    showConfirmButton: true,
                    confirmButtonText: 'SYUKRON, KEMBALI',
                    confirmButtonColor: '#002347',
                    allowOutsideClick: false,
                    customClass: {
                        popup: 'swal2-popup',
                        title: 'swal2-title'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '$redirect_url';
                    }
                });
            </script>
        </body>
        </html>";
    } else {
        echo "Terjadi kesalahan sistem. Mohon hubungi IT Support RSU.";
    }
    }
}