<?php

if (isset($_SESSION['user_id'])) {
    $customerId= $_SESSION['user_id'];
}
include 'headers.php';
?>

<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Bar</title>
   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"> 

  <link rel="stylesheet" href="homepage.css">
  
  
  
  
</head>
<body>
  





        
        
    <div class="bodybg">
      <img src="./images/background.png" alt="Image Description" >
      <div class="text-overlay">Elevate your space with Urban Clean</div>
      <Button class="clickable-box">BOOK NOW</Button>
    </div>
    <button class="clickable-box1">CONTACT US</button>
  </div>
  <div class="aboutus"></div>
    <div class="whoweare">
      <h1><b>Welcome to Urban Clean!</b></h1><br>
      <p>At Urban Clean, we believe that a clean space is the foundation of a healthy, happy life. Whether it's your
        home, office, or commercial property, our mission is to provide top-tier cleaning services that leave your
        environment spotless and refreshed.</p><br>
      <p>We ensure that every job is done to perfection. From regular housekeeping to deep cleaning and sanitization
        services, we tailor our solutions to meet the unique needs of our clients.</p><br>
      <p> Our dedicated team of trained professionals is not only skilled but also passionate about delivering
        exceptional service with a personal touch. At Urban Clean, your satisfaction is our priority. We are committed
        to maintaining the highest standards of cleanliness and hygiene, helping you enjoy a stress-free, sparkling
        clean space every day.</p>
    </div>
  </div>

  <div class="ourservice">
    <div class="heading">OUR SERVICES</div>
    <div class="services">
      <div class="deep"><img src="./images/4.png" height="250" width="250"></div>
      <div class="regular"><img src="./images/2.png" height="250" width="250"></div>
      <div class="Rooms"><img src="./images/1.png" height="250" width="250"></div>
      <div class="dis"><img src="./images/11.png" height="250" width="250"></div>
    </div>
    <div class="servicedescription">
      <div class="a">DEEP CLEANING </div>
      <div class="b">REGULAR CLEANING </div>
      <div class="c">UPHOLSTERY CLEANING </div>
      <div class="d">DISINFECTION/SANITIZATION </div>
    </div>
  </div>
  <div class="why">
    <img src="UC (3).png">
  </div>
  <div class="whytransition">
    <h2>Why choose Urban Clean ?</h2>
    <ul>
      <li>Budget Friendly</li>
      <li>Eco-Friendly Products</li>
      <li>Trained & Trusted Team</li>
      <li> Flexible Services</li>
      <li>Commitment to Quality</li>
    </ul>
  </div>
  </div>
  <div class="flowchart-container-horizontal">
    <div class="flowchart-step">
      <div class="step-box">
        <h3>Book Service</h3>
        <p>Choose your desired service and schedule an appointment.</p>
      </div>
      <div class="arrow-horizontal">→</div>
    </div>
    <div class="flowchart-step">
      <div class="step-box">
        <h3>We Clean</h3>
        <p>Our professionals arrive and get to work efficiently.</p>
      </div>
      <div class="arrow-horizontal">→</div>
    </div>
    <div class="flowchart-step">
      <div class="step-box">
        <h3>You Relax</h3>
        <p>Enjoy your clean and fresh space without any hassle.</p>
      </div>
    </div>
  </div>
  <footer>
    <div class="footer-container">
      <div class="footer-section">
        <h3>Urban Clean - Your Trusted Cleaning & Maintenance Partner</h3>
        <hr>
        <div class="footer-links">
          <a href="#">Home</a> |
          <a href="#">Services</a> |
          <a href="#">About Us</a> |
          <a href="#">Contact</a> |
          <a href="#">FAQs</a> |
        </div>
      </div>
      <div class="footer-section">
        <h4>Get in Touch</h4>
        <p>📍 <strong>Address:</strong>Kochi,Kerala</p>
        <p>📞 <strong>Phone:</strong> +91 9944223311</p>
        <p>📧 <strong>Email:</strong> urbanclean@gmail.com / urbanclean@outlook.com</p>
      </div>
      <div class="footer-section">
        <h4>Follow Us</h4>
        <p>
          <a href="#">Facebook</a> |
          <a href="#">Instagram</a> 
        </p>
      </div>
      <div class="footer-section">
        <h4>Working Hours</h4>
        <p>Monday - Saturday: 8:00 AM - 8:00 PM</p>
        <p>Sunday: Closed</p>
      </div>
      <hr>
      <div class="footer-bottom">
        <p>© 2024 Urban Clean. All Rights Reserved</p>
        <p><a href="#">Terms of Service</a> | <a href="#">Privacy Policy</a></p>
      </div>
    </div>
  </div>
</body>
</html>

