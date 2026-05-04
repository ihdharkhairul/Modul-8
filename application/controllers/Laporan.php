<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller: Laporan
 * Menangani CRUD laporan lingkungan + upload foto.
 * Satu tombol "Simpan" = proses CRUD + upload file sekaligus.
 * Extends Auth_Controller → hanya bisa diakses setelah login.
 */
class Laporan extends Auth_Controller {

    private $upload_path;
    private $kategori_list = ['Polusi Udara', 'Sampah Liar', 'Banjir', 'Kerusakan Pohon', 'Lainnya'];
    private $status_list   = ['Pending', 'Diproses', 'Selesai'];

    public function __construct() {
        parent::__construct();
        $this->load->model('Laporan_model');
        $this->upload_path = FCPATH . 'assets/uploads/';
    }

    // ── READ — Daftar semua laporan ───────────────────────────
    public function index() {
        $user   = $this->current_user;
        $search = $this->input->get('search', TRUE) ?? '';
        $kat    = $this->input->get('kategori', TRUE) ?? '';

        $data = [
            'title'         => 'Daftar Laporan',
            'user'          => $user,
            'laporan'       => $this->Laporan_model->get_all($user, $search, $kat),
            'kategori_list' => $this->kategori_list,
            'search'        => $search,
            'filter_kat'    => $kat,
        ];

        $this->load->view('layouts/header', $data);
        $this->load->view('laporan/index', $data);
        $this->load->view('layouts/footer');
    }

    // ── CREATE — Form tambah laporan ──────────────────────────
    public function create() {
        $data = [
            'title'         => 'Tambah Laporan',
            'user'          => $this->current_user,
            'kategori_list' => $this->kategori_list,
        ];

        $this->load->view('layouts/header', $data);
        $this->load->view('laporan/form', $data);
        $this->load->view('layouts/footer');
    }

    // ── STORE — Simpan laporan baru (CRUD + Upload satu submit) ──
    public function store() {
        $this->form_validation->set_rules('judul',     'Judul',     'required|max_length[200]');
        $this->form_validation->set_rules('kategori',  'Kategori',  'required');
        $this->form_validation->set_rules('lokasi',    'Lokasi',    'required|max_length[255]');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('laporan/create');
            return;
        }

        // Proses upload foto (bagian dari satu submit "Simpan")
        $foto = $this->_upload_foto();
        if ($foto === FALSE) {
            $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
            redirect('laporan/create');
            return;
        }

        // Simpan ke database
        $insert = [
            'user_id'   => $this->current_user['id'],
            'judul'     => $this->input->post('judul',     TRUE),
            'kategori'  => $this->input->post('kategori',  TRUE),
            'lokasi'    => $this->input->post('lokasi',    TRUE),
            'deskripsi' => $this->input->post('deskripsi', TRUE),
            'status'    => 'Pending',
            'foto'      => $foto,
        ];

        if ($this->Laporan_model->insert($insert)) {
            $this->session->set_flashdata('success', 'Laporan berhasil disimpan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan laporan.');
        }

        redirect('laporan');
    }

    // ── EDIT — Form edit laporan ──────────────────────────────
    public function edit($id) {
        $laporan = $this->Laporan_model->get_by_id($id, $this->current_user);
        if (!$laporan) {
            $this->session->set_flashdata('error', 'Laporan tidak ditemukan.');
            redirect('laporan');
        }

        $data = [
            'title'         => 'Edit Laporan',
            'user'          => $this->current_user,
            'laporan'       => $laporan,
            'kategori_list' => $this->kategori_list,
            'status_list'   => $this->status_list,
        ];

        $this->load->view('layouts/header', $data);
        $this->load->view('laporan/form', $data);
        $this->load->view('layouts/footer');
    }

    // ── UPDATE — Perbarui laporan (CRUD + Upload satu submit) ─
    public function update($id) {
        $laporan = $this->Laporan_model->get_by_id($id, $this->current_user);
        if (!$laporan) {
            $this->session->set_flashdata('error', 'Laporan tidak ditemukan.');
            redirect('laporan');
        }

        $this->form_validation->set_rules('judul',     'Judul',     'required|max_length[200]');
        $this->form_validation->set_rules('kategori',  'Kategori',  'required');
        $this->form_validation->set_rules('lokasi',    'Lokasi',    'required|max_length[255]');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('laporan/edit/' . $id);
            return;
        }

        // Proses upload foto baru jika ada (bagian dari satu submit "Simpan")
        $foto = $laporan->foto; // default pakai foto lama
        if (!empty($_FILES['foto']['name'])) {
            $foto_baru = $this->_upload_foto();
            if ($foto_baru === FALSE) {
                $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
                redirect('laporan/edit/' . $id);
                return;
            }
            // Hapus foto lama
            if ($laporan->foto && file_exists($this->upload_path . $laporan->foto)) {
                unlink($this->upload_path . $laporan->foto);
            }
            $foto = $foto_baru;
        }

        $update = [
            'judul'     => $this->input->post('judul',     TRUE),
            'kategori'  => $this->input->post('kategori',  TRUE),
            'lokasi'    => $this->input->post('lokasi',    TRUE),
            'deskripsi' => $this->input->post('deskripsi', TRUE),
            'status'    => $this->input->post('status',    TRUE),
            'foto'      => $foto,
        ];

        if ($this->Laporan_model->update($id, $update, $this->current_user)) {
            $this->session->set_flashdata('success', 'Laporan berhasil diperbarui!');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui laporan.');
        }

        redirect('laporan');
    }

    // ── DELETE ────────────────────────────────────────────────
    public function delete($id) {
        $laporan = $this->Laporan_model->get_by_id($id, $this->current_user);
        if (!$laporan) {
            $this->session->set_flashdata('error', 'Laporan tidak ditemukan.');
            redirect('laporan');
        }

        // Hapus file foto
        if ($laporan->foto && file_exists($this->upload_path . $laporan->foto)) {
            unlink($this->upload_path . $laporan->foto);
        }

        if ($this->Laporan_model->delete($id, $this->current_user)) {
            $this->session->set_flashdata('success', 'Laporan berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus laporan.');
        }

        redirect('laporan');
    }

    // ── HELPER: proses upload foto ────────────────────────────
    private function _upload_foto() {
        if (empty($_FILES['foto']['name'])) {
            return NULL; // tidak ada foto = boleh (opsional)
        }

        $config = [
            'upload_path'   => $this->upload_path,
            'allowed_types' => 'jpg|jpeg|png|webp',
            'max_size'      => 2048, // 2MB
            'encrypt_name'  => TRUE,
        ];

        $this->upload->initialize($config);

        if ($this->upload->do_upload('foto')) {
            return $this->upload->data('file_name');
        }

        return FALSE;
    }
}
