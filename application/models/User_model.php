<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model: User_model
 * Mengelola data pengguna: login dan registrasi.
 */
class User_model extends CI_Model {

    private $table = 'users';

    public function __construct() {
        parent::__construct();
    }

    /**
     * Verifikasi login berdasarkan email & password.
     * @return object|null Data user jika sukses, null jika gagal.
     */
    public function login(string $email, string $password) {
        $user = $this->db
            ->where('email', $email)
            ->get($this->table)
            ->row();

        if ($user && password_verify($password, $user->password)) {
            return $user;
        }
        return null;
    }

    /**
     * Menyimpan pengguna baru ke database.
     */
    public function register(array $data): bool {
        return $this->db->insert($this->table, $data);
    }

    /**
     * Mengambil data user berdasarkan ID.
     */
    public function get_by_id(int $id) {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }
}
