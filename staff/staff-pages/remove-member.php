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

<div id="header">
  <h1><a href="dashboard.html">Perfect Gym</a></h1>
</div>

<?php include '../includes/header.php'?>
<?php $page="member"; include '../includes/sidebar.php'?>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> 
      <a href="index.php" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a> 
      <a href="remove-member.php" class="current">Remove Members</a> 
    </div>
    <h1 class="text-center">Remove Members <i class="icon icon-group"></i></h1>
  </div>
  <div class="container-fluid">
    <hr>
    <div class="row-fluid">
      <div class="span12">

      <div class='widget-box'>
        <div class='widget-title'> <span class='icon'> <i class='icon-th'></i> </span>
          <h5>Member table</h5>
        </div>
        <div class='widget-content nopadding'>

        <?php
        include "dbcon.php";
        $qry = "select * from members";
        $cnt = 1;
        $result = mysqli_query($conn, $qry);

        echo "<table class='table table-bordered table-hover'>
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Fullname</th>
                    <th>Username</th>
                    <th>Contact Number</th>
                    <th>D.O.R</th>
                    <th>Address</th>
                    <th>Amount</th>
                    <th>Choosen Service</th>
                    <th>Plan</th>
                    <th>Action</th>
                  </tr>
                </thead>";

        while ($row = mysqli_fetch_array($result)) {
          echo "<tbody> 
                  <tr>
                    <td><div class='text-center'>" . $cnt . "</div></td>
                    <td><div class='text-center'>" . $row['fullname'] . "</div></td>
                    <td><div class='text-center'>@" . $row['username'] . "</div></td>
                    <td><div class='text-center'>" . $row['contact'] . "</div></td>
                    <td><div class='text-center'>" . $row['dor'] . "</div></td>
                    <td><div class='text-center'>" . $row['address'] . "</div></td>
                    <td><div class='text-center'>$" . $row['amount'] . "</div></td>
                    <td><div class='text-center'>" . $row['services'] . "</div></td>
                    <td><div class='text-center'>" . $row['plan'] . " Days</div></td>
                    <td>
                      <div class='text-center'>
                        <a href='actions/delete-member.php?id=" . $row['user_id'] . "' 
                           style='color:#F66;' 
                           onclick=\"return confirm('Are you sure you want to remove this member?');\">
                           <i class='icon icon-trash'></i> Remove
                        </a>
                      </div>
                    </td>
                  </tr>
                </tbody>";
          $cnt++;
        }
        ?>

        </table>
        </div>
      </div>

      </div>
    </div>
  </div>
</div>

<div class="row-fluid">
  <div id="footer" class="span12"> <?php echo date("Y"); ?> &copy; Developed By Naseeb Bajracharya </div>
</div>

<style>
#footer {
  color: white;
}
</style>

<!-- Scripts -->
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

</body>
</html>
