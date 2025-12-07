<?php
session_start();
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

<!-- Header -->
<div id="header">
  <h1><a href="dashboard.html">Perfect Gym Admin</a></h1>
</div>

<?php include 'includes/topheader.php'; ?>
<?php $page = 'members-entry'; include 'includes/sidebar.php'; ?>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> 
      <a href="index.php" class="tip-bottom"><i class="fas fa-home"></i> Home</a> 
      <a href="#" class="tip-bottom">Manage Members</a> 
      <a href="#" class="current">Add Members</a> 
    </div>
    <h1>Member Entry Form</h1>
  </div>

  <div class="container-fluid">
    <hr>
    <form action="add-member-req.php" method="POST" class="form-horizontal" onsubmit="return validateForm();">
      <div class="row-fluid">
        <!-- Left Column -->
        <div class="span6">
          <div class="widget-box">
            <div class="widget-title"> 
              <span class="icon"> <i class="fas fa-align-justify"></i> </span>
              <h5>Personal Info</h5>
            </div>
            <div class="widget-content nopadding">
              <div class="control-group">
                <label class="control-label">Full Name:</label>
                <div class="controls">
                  <input type="text" class="span11" name="fullname" placeholder="Fullname" required />
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">Username:</label>
                <div class="controls">
                  <input type="text" class="span11" name="username" placeholder="Username" required />
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">Password:</label>
                <div class="controls">
                  <input type="password" class="span11" name="password" placeholder="**********" required />
                  <span class="help-block">Note: The given information will create an account for this member</span>
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">Retype Password:</label>
                <div class="controls">
                  <input type="password" class="span11" name="confirm_password" placeholder="**********" required />
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">Gender:</label>
                <div class="controls">
                  <select name="gender" required>
                    <option value="" disabled selected>Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                  </select>
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">D.O.R:</label>
                <div class="controls">
                  <input type="date" name="dor" class="span11" required />
                  <span class="help-block">Date of registration</span>
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">Plans:</label>
                <div class="controls">
                  <select name="plan" required>
                    <option value="" disabled selected>Select Plan</option>
                    <option value="1">One Month</option>
                    <option value="3">Three Month</option>
                    <option value="6">Six Month</option>
                    <option value="12">One Year</option>
                  </select>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Column -->
        <div class="span6">
          <div class="widget-box">
            <div class="widget-title"> 
              <span class="icon"> <i class="fas fa-align-justify"></i> </span>
              <h5>Contact Details</h5>
            </div>
            <div class="widget-content nopadding">
              <div class="control-group">
                <label class="control-label">Contact Number:</label>
                <div class="controls">
                  <input type="tel" name="contact" placeholder="9876543210" class="span8" required />
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">Address:</label>
                <div class="controls">
                  <input type="text" class="span11" name="address" placeholder="Address" required />
                </div>
              </div>
            </div>

            <div class="widget-title"> 
              <span class="icon"> <i class="fas fa-align-justify"></i> </span>
              <h5>Service Details</h5>
            </div>
            <div class="widget-content nopadding">
              <div class="control-group">
                <label class="control-label">Services:</label>
                <div class="controls">
                  <label><input type="radio" name="services" value="Fitness" required /> Fitness - $55/month</label>
                  <label><input type="radio" name="services" value="Sauna" /> Sauna - $35/month</label>
                  <label><input type="radio" name="services" value="Cardio" /> Cardio - $40/month</label>
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">Total Amount:</label>
                <div class="controls">
                  <div class="input-append">
                    <span class="add-on">$</span>
                    <input type="number" name="amount" placeholder="50" class="span11" required />
                  </div>
                </div>
              </div>
              <div class="form-actions text-center">
                <button type="submit" class="btn btn-success">Submit Member Details</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Footer -->
<div class="row-fluid">
  <div id="footer" class="span12"><?php echo date("Y"); ?> &copy; Developed By Naseeb Bajracharya</div>
</div>

<style>
#footer {
  color: white;
}
</style>

<!-- Scripts -->
<script src="../js/jquery.min.js"></script> 
<script src="../js/bootstrap.min.js"></script> 
<script src="../js/matrix.js"></script> 
<script src="../js/matrix.form_validation.js"></script> 

<!-- JavaScript Validation -->
<script>
function validateForm() {
  const requiredFields = document.querySelectorAll("input[required], select[required]");
  for (let field of requiredFields) {
    if (!field.value.trim()) {
      alert("Please fill all required fields before submitting.");
      field.focus();
      return false;
    }
  }

  const password = document.querySelector('input[name="password"]').value;
  const confirmPassword = document.querySelector('input[name="confirm_password"]').value;

  if (password !== confirmPassword) {
    alert("Passwords do not match. Please retype correctly.");
    return false;
  }

  return true;
}
</script>
</body>
</html>
