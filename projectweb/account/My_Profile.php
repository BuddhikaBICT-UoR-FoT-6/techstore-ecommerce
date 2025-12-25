<html>
<head>
<link rel="stylesheet" type="text/css" href="css/Account_Setting.css">
<?php if (session_status() === PHP_SESSION_NONE) {
    session_start();
} ?>

</head>
<body>
    <div class='container'>
        <div class='pic-titel-container'>
            <table>
                <tr>
					<?php $src="http://localhost/TechStore/account/img/".$_SESSION["userID"] . '.jpg'; 
                    echo "<td width='120px'><img class='img-titel' src='$src' >"?>
 </td>
                    <td><h3 class='img-heading'>Upload a New Photo</h3></td>
                </tr>
            </table>
        </div>
        <div class='card-container'>
		<div class='cards-row'>
            <div class='card'id='Orders'>
				<img src='img/cart.png' class='img-card'>
				<br>
				<h3 class='h3-count'>Orders Placed</h3>
			</div>
            <div class='card' id='Cart'>
				<img src='img/package.png' class='img-card'>
				<br>
				<h3 class='h3-count'>Item in Cart</h3>
			</div>
            <div class='card' id='Wishlist'>
				<img src='img/favorite.png' class='img-card'></a>
				<br>
				<h3 class='h3-count'>Wishlist</h3>
			</div>
		</div>
		<div class='cards-row2'>
				<div><h3>MY RECENT ORDER</h3></div>
		</div>
        </div>

    </div>
	<form action='http://localhost/TechStore/account/My_Orders.php/' method='post' id='Fcard' name='Fcard'>
		<input type='hidden' id='cardName' name='cardName' value=''>
	</form>
	<script>
		let cards = document.querySelectorAll('.card');
		let HC_name=document.getElementById('cardName');
		let Cform = document.getElementById('Fcard');
		cards.forEach (card => {
			card.addEventListener('click',function(){
				if(card.id=='Orders' ){
					HC_name.value = 'Orders';
					//C.form.action='';
					Cform.submit();
				}else if(card.id=='Cart'){
					HC_name.value = 'Cart';
					console.log('Cart');
					
				}else if(card.id=='Wishlist'){
					HC_name.value = 'Wishlist';
					console.log('Wishlist');
					
				}
				
			});

		})
	</script>

</body>
</html>