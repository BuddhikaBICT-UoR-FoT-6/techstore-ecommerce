<html>
<head>
<link rel="stylesheet" type="text/css" href="css/Account_Setting.css">

<?php if (session_status() === PHP_SESSION_NONE) {
    session_start();
} ?>


</head>
<body>
<div class ='container'>
	<div class='pic-titel-container'>
	<table>
		<tr>
		<?php $src="http://localhost/TechStore/account/img/".$_SESSION["userID"] . '.jpg'; 
                    echo "<td width='120px'><img class='img-titel' src='$src' >"?></td>
		<td><h3 class='img-heading'>Upload a New Photo</h3></td>
		
		</tr>
	</table>
	</div>
	
	<div class='form-container'>
	<form action='Pesonal_Infromations.php' method='post'>
		<table>
			<tr>
				<td colspan='2' class='input'>
				<label>Previous Password</label><br>
				<input class='inputText_2' type='text' name='previousPassword' placeholder="previous Password"> 
				</td>
			</tr>
			<tr>
				<td colspan='2' class='input'>
				<label>New Password</label><br>
				<input class='inputText_2' type='text' name='newPassword' placeholder="New Password"> 
				</td>
			</tr>
		
			<tr >
				<td colspan='2' class='input'> 
				<label>Comform New Password</label><br>
				<input class='inputText_2' type='text' name='confirmNewPassword' placeholder="Comform New Password"> 
				</td>
				
			</tr>
			<tr>
				<td colspan='2' class='input'> 
				<button type="submit" class='button' name='updatePassword'>Update Password</button>
			</tr>
		

		</table>
	<form>
	</div>
</div>

<?php
include_once('acc_conn.php'); 
$selectdb= mysqli_select_db($conn,'TechStore');
if (isset($_POST['updatePassword'])) {
    if (isset($_SESSION['userID'])) {
        $userID = $_SESSION['userID'];
        $previousPassword = $_POST['previousPassword'];
        $newPassword = $_POST['newPassword'];
        $confirmNewPassword = $_POST['confirmNewPassword'];
		
        
        $selectUserSql = "SELECT password FROM customer WHERE id = $userID;";
        $result = mysqli_query($conn, $selectUserSql);

        if ($result) {
            $row = mysqli_fetch_assoc($result);
            $oldPassword = $row["password"];

            if (md5($previousPassword) === $oldPassword) {
                if ($newPassword === $confirmNewPassword) {
                    $password = md5($newPassword);

                    $updateUserSql = "UPDATE customer SET password = '$password' WHERE id = $userID;";
                    $UPresult = mysqli_query($conn, $updateUserSql);

                    if ($UPresult) {
						echo '<script>alert("Password updated");</script>';
						echo '<script>consol.log("Password updated");</script>';
                        header('Location: http://localhost/TechStore/account/Account_Setting.php');
                        exit;
                    } else {
                        echo "Query error: " . mysqli_error($conn);
                    }
                } else {
                    echo '<script>alert("New passwords do not match.");</script>';
                }
            } else {
                
                echo '<script>alert("Incorrect previous password.");</script>';
            }
        } else {
            
            echo '<script>alert("User not found or an error occurred.");</script>';
        }
    }
}
?>



</body>
</html>