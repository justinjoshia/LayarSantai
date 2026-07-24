<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Film_model');
        $this->load->library('session');
        $this->load->model(['Film_model', 'Wishlist_model']);
        
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }

    public function index() {
        $data['featured_films'] = $this->Film_model->get_featured_films();
        $data['all_films'] = $this->Film_model->get_all_films();
        $data['categories'] = $this->Film_model->get_all_categories(); // TAMBAH INI
        
        $this->load->view('layouts/header');
        $this->load->view('home', $data);
        $this->load->view('layouts/footer');
    }

    public function film($id) {
        $data['film'] = $this->Film_model->get_film_by_id($id);
        if (!$data['film']) {
            show_404();
        }
        
        $this->load->view('layouts/header');
        $this->load->view('film_detail', $data);
        $this->load->view('layouts/footer');
    }

    public function search() {
        $keyword = $this->input->get('q');
        $data['films'] = $this->Film_model->search_films($keyword);
        $data['search_term'] = $keyword;
        
        $this->load->view('layouts/header');
        $this->load->view('search_results', $data);
        $this->load->view('layouts/footer');
    }
    
    public function category($category_slug) {
    // Validasi category
    $valid_categories = ['action', 'comedy', 'drama', 'horror', 'anime', 'romance'];
    
    if (!in_array($category_slug, $valid_categories)) {
        show_404();
    }
    
    // Get films by category
    $data['films'] = $this->Film_model->get_films_by_category($category_slug);
    $data['current_category'] = ucfirst($category_slug);
    $data['category_slug'] = $category_slug;
    
    $this->load->view('layouts/header');
    $this->load->view('category_films', $data);
    $this->load->view('layouts/footer');
    }

    public function wishlist() {
    if (!$this->session->userdata('logged_in')) {
        redirect('auth/login');
    }

    $user_id = $this->session->userdata('user_id');
    $this->load->model('Wishlist_model');
    
    $data['wishlist_films'] = $this->Wishlist_model->get_wishlist($user_id);
    
    $this->load->view('layouts/header');
    $this->load->view('wishlist', $data);
    $this->load->view('layouts/footer');
}

public function toggle_wishlist($film_id) {
    if (!$this->session->userdata('logged_in')) {
        echo json_encode(['status' => 'error', 'message' => 'Please login first']);
        return;
    }

    $user_id = $this->session->userdata('user_id');
    $this->load->model('Wishlist_model');
    
    if ($this->Wishlist_model->is_in_wishlist($user_id, $film_id)) {
        // Remove from wishlist
        $this->Wishlist_model->remove_from_wishlist($user_id, $film_id);
        echo json_encode(['status' => 'removed', 'message' => 'Removed from wishlist']);
    } else {
        // Add to wishlist
        $this->Wishlist_model->add_to_wishlist($user_id, $film_id);
        echo json_encode(['status' => 'added', 'message' => 'Added to wishlist']);
    }
}

public function profile() {
    if (!$this->session->userdata('logged_in')) {
        redirect('auth/login');
    }

    $this->load->model('User_model');
    $user_id = $this->session->userdata('user_id');
    
    if ($_POST) {
        $this->form_validation->set_rules('full_name', 'Full Name', 'trim|max_length[255]');
        $this->form_validation->set_rules('current_password', 'Current Password', 'trim');
        $this->form_validation->set_rules('new_password', 'New Password', 'trim|min_length[6]');
        $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'trim|matches[new_password]');

        if ($this->form_validation->run() == TRUE) {
            $update_data = array();
            
            // Update full name
            if ($this->input->post('full_name')) {
                $update_data['full_name'] = $this->input->post('full_name');
            }
            
            // Update password jika diisi
            if ($this->input->post('current_password') && $this->input->post('new_password')) {
                $current_user = $this->User_model->get_user_by_id($user_id);
                
                if (password_verify($this->input->post('current_password'), $current_user->password)) {
                    $update_data['password'] = password_hash($this->input->post('new_password'), PASSWORD_DEFAULT);
                } else {
                    $this->session->set_flashdata('error', 'Current password is incorrect');
                    redirect('home/profile');
                }
            }
            
            if (!empty($update_data)) {
                if ($this->User_model->update_user($user_id, $update_data)) {
                    // Update session jika nama berubah
                    if (isset($update_data['full_name'])) {
                        $this->session->set_userdata('full_name', $update_data['full_name']);
                    }
                    $this->session->set_flashdata('success', 'Profile updated successfully');
                } else {
                    $this->session->set_flashdata('error', 'Failed to update profile');
                }
            }
            
            redirect('home/profile');
        }
    }

    $data['user'] = $this->User_model->get_user_by_id($user_id);
    
    $this->load->view('layouts/header');
    $this->load->view('profile', $data);
    $this->load->view('layouts/footer');
}
}