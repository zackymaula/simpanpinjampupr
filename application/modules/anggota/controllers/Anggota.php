<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Anggota extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('anggota_model');
	}

	public function index()
	{
		$data['title'] = 'Anggota';
		$data['anggota'] = $this->anggota_model->get_data('anggota')->result();

		$this->load->view('../../templates/header', $data);
		$this->load->view('../../templates/sidebar', $data);
		$this->load->view('v_anggota');
		$this->load->view('../../templates/footer');
	}

	public function tambah()
	{
		$data['title'] = 'Tambah Anggota';

		$this->load->view('../../templates/header', $data);
		$this->load->view('../../templates/sidebar', $data);
		$this->load->view('v_anggota_tambah');
		$this->load->view('../../templates/footer');
	}

	public function tambah_aksi()
	{
		$nomor_anggota = '1';

		$data = array(
			'nomor_anggota' => $nomor_anggota,
			'nama' => $this->input->post('nama_anggota'),
			'alamat' => $this->input->post('alamat_anggota'),
			'no_hp' => $this->input->post('no_hp_anggota'),
		);

		$this->anggota_model->insert_data($data, 'anggota');
		$this->session->set_flashdata('pesan', '<div class="alert alert-success alert-dismissible fade show" role="alert">
													Data berhasil ditambahkan !
													<button type="button" class="btn-close" data-bs-dismiss="alert" aria-hidden="true" aria-label="Close"></button>
												</div>');
		redirect('anggota');
	}
}
