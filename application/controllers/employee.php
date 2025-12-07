<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class employee extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('form');
        $this->load->helper('url');
        $this->load->database();
        $this->load->library('pagination');
        $this->load->library('form_validation');
        $this->load->library('upload');

        //load the employee model
        $this->load->model('employee_model');
    }

    //index function
    function index($offset = 0)
    {

//pagination
      /*  $this->load->library('pagination');
    
        // Configure pagination
        $config['base_url'] = site_url('employee/index'); // Define the base URL for pagination links
        $config['total_rows'] = $this->employee_model->getTotalRows(); // Get the total number of rows from your model
        $config['per_page'] = 4; // Number of records per page
        $config['uri_segment'] = 3; // URL segment containing the offset
    
        // Initialize pagination
        $this->pagination->initialize($config);
    
        // Fetch data for the current page using the offset
        $data['employees'] = $this->employee_model->getEmployees($config['per_page'], $offset);
        $data['department'] = $this->employee_model->get_department();
        $data['designation'] = $this->employee_model->get_designation();
    
        // ... rest of your code ...
    
        // Load your view with pagination data
        $this->load->view('employee_view', $data);*/
    
//pagination

        //fetch data from department and designation tables
        $data['department'] = $this->employee_model->get_department();
        $data['designation'] = $this->employee_model->get_designation();



        // if($this->input->post()){  

		// 	$config = array(
		// 		'file_name'=>time(),
		// 		'overwrite'=>TRUE,
		// 		'max_width'=>'1028',
		// 		'max_height'=>'800',
		// 		'max_size'=>'24000000',
		// 		'allowed_types' => "gif|jpg|png|jpeg",
		// 		'upload_path'=>'public/images' 
		// 	); 
		// 	// $this->upload->initialize($config); 
		// 	if($this->upload->do_upload('profile_pic')){
		// 		 $imageData = $this->upload->data();
		// 		 $data['editInfo']->profile_pic;
		// 		$fileName = $imageData['file_name'];
		// 		$record['profile_pic'] = $fileName; 
		// 		unlink($_SERVER['DOCUMENT_ROOT'].'/code/public/images/'.$data['editInfo']->profile_pic);
				
		// 	}}




        //set validation rules
         $this->form_validation->set_rules('employeeno', 'Employee No', 'trim|required|numeric');
        $this->form_validation->set_rules('employeename', 'Employee Name', 'trim|required|xss_clean|callback_alpha_only_space');
        $this->form_validation->set_rules('department', 'Department', 'callback_combo_check');
        $this->form_validation->set_rules('designation', 'Designation', 'callback_combo_check');
        $this->form_validation->set_rules('hireddate', 'Hired Date', 'required');
        $this->form_validation->set_rules('salary', 'Salary', 'required|numeric');

        if ($this->form_validation->run() == FALSE)
        {
            //fail validation
            $this->load->view('employee_view',$data);
        }
        else
        {    
            //pass validation
            $data = array(
                'employee_no' => $this->input->post('employeeno'),
                'employee_name' => $this->input->post('employeename'),
                'department_id' => $this->input->post('department'),
                'designation_id' => $this->input->post('designation'),
                'hired_date' => @date('Y-m-d', @strtotime($this->input->post('hireddate'))),
                'salary' => $this->input->post('salary'),

            );

            //insert the form data into database
            $this->db->insert('tbl_employee',$data);

            //display success message
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-center">Employee details added to Database!!!</div>');
            redirect('employee/index');
        }

    }
    
    //custom validation function for dropdown input
    function combo_check($str)
    {
        if ($str == '-SELECT-')
        {
            $this->form_validation->set_message('combo_check', 'Valid %s Name is required');
            return FALSE;
        }
        else
        {
            return TRUE;
        }
    }

    //custom validation function to accept only alpha and space input
    function alpha_only_space($str)
    {
        if (!preg_match("/^([-a-z ])+$/i", $str))
        {
            $this->form_validation->set_message('alpha_only_space', 'The %s field must contain only alphabets or spaces');
            return FALSE;
        }
        else
        {
            return TRUE;
        }
    }
}
?>
