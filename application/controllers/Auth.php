<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');
        $this->load->helper(array('url', 'form'));
        $this->load->library('form_validation');
    }

    public function index()
    {
        if ($this->session->userdata('user_id')) redirect('upload');
        $this->load->view('auth/login');
    }

    public function register()
    {
        if ($this->session->userdata('user_id')) redirect('upload');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/register');
            return;
        }
        $email = $this->input->post('email', true);
        $password_hash = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
        $user_id = $this->User_model->create($email, $password_hash);
        if ($user_id) {
            $this->session->set_flashdata('success', 'Registration successful. Please login.');
            redirect('/');
        }
        show_error('Unable to create user', 500);
    }

    public function login_action()
    {
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');
        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/login');
            return;
        }
        $email = $this->input->post('email', true);
        $password = $this->input->post('password');
        $user = $this->User_model->get_by_email($email);
        if (!$user || !password_verify($password, $user->password)) {
            $this->session->set_flashdata('error', 'Invalid credentials');
            redirect('/');
        }
        $this->session->set_userdata(['user_id' => $user->id, 'email' => $user->email]);
        $this->session->sess_regenerate(TRUE);
        redirect('upload');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('/');
    }
}
