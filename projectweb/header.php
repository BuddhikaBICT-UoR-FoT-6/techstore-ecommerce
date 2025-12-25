
<link href='css/top_nav.css' rel='stylesheet' type='text/css'>
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <link rel="stylesheet" href="css/footer.css" />
	

<!--Top Navigation-->
<nav class="navbar navbar-expand-md navbar-light bg-light sticky-top">
  <div class="collapse navbar-collapse flex-column " id="navbar">
			<form action = "search.php" method = "post">
	  <div class="nav">
		<li class="nav-item">
        <img src="img/dark-logo.png" class="brand-logo" alt="">
		</li>
            <div class="nav-items">

                <div class="search">
				    <input type="text" class="search-box" name = "search" placeholder="search brand, product" required/>
                    <button class="search-btn" name ="submitsearch">search</button>
                </div>
				<a href="profile.php"><img src="img/user.png" alt=""></a>
				<a href="cart.php"><img src="img/cart.png" alt=""></a>
            </div>
        </div>
	   </form>
    <ul class="navbar-nav justify-content-center w-100 bg-light px-3 nav2">
		<li class="nav-item active">
        <a class="nav-link" href="index.php">Home</a>
		</li>
		<li class="nav-item active">
        <a class="nav-link" href="mobiles.php">Mobile</a>
		</li>
		<li class="nav-item active">
        <a class="nav-link" href="computers.php">Computers</a>
		</li>
		<li class="nav-item active">
        <a class="nav-link" href="wearables.php">Wearables</a>
		</li>
		<li class="nav-item active">
        <a class="nav-link" href="accessories.php">Accessories</a>
		</li>
    </ul>


  </div>

</nav>
<!--End Top Navigation-->

