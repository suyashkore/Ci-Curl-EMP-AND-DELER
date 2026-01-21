<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dealer_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Create dealer profile
     */
    public function create_profile($user_id, $city, $state, $zip_code)
    {
        $data = array(
            'user_id' => $user_id,
            'city' => $city,
            'state' => $state,
            'zip_code' => $zip_code
        );

        return $this->db->insert('dealer_profiles', $data);
    }

    /**
     * Get dealer profile by user ID
     */
    public function get_profile($user_id)
    {
        $this->db->where('user_id', $user_id);
        $query = $this->db->get('dealer_profiles');
        return $query->row();
    }

    /**
     * Update dealer profile
     */
    public function update_profile($user_id, $city, $state, $zip_code)
    {
        $data = array(
            'city' => $city,
            'state' => $state,
            'zip_code' => $zip_code
        );

        $this->db->where('user_id', $user_id);
        return $this->db->update('dealer_profiles', $data);
    }

    /**
     * Get dealer details with user info
     */
    public function get_dealer_details($user_id)
    {
        $this->db->select('u.user_id, u.first_name, u.last_name, u.email, u.user_type, d.*');
        $this->db->from('users u');
        $this->db->join('dealer_profiles d', 'u.user_id = d.user_id', 'inner');
        $this->db->where('u.user_id', $user_id);
        $query = $this->db->get();
        return $query->row();
    }
}
?>
