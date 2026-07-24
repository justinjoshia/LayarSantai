<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wishlist_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function add_to_wishlist($user_id, $film_id) {
        $data = array(
            'user_id' => $user_id,
            'film_id' => $film_id
        );
        return $this->db->insert('wishlists', $data);
    }

    public function remove_from_wishlist($user_id, $film_id) {
        $this->db->where('user_id', $user_id);
        $this->db->where('film_id', $film_id);
        return $this->db->delete('wishlists');
    }

    public function is_in_wishlist($user_id, $film_id) {
        $this->db->where('user_id', $user_id);
        $this->db->where('film_id', $film_id);
        return $this->db->get('wishlists')->num_rows() > 0;
    }

    public function get_wishlist($user_id) {
        $this->db->select('films.*, wishlists.created_at as added_date');
        $this->db->from('wishlists');
        $this->db->join('films', 'films.id = wishlists.film_id');
        $this->db->where('wishlists.user_id', $user_id);
        $this->db->order_by('wishlists.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_wishlist_count($user_id) {
        $this->db->where('user_id', $user_id);
        return $this->db->get('wishlists')->num_rows();
    }
}