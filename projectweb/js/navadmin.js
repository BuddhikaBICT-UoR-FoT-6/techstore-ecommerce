const createNav = () => {
    let nav = document.querySelector('.navbar');

    nav.innerHTML = `
        <div class="nav">
            <img src="img/dark-logo.png" class="brand-logo" alt="">
            <div class="nav-items">

            </div>
        </div>
		<ul class="links-container">
            <li class="link-item"><a href="admin.php" class="link">home</a></li>
            <li class="link-item"><a href="admin_addproduct.php" class="link">Products</a></li>
            <li class="link-item"><a href="computers.php" class="link">Orders</a></li>
            <li class="link-item"><a href="wearables.php" class="link">Users</a></li>
        </ul>
        `;
}

createNav();