<?php
session_start();
include('dbcon.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Gym System Admin</title>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
    <link rel="stylesheet" href="css/matrix-style.css" />
    <link rel="stylesheet" href="css/matrix-login.css" />
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="http://fonts.googleapis.com/css?family=Open+Sans:400,700,800" rel="stylesheet" type="text/css">
</head>

<body style="background-image: url('gym.jpg'); background-size: cover; background-repeat: no-repeat;">
<div id="loginbox">
    <!-- Login Form -->
    <form id="loginform" class="form-vertical" method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" onsubmit="return validateLoginForm();">
        <div class="control-group normal_text"><h3>Customer Login</h3></div>

        <div class="control-group">
            <div class="controls">
                <div class="main_input_box">
                    <span class="add-on bg_lg"><i class="icon-user"> </i></span>
                    <input type="text" name="user" placeholder="Username" required />
                </div>
            </div>
        </div>

        <div class="control-group">
            <div class="controls">
                <div class="main_input_box">
                    <span class="add-on bg_ly"><i class="icon-lock"></i></span>
                    <input type="password" name="pass" placeholder="Password" required />
                </div>
            </div>
        </div>

        <div class="form-actions">
            <span class="pull-left"><a href="#" class="flip-link btn btn-info" id="to-recover">Join Now!</a></span>
            <span class="pull-right">
                <button type="submit" name="login" class="btn btn-success">Customer Login</button>
            </span>
        </div>

        <div class="g">
            <a href="../index.php"><h6>Go Back</h6></a>
        </div>

        <?php
        if (isset($_POST['login'])) {
            $username = mysqli_real_escape_string($con, $_POST['user']);
            $password = mysqli_real_escape_string($con, $_POST['pass']);
            $hashedPassword = md5($password); // Replace MD5 in production

            $query = mysqli_query($con, "SELECT * FROM members WHERE username='$username' AND password='$hashedPassword' ");
            $num_row = mysqli_num_rows($query);
            $row = mysqli_fetch_assoc($query);

            if ($num_row > 0) {
                $_SESSION['user_id'] = $row['user_id'];
                header("Location: pages/index.php");
                exit();
            } else {
                echo "<div class='alert alert-danger'>Invalid Username/Password or Account has been Expired!</div>";
            }
        }
        ?>
    </form>

    <!-- Registration Form -->
    <form id="recoverform" action="../customer/pages/register-cust.php" method="POST" class="form-vertical" onsubmit="return validateRegistrationForm();">
        <p class="normal_text">Enter your details below for activation.</p>

        <!-- Fullname -->
        <div class="controls">
            <div class="main_input_box">
                <span class="add-on bg_lo"><i class="icon-pencil"></i></span>
                <input type="text" name="fullname" placeholder="Fullname" required />
            </div>
        </div>

        <br>

        <!-- Username -->
        <div class="controls">
            <div class="main_input_box">
                <span class="add-on bg_lo"><i class="icon-leaf"></i></span>
                <input type="text" name="username" placeholder="@username" required />
            </div>
        </div>

        <br>

        <!-- Password -->
        <div class="controls">
            <div class="main_input_box">
                <span class="add-on bg_lo"><i class="icon-asterisk"></i></span>
                <input type="password" name="password" placeholder="Password" required />
            </div>
        </div>

        <br>

        <!-- Contact -->
        <div class="controls">
            <div class="main_input_box">
                <span class="add-on bg_lo"><i class="icon-leaf"></i></span>
                <input type="number" name="contact" placeholder="7878787878" required />
            </div>
        </div>

        <br>

        <!-- Address -->
        <div class="controls">
            <div class="main_input_box">
                <span class="add-on bg_lo"><i class="icon-asterisk"></i></span>
                <input type="text" name="address" placeholder="Address" required />
            </div>
        </div>

        <br>

        <!-- Gender -->
        <div class="controls">
            <div class="main_input_box">
                <select name="gender" required>
                    <option value="" disabled selected>Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
        </div>

        <br>

        <!-- Plan -->
        <div class="controls">
            <div class="main_input_box">
                <select name="plan" required>
                    <option value="" disabled selected>Select Plan</option>
                    <option value="1">One Month</option>
                    <option value="3">Three Months</option>
                    <option value="6">Six Months</option>
                    <option value="12">One Year</option>
                </select>
            </div>
        </div>

        <br>

        <!-- Services -->
        <div class="controls">
            <div class="main_input_box">
                <select name="services" required>
                    <option value="" disabled selected>Select Service</option>
                    <option value="Fitness">Fitness</option>
                    <option value="Sauna">Sauna</option>
                    <option value="Cardio">Cardio</option>
                </select>
            </div>
        </div>

        <br>

        <div class="form-actions">
            <span class="pull-left"><a href="#" class="flip-link btn btn-success" id="to-login">&laquo; Back to login</a></span>
            <span class="pull-right"><button class="btn btn-info" type="submit">Submit Details</button></span>
        </div>
    </form>
</div>

<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/matrix.login.js"></script>
<script src="js/matrix.js"></script>

<!-- JavaScript Validation -->
<script>
// Login form validation
function validateLoginForm() {
    const username = document.querySelector('[name="user"]').value;
    const password = document.querySelector('[name="pass"]').value;
    
    if (!username || !password) {
        alert("Please fill in both Username and Password.");
        return false;
    }

    return true;
}

// Registration form validation
function validateRegistrationForm() {
    const requiredFields = [
        'fullname', 'username', 'password', 'contact', 'address', 'gender', 'plan', 'services'
    ];
    
    for (let field of requiredFields) {
        const input = document.querySelector('[name="' + field + '"]');
        if (!input || !input.value.trim()) {
            alert("Please fill in all required fields.");
            input.focus();
            return false;
        }
    }

    return true;
}
</script>
</body>
</html>
