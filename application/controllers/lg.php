<?php
class lg extends CI_Controller {
 /*   public function index() {
        // Load the login view initially without showing the password field.
        $data['show_password_field'] = false;
        $this->load->view('login_view', $data);
    }

    public function process_login() {
        $username = $this->input->post('username');

        // Check if a specific username should trigger the password field display.
        if ($username === 'your_special_username') {
            $data['show_password_field'] = true;
        } else {
            $data['show_password_field'] = false;
        }

        $this->load->view('login_view', $data);
    }*/
    


    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function index() {
        $this->load->view('login');
    }

    public function check_username() {
        $username = $this->input->post('username');
        $user_exists = $this->User_model->check_username_exists($username);
        
        if ($user_exists) {
            $data['username'] = $username;
            $this->load->view('login_with_password', $data);
        } else {
            // Handle the case when the username does not exist
            $this->load->view('login', ['error' => 'Username not found']);
        }
    }
}


?>
