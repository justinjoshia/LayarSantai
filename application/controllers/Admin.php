<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Film_model', 'Session_model']);
        $this->load->library(['form_validation', 'session']);
        
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'admin') {
            redirect('auth/login');
        }
    }

    public function dashboard() {
        $data['active_sessions'] = $this->Session_model->get_active_sessions();
        $data['total_films'] = count($this->Film_model->get_all_films());
        
        $this->load->view('layouts/admin_header');
        $this->load->view('admin/dashboard', $data);
    }

    public function films() {
        $data['films'] = $this->Film_model->get_all_films();
        
        $this->load->view('layouts/admin_header');
        $this->load->view('admin/films', $data);
    }

 public function add_film() {
    $this->form_validation->set_rules('title', 'Title', 'required');
    $this->form_validation->set_rules('description', 'Description', 'required');
    $this->form_validation->set_rules('category', 'Category', 'required');
    $this->form_validation->set_rules('duration', 'Duration', 'required|numeric');
    $this->form_validation->set_rules('release_year', 'Release Year', 'required|numeric|exact_length[4]');
    $this->form_validation->set_rules('director', 'Director', 'required');

    if ($this->form_validation->run() == TRUE) {
        $thumbnail_file = null;
        $video_file = null;

        // Upload Thumbnail
        if (!empty($_FILES['thumbnail_file']['name'])) {
            $config['upload_path'] = './uploads/thumbnails/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size'] = 2048; // 2MB
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('thumbnail_file')) {
                $thumbnail_data = $this->upload->data();
                $thumbnail_file = $thumbnail_data['file_name'];
            } else {
                $this->session->set_flashdata('error', 'Thumbnail upload failed: ' . $this->upload->display_errors());
                redirect('admin/films/add');
            }
        }

        // Upload Video - 500MB
        if (!empty($_FILES['video_file']['name'])) {
            $config['upload_path'] = './uploads/videos/';
            $config['allowed_types'] = 'mp4|mov|avi|mkv|wmv|flv|webm|3gp|m4v|mpg|mpeg';
            $config['max_size'] = 819200; // 500MB - DIGANTI
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('video_file')) {
                $video_data = $this->upload->data();
                $video_file = $video_data['file_name'];
            } else {
                $this->session->set_flashdata('error', 'Video upload failed: ' . $this->upload->display_errors());
                redirect('admin/films/add');
            }
        }

        $data = array(
            'title' => $this->input->post('title'),
            'description' => $this->input->post('description'),
            'category' => $this->input->post('category'),
            'genre' => $this->input->post('genre'),
            'duration' => $this->input->post('duration'),
            'release_year' => $this->input->post('release_year'),
            'director' => $this->input->post('director'),
            'cast' => $this->input->post('cast'),
            'video_url' => $this->input->post('video_url'),
            'video_file' => $video_file,
            'thumbnail' => $this->input->post('thumbnail'),
            'thumbnail_file' => $thumbnail_file,
            'featured' => $this->input->post('featured') ? 1 : 0
        );

        // Jika tidak upload thumbnail file, gunakan default
        if (empty($thumbnail_file) && empty($data['thumbnail'])) {
            $data['thumbnail'] = 'https://via.placeholder.com/300x450/000000/FFFFFF?text=No+Image';
        }

        if ($this->Film_model->add_film($data)) {
            $this->session->set_flashdata('success', 'Film added successfully.');
            redirect('admin/films');
        } else {
            $this->session->set_flashdata('error', 'Failed to add film.');
        }
    }

    $this->load->view('layouts/admin_header');
    $this->load->view('admin/add_film');
}

public function edit_film($id) {
    $data['film'] = $this->Film_model->get_film_by_id($id);
    if (!$data['film']) {
        show_404();
    }

    $this->form_validation->set_rules('title', 'Title', 'required');
    $this->form_validation->set_rules('description', 'Description', 'required');
    $this->form_validation->set_rules('category', 'Category', 'required');
    $this->form_validation->set_rules('duration', 'Duration', 'required|numeric');
    $this->form_validation->set_rules('release_year', 'Release Year', 'required|numeric|exact_length[4]');
    $this->form_validation->set_rules('director', 'Director', 'required');

    if ($this->form_validation->run() == TRUE) {
        $update_data = array(
            'title' => $this->input->post('title'),
            'description' => $this->input->post('description'),
            'category' => $this->input->post('category'),
            'genre' => $this->input->post('genre'),
            'duration' => $this->input->post('duration'),
            'release_year' => $this->input->post('release_year'),
            'director' => $this->input->post('director'),
            'cast' => $this->input->post('cast'),
            'video_url' => $this->input->post('video_url'),
            'featured' => $this->input->post('featured') ? 1 : 0
        );

        // Handle thumbnail file upload
        if (!empty($_FILES['thumbnail_file']['name'])) {
            $config['upload_path'] = './uploads/thumbnails/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size'] = 2048;
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('thumbnail_file')) {
                // Delete old thumbnail file if exists
                if ($data['film']->thumbnail_file) {
                    $old_thumb_path = './uploads/thumbnails/' . $data['film']->thumbnail_file;
                    if (file_exists($old_thumb_path)) {
                        unlink($old_thumb_path);
                    }
                }
                
                $thumbnail_data = $this->upload->data();
                $update_data['thumbnail_file'] = $thumbnail_data['file_name'];
                $update_data['thumbnail'] = ''; // Clear URL if file uploaded
            } else {
                $this->session->set_flashdata('error', 'Thumbnail upload failed: ' . $this->upload->display_errors());
                redirect('admin/films/edit/' . $id);
            }
        } elseif ($this->input->post('thumbnail')) {
            $update_data['thumbnail'] = $this->input->post('thumbnail');
        

        // Handle video file upload
        if (!empty($_FILES['video_file']['name'])) {
            $config['upload_path'] = './uploads/videos/';
            $config['allowed_types'] = 'mp4|mov|avi|mkv|wmv|flv|webm|3gp|m4v|mpg|mpeg';
            $config['max_size'] = 819200; // 500MB 
            $config['encrypt_name'] = TRUE;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('video_file')) {
                // Delete old video file if exists
                if ($data['film']->video_file) {
                    $old_video_path = './uploads/videos/' . $data['film']->video_file;
                    if (file_exists($old_video_path)) {
                        unlink($old_video_path);
                    }
                }
                
                $video_data = $this->upload->data();
                $update_data['video_file'] = $video_data['file_name'];
                $update_data['video_url'] = ''; // Clear URL if file uploaded
            } else {
                $this->session->set_flashdata('error', 'Video upload failed: ' . $this->upload->display_errors());
                redirect('admin/films/edit/' . $id);
            }
        }
        } elseif ($this->input->post('video_url')) {
            $update_data['video_url'] = $this->input->post('video_url');
        }

        if ($this->Film_model->update_film($id, $update_data)) {
            $this->session->set_flashdata('success', 'Film updated successfully.');
            redirect('admin/films');
        } else {
            $this->session->set_flashdata('error', 'Failed to update film.');
        }
    }

    $this->load->view('layouts/admin_header');
    $this->load->view('admin/edit_film', $data);
}

    public function delete_film($id) {
        if ($this->Film_model->delete_film($id)) {
            $this->session->set_flashdata('success', 'Film deleted successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete film.');
        }
        redirect('admin/films');
    }
}