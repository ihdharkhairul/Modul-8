<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller: Dashboard
 * Halaman utama — hanya bisa diakses setelah login.
 * Extends Auth_Controller → otomatis redirect ke login jika belum login.
 */
class Dashboard extends Auth_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Laporan_model');
    }

    public function index() {
        $user  = $this->current_user;
        $stats = $this->Laporan_model->get_stats($user);

        $data = [
            'title'        => 'Dashboard',
            'user'         => $user,
            'stats'        => $stats,
            'recent'       => $this->Laporan_model->get_recent($user, 5),
        ];

        $this->load->view('layouts/header', $data);
        $this->load->view('laporan/dashboard', $data);
        $this->load->view('layouts/footer');
    }
}
