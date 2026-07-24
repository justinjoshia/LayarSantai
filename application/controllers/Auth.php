<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->model('Session_model');
        $this->load->library(['form_validation', 'session']);
    }

    public function index() {
        redirect('auth/login');
    }

    public function login() {
        if ($this->session->userdata('logged_in')) {
            $this->_redirect_based_on_role();
        }

        $this->form_validation->set_rules('username', 'Username/Email', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == TRUE) {
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            $user = $this->User_model->login($username, $password);

            if ($user) {
                $session_data = array(
                    'user_id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                    'role' => $user->role,
                    'logged_in' => TRUE
                );

                $this->session->set_userdata($session_data);
                $this->Session_model->log_session($user->id);
                $this->_redirect_based_on_role($user->role);
            } else {
                $this->session->set_flashdata('error', 'Invalid username/email or password');
            }
        }

        $this->load->view('auth/login');
    }

    public function register() {
        if ($this->session->userdata('logged_in')) {
            $this->_redirect_based_on_role();
        }

        $this->form_validation->set_rules('username', 'Username', 'required|min_length[3]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');

        if ($this->form_validation->run() == TRUE) {
            $username = $this->input->post('username');
            $email = $this->input->post('email');
            
            if ($this->User_model->is_username_exists($username)) {
                $this->session->set_flashdata('error', 'Username already exists');
            } elseif ($this->User_model->is_email_exists($email)) {
                $this->session->set_flashdata('error', 'Email already exists');
            } else {
                $data = array(
                    'username' => $username,
                    'email' => $email,
                    'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT)
                );

                if ($this->User_model->register($data)) {
                    $this->session->set_flashdata('success', 'Registration successful. Please login.');
                    redirect('auth/login');
                } else {
                    $this->session->set_flashdata('error', 'Registration failed. Please try again.');
                }
            }
        }

        $this->load->view('auth/register');
    }

    public function logout() {
        $this->session->unset_userdata(['user_id', 'username', 'email', 'role', 'logged_in']);
        $this->session->sess_destroy();
        redirect('auth/login');
    }

    private function _redirect_based_on_role($role = null) {
        $role = $role ?: $this->session->userdata('role');
        
        if ($role == 'admin') {
            redirect('admin/dashboard');
        } else {
            redirect('home');
        }
    }
}