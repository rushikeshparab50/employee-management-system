<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CodeIgniter Delete Database Demo</title>
    <!--link the bootstrap css file-->
    
    <!-- <link href="<?php echo base_url("assets/bootstrap/css/bootstrap.css"); ?>" rel="stylesheet" type="text/css"
     /> -->

     <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<!-- <script src="https://cdn.ckeditor.com/ckeditor5/40.1.0/classic/ckeditor.js"></script> -->
     <link rel="stylesheet" href="<?php echo base_url("assets/css/bootstrap.css"); ?>">

</head>
<body>
<br><br>
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <table class="table table-striped table-hover">
                <thead>
                    <tr class="bg-primary">
                        <th>#</th>
                        <th>Employee No</th>
                        <th>Employee Name</th>
                        <th>Department</th>
                        <th>Designation</th>
                        <th>ProfilePicture</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($i = 0; $i < count($employee_list); $i++) { ?>
                    <tr>
                        <td><?php echo ($i+1); ?></td>
                        <td><?php echo $employee_list[$i]->employee_no; ?></td>
                        <td><?php echo $employee_list[$i]->employee_name; ?></td>
                        <td><?php echo $employee_list[$i]->department_name; ?></td>
                        <td><?php echo $employee_list[$i]->designation_name; ?></td>
                        <td><?php echo $employee_list[$i]->profilepicture; ?></td>
                        
                        <td><a href="<?php echo base_url() . "index.php/deleteemployee/delete_employee/" . $employee_list[$i]->employee_id; ?>">Delete</a></td>
                    </tr>
                    <?php } ?>
                </tbody>

               
            </table><script>

function printContent() {
  var editor = CKEDITOR.instances.editor1;
  editor.execCommand('print');
}

  $(document).ready(function() {
    // Add click event to table rows
    $('table tbody tr').click(function() {
      // Clone the selected row
      var clone = $(this).clone();

      // Create a new window and append the cloned row
      var newWindow = window.open('', '_blank');
      newWindow.document.write('<html><head><title>Print</title></head><body>');
      newWindow.document.write('<h2>Employee Details</h2>');
      newWindow.document.write(clone.prop('outerHTML'));
      newWindow.document.write('</body></html>');

      // Close the new window after printing
      newWindow.document.close();
      newWindow.print();
      newWindow.close();
    });
  });


</script>
<!-- <script>
    CKEDITOR.replace('editor1');
    CKEDITOR.config.resize_enabled = true;
    CKEDITOR.config.height = 250;
    </script> -->



        </div>
    </div>
</div>
<nav style="margin:70px"><ul class="pagination">
        <li class="page-item-disabled"><a href="http://localhost/super/#" class="page-link" tabindex="-1">Previous</a></li>
        <li class="page-item-disabled"><a href="http://localhost/super/index.php/updateEmployee/index/1001" class="page-link">1</a></li>
        <li class="page-item-disabled"><a href="http://localhost/super/index.php/deleteemployee/index/1001" class="page-link">2</a></li>
        <!-- <li class="page-item-disabled"><a href="#" class="page-link">3</a></li>
        <li class="page-item-disabled"><a href="#" class="page-link">4</a></li>
        <li class="page-item-disabled"><a href="#" class="page-link">5</a></li> 
        <li class="page-item-disabled"><a href="#" class="page-link">next</a></li>-->


    </ul></nav>
</body>
</html>