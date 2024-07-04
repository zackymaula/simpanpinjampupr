<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pinjaman extends CI_Controller
{

	public function index()
	{
		$data['title'] = 'Pinjaman';

		$this->load->view('../../templates/header', $data);
		$this->load->view('../../templates/sidebar', $data);
		$this->load->view('v_pinjaman');
		$this->load->view('../../templates/footer');
	}

	public function tambah()
	{
		$data['title'] = 'Tambah Pinjaman';

		$this->load->view('../../templates/header', $data);
		$this->load->view('../../templates/sidebar', $data);
		$this->load->view('v_pinjaman_tambah');
		$this->load->view('../../templates/footer');
	}
}
