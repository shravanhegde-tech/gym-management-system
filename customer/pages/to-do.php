<?php
// Turn on error reporting for development; disable in production
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // Adjust this path based on where your index/login page is
    header('Location: ../index.php');
    exit(); // Stop script execution after redirect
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
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,700,800" rel="stylesheet">
</head>
<body>

<!-- Header -->
<div id="header">
    <h1><a href="index.php">Perfect Gym System</a></h1>
</div>

<!-- Top Header -->
<?php include '../includes/topheader.php'; ?>

<!-- Sidebar -->
<?php 
$page = "todo"; 
include '../includes/sidebar.php'; 
?>

<!-- Main Content -->
<div id="content">
    <div id="content-header">
        <div id="breadcrumb">
            <a href="index.php" title="You're right here" class="tip-bottom"><i class="icon-home"></i> Home</a>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row-fluid">
            <div class="span12">
                <div class="widget-box">
                    <div class="widget-title"> 
                        <span class="icon"><i class="icon-pencil"></i></span>
                        <h5>To-Do Lists</h5>
                    </div>
                    <div class="widget-content nopadding">
                        <form id="form-wizard" class="form-horizontal" action="add-to-do.php" method="POST">
                            <div id="form-wizard-1" class="step">

                                <div class="control-group">
                                    <label class="control-label">Please Enter Your Task :</label>
                                    <div class="controls">
                                        <input type="text" class="span11" name="task_desc" placeholder="e.g., Cardio and Abs workout" required />
                                    </div>
                                </div>

                                <div class="control-group">
                                    <label class="control-label">Please Select a Status:</label>
                                    <div class="controls">
                                        <select name="task_status" required>
                                            <option value="">-- Select Status --</option>
                                            <option value="In Progress">In Progress</option>
                                            <option value="Pending">Pending</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-actions">
                                    <input type="hidden" name="userid" value="<?php echo htmlspecialchars($_SESSION['user_id']); ?>">
                                    <input id="add" class="btn btn-primary" type="submit" value="Add To List" />
                                </div>
                                <div id="submitted"></div>
                            </div>
                        </form>
                    </div> <!-- widget-content -->
                </div> <!-- widget-box -->
            </div> <!-- span12 -->
        </div> <!-- row-fluid -->
    </div> <!-- container-fluid -->
</div> <!-- content -->

<!-- Footer -->
<div class="row-fluid">
    <div id="footer" class="span12"> 
        <?php echo date("Y"); ?> &copy; Developed By Naseeb Bajracharya 
    </div>
</div>

<style>
#footer {
    color: white;
}
</style>

<!-- Scripts -->
<script src="../js/jquery.min.js"></script> 
<script src="../js/bootstrap.min.js"></script> 
<script src="../js/jquery.ui.custom.js"></script> 
<script src="../js/fullcalendar.min.js"></script> 
<script src="../js/matrix.js"></script> 
<script src="../js/jquery.validate.js"></script> 
<script src="../js/matrix.form_validation.js"></script> 
<script src="../js/jquery.wizard.js"></script> 
<script src="../js/select2.min.js"></script> 
<script src="../js/matrix.popover.js"></script> 
<script src="../js/jquery.dataTables.min.js"></script> 
<script src="../js/matrix.tables.js"></script> 
</body>
</html>
