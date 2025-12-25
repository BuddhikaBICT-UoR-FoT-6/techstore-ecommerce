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
    $allowed = array('jpg', 'jpeg', 'png');

    if (in_array($fileActExt, $allowed)) {
        if ($fileError == 0) {
            $fileNewName = $_SESSION['userID'] . "." . $fileActExt;
            $fileDir = 'C:/xampp/htdocs/TechStore/account/img/' . $fileNewName;
			$fileDel =array($_SESSION['userID'].'.png',$_SESSION['userID'].'.jpeg',$_SESSION['userID'].'.jpg');
			for($i=0; $i<=2 ; $i++){
				if (file_exists($fileDel[$i])) {
					unlink($fileDel[$i]);
				}
			}

            if (move_uploaded_file($fileTMP, $fileDir)) {
				$fileDir=$_SESSION['imgUrl'];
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
