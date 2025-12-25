<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Online Shopping Sri Lanka | Salemart</title>
	
	<link rel="icon" type="image/x-icon" href="img/favicon.png">
	<link rel="stylesheet" href="css/profile.css">
	<link rel="stylesheet" href="css/footer.css">
	
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css">
</head>

<body>
<?php
include 'header.php';
include "config.php";
?>
<?php
// Initialize the session
session_start();
 
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>
	
<?php

/*$sql= "SELECT * FROM cart,product WHERE user_id ='{$_SESSION['email']}'";*/
$sql= "SELECT * FROM customer WHERE email ='{$_SESSION['email']}'";

$result = $link->query($sql);
	
if ($result->num_rows > 0) {

while($row = $result->fetch_assoc()) {

$id = $row["id"];
$fname = $row["first_name"];
$lname = $row["last_name"];
$phone = $row["phone_no"];
$email = $row["email"];
}

}else {
  echo "Something went wrong";
}

?>
	
	
<?php
function func($link,$id,$fname,$lname,$phone,$email)
{
$sql = "UPDATE `customer` SET `first_name`='$fname',`last_name`='$lname',`phone_no`='$phone',`email`='$email' WHERE id='$id'";

if ($link->query($sql) === TRUE) {
  echo '<script>alert("Profile updated!")</script>';
} else {
  echo '<script>alert("Profile updated faild")</script>' . $conn->error;
}
}
if($_SERVER['REQUEST_METHOD'] == "POST" and isset($_POST['update']))
    {
		$fname = $_POST['fname'];
		$lname = $_POST['lname'];
		$email = $_POST['email'];
		$phone = $_POST['phone'];
	
        func($link,$id,$fname,$lname,$phone,$email);
    }

?>




<?php

// Define variables and initialize with empty values
$new_password = $confirm_password = "";
$new_password_err = $confirm_password_err = "";
 
// Processing form data when form is submitted
if($_SERVER['REQUEST_METHOD'] == "POST" and isset($_POST['pass_update'])){
 
    // Validate new password
    if(empty(trim($_POST["new_password"]))){
        $new_password_err = "Please enter the new password.";     
    } elseif(strlen(trim($_POST["new_password"])) < 6){
        $new_password_err = "Password must have atleast 6 characters.";
    } else{
        $new_password = trim($_POST["new_password"]);
    }
    
    // Validate confirm password
    if(empty(trim($_POST["confirm_password"]))){
        $confirm_password_err = "Please confirm the password.";
    } else{
        $confirm_password = trim($_POST["confirm_password"]);
        if(empty($new_password_err) && ($new_password != $confirm_password)){
            $confirm_password_err = "Password did not match.";
        }
    }
        
    // Check input errors before updating the database
    if(empty($new_password_err) && empty($confirm_password_err)){
        // Prepare an update statement
        $sql = "UPDATE customer SET password = ? WHERE id = ?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "si", $param_password, $param_id);
            
            // Set parameters
            $param_password = password_hash($new_password, PASSWORD_DEFAULT);
            $param_id = $_SESSION["id"];
            
            // Attempt to execute the prepared statement
            if(mysqli_stmt_execute($stmt)){
                // Password updated successfully. Destroy the session, and redirect to login page
                session_destroy();
                header("location: login.php");
                exit();
            } else{
                echo "Oops! Something went wrong. Please try again later.";
            }

            // Close statement
            mysqli_stmt_close($stmt);
        }
    }
    
    // Close connection
    mysqli_close($link);
}
?>









    <div class="container mt-4">
        <div class="row">
            <div class="col-lg-3 my-lg-0 my-md-1">
                <div id="sidebar" class="bg-dark">
                    <div class="h4 text-white">Account</div>
                    <ul>
                        <li>
                            <a href="profile.php" class="text-decoration-none d-flex align-items-start">
                                <div class="fas fa-box pt-2 me-3"></div>
                                <div class="d-flex flex-column">
                                    <div class="link">My Profile</div>
                                    <div class="link-desc">View your recent activities & favorites</div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="myorders.php" class="text-decoration-none d-flex align-items-start">
                                <div class="fas fa-box-open pt-2 me-3"></div>
                                <div class="d-flex flex-column">
                                    <div class="link">My Orders</div>
                                    <div class="link-desc">View & Manage orders and returns</div>
                                </div>
                            </a>
                        </li>
                        <li class="active">
                            <a href="myprofile.php" class="text-decoration-none d-flex align-items-start">
                                <div class="far fa-user pt-2 me-3"></div>
                                <div class="d-flex flex-column">
                                    <div class="link">Edit Profile</div>
                                    <div class="link-desc">Change your profile details & password</div>
                                </div>
                            </a>
                        </li>

                    </ul>
                </div>
				<div>
				<a href="logout.php">
				<button type="button" class="btn btn-danger">Logout</button></a>
				</div>
            </div>
			
			
			
			
            <div class="col-lg-9 my-lg-0 my-1">
                <div id="main-content">
                    <div class="text-uppercase h3">Edit Profile</div>
					<div >
						<form method="post" autocomplete="off" >
                    <div class="order my-3">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="labels">First Name</label>
                                <input type="text" class="form-control" placeholder="First Name" name="fname" value="<?php echo $fname; ?>">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="labels">Last Name</label>
                                <input type="text" class="form-control" placeholder="Last Name" name="lname" value="<?php echo $lname; ?>">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="labels">Email</label>
                        <input type="text" class="form-control" placeholder="Enter email" name="email" value="<?php echo $email; ?>">
                    </div>
					<div class="form-group">
                        <label class="labels">Phone Number</label>
                        <input type="text" class="form-control" placeholder="Enter phone number" name="phone" value="<?php echo $phone; ?>">
                    </div>
						<button type="submit" class="btn btn-primary" name="update">Save Changes</button>

                    </div>
						


		
					<div class="text-uppercase h3" autocomplete="off" >Change Password</div>
							<div class="order my-3">
								<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post"> 
									<div class="form-group">
										<label>New Password</label>
										<input type="password" name="new_password" class="form-control <?php echo (!empty($new_password_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $new_password; ?>">
										<span class="invalid-feedback"><?php echo $new_password_err; ?></span>
									</div>
									<div class="form-group">
										<label>Confirm Password</label>
										<input type="password" name="confirm_password" class="form-control <?php echo (!empty($confirm_password_err)) ? 'is-invalid' : ''; ?>">
										<span class="invalid-feedback"><?php echo $confirm_password_err; ?></span>
									</div>
									<div class="form-group">
										<input type="submit" class="btn btn-primary" name="pass_update" value="Save Password">
                
									</div>
									</div>
								</form>
							</div>
					</div>
				</div>
				</div>
				</div>

	
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
	
	
		<footer class="footer"></footer>
		<script src="js/footer.js"></script>
</body>
</html>