<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * MY_Controller
 * Base controller — semua controller turunan otomatis cek sesi.
 */
class MY_Controller extends CI_Controller {

    protected $current_user;

    public function __construct() {
        parent::__construct();
    }
}

/**
 * Auth_Controller
 * Untuk halaman yang WAJIB login (dashboard, laporan).
 * Jika belum login → redirect ke halaman login.
 */
class Auth_Controller extends MY_Controller {

    public function __construct() {
        parent::__construct();

        // Cek apakah sudah login
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }

        $this->current_user = $this->session->userdata('user');
    }
}

/**
 * Guest_Controller
 * Untuk halaman yang TIDAK boleh diakses jika sudah login (login, register).
 * Jika sudah login → redirect ke dashboard.
 */
class Guest_Controller extends MY_Controller {

    public function __construct() {
        parent::__construct();

        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }
    }
}
