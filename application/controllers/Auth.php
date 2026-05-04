<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller: Auth
 * Menangani proses login, register, dan logout.
 * Extends Guest_Controller → redirect ke dashboard jika sudah login.
 */
class Auth extends Guest_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
    }

    // ── LOGIN ────────────────────────────────────────────────
    public function index() {
        redirect('login');
    }

    public function login() {
        if ($this->input->post()) {
            $this->form_validation->set_rules('email',    'Email',    'required|valid_email');
            $this->form_validation->set_rules('password', 'Password', 'required');

            if ($this->form_validation->run() === FALSE) {
                $this->load->view('auth/login', ['error' => validation_errors()]);
            } else {
                $email    = $this->input->post('email',    TRUE);
                $password = $this->input->post('password', TRUE);

                $user = $this->User_model->login($email, $password);

                if ($user) {
                    // Simpan data user ke sesi
                    $this->session->set_userdata([
                        'logged_in' => TRUE,
                        'user'      => [
                            'id'    => $user->id,
                            'name'  => $user->name,
                            'email' => $user->email,
                            'role'  => $user->role,
                        ]
                    ]);
                    redirect('dashboard');
                } else {
                    $this->load->view('auth/login', ['error' => 'Email atau password salah.']);
                }
            }
        } else {
            $this->load->view('auth/login', ['error' => '']);
        }
    }

    // ── REGISTER ─────────────────────────────────────────────
    public function register() {
        if ($this->input->post()) {
            $this->form_validation->set_rules('name',             'Nama',             'required|min_length[3]');
            $this->form_validation->set_rules('email',            'Email',            'required|valid_email|is_unique[users.email]');
            $this->form_validation->set_rules('password',         'Password',         'required|min_length[8]');
            $this->form_validation->set_rules('confirm_password', 'Konfirmasi Password', 'required|matches[password]');
            $this->form_validation->set_rules('role',             'Role',             'required|in_list[citizen,officer]');

            if ($this->form_validation->run() === FALSE) {
                $this->load->view('auth/register', ['error' => validation_errors()]);
            } else {
                $data = [
                    'name'     => $this->input->post('name',  TRUE),
                    'email'    => $this->input->post('email', TRUE),
                    'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
                    'role'     => $this->input->post('role',  TRUE),
                ];

                if ($this->User_model->register($data)) {
                    $this->session->set_flashdata('success', 'Registrasi berhasil! Silakan login.');
                    redirect('login');
                } else {
                    $this->load->view('auth/register', ['error' => 'Gagal mendaftar. Coba lagi.']);
                }
            }
        } else {
            $this->load->view('auth/register', ['error' => '']);
        }
    }

    // ── LOGOUT ───────────────────────────────────────────────
    public function logout() {
        $this->session->sess_destroy();
        redirect('login');
    }
}
