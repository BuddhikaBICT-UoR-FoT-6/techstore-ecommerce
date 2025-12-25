<?php
// Initialize the session
session_start();
 
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
	
	$_SESSION['count'] = $count;
	$_SESSION['total'] = $total;
	$_SESSION['title'] = $row["title"];
	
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
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css">

</head>

<body>


<?php
include 'header.php';
?>
	
<section class="pt-5 pb-5">
<form method="get" action="checkout.php">
  <div class="container">
    <div class="row w-100">
        <div class="col-lg-12 col-md-12 col-12">
            <h3 class="display-8 mb-2 text-left">Shopping Cart</h3>
            
			
			<div class="container">
        <div class="table-wrap">
            <table class="table table-responsive table-borderless">
			

<?php

include "config.php";

/*$sql= "SELECT * FROM cart,product WHERE user_id ='{$_SESSION['email']}'";*/
$sql= "SELECT * FROM cart,product WHERE user_id ='{$_SESSION['email']}' AND cart.product_id = product.id";

$result = $link->query($sql);

if ($result->num_rows > 0) {

// output data of each row
$table = "<tbody>";
	
while($row = $result->fetch_assoc()) {

$product_id = $row["product_id"];
$qty = $row["qty"];
$price = $row["price"];
$subtotal = (int)round($price*$qty);
$count = mysqli_num_rows($result);
$title = $row["title"];
$brand = $row["brand"];
$image = 'upload/'.$row["image1"];

$disprice = number_format($price);
$disTotal = number_format($subtotal);


//echo $price;

					echo "<tr class='align-middle alert border-bottom' role='alert'>
                        <td class='text-center'>
                            <img class='pic dimg'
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
                            <div class='fw-600'>Rs. $disprice</div>
                        </td>
                        <td class='d-'>
                            <input class='input' type='text' placeholder='$qty'>
                        </td>
                        <td>
                            Rs. $disTotal
                        </td>
                        <td>
                            <div class='btn' name='del' data-bs-dismiss='alert' >
                                <span class='fas fa-times'></span>
                            </div>
                        </td>
                    </tr>";
					
					
					
}
echo "</tbody>";

}else {
  echo "Your cart is empty!";
}
?>




<?php
foreach($link->query("SELECT SUM(price) FROM cart WHERE user_id = '{$_SESSION['email']}'") as $row) {

$total = $row['SUM(price)'];
$distotal = number_format($row['SUM(price)']) ;

}
				
?>



</table>
<div class="float-right text-right">
                <h4>Subtotal:</h4>
                <h1>Rs. <?php echo $distotal; ?></h1>
            </div>
        </div>
    </div>
    <div class="row mt-4 d-flex align-items-center">
        <div class="col-sm-6 order-md-2 text-right d-flex justify-content-end">
            <button type='submit' name='checkout' class='btn btn-primary'>Checkout</button>
        </div>
        <div class="col-sm-6 mb-3 mb-m-1 order-md-1 text-md-left">
            <a href="index.php">
                <i class="fas fa-arrow-left mr-2"></i> Continue Shopping</a>
        </div>
    </div>
</div>
		</form>
</section>			

	
	<!--Script-->
	

		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
    	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
	
	<!--footer-->

		<footer class="footer"></footer>
		<script src="js/footer.js"></script>
</body>
</html>