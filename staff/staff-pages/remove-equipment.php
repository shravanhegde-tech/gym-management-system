<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('location:../index.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<title>Gym System</title>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="../css/bootstrap.min.css" />
<link rel="stylesheet" href="../css/bootstrap-responsive.min.css" />
<link rel="stylesheet" href="../css/fullcalendar.css" />
<link rel="stylesheet" href="../css/matrix-style.css" />
<link rel="stylesheet" href="../css/matrix-media.css" />
<link href="../font-awesome/css/font-awesome.css" rel="stylesheet" />
<link rel="stylesheet" href="../css/jquery.gritter.css" />
<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,700,800' rel='stylesheet' type='text/css'>
</head>
<body>

<!--Header-part-->
<div id="header">
  <h1><a href="dashboard.html">Perfect Gym</a></h1>
</div>
<!--close-Header-part-->

<!--top-Header-menu-->
<?php include '../includes/header.php'?>
<!--sidebar-menu-->
<?php $page = "equipment"; include '../includes/sidebar.php'?>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> 
      <a href="index.php" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a> 
      <a href="remove-equipment.php" class="current">Remove Equipment</a> 
    </div>
    <h1 class="text-center">Remove Gym's Equipment <i class="icon icon-cogs"></i></h1>
  </div>
  
  <div class="container-fluid">
    <hr>
    <div class="row-fluid">
      <div class="span12">
        <div class='widget-box'>
          <div class='widget-title'> 
            <span class='icon'> <i class='icon-cogs'></i> </span>
            <h5>Equipment table</h5>
          </div>
          <div class='widget-content nopadding'>

          <?php
            include "dbcon.php";
            $qry = "SELECT * FROM equipment";
            $result = mysqli_query($conn, $qry);
            $cnt = 1;

            echo "<table class='table table-bordered table-striped'>
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Equipment</th>
                        <th>Description</th>
                        <th>Amount</th>
                        <th>Vendor</th>
                        <th>Contact</th>
                        <th>Purchased Date</th>
                        <th>Action</th>
                      </tr>
                    </thead>";

            while ($row = mysqli_fetch_array($result)) {
              echo "<tbody>
                      <tr>
                        <td><div class='text-center'>{$cnt}</div></td>
                        <td><div class='text-center'>{$row['name']}</div></td>
                        <td><div class='text-center'>{$row['description']}</div></td>
                        <td><div class='text-center'>\$ {$row['amount']}</div></td>
                        <td><div class='text-center'>{$row['vendor']}</div></td>
                        <td><div class='text-center'>{$row['contact']}</div></td>
                        <td><div class='text-center'>{$row['date']}</div></td>
                        <td>
                          <div class='text-center'>
                            <a href='actions/delete-equipment.php?id={$row['id']}' 
                               style='color:#F66;' 
                               onclick=\"return confirm('Are you sure you want to remove this equipment?');\">
                              <i class='icon icon-trash'></i> Remove
                            </a>
                          </div>
                        </td>
                      </tr>
                    </tbody>";
              $cnt++;
            }

            echo "</table>";
          ?>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!--Footer-part-->
<div class="row-fluid">
  <div id="footer" class="span12"> <?php echo date("Y");?> &copy; Developed By Naseeb Bajracharya </div>
</div>

<style>
#footer {
  color: white;
}
</style>

<!-- JS Scripts -->
<script src="../js/excanvas.min.js"></script> 
<script src="../js/jquery.min.js"></script> 
<script src="../js/jquery.ui.custom.js"></script> 
<script src="../js/bootstrap.min.js"></script> 
<script src="../js/jquery.flot.min.js"></script> 
<script src="../js/jquery.flot.resize.min.js"></script> 
<script src="../js/jquery.peity.min.js"></script> 
<script src="../js/fullcalendar.min.js"></script> 
<script src="../js/matrix.js"></script> 
<script src="../js/matrix.dashboard.js"></script> 
<script src="../js/jquery.gritter.min.js"></script> 
<script src="../js/matrix.interface.js"></script> 
<script src="../js/matrix.chat.js"></script> 
<script src="../js/jquery.validate.js"></script> 
<script src="../js/matrix.form_validation.js"></script> 
<script src="../js/jquery.wizard.js"></script> 
<script src="../js/jquery.uniform.js"></script> 
<script src="../js/select2.min.js"></script> 
<script src="../js/matrix.popover.js"></script> 
<script src="../js/jquery.dataTables.min.js"></script> 
<script src="../js/matrix.tables.js"></script> 

<script type="text/javascript">
function goPage(newURL) {
  if (newURL !== "") {
    if (newURL === "-") {
      resetMenu();
    } else {
      document.location.href = newURL;
    }
  }
}

function resetMenu() {
  document.gomenu.selector.selectedIndex = 2;
}
</script>
</body>
</html>
