<?php
$con = new mysqli('localhost','root','','techstore');
if($con){
  echo "";
}else{
  die(mysqli_error($con));
}

if(isset($_POST['submit'])){
  $name=$_POST['fname'];
  $email=$_POST['email'];
  $phone=$_POST['phone'];
  $message=$_POST['message'];

  $sql="INSERT INTO contact (FullName,email,PhoneNumber,message)
  VALUES('$name','$email','$phone','$message')";
  $result = mysqli_query($con,$sql);
  if($result){
    header('location:contact.php');
  }else{
    die(mysqli_error($result));
  }

}


?>



<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <link rel="stylesheet" href="css/contact.css" />
    <link rel="stylesheet" href="css/footer.css" />
  </head>
  <body>
    <section class="contact">
      <div class="content">
        <h2>contact us</h2>
        <p>Ask how we can help you</p>
      </div>
      <div class="container">
        <div class="contactinfo">
          <div class="box">
            <div class="icon">
              <i class="fa fa-map" aria-hidden="true"></i>
            </div>
            <div class="text">
              <h3>Address</h3>
              <p>No:10<br />Anagarika Darmapala Mawatha<br />Matara</p>
            </div>
          </div>
          <div class="box">
            <div class="icon">
              <i class="fa fa-phone fa-lg" aria-hidden="true"></i>
            </div>
            <div class="text">
              <h3>Phone</h3>
              <p>0753360463/0705044165</p>
            </div>
          </div>
          <div class="box">
            <div class="icon">
              <i class="fa fa-envelope fa-lg" aria-hidden="true"></i>
            </div>
            <div class="text">
              <h3>Email</h3>
              <p>Techstore@gmail.com</p>
            </div>
          </div>
        </div>
        <div class="contactform">
          <form method="post">
            <h2>Send Message</h2>
            <div class="inputbox">
              <input type="text" name="fname" id="fname" required="required" placeholder="Full Name" />
            </div>
            <div class="inputbox">
              <input type="email" name="email" id="email" required="required" placeholder="Email" />
            </div>
            <div class="inputbox">
              <input
                type="number"
                name="phone"
                id="Phone"
                required="required"
                placeholder="Phone"
              />
            </div>
            <div class="inputbox">
              <input type="text" name="message" id="message" required="required" placeholder="Type your Message..." />
              <div class="inputbox">
                <input type="submit" value="submit" name="submit"/>
              </div>
            </div>
          </form>
        </div>
      </div>
    </section>
  </body>
  <footer class="footer"></footer>
  <script src="footer.js"></script>
</html>
