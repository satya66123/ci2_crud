<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('form_validation');
        $this->load->helper(['url', 'form']);
    }

    // READ — List all users
    public function index()
    {
        $data['users'] = $this->User_model->get_all_users();
        $this->load->view('users/index', $data);
    }

    // CREATE — Show form and save user
   public function create()
{
    $this->form_validation->set_rules('name', 'Name', 'required');
    $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');

    if ($this->form_validation->run() === FALSE) {
        $this->load->view('users/create');
    } else {
        $data = [
            'name'  => $this->input->post('name'),
            'email' => $this->input->post('email')
        ];
        $this->User_model->insert_user($data);

        // ✅ Add success flash message
        $this->session->set_flashdata('success', 'User added successfully!');
        redirect('users');
    }
}


  public function edit($id)
{
    $user = $this->User_model->get_user($id);
    if (!$user) show_404();

    $submitted_email = $this->input->post('email');
    $this->form_validation->set_rules('name', 'Name', 'required');

    if ($submitted_email !== $user->email) {
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
    } else {
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
    }

    if ($this->form_validation->run() === FALSE) {
        $data['user'] = $user;
        $this->load->view('users/edit', $data);
    } else {
        $data = [
            'name'  => $this->input->post('name'),
            'email' => $submitted_email
        ];
        $this->User_model->update_user($id, $data);

        // ✅ Add success flash message
        $this->session->set_flashdata('success', 'User updated successfully!');
        redirect('users');
    }
}

    // DELETE
   public function delete($id)
{
    if ($this->User_model->delete_user($id)) {
        // ✅ Flash success message
        $this->session->set_flashdata('success', 'User deleted successfully!');
    } else {
        // ⚠️ Optional: Flash error message if delete fails
        $this->session->set_flashdata('error', 'Failed to delete user.');
    }

    redirect('users');
}
}
