<?php
// Initialize the session
session_start();
 
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
	
	$count = $_GET['count'];
	$total = $_GET['total'];
    
	unset($_SESSION['count']);
	unset($_SESSION['total']);

?>
<?php
include "config.php";
}
?>
<?php
include 'header.php';
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Online Shopping Sri Lanka | Salemart</title>
	
	<link rel="icon" type="image/x-icon" href="img/favicon.png">
	
	<link rel="stylesheet" href="css/home.css">
	<link rel="stylesheet" href="css/checkout.css">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css">

</head>

<body>





<?php
// Get total price + shipping

include "config.php";
foreach($link->query("SELECT SUM(price) FROM cart WHERE user_id = '{$_SESSION['email']}'") as $row) {

$subTotal = $row['SUM(price)'] ;
$Total = $subTotal + 300;
}

?>



<?php
//count total number of products added to cart

$sql= "SELECT sum(qty) as countProduct from cart WHERE user_id ='{$_SESSION['email']}'";
$result = $link->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {

  
$countProduct = $row['countProduct'];

  }
} else {
  echo "0 results";
}

?>


<?php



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

}


	//Add products to database under orders
	require_once "config.php";
			
	$product_id = $_SESSION['id'];
	//echo $product_id;
	$email = $_SESSION['email'];


	
    function func($link,$countProduct,$Total)
    {
	$sql = "INSERT INTO `orders`(product_id,customer_email,qty,total,order_date,status) VALUES ('{$_SESSION['id']}', '{$_SESSION['email']}',$countProduct,$Total,now(),'Pending')";
		
		if(mysqli_query($link, $sql)){
            header("Location: order_complete.php");
			
					
            
            } else{
                echo "Oops! Something went wrong. Please try again later.";
            }
	}
	
	if($_SERVER['REQUEST_METHOD'] == "POST" and isset($_POST['checkout']))
    {
		
        func($link,$countProduct,$Total);
		
    }
}
	mysqli_close($link);
	
	
	
?>

	











		
<div class="wrapper">
	<h3 class="title display-6 mb-2 text-left">Checkout</h3>
    <div class="h5 large">Billing Address</div>
    <div class="row">
        <div class="col-lg-6 col-md-8 col-sm-10 offset-lg-0 offset-md-2 offset-sm-1">
            <div class="mobile h5">Billing Address</div>
            <div id="details" class="bg-white rounded pb-5">
                <form>
                    <div class="form-group">
                        <label class="text-muted">Full Name</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="text-muted">Email</label>
                        <div class="d-flex jusify-content-start align-items-center rounded p-2">
                            <input type="email">
                        </div>
                    </div>
					<div class="form-group">
                        <label class="text-muted">Phone Number</label>
                        <div class="d-flex jusify-content-start align-items-center rounded p-2">
                            <input type="text">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="text-muted">Building / House No / Floor / Street</label>
                                <div class="d-flex jusify-content-start align-items-center rounded p-2">
                                    <input type="text" >
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="text-muted">Colony / Suburb / Locality / Landmark</label>
                                <div class="d-flex jusify-content-start align-items-center rounded p-2">
                                    <input type="text">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="text-muted">District</label>
                                <div class="d-flex jusify-content-start align-items-center rounded p-2">
                                    <input type="text" >
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="text-muted">City</label>
                                <div class="d-flex jusify-content-start align-items-center rounded p-2">
                                    <input type="text" >
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-lg-6 col-md-8 col-sm-10 offset-lg-0 offset-md-2 offset-sm-1 pt-lg-0 pt-3">
		
		<form  action=" " method="post">
		
            <div id="cart" class="bg-white rounded">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="h6">Order Summary</div>
                    <div class="h6">
                        <a href="cart.php">Edit</a>
                    </div>
                </div>
                <div class="d-flex jusitfy-content-between align-items-center pt-3 pb-2 border-bottom">
                    <div class="d-flex flex-column">
                        <b class="h5"><?php echo $countProduct;?> Items </b>
                    </div>
                    <div class="ml-auto">
                        <b class="h5">Rs. <?php echo $Total; ?></b>
                    </div>
                </div>
                <div class="my-3">
                    
                </div>
                <div class="d-flex align-items-center">
                    <div class="display-5">Subtotal</div>
                    <div class="ml-auto font-weight-bold">Rs.<?php echo $subTotal; ?> </div>
                </div>
                <div class="d-flex align-items-center py-2 border-bottom">
                    <div class="display-5">Shipping</div>
                    <div class="ml-auto font-weight-bold">Rs. 300</div>
                </div>
                <div class="d-flex align-items-center py-2">
                    <div class="display-5">Total</div>
                    <div class="ml-auto d-flex">
                        <div class="font-weight-bold">Rs. <?php echo $Total; ?></div>
                    </div>
                </div>
				<div class="form-check cod ">
  					<input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" checked>
  					<label class="form-check-label" for="flexCheckDefault">Cash on Delivery</label>
				</div>
				<div class="form-check cdc">
  					<input class="form-check-input" type="checkbox" value="" id="flexCheckDisabled" disabled>
  					<label class="form-check-label" for="flexCheckDisabled">Credit/ Debit Card</label>
				</div>
				<div class="form-check bank">
  					<input class="form-check-input" type="checkbox" value="" id="flexCheckDisabled" disabled>
  					<label class="form-check-label" for="flexCheckDisabled">Net Banking</label>
				</div>
				<div>
            		<a href="order_complete.php">
					<button type="submit" name="checkout" class="btn btn-primary" onclick="addcart()">Checkout</button>
					</a>
        		</div>
            </div>
			</from>
            <!--<p class="text-muted">Need help with an order?</p>
            <p class="text-muted"><a href="#" class="text-danger">Hotline:</a>+314440160 (International)</p>
            <div class="h4 pt-3">
                <span class="fas fa-shield-alt text-primary pr-2"></span>
                Security of your shopping</div>
 
            <div class="row pt-lg-3 pt-2 buttons mb-sm-0 mb-2">
                <div class="col-md-6">
                    <div class="btn text-uppercase">back to shopping</div>
                </div>-->
                
            </div>
        </div>
    </div>
</div>
	

	<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
		<!--footer-->

		<footer class="footer"></footer>
		<script src="js/footer.js"></script>
</body>
</html>