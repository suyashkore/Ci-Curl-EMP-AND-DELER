<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        // Check if user is logged in
        if (!$this->session->has_userdata('user_id')) {
            redirect('auth/login');
        }
    }

    /**
     * Dashboard index page
     */
    public function index()
    {
        $data['user_type'] = $this->session->userdata('user_type');
        $data['first_name'] = $this->session->userdata('first_name');
        $data['last_name'] = $this->session->userdata('last_name');

        $this->load->view('dashboard.html', $data);
    }
}
?>
