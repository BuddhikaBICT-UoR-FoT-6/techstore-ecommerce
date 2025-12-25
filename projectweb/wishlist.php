<?php
// Initialize the session
session_start();
 
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Online Shopping Sri Lanka | Salemart</title>
	
	<link rel="icon" type="image/x-icon" href="img/favicon.png">
	
	<link rel="stylesheet" href="css/footer.css">
	<link rel="stylesheet" href="css/cart.css">
	<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
	<link href="css/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css"></link>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

</head>

<body>
<?php
include 'header.php';
?>


<section class="pt-5 pb-5">
  <div class="container">
    <div class="row w-100">
        <div class="col-lg-12 col-md-12 col-12">
            <h3 class="display-8 mb-2 text-left">Wishlist</h3>
            
			
			<div class="container">
        <div class="table-wrap">
            <table class="table table-responsive table-borderless">
			

<?php

include "config.php";

/*$sql= "SELECT * FROM cart,product WHERE user_id ='{$_SESSION['email']}'";*/
$sql= "SELECT * FROM wishlist,product WHERE user_email ='{$_SESSION['email']}' AND wishlist.product_id = product.id";

$result = $link->query($sql);

if ($result->num_rows > 0) {

// output data of each row
$table = "<tbody>";
	
while($row = $result->fetch_assoc()) {

$product_id = $row["product_id"];
$price = number_format($row["dicount_price"]);
$title = $row["product_name"];
$brand = $row["brand"];
$image = 'upload/'.$row["image1"];

//echo $price;

					echo "<tr class='align-middle alert border-bottom' role='alert'>
                        <td class='text-center'>
                            <img  class='pic dimg'
                                src='$image'
                                alt=''>
                        </td>
                        <td>
                            <div>
                                <p class='m-0 fw-bold'>$title</p>
                                <p class='m-0 text-muted'>$brand</p>
                            </div>
                        </td>
                        <td>
                            <div class='fw-600'>LKR $price</div>
                        </td>
                        <td>
                            <div class='btn' data-bs-dismiss='alert'>
                                <span class='fas fa-times'></span>
                            </div>
                        </td>
                    </tr>";

}
echo "</tbody>";

}else {
  echo "Wishlistis empty!";
}
				
$link->close();

?>
</table>

        </div>
    </div>
    <div class="row mt-4 d-flex align-items-center">
        <div class="col-sm-6 mb-3 mb-m-1 order-md-1 text-md-left">
            <a href="index.php">
                <i class="fas fa-arrow-left mr-2"></i> Continue Shopping</a>
        </div>
    </div>
</div>
</section>	
	<!--Script-->
	
		<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.9.2/umd/popper.min.js"></script>
    	<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
	
	<!--footer-->

		<footer class="footer"></footer>
		<script src="js/footer.js"></script>
</body>
</html>