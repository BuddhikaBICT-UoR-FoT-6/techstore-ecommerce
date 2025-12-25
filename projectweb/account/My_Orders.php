<html>
<head>
<link rel="stylesheet" type="text/css" href="http://localhost/TechStore/account/css/Account_Setting.css">

<?php if (session_status() === PHP_SESSION_NONE) {
    session_start();
} ?>



</head>
<body>
<div class ='container'>
	<div class='pic-titel-container'>
	<table>
		<tr>
			<?php $src="http://localhost/TechStore/account/img/".$_SESSION["userID"] . '.jpg'; 
              echo "<td width='120px'><img class='img-titel' src='$src' >"?></td>
		<td><h3 class='img-heading'>Upload a New Photo</h3></td>
		
		</tr>
	</table>
	</div>
	
	<div class='form-container'>
<table class="darktable">
        <tr>
            <th>Order ID</th>
            <th>Product Name</th>
            <th>Quantity</th>
            <th>Order Date</th>
			<th>status</th>
        </tr>

        <?php
        include_once('acc_conn.php');
		$selectdb= mysqli_select_db($conn,'TechStore');
        $userID= $_SESSION['userID'];
        $sql = "SELECT * FROM orders WHERE customer_email = (SELECT email FROM customer WHERE id = $userID);";

        
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row["order_id"] . "</td>";
                echo "<td>" . $row["product_id"] . "</td>";
                echo "<td>" . $row["qty"] . "</td>";
                echo "<td>" . $row["order_date"] . "</td>";
				echo "<td>" . $row["status"] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No orders found</td></tr>";
        }

        ?>

    </table>
	</div>
</div>



</body>
</html>