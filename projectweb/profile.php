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

include "config.php";

$sql= "SELECT count(*) as countProduct from cart WHERE user_id ='{$_SESSION['email']}'";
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

$sql= "SELECT count(*) as countOrder from orders WHERE customer_email ='{$_SESSION['email']}'";
$result = $link->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {

  
$countOrder = $row['countOrder'];

  }
} else {
  echo "0 results";
}

?>
<?php


$sql= "SELECT count(*) as countFav from wishlist WHERE user_email ='{$_SESSION['email']}'";
$result = $link->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {

  
$countFav = $row['countFav'];

  }
} else {
  echo "0 results";
}

?>

<?php


/*$sql= "SELECT * FROM cart,product WHERE user_id ='{$_SESSION['email']}'";*/
$sql= "SELECT * FROM customer WHERE email ='{$_SESSION['email']}'";

$result = $link->query($sql);
	
if ($result->num_rows > 0) {

while($row = $result->fetch_assoc()) {

$name = $row["first_name"];
}

}else {
  echo "Something went wrong";
}


	
?>

    <div class="container mt-4">
        <div class="row">
            <div class="col-lg-3 my-lg-0 my-md-1">
                <div id="sidebar" class="bg-dark">
                    <div class="h4 text-white">Account</div>
                    <ul>
                        <li class="active">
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
                        <li>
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
                <div id="main-content" class="bg-white border">
                    <div class="d-flex flex-column">
                        <div class="h5">Hello <?php echo $name; ?>,</div>
                        <div>Logged in as: <?php echo htmlspecialchars($_SESSION["email"]); ?></div>
                    </div>
                    <div class="d-flex my-4 flex-wrap">
						<a href="myorders.php" class="text-decoration-none text-dark">
                        <div class="box me-4 my-1 bg-light">
                            <img src="https://cdn-icons-png.flaticon.com/512/1067/1067555.png"
                                alt="">
                            <div class="d-flex align-items-center mt-2">
                                <div class="tag">Orders placed</div>
                                <div class="ms-auto number"><?php echo $countOrder; ?></div>
                            </div>
                        </div>
						</a>
						<a href="cart.php" class="text-decoration-none text-dark">
                        <div class="box me-4 my-1 bg-light">
                            <img src="https://cdn-icons-png.flaticon.com/512/263/263142.png"
                                alt="">
                            <div class="d-flex align-items-center mt-2">
                                <div class="tag">Items in Cart</div>
                                <div class="ms-auto number"><?php echo $countProduct; ?></div>
                            </div>
                        </div>
						</a>
						<a href="wishlist.php" class="text-decoration-none text-dark">
                        <div class="box me-4 my-1 bg-light">
                            <img src="https://icon-library.com/images/favorite-icon-png/favorite-icon-png-0.jpg"
                                alt="">
                            <div class="d-flex align-items-center mt-2">
                                <div class="tag">Wishlist</div>
                                <div class="ms-auto number"><?php echo $countFav; ?></div>
                            </div>
                        </div>
						</a>
                    </div>
                    <div class="text-uppercase">My recent order</div>
					
					
<?php


/*$sql= "SELECT * FROM cart,product WHERE user_id ='{$_SESSION['email']}'";*/
$sql= "SELECT * FROM orders,product WHERE customer_email ='nadunios98@gmail.com' AND orders.product_id = product.id ORDER BY id DESC LIMIT 1";

$result = $link->query($sql);

if ($result->num_rows > 0) {

// output data of each row
$table = "<div>";
	
while($row = $result->fetch_assoc()) {

$id = $row["order_id"];
$price = $row["price"];
$qty = $row["qty"];
$total = $row["total"];
$order_date = $row["order_date"];
$status = $row["status"];

$title = $row["title"];
$image = 'upload/'.$row["image1"];
	


//echo $price;

	echo "<div class='order my-3 bg-light'>
				<div class='row'>
							<div class='col-lg-3'>
                                <div class='d-sm-flex align-items-sm-start justify-content-sm-between'>
                                    <div><img src='$image' class='rounded sku' alt=''></div>
                                </div>
                            </div>
                            <div class='col-lg-6 col align-self-center'>
                                <div class='d-flex flex-column justify-content-between order-summary'>
                                    <div class='d-flex align-items-center'>
                                        <div class='text-uppercase'>Order #$id</div>
                                    </div>
                                    <div class='fs-8'>$title</div>
                                    <div class='fs-8'>$order_date</div>
                                </div>
                            </div>
                            <div class='col-lg-3'>
                                <div class='d-sm-flex align-items-sm-start justify-content-sm-between'>
                                    <div class='status'>Status : $status</div>
									<div class='green-label ms-auto text-uppercase'>cod</div>
                                </div>
                            </div>
                        </div>
						</div>";

}
echo "</div>";

}else {
  echo "Your cart is empty!";
}

$link->close();

?>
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