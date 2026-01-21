<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dealer extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->model('Dealer_model');
        $this->load->library('form_validation');
        $this->load->library('pagination');

        // Check if user is logged in
        if (!$this->session->has_userdata('user_id')) {
            redirect('auth/login');
        }
    }

    /**
     * Complete dealer profile (first login)
     */
    public function complete_profile()
    {
        if ($this->session->userdata('user_type') != 'Dealer') {
            redirect('dashboard');
        }

        if ($this->User_model->is_profile_completed($this->session->userdata('user_id'))) {
            redirect('dashboard');
        }

        $this->load->view('complete_profile.html');
    }

    /**
     * Save dealer profile via AJAX
     */
    public function save_profile()
    {
        if (!$this->input->is_ajax_request()) {
            show_error('Invalid request', 403);
        }

        if ($this->session->userdata('user_type') != 'Dealer') {
            echo json_encode([
                'success' => false,
                'message' => 'Unauthorized'
            ]);
            return;
        }

        // Form validation
        $this->form_validation->set_rules('city', 'City', 'required|trim|min_length[2]|max_length[50]');
        $this->form_validation->set_rules('state', 'State', 'required|trim|min_length[2]|max_length[50]');
        $this->form_validation->set_rules('zip_code', 'Zip Code', 'required|trim|numeric|exact_length[5]');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->form_validation->error_array()
            ]);
            return;
        }

        $user_id = $this->session->userdata('user_id');
        $city = $this->input->post('city');
        $state = $this->input->post('state');
        $zip_code = $this->input->post('zip_code');

        if ($this->Dealer_model->create_profile($user_id, $city, $state, $zip_code)) {
            $this->User_model->mark_profile_completed($user_id);
            echo json_encode([
                'success' => true,
                'message' => 'Profile completed successfully!',
                'redirect' => 'dashboard'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to save profile'
            ]);
        }
    }

    /**
     * Edit dealer profile page
     */
    public function edit_profile()
    {
        $user_id = $this->session->userdata('user_id');
        $data['dealer'] = $this->Dealer_model->get_dealer_details($user_id);

        if (!$data['dealer']) {
            redirect('dashboard');
        }

        $this->load->view('edit_profile.html', $data);
    }

    /**
     * Update dealer profile via AJAX
     */
    public function update_profile()
    {
        if (!$this->input->is_ajax_request()) {
            show_error('Invalid request', 403);
        }

        // Form validation
        $this->form_validation->set_rules('city', 'City', 'required|trim|min_length[2]|max_length[50]');
        $this->form_validation->set_rules('state', 'State', 'required|trim|min_length[2]|max_length[50]');
        $this->form_validation->set_rules('zip_code', 'Zip Code', 'required|trim|numeric|exact_length[5]');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->form_validation->error_array()
            ]);
            return;
        }

        $user_id = $this->session->userdata('user_id');
        $city = $this->input->post('city');
        $state = $this->input->post('state');
        $zip_code = $this->input->post('zip_code');

        if ($this->Dealer_model->update_profile($user_id, $city, $state, $zip_code)) {
            echo json_encode([
                'success' => true,
                'message' => 'Profile updated successfully!'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to update profile'
            ]);
        }
    }

    /**
     * View dealer list (for employees)
     */
    public function list_dealers()
    {
        if ($this->session->userdata('user_type') != 'Employee') {
            redirect('dashboard');
        }

        // Get filter
        $zip_code = $this->input->get('zip_code');
        
        // Pagination settings
        $config['base_url'] = base_url('dealer/list_dealers');
        $config['total_rows'] = $this->User_model->get_dealers_count($zip_code);
        $config['per_page'] = 10;
        $config['use_page_numbers'] = TRUE;
        $config['num_links'] = 5;
        
        // Bootstrap pagination styling
        $config['full_tag_open'] = '<nav><ul class="pagination">';
        $config['full_tag_close'] = '</ul></nav>';
        $config['first_link'] = 'First';
        $config['last_link'] = 'Last';
        $config['first_tag_open'] = '<li>';
        $config['first_tag_close'] = '</li>';
        $config['prev_tag_open'] = '<li>';
        $config['prev_tag_close'] = '</li>';
        $config['next_tag_open'] = '<li>';
        $config['next_tag_close'] = '</li>';
        $config['last_tag_open'] = '<li>';
        $config['last_tag_close'] = '</li>';
        $config['num_tag_open'] = '<li>';
        $config['num_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="active"><span>';
        $config['cur_tag_close'] = '<span class="sr-only">(current)</span></span></li>';
        
        if ($zip_code) {
            $config['suffix'] = '?zip_code=' . urlencode($zip_code);
        }

        $this->pagination->initialize($config);

        $page = $this->input->get('per_page') ? (int)$this->input->get('per_page') : 0;
        $offset = ($page - 1) * $config['per_page'];
        if ($offset < 0) $offset = 0;

        $data['dealers'] = $this->User_model->get_dealers($config['per_page'], $offset, $zip_code);
        $data['zip_codes'] = $this->User_model->get_unique_zip_codes();
        $data['selected_zip'] = $zip_code;
        $data['pagination_links'] = $this->pagination->create_links();

        $this->load->view('dealer_list.html', $data);
    }
}
?>
