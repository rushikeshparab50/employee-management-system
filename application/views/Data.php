<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CodeIgniter | Insert Employee Details into MySQL Database</title>
    <!--link the bootstrap css file-->
  <link href="<?php echo base_url("./assets/css/bootstrap.min.css"); ?>" rel="stylesheet" type="text/css" />
     <!-- link jquery ui css -->
    <link href="<?php echo base_url('assets/jquery-ui-1.11.2/jquery-ui.min.css'); ?>" rel="stylesheet" type="text/css" /> 

    
    <!--include jquery library-->
    <!-- <script src="<?php echo base_url('assets/js/jquery-1.10.2.js'); ?>"></script> 
   -load jquery ui js file-->
    <!-- <script src="<?php echo base_url('assets/jquery-ui-1.11.2/jquery-ui.min.js'); ?>"></script> -->
        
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

<table class="table table-striped table-hover">
    <thead>
        <tr>
        <th>#</th>
        <th>Emp Name</th>
        <th>Department</th>
        <th>Designation</th>
        <th>Joining Date</th>
        <th>Salary</th>
        </tr>
    </thead>
  
     <!-- pagination -->
     <tbody>
    <?php for ($i = 0; $i < count($employee_list); ++$i) { ?>
    <tr>
        <td><?php echo ($page+$i+1); ?></td>
        <td><?php echo $results[$i]->employee_name; ?></td>
        <td><?php echo $results[$i]->department_name; ?></td>
        <td><?php echo $results[$i]->designation_name; ?></td>
        <td><?php echo $results[$i]->hired_date; ?></td>
        <td><?php echo $results[$i]->salary; ?></td>
    </tr>
    <?php } ?>
    </tbody>
</table>
<div id="ajax_links" class="text-center">
    <?php echo $links; ?>
</div>
<script type="text/javascript" src="<?php echo base_url("./assets/js/jquery-3.7.1.min.js"); ?>"></script>
<script type="text/javascript" src="<?php echo base_url("./assets/js/bootstrap.min.js"); ?>"></script>
</body>
</html>

