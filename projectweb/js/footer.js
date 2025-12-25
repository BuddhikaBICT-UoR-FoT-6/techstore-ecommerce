const createFooter = () => {
  let footer = document.querySelector("footer");

  footer.innerHTML = `
      <div class="f_container">
      <div class="row">
          <div class="footer-col">
              <h4>company</h4>
              <ul>
              <img src="img/light-logo.png" alt="about1.jpg" width="150px" height="50px" />
              </ul>
          </div>
          <div class="footer-col">
              <h4>Go To</h4>
              <ul>
                  <li><a href="index.php">Home</a></li>
                  <li><a href="contact.php">Contact</a></li>
                  <li><a href="#">Admin Portal</a></li>
              </ul>
          </div>
          <div class="footer-col">
              <h4>online shop</h4>
              <ul>
              <li><a href="about.php">about us</a></li>
              <li><a href="terms_and_conditions.php">Terms And Conditions</a></li>
              <li><a href="privacy.php">privacy policy</a></li>
              <li><a href="warranty.php">Warranty</a></li>
              </ul>
          </div>
          <div class="footer-col">
              <h4>follow us</h4>
              <div class="social-links">
                  <a href="https://web.facebook.com/profile.php?id=61552777186382" target="_blank"><i class="fab fa-facebook-f"></i></a>
                  <a href="https://www.instagram.com/techstore562/" target="_blank"><i class="fab fa-instagram"></i></a>
                  <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
                  <a href="https://www.linkedin.com/" target="_blank"><i class="fab fa-linkedin-in"></i></a>
              </div>
          </div>
      </div>
  </div>
      `;
};

createFooter();
