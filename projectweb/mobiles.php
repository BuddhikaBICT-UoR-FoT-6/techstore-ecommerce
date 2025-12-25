
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Online Shopping Sri Lanka | Salemart</title>
	
	<link rel="icon" type="image/x-icon" href="img/favicon.png">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css">
	<link rel="stylesheet" href="css/home.css">
	<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
	<script src="js/single_product.js"></script>
</head>

<body>
<?php
include 'header.php';
?>
	
<?php
// Include database connection
require_once "config.php";
// SQL query to interact with info from our database
$sql = "SELECT * FROM product  WHERE category='Mobile' ORDER BY id DESC LIMIT 15";
$i = 0;

$result = mysqli_query($link,$sql);
		$count = 0;
// Establish the output variable
 $dyn_table = '<table cellpadding="8">';
	while($row = $result->fetch_assoc()){
    
    $id = $row["id"];
    $title = $row["title"];
	$brand = $row["brand"];
	$price = $row ["price"];
	$price_dis = number_format($price);
	$dis_price = $row ["dicount_price"];
	$dis_price_dis = number_format($dis_price);
	$image = 'upload/'.$row["image1"];
	$discount = (int)round((($price-$dis_price)/$price)*100);
	
    
    if ($i % 4 == 0) { // if $i is divisible by our target number (in this case "3")
        $dyn_table .= "<tr><td>
				<div  class='product-container'>
					<div class='product-card'>
						<div class='product-image'>
							<span class='discount-tag'> $discount % off</span>
							<img src='$image' class='product-thumb' alt='' id='$row[id]' onClick='Show(this.id)'>
						</div>
						<div class='product-info'>
							<h6 class='product-title'>$title</h6>
						
							<p class='product-brand text-secondary'>$brand</p>
							<span class='price'>LKR $dis_price_dis</span><span class='actual-price'>LKR $price_dis</span>
						</div>
					</div>
				</div>
	</td>";
    } else {
        $dyn_table .= "<td>
				<div  class='product-container'>
					<div class='product-card'>
						<div class='product-image'>
							<span class='discount-tag'> $discount % off</span>
							<img src='$image' class='product-thumb' alt='' id='$row[id]' onClick='Show(this.id)'>
						</div>
						<div class='product-info'>
							<h6 class='product-title'>$title</h6>
							<p class='product-brand text-secondary'>$brand</p>
							<span class='price'>LKR $dis_price_dis</span><span class='actual-price'>LKR $price_dis</span>
						</div>
					</div>
				</div>
				</td>";
    }
    $i++;
}
$dyn_table .= '</tr></table>';

echo $dyn_table;

?>
	<script src="js/single_product.js"></script>
	<script src="js/product_card.js"></script>
	<footer class="footer"></footer>
	<script src="js/footer.js"></script>
</body>
</html>