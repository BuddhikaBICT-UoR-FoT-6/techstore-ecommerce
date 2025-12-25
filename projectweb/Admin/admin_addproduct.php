<?php
// Include database connection
require_once "config.php";
?>
<?php
// Initialize the session
session_start();
 
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedinAd"]) || $_SESSION["loggedinAd"] !== true){
    header("location: admin_login.php");
    exit;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin</title>
	
	<link rel="icon" type="image/x-icon" href="../img/favicon.png">
	<link rel="stylesheet" href="css/addproduct.css">
	<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="css/admin.css">
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css">
	
	<link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css">
	
</head>

<body>
	
<?php
	
/*$img1 = $_FILES["img1"];*/
	
function func($link,$title,$category,$brand,$sDes,$lDes,$price,$disPrice,$img1,$img2,$img3)
{
$sql = "INSERT INTO `product`(`id`, `title`, `category`, `brand`, `short_description`, `description`, `price`, `dicount_price`, `image1`, `image2`, `image3`) VALUES ('','$title','$category','$brand','$sDes','$lDes','$price','$disPrice','$img1','$img2','$img3')";

if ($link->query($sql) === TRUE) {

	
  echo '<script>alert("Product added")</script>';
} else {
  echo '<script>alert("Product added faild")</script>' . $conn->error;
}
}
if($_SERVER['REQUEST_METHOD'] == "POST" and isset($_POST['add']))
    {
		$title = $_POST['title'];
		$category = $_POST['category'];
		$brand = $_POST['brand'];
		$sDes = $_POST['sDes'];
		$lDes = $_POST['lDes'];
		$img1 = $_POST['img1'];
		$img2 = $_POST['img2'];
		$img3 = $_POST['img3'];
		$price = $_POST['price'];
		$disPrice = $_POST['disPrice'];
	
        func($link,$title,$category,$brand,$sDes,$lDes,$price,$disPrice,$img1,$img2,$img3);
    }
	
	
?>

	
	  <div id="wrapper">
		  
	    <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="admin.php">
                <div class="sidebar-brand-text mx-3">SALE MART <sup>admin</sup></div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="admin.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">
           	<!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item active">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
                    aria-expanded="true" aria-controls="collapseTwo">
                    <i class="fa fa-shopping-bag"></i>
                    <span>Products</span>
                </a>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="admin_addproduct.php">Add Products</a>
                        <a class="collapse-item" href="products.php">All Products</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Utilities Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
                    aria-expanded="true" aria-controls="collapseUtilities">
                    <i class="fa fa-truck" aria-hidden="true"></i>
                    <span>Orders</span>
                </a>
                <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="pending_orders.php">Pending Orders</a>
                        <a class="collapse-item" href="orders.php">All Orders</a>
                    </div>
                </div>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">
            <!-- Nav Item - Pages Collapse Menu -->


            <!-- Nav Item - Charts -->
            <li class="nav-item">
                <a class="nav-link" href="account.php">
                    <i class="fa fa-user" aria-hidden="true"></i>
                    <span>Profile</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->
		  
        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">
 <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>


                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo ($_SESSION["email"] . ""); ?></span>
                                <img class="img-profile rounded-circle"
                                    src="img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="account.php">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                        
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->
	<div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Add Product</h1>
                    </div>
		</div>
				
<form action="" method="post">				
<div class="form">
    <input type="text" id="product-title" name="title" placeholder="Product title">
	<select name="category" class="form-select pt-2 pb-2 text-secondary font-weight-bold" aria-label="Default select example">
		<option selected class="">Category</option>
		<option value="Mobile">Mobile</option>
		<option value="Computer">Computer</option>
		<option value="Accessories">Accessories</option>
		<option value="Wearables">Wearables</option>
	</select>
	<input type="text" id="brand"  name="brand" placeholder="Brand">
    <input type="text" id="short-des"  name="sDes" placeholder="Short description">
    <textarea id="des"  name="lDes" placeholder="detail description"></textarea>

    <!-- product image -->
	
    <div class="product-info">
        
        <div class="upload-image-sec">
            <!-- upload inputs -->
            <p class="text"><img src="img/camera.png" alt="">upload image</p>
            <div class="upload-catalouge">
				
				<div class="" id="img1">
    			<input type="file" name="img1" class="form-control" id="customFile" />
  				</div>

				
				<div class="" id="img2">
    			<input type="file" name="img2" class="form-control" id="customFile" />
  				</div>
				
				<div class="" id="img3">
    			<input type="file" name="img3" class="form-control " id="customFile" />
  				</div>
				
            </div>
        </div>
        <div class="product-price">
            <p class="text">Price</p>
            <div class="price-box">
        <input type="number" id="actual-price" name="price" placeholder="Price">
        <input type="number" id="discount-price" name="disPrice" placeholder="Discount price">
    		</div>
        </div>
    </div>

    <div class="buttons">
		<input type="submit" class="btn btn-primary" name="add" id="add-btn" value="Add Item">
		<input type="reset" class="btn btn-secondary" name="clr" id="clear-btn" value="Reset All">
    </div>
</div>
</form>	
	    </div>
			 </div>
		   </div>
    <!-- End of Page Wrapper -->
	
	<!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="logout.php">Logout</a>
                </div>
            </div>
        </div>
    </div>
<!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>
	<script src="js/addimage.js"></script>
    <script src="js/addProduct.js"></script>
    
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
	
</body>
</html>
