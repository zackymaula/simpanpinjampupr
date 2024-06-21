<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Anggota extends CI_Controller
{

	public function index()
	{
		$data['title'] = 'Anggota';

		$this->load->view('../../templates/header', $data);
		$this->load->view('../../templates/sidebar', $data);
		$this->load->view('v_anggota');
		$this->load->view('../../templates/footer');
	}
}
