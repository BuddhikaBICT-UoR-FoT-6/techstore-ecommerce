<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>TechStore.lk</title>
	
	<link rel="icon" type="image/x-icon" href="img/favicon.png">
	<link rel="stylesheet" href="css/home.css">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css">

	<link rel="stylesheet" href="css/rolling_images.css">
	<script src="js/single_product.js"></script>





</head>

<body>
<?php
include 'header.php';
?>

<!-- hero section -->
<header class="hero-section">
    <div class="content">
    </div>
</header>
	
	
<!--Product Slider-->
	
<section class="product">
    <h2 class="product-category">best selling</h2>

	<div class="product-slider">
       
        <div class="product-container">




<?php
// Include database connection
require_once "config.php";
// SQL query to interact with info from our database
$sql = "SELECT * FROM product LIMIT 6";
$i = 0;

$result = mysqli_query($link,$sql);
		$count = 0;
// Establish the output variable
 $dyn_table = '<table cellpadding="10">';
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
	
    
    if ($i % 7 == 0) { // if $i is divisible by our target number (in this case "3")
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

</div>
    </div>
</section>


<script>
    const productContainer = document.querySelector('.product-container');
    let scrollAmount = 0;
    const cardWidth = 400; // Adjust the width of a single product card

    // Function to scroll the product container to the right
    function scrollRight() {
        scrollAmount += cardWidth;
        productContainer.style.transform = `translateX(-${scrollAmount}px)`;

        if (scrollAmount >= (cardWidth * 3)) { // Adjust the number of cards to show at once
            scrollAmount = 0;
            productContainer.style.transform = `translateX(0)`;
        }
    }

    // Function to start auto-scrolling
    function startAutoScroll() {
        setInterval(scrollRight, 5000); // Adjust the interval as needed (e.g., 3000ms for 3 seconds)
    }

    startAutoScroll(); // Start auto-scrolling on page load


</script>









<section class="product">
    <h2 class="product-category">New Arrivals</h2>

	
<!--product card-->
<div class="product-slider">
       
	   <div class="product-container2">
	
<?php
// Include database connection
require_once "config.php";
// SQL query to interact with info from our database
$sql = "SELECT * FROM product ORDER BY id DESC LIMIT 6";
$i = 0;

$result = mysqli_query($link,$sql);
		$count = 0;
// Establish the output variable
 $dyn_table = '<table cellpadding="10">';
	while($row = $result->fetch_assoc()){
    
    $id = $row["id"];
    $title = $row["title"];
	$brand = $row["brand"];
	$price = $row ["price"];
	$dis_price = $row ["dicount_price"];
	$image = 'upload/'.$row["image1"];
	$discount = (int)round((($price-$dis_price)/$price)*100);
    
    if ($i % 7 == 0) { // if $i is divisible by our target number (in this case "3")
        $dyn_table .= "<tr><td>
				<div  class='product-container'>
					<div class='product-card'>
						<div class='product-image'>
							<span class='discount-tag'> $discount % off</span>
							<img src='$image' class='product-thumb' alt='' id='$row[id]' onClick='Show(this.id)'>
							<button class='card-btn'>add to whislist</button>
						</div>
						<div class='product-info'>
							<h6 class='product-title font-weight-bold'>$title</h6>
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
							<button class='card-btn'>add to whislist</button>
						</div>
						<div class='product-info'>
							<h6 class='product-title font-weight-bold'>$title</h6>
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

?>


	</div>
</div>

</section>
<script>
    const newArrivalsContainer = document.querySelector('.product-container2');
    let newArrivalsScrollAmount = 0;
    const cardWidth2 = 400; // Adjust the width of a single product card

    // Function to scroll the New Arrivals product container to the right
    function scrollNewArrivalsRight() {
        newArrivalsScrollAmount += cardWidth2;
        newArrivalsContainer.style.transform = `translateX(-${newArrivalsScrollAmount}px)`;

        if (newArrivalsScrollAmount >= (cardWidth2 * 3)) { // Adjust the number of cards to show at once
            newArrivalsScrollAmount = 0;
            newArrivalsContainer.style.transform = `translateX(0)`;
        }
    }

    // Function to start auto-scrolling for New Arrivals
    function startAutoScrollForNewArrivals() {
        setInterval(scrollNewArrivalsRight, 4000); 
    }

    startAutoScrollForNewArrivals(); // Start auto-scrolling for New Arrivals on page load
</script>



<!-- collections -->
<section class="collection-container">
    <a href="mobiles.php" class="collection">
        <img src="img/mobile-collection.png" alt="">
    </a>
    <a href="wearables.php" class="collection">
        <img src="img/wearable-collection.png" alt="">
    </a>
    <a href="computers.php" class="collection">
        <img src="img/computer-collection.png" alt="">
    </a>
</section>

		<!--roller-->
	<div class="content d-flex align-items-center justify-content-center">
        <div class="container rounded">
            <div class="h3 text-center pt-2">Featured Brands</div>
            <div class="rollers position-relative overflow-hidden">
                <div class="start-roller"></div>
                <div class="wrapper">
                    <div class="items-container roll-LL">
                        <div class="item">
                            <img src="https://www.freepnglogos.com/uploads/original-microsoft-logo-28.png" alt="" class="company">
                        </div>
                        <div class="item apple">
                            <img src="https://www.freepnglogos.com/uploads/apple-logo-png/carve-apple-logo-pumpkin-5.png" alt="" class="company">
                        </div>
                        <div class="item">
                            <img src="https://www.freepnglogos.com/uploads/google-logo-new-history-png-9.png" alt="" class="company">
                        </div>
                        <div class="item">
                            <img src="https://www.freepnglogos.com/uploads/samsung-logo-text-png-1.png" alt="" class="company">
                        </div>
                        <div class="item">
                            <img src="https://www.freepnglogos.com/uploads/incredibles-png-logo/asus-in-search-incredibles-logo-png-27.png" alt="" class="company">
                        </div>
                        <div class="item">
                            <img src="https://www.freepnglogos.com/uploads/amazon-png-logo-vector/woodland-gardening-amazon-png-logo-vector-8.png" alt="" class="company">
                        </div>
						<div class="item">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/9c/Anker_logo.svg/800px-Anker_logo.svg.png" alt="" class="company">
                        </div>
						<div class="item jbl">
                            <img src="https://jblsouthafrica.co.za/wp-content/uploads/2021/06/jbl.png" alt="" class="company">
                        </div>
                    </div>
                    <div class="items-container roll-RL">
                        <div class="item">
                            <img src="https://logos-download.com/wp-content/uploads/2016/04/Acer_logo_logotype_emblem.png" alt="" class="company">
                        </div>
                        <div class="item">
                            <img src="https://logos-download.com/wp-content/uploads/2019/11/Msi_Logo.png" alt="" class="company">
                        </div>
                        <div class="item">
                            <img src="https://www.freepnglogos.com/uploads/google-logo-new-history-png-9.png" alt="" class="company">
                        </div>
                        <div class="item">
                            <img src="https://www.freepnglogos.com/uploads/samsung-logo-text-png-1.png" alt="" class="company">
                        </div>
                        <div class="item">
                            <img src="https://www.freepnglogos.com/uploads/incredibles-png-logo/asus-in-search-incredibles-logo-png-27.png" alt="" class="company">
                        </div>
                        <div class="item">
                            <img src="https://www.freepnglogos.com/uploads/amazon-png-logo-vector/woodland-gardening-amazon-png-logo-vector-8.png" alt="" class="company">
                        </div>
						<div class="item">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/9c/Anker_logo.svg/800px-Anker_logo.svg.png" alt="" class="company">
                        </div>
						<div class="item jbl">
                            <img src="https://jblsouthafrica.co.za/wp-content/uploads/2021/06/jbl.png" alt="" class="company">
                        </div>
                    </div>
                </div>
                <div class="end-roller"></div>
            </div>
        </div>
    </div>
	<!--roller-->

	
<!--footer-->

		<footer class="footer"></footer>
		<script src="footer.js"></script>
	

</body>
</html>
