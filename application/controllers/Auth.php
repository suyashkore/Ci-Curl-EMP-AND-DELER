<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('form_validation');
    }

    /**
     * Load registration page
     */
    public function register()
    {
        if ($this->session->has_userdata('user_id')) {
            redirect('dashboard');
        }
        $this->load->view('register.html');
    }

    /**
     * Handle user registration via AJAX
     */
    public function do_register()
    {
        if (!$this->input->is_ajax_request()) {
            show_error('Invalid request', 403);
        }

        // Form validation
        $this->form_validation->set_rules('first_name', 'First Name', 'required|trim|min_length[2]|max_length[50]');
        $this->form_validation->set_rules('last_name', 'Last Name', 'required|trim|min_length[2]|max_length[50]');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|max_length[100]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]|max_length[255]');
        $this->form_validation->set_rules('user_type', 'User Type', 'required|in_list[Employee,Dealer]');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->form_validation->error_array()
            ]);
            return;
        }

        $email = $this->input->post('email');
        $first_name = $this->input->post('first_name');
        $last_name = $this->input->post('last_name');
        $password = $this->input->post('password');
        $user_type = $this->input->post('user_type');

        // Check if email already exists
        if ($this->User_model->email_exists($email)) {
            echo json_encode([
                'success' => false,
                'message' => 'Email already registered'
            ]);
            return;
        }

        // Register user
        if ($this->User_model->register($first_name, $last_name, $email, $password, $user_type)) {
            echo json_encode([
                'success' => true,
                'message' => 'Registration successful! Please login.',
                'redirect' => 'auth/login'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Registration failed. Please try again.'
            ]);
        }
    }

    /**
     * Check if email exists (AJAX)
     */
    public function check_email()
    {
        if (!$this->input->is_ajax_request()) {
            show_error('Invalid request', 403);
        }

        $email = $this->input->post('email');
        
        if (empty($email)) {
            echo json_encode(['exists' => false]);
            return;
        }

        $exists = $this->User_model->email_exists($email);
        echo json_encode(['exists' => $exists]);
    }

    /**
     * Load login page
     */
    public function login()
    {
        if ($this->session->has_userdata('user_id')) {
            redirect('dashboard');
        }
        $this->load->view('login.html');
    }

    /**
     * Handle user login via AJAX
     */
    public function do_login()
    {
        if (!$this->input->is_ajax_request()) {
            show_error('Invalid request', 403);
        }

        // Form validation
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->form_validation->error_array()
            ]);
            return;
        }

        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $user = $this->User_model->get_user_by_email($email);

        if (!$user || !$this->User_model->verify_password($password, $user->password)) {
            echo json_encode([
                'success' => false,
                'message' => 'Invalid email or password'
            ]);
            return;
        }

        // Set session
        $this->session->set_userdata([
            'user_id' => $user->user_id,
            'email' => $user->email,
            'first_name' => $user->first_name,
            'last_name' => $user->last_name,
            'user_type' => $user->user_type
        ]);

        // Check if dealer profile is completed
        if ($user->user_type == 'Dealer' && !$user->is_profile_completed) {
            echo json_encode([
                'success' => true,
                'message' => 'Login successful!',
                'redirect' => 'dealer/complete_profile'
            ]);
        } else {
            echo json_encode([
                'success' => true,
                'message' => 'Login successful!',
                'redirect' => 'dashboard'
            ]);
        }
    }

    /**
     * Logout
     */
    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
?>
