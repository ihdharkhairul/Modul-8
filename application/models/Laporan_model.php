<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model: Laporan_model
 * Mengelola seluruh operasi CRUD tabel laporan_lingkungan.
 */
class Laporan_model extends CI_Model {

    private $table = 'laporan_lingkungan';

    public function __construct() {
        parent::__construct();
    }

    // ── CREATE ────────────────────────────────────────────────
    public function insert(array $data): bool {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->insert($this->table, $data);
    }

    // ── READ ALL (dengan filter & role) ──────────────────────
    public function get_all(array $user, string $search = '', string $kategori = ''): array {
        $this->db->select('l.*, u.name as pelapor')
                 ->from($this->table . ' l')
                 ->join('users u', 'u.id = l.user_id');

        // Citizen hanya lihat laporan milik sendiri
        if ($user['role'] === 'citizen') {
            $this->db->where('l.user_id', $user['id']);
        }

        if ($search) {
            $this->db->group_start()
                     ->like('l.judul', $search)
                     ->or_like('l.lokasi', $search)
                     ->group_end();
        }

        if ($kategori) {
            $this->db->where('l.kategori', $kategori);
        }

        return $this->db->order_by('l.created_at', 'DESC')->get()->result();
    }

    // ── READ SINGLE ───────────────────────────────────────────
    public function get_by_id(int $id, array $user) {
        $this->db->where('id', $id);

        // Citizen hanya bisa akses milik sendiri
        if ($user['role'] === 'citizen') {
            $this->db->where('user_id', $user['id']);
        }

        return $this->db->get($this->table)->row();
    }

    // ── READ RECENT (untuk dashboard) ────────────────────────
    public function get_recent(array $user, int $limit = 5): array {
        $this->db->select('l.*, u.name as pelapor')
                 ->from($this->table . ' l')
                 ->join('users u', 'u.id = l.user_id');

        if ($user['role'] === 'citizen') {
            $this->db->where('l.user_id', $user['id']);
        }

        return $this->db->order_by('l.created_at', 'DESC')
                        ->limit($limit)
                        ->get()->result();
    }

    // ── UPDATE ────────────────────────────────────────────────
    public function update(int $id, array $data, array $user): bool {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);

        if ($user['role'] === 'citizen') {
            $this->db->where('user_id', $user['id']);
        }

        return $this->db->update($this->table, $data);
    }

    // ── DELETE ────────────────────────────────────────────────
    public function delete(int $id, array $user): bool {
        $this->db->where('id', $id);

        if ($user['role'] === 'citizen') {
            $this->db->where('user_id', $user['id']);
        }

        return $this->db->delete($this->table);
    }

    // ── STATISTIK ─────────────────────────────────────────────
    public function get_stats(array $user): array {
        $this->db->select('
            COUNT(*) as total,
            SUM(status = "Pending")  as pending,
            SUM(status = "Diproses") as diproses,
            SUM(status = "Selesai")  as selesai
        ');

        if ($user['role'] === 'citizen') {
            $this->db->where('user_id', $user['id']);
        }

        return (array) $this->db->get($this->table)->row();
    }
}
