<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Film_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

public function get_all_films($limit = null, $offset = null) {
    if ($limit) {
        $this->db->limit($limit, $offset);
    }
    $this->db->order_by('created_at', 'DESC');
    return $this->db->get('films')->result();
}

    public function get_featured_films() {
        $this->db->where('featured', 1);
        return $this->db->get('films')->result();
    }

    public function get_film_by_id($id) {
        $this->db->where('id', $id);
        return $this->db->get('films')->row();
    }

    public function add_film($data) {
        return $this->db->insert('films', $data);
    }

    public function update_film($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('films', $data);
    }

    public function delete_film($id) {
        $this->db->where('id', $id);
        return $this->db->delete('films');
    }

    public function search_films($keyword) {
        $this->db->like('title', $keyword);
        $this->db->or_like('genre', $keyword);
        $this->db->or_like('director', $keyword);
        return $this->db->get('films')->result();
    }

    public function get_films_by_category($category) {
    $this->db->where('category', $category);
    $this->db->order_by('created_at', 'DESC');
    return $this->db->get('films')->result();
    }

    public function get_all_categories() {
        $this->db->select('category, COUNT(*) as total');
        $this->db->from('films');
        $this->db->where('category IS NOT NULL');
        $this->db->group_by('category');
        return $this->db->get()->result();
    }
}