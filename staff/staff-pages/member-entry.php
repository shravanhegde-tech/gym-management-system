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
  <link href='http://fonts.googleapis.com/css?family=Open+Sans:400,700,800' rel='stylesheet'>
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
      <a href="index.html" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
      <a href="#" class="tip-bottom">Manage Members</a>
      <a href="#" class="current">Add Members</a>
    </div>
    <h1>Member Entry Form</h1>
  </div>

  <div class="container-fluid">
    <hr>
    <div class="row-fluid">
      <div class="span6">
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
            <h5>Personal-info</h5>
          </div>
          <div class="widget-content nopadding">
            <form action="add-member-req.php" method="POST" class="form-horizontal" id="memberForm">
              <div class="control-group">
                <label class="control-label">Full Name :</label>
                <div class="controls">
                  <input type="text" class="span11" name="fullname" placeholder="Full name" required />
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">Username :</label>
                <div class="controls">
                  <input type="text" class="span11" name="username" placeholder="Username" required />
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">Password :</label>
                <div class="controls">
                  <input type="password" class="span11" name="password" id="password" placeholder="**********" required />
                  <span class="help-block">Note: This password will be used to log in</span>
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">Confirm Password :</label>
                <div class="controls">
                  <input type="password" class="span11" name="confirm_password" id="confirm_password" placeholder="Re-type password" required />
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">Gender :</label>
                <div class="controls">
                  <input type="text" class="span11" name="gender" placeholder="Male or Female" required />
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">D.O.R :</label>
                <div class="controls">
                  <input type="date" name="dor" class="span11" required />
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">Plans: </label>
                <div class="controls">
                  <select name="plan" required>
                    <option value="">-- Select Plan --</option>
                    <option value="30">One Month</option>
                    <option value="90">Three Month</option>
                    <option value="180">Six Month</option>
                    <option value="365">One Year</option>
                  </select>
                </div>
              </div>
        </div>
      </div>
    </div>

    <div class="span6">
      <div class="widget-box">
        <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
          <h5>Contact Details</h5>
        </div>
        <div class="widget-content nopadding">
          <div class="form-horizontal">
            <div class="control-group">
              <label class="control-label">Contact Number :</label>
              <div class="controls">
                <input type="number" name="contact" class="span11" required />
              </div>
            </div>
            <div class="control-group">
              <label class="control-label">Address :</label>
              <div class="controls">
                <input type="text" class="span11" name="address" required />
              </div>
            </div>
          </div>

          <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
            <h5>Service Details</h5>
          </div>
          <div class="form-horizontal">
            <div class="control-group">
              <label class="control-label">Services :</label>
              <div class="controls">
                <label><input type="radio" value="Fitness" name="services" required /> Fitness</label>
                <label><input type="radio" value="Sauna" name="services" /> Sauna</label>
                <label><input type="radio" value="Cardio" name="services" /> Cardio</label>
              </div>
            </div>

            <div class="control-group">
              <label class="control-label">Total Amount :</label>
              <div class="controls">
                <div class="input-append">
                  <span class="add-on">$</span>
                  <input type="number" name="amount" placeholder="500" class="span11" required />
                </div>
              </div>
            </div>

            <div class="form-actions text-center">
              <button type="submit" class="btn btn-success">Submit Member Details</button>
            </div>
            </form>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<div class="row-fluid">
  <div id="footer" class="span12"> <?php echo date("Y"); ?> &copy; Developed By Naseeb Bajracharya </div>
</div>

<style>#footer { color: white; }</style>

<!-- Scripts -->
<script src="../js/jquery.min.js"></script>
<script src="../js/bootstrap.min.js"></script>
<script>
document.getElementById('memberForm').addEventListener('submit', function(e) {
  const requiredFields = this.querySelectorAll('[required]');
  let allFilled = true;

  requiredFields.forEach(function(field) {
    if (!field.value.trim()) {
      allFilled = false;
    }
  });

  const password = document.getElementById('password').value;
  const confirmPassword = document.getElementById('confirm_password').value;

  if (!allFilled) {
    e.preventDefault();
    alert('Please fill in all required fields before submitting.');
  } else if (password !== confirmPassword) {
    e.preventDefault();
    alert('Password and Confirm Password do not match.');
  }
});
</script>

</body>
</html>
