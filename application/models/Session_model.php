<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Session_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function log_session($user_id) {
        $data = array(
            'user_id' => $user_id,
            'ip_address' => $this->input->ip_address(),
            'user_agent' => $this->input->user_agent()
        );
        return $this->db->insert('user_sessions', $data);
    }

    public function get_active_sessions() {
        $this->db->select('user_sessions.*, users.username, users.email');
        $this->db->from('user_sessions');
        $this->db->join('users', 'users.id = user_sessions.user_id');
        $this->db->order_by('login_time', 'DESC');
        return $this->db->get()->result();
    }
}