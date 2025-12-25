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
		<form action='Account_Setting.php' method ='post' enctype='multipart/form-data'>
			
					<?php $src="http://localhost/TechStore/account/img/".$_SESSION["userID"] . '.jpg'; 
                    echo "<td width='120px'><img class='img-titel' src='$src' >"?></td>
			<td><h3 class='img-heading' name='heading' id='heading'>Upload a New Photo</h3></td>
			<td style="text-align: right;">
			<input type="file" id="imageInput" name="imageInput"  >
			<button type='submit'class='img-button' name='img-up' >upload </button></td>
		</form>
		</tr>
	</table>
	</div>
	
	<div class='form-container' >
	<form action='Account_Setting.php' method ='post'>
		<table>
			<tr>
				
				<td class='input'>
				<label >First Name</label><br>
				<input class='inputText_1' type='text' name='Fname' id='Fname' placeholder="First Name"> 
				</td>
		
				<td class='input'>
				<label>Last Name</label><br>
				<input class='inputText_1' type='text' name='Lname' id='Lname' placeholder="Last Name">
				</td>
			</tr>
		
			<tr>
				<td colspan='2' class='input'>
				<label>Phone Number</label><br>
				<input class='inputText_2' type='text' name='PhoneNum' id='PhoneNum' placeholder="Phone number"> 
				</td>
			</tr>
		
			<tr >
				<td colspan='2' class='input'> 
				<label>E-mail</label><br>
				<input class='inputText_2' type='text' name='email' id='email' placeholder="E-mail"> 
				</td>
				
			</tr>
			<tr>
				<td colspan='2' class='input'> 
				<button type="submit" class='button'name='up' >Update Infromation</button>
				
			</tr>
		

		</table>
	</form>
	<?php
	include_once('acc_conn.php');
	$selectdb= mysqli_select_db($conn,'TechStore');
		if(isset($_SESSION['userID'])){
			$userID = $_SESSION['userID'];

			function loadData($userID, $conn) {
				$selectuserSql = "SELECT * FROM customer WHERE id = $userID;";
				$result = mysqli_query($conn, $selectuserSql);

				if ($result) {
				$row = mysqli_fetch_assoc($result);
				$Fname = $row["first_name"];
				$Lname = $row["last_name"];
				$PhoneNum = $row["phone_no"];
				$email = $row["email"];
				
				echo "<script>
				    let L_Fname = '$Fname';
					let L_email = '$email';
					let H_element = document.getElementById('heading');
					var fname = document.getElementById('Fname');
					var lname = document.getElementById('Lname');
					var email = document.getElementById('email');
					var phone_no = document.getElementById('PhoneNum');
					H_element.innerHTML = 'Hi, ' + L_Fname + ' <br> Logged In as ' + L_email;
					fname.value = '$Fname';
					lname.value = '$Lname';
					email.value = '$email';
					phone_no.value = '$PhoneNum';
				</script>";
				}else{
				//echo "Query error: " . mysqli_error($conn);
				}
			}
			loadData($userID,$conn);
			if(isset($_POST['up'])){
				$IFname = $_POST["Fname"];
				$ILname = $_POST["Lname"];
				$IPhoneNum = $_POST["PhoneNum"];
				$Iemail = $_POST["email"];
				$updateUserSql = "UPDATE customer
								SET first_name = '$IFname',
									last_name = '$ILname',
									phone_no = '$IPhoneNum',
									email = '$Iemail'
								WHERE id = $userID;";
				$UPresult = mysqli_query($conn,$updateUserSql);				
				if ($UPresult) {
					header('Location:http://localhost/TechStore/account/Account_Setting.php');
				}else{
					//echo "Query error: " . mysqli_error($conn);
				}
			}
		}

	?>
	
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_POST['img-up'])) {
	$file = $_FILES['imageInput'];
    $filename = $file['name'];
    $fileTMP = $file['tmp_name'];
    $filesize = $file['size'];
    $fileError = $file['error'];
    $fileType = $file['type'];
    $fileExt = explode('.', $filename);
    $fileActExt = strtolower(end($fileExt));
    $allowed = array('jpg');

    if (in_array($fileActExt, $allowed)) {
        if ($fileError == 0) {
            $fileNewName = $_SESSION['userID'] . "." . $fileActExt;
            $fileDir = 'C:/xampp/htdocs/TechStore/account/img/' . $fileNewName;
			for($i=0; $i<=2 ; $i++){
				if (file_exists($fileDel[$i])) {
					unlink($fileDel[$i]);
				}
			}

            if (move_uploaded_file($fileTMP, $fileDir)) {
				echo "
					<script>
						
					var imageElement = document.getElementById('myImage');
					imageElement.setAttribute('src', '$fileDir');

					<script>
				
				";
				
                header('Location: http://localhost/TechStore/account/Account_Setting.php?success');
                exit;
            } else {
                echo "<script>alert('Error uploading the file');</script>";
            }
        } else {
            echo "<script>alert('Error uploading the file');</script>";
        }
    } else {
        echo "<script>alert('Not allowed this file type');</script>";
    }
}
?>

	</div>
</div>
<script>

</script>


</body>
</html>

