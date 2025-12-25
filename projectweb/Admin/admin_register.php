
<?php
// Include config file
require_once "config.php";
 
// Define variables and initialize with empty values
$name = $email = $password = $confirm_password = $Lname = $tel = "";
$name_err = $email_err = $password_err = $confirm_password_err =  $Lname_err = $tel_err = "";

 
// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){
	
	
    // Validate username
    if(empty(trim($_POST["email"]))){
        $email_err = "Please enter your email.";
    } elseif(!preg_match('/@.+\./', trim($_POST["email"]))){
        $email_err = "Email not in the correct format";
    } else{
        // Prepare a select statement
        $sql = "SELECT id FROM admins WHERE email = ?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "s", $param_email);
            
            // Set parameters
            $param_email = trim($_POST["email"]);
            
            // Attempt to execute the prepared statement
            if(mysqli_stmt_execute($stmt)){
                /* store result */
                mysqli_stmt_store_result($stmt);
                
                if(mysqli_stmt_num_rows($stmt) == 1){
                    $email_err = "This email is already taken.";
                } else{
                    $email = trim($_POST["email"]);
                }
            } else{
                echo "Oops! Something went wrong. Please try again later.";
            }

            // Close statement
            mysqli_stmt_close($stmt);
        }
    }
	
	// Validate name
    if(empty(trim($_POST["first_name"]))){
        $name_err = "Please enter a name.";     
    } elseif(strlen(trim($_POST["first_name"])) < 4){
        $name_err = "Name must have atleast 4 characters.";
    } else{
        $name = trim($_POST["first_name"]);
    }
    
	// Validate Last name
    if(empty(trim($_POST["last_name"]))){
        $Lname_err = "Please enter last name.";     
    } elseif(strlen(trim($_POST["last_name"])) < 4){
        $Lname_err = "Name must have atleast 4 characters.";
    } else{
        $Lname = trim($_POST["last_name"]);
    }
	
	// Validate phone number
    if(empty(trim($_POST["phone_no"]))){
        $tel_err = "Please enter a phone number.";     
    } elseif(preg_match('/^[0-9]{10}+$/', $tel)){
        $tel_err = "Enter correct phone number.";
    } else{
        $tel = trim($_POST["phone_no"]);
    }
	
	
	
	
    // Validate password
    if(empty(trim($_POST["password"]))){
        $password_err = "Please enter a password.";     
    } elseif(strlen(trim($_POST["password"])) < 6){
        $password_err = "Password must have atleast 6 characters.";
    } else{
        $password = trim($_POST["password"]);
    }
    
    // Validate confirm password
    if(empty(trim($_POST["confirm_password"]))){
        $confirm_password_err = "Please confirm password.";     
    } else{
        $confirm_password = trim($_POST["confirm_password"]);
        if(empty($password_err) && ($password != $confirm_password)){
            $confirm_password_err = "Password did not match.";
        }
    }
    
    // Check input errors before inserting in database
    if(empty($name_err) && empty($Lname_err) && empty($tel_err) && empty($email_err) && empty($password_err) && empty($confirm_password_err)){
        
        // Prepare an insert statement
        $sql = "INSERT INTO admins (first_name, last_name, phone_no, email, password) VALUES (?, ?, ?,?,?)";
         
        if($stmt = mysqli_prepare($link, $sql)){
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "sssss",$param_name, $param_Lname, $param_tel, $param_email, $param_password);
            
            // Set parameters
			$param_name = $name;
			$param_Lname = $Lname;
			$param_tel = $tel;
            $param_email = $email;
            $param_password = password_hash($password, PASSWORD_DEFAULT); // Creates a password hash
            
            // Attempt to execute the prepared statement
            if(mysqli_stmt_execute($stmt)){
                // Redirect to login page
                header("location: admin_login.php");
            } else{
                echo "Oops! Something went wrong. Please try again later.";
            }

            // Close statement
            mysqli_stmt_close($stmt);
	}	}
    
	
    
    // Close connection
    mysqli_close($link);
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
<title>Online Shopping Sri Lanka | Salemart</title>
	
	<link rel="icon" type="image/x-icon" href="img/favicon.png">
	<link rel="stylesheet" href="css/login.css">
	<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body>

    <div class="wrapper">
        <p class="title">Admin registration</p>
        <p>Create a new SaleMart account today to reap the benefits of a personalized shopping experience.</p>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
			
			<div class="form-group">
                <label>First Name</label>
                <input type="text" name="first_name" class="form-control <?php echo (!empty($name_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $name; ?>">
                <span class="invalid-feedback"><?php echo $name_err; ?></span>
            </div>   
			
			
			<div class="form-group">
                <label>Last Name</label>
                <input type="text" name="last_name" class="form-control <?php echo (!empty($Lname_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $Lname; ?>">
                <span class="invalid-feedback"><?php echo $Lname_err; ?></span>
            </div>   
			
			<div class="form-group">
                <label>Phone number</label>
                <input type="text" name="phone_no" class="form-control <?php echo (!empty($tel_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $tel; ?>">
                <span class="invalid-feedback"><?php echo $tel_err; ?></span>
            </div>   
			
			
			
			
            <div class="form-group">
                <label>email</label>
                <input type="text" name="email" class="form-control <?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $email; ?>">
                <span class="invalid-feedback"><?php echo $email_err; ?></span>
            </div>    
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $password; ?>">
                <span class="invalid-feedback"><?php echo $password_err; ?></span>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control <?php echo (!empty($confirm_password_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $confirm_password; ?>">
                <span class="invalid-feedback"><?php echo $confirm_password_err; ?></span>
            </div>
            <div class="form-group">
                <input type="submit" class="btn btn-primary" value="Submit">
                <input type="reset" class="btn btn-secondary ml-2" value="Reset">
            </div>
            <p>Already have an account? <a href="admin_login.php">Login here</a>.</p>	
        </form>
    </div>
</body>
</html>