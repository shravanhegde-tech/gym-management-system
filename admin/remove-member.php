<?php
session_start();
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('location:../index.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>Gym System Admin</title>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="../css/bootstrap.min.css" />
<link rel="stylesheet" href="../css/bootstrap-responsive.min.css" />
<link rel="stylesheet" href="../css/fullcalendar.css" />
<link rel="stylesheet" href="../css/matrix-style.css" />
<link rel="stylesheet" href="../css/matrix-media.css" />
<link href="../font-awesome/css/fontawesome.css" rel="stylesheet" />
<link href="../font-awesome/css/all.css" rel="stylesheet" />
<link rel="stylesheet" href="../css/jquery.gritter.css" />
<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,700,800' rel='stylesheet' type='text/css'>
</head>
<body>

<!--Header-part-->
<div id="header">
  <h1><a href="dashboard.html">Perfect Gym Admin</a></h1>
</div>
<!--close-Header-part--> 

<!--top-Header-menu-->
<?php include 'includes/topheader.php'?>
<!--close-top-Header-menu-->

<!--sidebar-menu-->
<?php $page='members-remove'; include 'includes/sidebar.php'?>
<!--sidebar-menu-->

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> 
      <a href="index.php" title="Go to Home" class="tip-bottom"><i class="fas fa-home"></i> Home</a> 
      <a href="remove-member.php" class="current">Remove Members</a> 
    </div>
    <h1 class="text-center">Remove Members <i class="fas fa-group"></i></h1>
  </div>

  <div class="container-fluid">
    <hr>
    <div class="row-fluid">
      <div class="span12">

        <div class='widget-box'>
          <div class='widget-title'> 
            <span class='icon'> <i class='fas fa-th'></i> </span>
            <h5>Member table</h5>
          </div>
          <div class='widget-content nopadding'>

            <?php
            include "dbcon.php";
            $qry = "SELECT * FROM members";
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
                        <th>Chosen Service</th>
                        <th>Plan</th>
                        <th>Action</th>
                      </tr>
                    </thead>";

            while ($row = mysqli_fetch_array($result)) {
              echo "<tbody>
                      <tr>
                        <td class='text-center'>" . $cnt . "</td>
                        <td class='text-center'>" . $row['fullname'] . "</td>
                        <td class='text-center'>@" . $row['username'] . "</td>
                        <td class='text-center'>" . $row['contact'] . "</td>
                        <td class='text-center'>" . $row['dor'] . "</td>
                        <td class='text-center'>" . $row['address'] . "</td>
                        <td class='text-center'>$" . $row['amount'] . "</td>
                        <td class='text-center'>" . $row['services'] . "</td>
                        <td class='text-center'>" . $row['plan'] . " Month/s</td>
                        <td class='text-center'>
                          <a href='actions/delete-member.php?id=" . $row['user_id'] . "' 
                             style='color:#F66;' 
                             onclick=\"return confirm('Are you sure you want to delete this member?');\">
                             <i class='fas fa-trash'></i> Remove
                          </a>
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

<!--Footer-part-->
<div class="row-fluid">
  <div id="footer" class="span12"> <?php echo date("Y");?> &copy; Developed By Naseeb Bajracharya </div>
</div>

<style>
#footer {
  color: white;
}
</style>

<!-- JavaScript includes -->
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
    if (newURL != "") {
      if (newURL == "-") {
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
