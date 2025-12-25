const createNav = () => {
    let nav = document.querySelector('.navbar');

    nav.innerHTML = `
        <div class="nav">
            <img src="img/dark-logo.png" class="brand-logo" alt="">
            <div class="nav-items">
                <div class="search">
                    <input type="text" class="search-box" placeholder="search brand, product">
                    <button class="search-btn">search</button>
                </div>
                <a href="profile.php"><img src="img/user.png" alt=""></a>
                <a href="cart.php"><img src="img/cart.png" alt=""></a>
            </div>
        </div>
        <ul class="links-container">
            <li class="link-item"><a href="index.php" class="link">home</a></li>
            <li class="link-item"><a href="mobiles.php" class="link">mobiles</a></li>
            <li class="link-item"><a href="computers.php" class="link">computers</a></li>
            <li class="link-item"><a href="wearables.php" class="link">wearables</a></li>
            <li class="link-item"><a href="accessories.php" class="link">accessories</a></li>
        </ul>
    `;
}

createNav();