<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Register a new user
     */
    public function register($first_name, $last_name, $email, $password, $user_type)
    {
        $data = array(
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'user_type' => $user_type,
            'is_profile_completed' => 0
        );

        return $this->db->insert('users', $data);
    }

    /**
     * Check if email exists
     */
    public function email_exists($email)
    {
        $this->db->where('email', $email);
        $query = $this->db->get('users');
        return $query->num_rows() > 0;
    }

    /**
     * Get user by email
     */
    public function get_user_by_email($email)
    {
        $this->db->where('email', $email);
        $query = $this->db->get('users');
        return $query->row();
    }

    /**
     * Get user by ID
     */
    public function get_user_by_id($user_id)
    {
        $this->db->where('user_id', $user_id);
        $query = $this->db->get('users');
        return $query->row();
    }

    /**
     * Verify password
     */
    public function verify_password($password, $hashed_password)
    {
        return password_verify($password, $hashed_password);
    }

    /**
     * Check if profile is completed
     */
    public function is_profile_completed($user_id)
    {
        $user = $this->get_user_by_id($user_id);
        return $user ? $user->is_profile_completed : false;
    }

    /**
     * Mark profile as completed
     */
    public function mark_profile_completed($user_id)
    {
        $this->db->where('user_id', $user_id);
        return $this->db->update('users', array('is_profile_completed' => 1));
    }

    /**
     * Get all dealers with pagination
     */
    public function get_dealers($limit, $offset, $zip_code = null)
    {
        $this->db->select('u.user_id, u.first_name, u.last_name, u.email, d.city, d.state, d.zip_code');
        $this->db->from('users u');
        $this->db->join('dealer_profiles d', 'u.user_id = d.user_id', 'inner');
        $this->db->where('u.user_type', 'Dealer');
        
        if ($zip_code) {
            $this->db->where('d.zip_code', $zip_code);
        }
        
        $this->db->limit($limit, $offset);
        $this->db->order_by('u.first_name', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Get total dealers count
     */
    public function get_dealers_count($zip_code = null)
    {
        $this->db->from('users u');
        $this->db->join('dealer_profiles d', 'u.user_id = d.user_id', 'inner');
        $this->db->where('u.user_type', 'Dealer');
        
        if ($zip_code) {
            $this->db->where('d.zip_code', $zip_code);
        }
        
        return $this->db->count_all_results();
    }

    /**
     * Get unique zip codes for filtering
     */
    public function get_unique_zip_codes()
    {
        $this->db->select('zip_code');
        $this->db->distinct();
        $this->db->from('dealer_profiles');
        $this->db->order_by('zip_code', 'ASC');
        return $this->db->get()->result();
    }
}