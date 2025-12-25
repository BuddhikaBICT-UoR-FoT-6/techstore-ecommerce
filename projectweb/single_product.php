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
	
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>
	<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="css/single_product.css">
	<link rel="stylesheet" href="css/home.css">
	
<script>

var link = window.location.href;

link = link.replace("http://127.0.0.1/projectweb/single_product.php?id=","");
var proid = link;
	
</script>
	
</head>


<?php
	
// Include database connection
require_once "config.php";
		
$id = $_GET['id'];
	
//echo var_dump("<script>document.writeln(proid);</script>");
//echo intval("<script>document.writeln(proid);</script>");   
	
$sql = "SELECT * FROM product  WHERE `id`='$id'";

$result = mysqli_query($link,$sql);
// Establish the output variable

	while($row = $result->fetch_assoc()){
    
	$product_id = $row["id"];
    $title = $row["title"];
	$shortDesc = $row["short_description"];
	$brand = $row["brand"];
	$price = $row ["price"];
	$dis_price = $row ["dicount_price"];
	$image1 = 'upload/'.$row["image1"];
	$image2 = 'upload/'.$row["image2"];
	$image3 = 'upload/'.$row["image3"];
	$discount = (int)round((($price-$dis_price)/$price)*100);
	}

?>

<?php
	
	require_once "config.php";
	
	
	
    function func($link,$product_id,$qty,$subtotal)
    {
	$sql = "INSERT INTO `cart`(`cart_id`, `user_id`, `product_id`, `qty`, `price`) VALUES ('','{$_SESSION['email']}',$product_id,$qty,$subtotal)";
		
		if(mysqli_query($link, $sql)){
            
			echo '<script>alert("Item Added to the cart")</script>';
            
            } else{
                echo "Oops! Something went wrong. Please try again later.";
            }
	}
	
	if($_SERVER['REQUEST_METHOD'] == "POST" and isset($_POST['addcart']))
    {	

		//$dis_price = $row ["dicount_price"];
		$qty = $_POST['qty'];
		$subtotal = (int)round($dis_price*$qty);
        func($link,$product_id,$qty,$subtotal);
		
    }
	
	//wishlist-----------------------------------------------------------------------------------
	
	function funcFv($link,$product_id,$title)
    {
	$sql = "INSERT INTO `wishlist`(`id`, `user_email`, `product_id`, `product_name`) VALUES ('','{$_SESSION['email']}','$product_id','$title');";
		
		if(mysqli_query($link, $sql)){
            
			echo '<script>alert("Item Added to the wishlist")</script>';
            
            } else{
                echo "Oops! Something went wrong. Please try again later.";
            }
	}
	
	if($_SERVER['REQUEST_METHOD'] == "POST" and isset($_POST['addfav']))
    {
        funcFv($link,$product_id,$title);
		
    }
	
	mysqli_close($link);
?>

	
	
	
<body>
	<?php
include 'header.php';
?>
	
	<div class="container mt-5 mb-5 border border-white">
		<div class="card border border-white">	
			<div class="row g-0">	
				<div class="col-md-6">	
					<div class="d-flex flex-column justify-content-center">	
						<div class="main_image">	
							<img src="<?php echo $image1; ?>" id="main_product_image" width="350">	
						</div>	
						<div class="thumbnail_images">	
							<ul id="thumbnail">	
								<li><img onclick="changeImage(this)" src="<?php echo $image1; ?>" width="70"></li>	
								<li><img onclick="changeImage(this)" src="<?php echo $image2; ?>" width="70"></li>	
								<li><img onclick="changeImage(this)" src="<?php echo $image3; ?>" width="70"></li>	
							</ul>	
						</div>	
					</div>	
				</div>	
				<div class="col-md-6">	
					<div class="p-3 right-side">	
						<div class="d-flex justify-content-between align-items-center">
						
							<h3><?php echo $title; ?></h3>
						</div>	
						<div class="mt-2 pr-3 content text-secondary">	
							<h6><?php echo $shortDesc; ?></h6>	
						</div>
						<div class="mt-5 pr-3 content">
						<h3> LKR <?php echo number_format($dis_price);?></h3>
						<h5 class="text-secondary"><del> LKR <?php echo number_format($price);?></del></h5>
						</div>

						
						<div class="buttons d-flex flex-row mt-5 gap-3">
							<form  action=" " method="post">
								<div class="qty h5">
									<label for="quantity">Quantity</label>
  									<input type="number" id="quantity" name="qty" value="1" min="1" max="5">
								</div>
							<button type="submit" name="addfav" class="btn btn-outline-danger" onclick="addfav()">Add to Wishlist</button>
							<button type="submit" name="addcart" class="btn btn-primary" onclick="addcart()">Add to Cart</button>
							</form>
						</div>		
					</div>	
				</div>	
			</div>	
		</div> 
	</div>
	
	
	<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
	<script src="js/product_selector.js"></script>
	
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
	<script data-require="jquery@3.1.1" data-semver="3.1.1" src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
	
	<!--footer-->

		<footer class="footer"></footer>
		<script src="js/footer.js"></script>
</body>
</html>
