<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Ajax Dropdown </title>
    <!--link the bootstrap css file-->
  <link href="<?php echo base_url("./assets/css/bootstrap.min.css"); ?>" rel="stylesheet" type="text/css" />
     <!-- link jquery ui css -->
    <!-- <link href="<?php echo base_url('assets/jquery-ui-1.11.2/jquery-ui.min.css'); ?>" rel="stylesheet" type="text/css" />  -->

    
    <!--include jquery library-->
     <!-- <script src="<?php echo base_url('assets/js/jquery-1.10.2.js'); ?>"></script>  -->

   <!-- -load jquery ui js file--> 
    <!-- <script src="<?php echo base_url('assets/jquery-ui-1.11.2/jquery-ui.min.js'); ?>"></script> -->
    <!-- <script src="<?php echo base_url('https://unpkg.com/jquery@3.1.1/dist/jquery.js'); ?>"></script> -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <style type="text/css">
    .colbox {
        margin-left: 0px;
        margin-right: 0px;
    }
    </style>
    
    <script type="text/javascript">
    //load datepicker control onfocus
    $(function() {
        $("#hireddate").datepicker();
    });
    </script>
    
</head>
<body>
<div class="container">
    <div class="row">
        <div class="col-sm-offset-3 col-lg-6 col-sm-6 well">
        <legend>Ajax Dropdown Employee Details</legend>
        <?php 
        $attributes = array("class" => "form-horizontal", "id" => "employeeform", "name" => "employeeform");
        echo form_open("employee/index", $attributes);?>
        <fieldset>
            
            <div class="form-group">
            <div class="row colbox">
            
            <div class="col-lg-4 col-sm-4">
                <label for="employeeno" class="control-label">Employee No</label>
            </div>
            <div class="col-lg-8 col-sm-8">
                <input id="employeeno" name="employeeno" placeholder="employeeno" type="text" class="form-control"  value="<?php echo set_value('employeeno'); ?>" />
                <span class="text-danger"><?php echo form_error('employeeno'); ?></span>
            </div>
            </div>
            </div>

            <div class="form-group">
            <div class="row colbox">
            <div class="col-lg-4 col-sm-4">
                <label for="employeename" class="control-label">Employee Name</label>
            </div>
            <div class="col-lg-8 col-sm-8">
                <input id="employeename" name="employeename" placeholder="employeename" type="text" class="form-control"  value="<?php echo set_value('employeename'); ?>" />
                <span class="text-danger"><?php echo form_error('employeename'); ?></span>
            </div>
            </div>
            </div>
            
            <div class="form-group">
            <div class="row colbox">
            <div class="col-lg-4 col-sm-4">
                <label for="department" class="control-label">Department</label>
            </div>
            
            <div class="col-lg-8 col-sm-8">
            
                <!-- <?php
                $attributes = 'class = "form-control" id = "department"';
                echo form_dropdown('department',$department,set_value('department'),$attributes);?>
                <span class="text-danger"><?php echo form_error('department'); ?></span> -->

                
                <select id="department" name="department" class="form-control" placeholder="select"></select>

            </div>
            <script>
      $(document).ready(function() {
    // AJAX request to fetch department data
    $.ajax({
        url: '<?php echo base_url("index.php/Dropdown_controller/get_department_d") ?>' ,
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            // Populate the dropdown with department data
            var dropdown = $('#department'); // Replace 'your_dropdown_id' with the actual ID of your dropdown
            dropdown.empty(); // Clear existing options

            // Add options to the dropdown
            $.each(data, function(index, item) {
                dropdown.append($('<option>', {
                    value: item.id,
                    text: item.name
                }));
            });
        },
        error: function(error) {
            console.error('Error fetching department data:', error);
        }
    });
});

</script>
            </div>
            </div>

            <div class="form-group">
            <div class="row colbox">
            <div class="col-lg-4 col-sm-4">
                <label for="designation" class="control-label">Designation</label>
            </div>
            <div class="col-lg-8 col-sm-8">
            
                <?php
                $attributes = 'class = "form-control" id = "designation"';
                echo form_dropdown('designation',$designation, set_value('designation'), $attributes);?>
                
                <span class="text-danger"><?php echo form_error('designation'); ?></span>
            </div>
            </div>
            </div>
            
            <div class="form-group">
            <div class="row colbox">
            <div class="col-lg-4 col-sm-4">
                <label for="hireddate" class="control-label">Hired Date</label>
            </div>
            <div class="col-lg-8 col-sm-8">
                <input id="hireddate" name="hireddate" placeholder="hireddate" type="date" class="form-control"  value="<?php echo set_value('hireddate'); ?>" />
                <span class="text-danger"><?php echo form_error('hireddate'); ?></span>
            </div>
            </div>
            </div>
            
            <div class="form-group">
            <div class="row colbox">
            <div class="col-lg-4 col-sm-4">
                <label for="salary" class="control-label">Salary</label>
            </div>
            <div class="col-lg-8 col-sm-8">
                <input id="salary" name="salary" placeholder="salary" type="text" class="form-control" value="<?php echo set_value('salary'); ?>" />
                <span class="text-danger"><?php echo form_error('salary'); ?></span>
            </div>
            </div>
            </div>
            
            <div class="form-group">
            <div class="col-sm-offset-4 col-lg-8 col-sm-8 text-left">
                <input id="btn_add" name="btn_add" type="submit" class="btn btn-primary" value="Insert" />
                <input id="btn_cancel" name="btn_cancel" type="reset" class="btn btn-danger" value="Cancel" />
            </div>
            </div>
        </fieldset>
        <?php echo form_close(); ?>
        <?php echo $this->session->flashdata('msg'); ?>
        </div>
    </div>
</div>
<nav  style="margin:70px"><ul class="pagination">
        <li class="page-item-disabled"><a href="http://localhost/super/#" class="page-link" tabindex="-1">Previous</a></li>
        <li class="page-item-disabled"><a href="http://localhost/super/index.php/updateEmployee/index/1001" class="page-link">1</a></li>
        <li class="page-item-disabled"><a href="http://localhost/super/index.php/deleteemployee/index/1001" class="page-link">2</a></li>
        <!-- <li class="page-item-disabled"><a href="#" class="page-link">3</a></li>
        <li class="page-item-disabled"><a href="#" class="page-link">4</a></li>
        <li class="page-item-disabled"><a href="#" class="page-link">5</a></li>
        <li class="page-item-disabled"><a href="http://localhost/super/#" class="page-link">next</a></li> -->


    </ul></nav>
<script type="text/javascript" src="<?php echo base_url("./assets/js/jquery-3.7.1.min.js"); ?>"></script>
<script type="text/javascript" src="<?php echo base_url("./assets/js/bootstrap.min.js"); ?>"></script>
</body>
</html>