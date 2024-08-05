<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Angsuran extends CI_Controller
{

	public function index()
	{
		$data['title'] = 'Angsuran';

		$this->load->view('../../templates/header', $data);
		$this->load->view('../../templates/sidebar', $data);
		$this->load->view('v_angsuran');
		$this->load->view('../../templates/footer');
	}

	public function detail()
	{
		$data['title'] = 'Detail Angsuran';

		$this->load->view('../../templates/header', $data);
		$this->load->view('../../templates/sidebar', $data);
		$this->load->view('v_angsuran_detail');
		$this->load->view('../../templates/footer');
	}
}
