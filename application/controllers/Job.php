<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Job extends PS_Controller
{
	public $title = 'JOBS';
	public $error;

	public function __construct()
	{
		parent::__construct();		
	}


	public function index()
	{
		$tabs = ['tab' => 'home'];
		$this->load->view('main_view', $tabs);
	}



} //--- end class
?>
