const createFooter = () => {
    let footer = document.querySelector('footer');

    footer.innerHTML = `
    <div class="footer-content">
        <img src="img/light-logo.png" class="logo" alt="">
        <div class="footer-ul-container">
            <ul class="category">
                <li class="category-title">Go to</li>
                <li><a href="#" class="footer-link">Home</a></li>
                <li><a href="#" class="footer-link">About</a></li>
                <li><a href="#" class="footer-link">Wishlist</a></li>
                <li><a href="#" class="footer-link">Contact</a></li>
                <li><a href="#" class="footer-link">inquiries</a></li>

            </ul>
            <ul class="category">
                <li class="category-title">Customer Care</li>
                <li><a href="#" class="footer-link">My Account</a></li>
                <li><a href="#" class="footer-link">My Orders</a></li>
                <li><a href="#" class="footer-link">Privacy Policy</a></li>
                <li><a href="#" class="footer-link">Terms and Conditions</a></li>
                <li><a href="#" class="footer-link">Warranty</a></li>
            </ul>
        </div>
    </div>
	<p class="info">support emails - help@salemart.lk, hello@salemart.lk</p>
    <p class="info">telephone - +94 770 222 225, +94 710 222 225,</p>
    <div class="footer-social-container">
        <div>
            <a href="https://www.instagram.com/salemart_online" class="social-link">instagram</a>
            <a href="https://www.facebook.com/salemartonline.lk" class="social-link">facebook</a>
        </div>
    </div>
    <p class="footer-credit">© 2022 Salemart (Pvt) Ltd. All Rights Reserved.</p>
    `;
}

createFooter();