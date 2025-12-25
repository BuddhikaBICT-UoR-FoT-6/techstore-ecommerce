
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Online Shopping Sri Lanka | Salemart</title>
	
	<link rel="icon" type="image/x-icon" href="img/favicon.png">
	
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
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);


if(isset($_POST['submitsearch'])){
$search = mysqli_real_escape_string($link, $_POST['search']);
// SQL query to interact with info from our database
$sql = "SELECT * FROM product WHERE title LIKE '%$search%'";
$i = 0;

$result = mysqli_query($link,$sql);
$queryResult = mysqli_num_rows($result);
		$count = 0;
		
		if($queryResult>0){

			
// Establish the output variable
 $dyn_table = '<table cellpadding="8">';
	while($row = $result->fetch_assoc()){
    
    $id = $row["id"];
    $title = $row["title"];
	$brand = $row["brand"];
	$price = $row ["price"];
	$dis_price = $row ["dicount_price"];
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
							<span class='price'>LKR $dis_price</span><span class='actual-price'>LKR $dis_price</span>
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
							<span class='price'>LKR $price</span><span class='actual-price'>LKR $dis_price</span>
						</div>
					</div>
				</div>
				</td>";
    }
    $i++;
}
$dyn_table .= '</tr></table>';



echo $dyn_table;


		}
		else {
			echo "NO results";
		}

}



?>
	<script src="js/single_product.js"></script>
	<script src="js/product_card.js"></script>
	<footer class="footer"></footer>
	<script src="js/footer.js"></script>
</body>
</html>