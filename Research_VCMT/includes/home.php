<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Research Hero Section</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #1e3446; /* Dark blue background */
      color: white;
    }

    .hero {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      padding: 50px 5%;
      background-color: #2c3e50;
    }

    .hero-text {
      flex: 1;
      max-width: 600px;
    }

    .hero-text h1 {
      font-size: 36px;
      margin-bottom: 20px;
    }

    .hero-text p {
      font-size: 18px;
      margin-bottom: 30px;
      color: #cfd8dc;
    }

    .hero-buttons a {
      display: inline-block;
      padding: 12px 20px;
      font-size: 16px;
      text-decoration: none;
      margin-right: 10px;
      border-radius: 5px;
      transition: 0.3s;
    }

    .hero-buttons a.btn-primary {
      background-color: #f39c12;
      color: white;
    }

    .hero-buttons a.btn-primary:hover {
      background-color: #e67e22;
    }

    .hero-buttons a.btn-secondary {
      background-color: transparent;
      color: white;
      border: 1px solid white;
    }

    .hero-buttons a.btn-secondary:hover {
      background-color: white;
      color: #2c3e50;
    }

    .hero-image {
      flex: 1;
      max-width: 600px;
      text-align: right;
    }

    .hero-image img {
      width: 100%;
      max-width: 500px;
      border-radius: 10px;
    }

    @media (max-width: 768px) {
      .hero {
        flex-direction: column;
        text-align: center;
      }

      .hero-image {
        text-align: center;
        margin-top: 30px;
      }

      .hero-buttons a {
        margin-bottom: 10px;
      }
    }

  <!--------2nd---------->

      body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #ffffff;
      color: white;
    }

    .section {
      text-align: center;
      /* padding: 22px 20px; */
    }

    .section h2 {
      font-size: 32px;
      margin-bottom: 10px;
      color: white;
    }

    .section p {
      font-size: 16px;
      color: white;
      max-width: 700px;
      margin: 0 auto 40px;
    }

    .card-container {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 20px;
      padding: 0 20px;
    }

    .card {
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      padding: 30px 20px;
      width: 300px;
      text-align: center;
      transition: transform 0.3s;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card-icon {
      width: 50px;
      height: 50px;
      background-color: #e67e22;
      border-radius: 50%;
      margin: 0 auto 20px;
    }

    .card h3 {
      font-size: 18px;
      font-weight: bold;
      margin-bottom: 10px;
      color: #2c3e50;
    }

    .card p {
      font-size: 14px;
      color: #607d8b;
      margin-bottom: 20px;
    }

    .card a.button {
      display: inline-block;
      background-color: #e67e22;
      color: white;
      text-decoration: none;
      padding: 10px 16px;
      border-radius: 5px;
      font-size: 14px;
      transition: background-color 0.3s;
    }

    .card a.button:hover {
      background-color: #e67e22;
    }

    @media (max-width: 960px) {
      .card {
        width: 100%;
        max-width: 400px;
      }
    }
    <!--------3nd---------->
     body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      background-color: #ffffff;
      color: #2c3e50;
    }

    .section {
      padding: 20px 20px;
      text-align: center;
    }

    .cards-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 40px;
      margin-bottom: 40px;
    }

    .card {
      background-color: #fff;
      padding: 30px 35px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
      width: 420px;
      text-align: left;
    }

    .card h1{
      color: #455a64;
    }

    .card-title {
      font-size: 18px;
      font-weight: 700;
      display: flex;
      align-items: center;
      margin-bottom: 20px;
    }

    .circle {
      width: 30px;
      height: 30px;
      background-color: orange;
      border-radius: 50%;
      margin-right: 15px;
    }

    .card ul {
      list-style: none;
      padding: 0;
    }

    .card ul li {
      position: relative;
      padding-left: 20px;
      margin-bottom: 12px;
      color: #455a64;
      font-size: 15px;
    }

    .card ul li::before {
      content: '•';
      position: absolute;
      left: 0;
      color: orange;
      font-size: 20px;
      line-height: 1;
    }

    .about-btn {
      background-color: #2c3e50;
      color: #fff;
      padding: 12px 20px;
      border: none;
      border-radius: 6px;
      font-size: 15px;
      text-decoration: none;
      transition: background-color 0.3s;
    }

    .about-btn:hover {
      background-color: #1a252f;
    }

    @media screen and (max-width: 900px) {
      .card {
        width: 90%;
      }
    }

    
  </style>
</head>
<body>

  <section class="hero">
    <div class="hero-text">
      <h1>Research Paper Publishing &<br>Conference Platform</h1>
      <p>Connect with researchers, submit your papers, and participate in leading academic conferences.</p>
      <div class="hero-buttons">
        <a href="callForPaper.php" class="btn-primary">View Latest Conferences</a>
        <a href="research.php" class="btn-secondary">View Sample Papers</a>
      </div>
    </div>
    <div class="hero-image">
      <img src="assests/Images/home_banner.png" alt="Students studying">
      <!-- Replace with: /mnt/data/006c1183-cfb8-4de1-bf1c-08e0b28e234e.png -->
    </div>
    
    <!--------2nd---------->
  </section>
   <section class="section">
    <h2>Welcome to Research Connect</h2>
    <p>A comprehensive platform designed for researchers, academics, and students to collaborate, publish papers, and participate in conferences.</p>

    <div class="card-container">
      <div class="card">
        <div class="card-icon"></div>
        <h3>Upcoming Conferences</h3>
        <p>Stay updated with the latest research conferences and symposiums from around the world.</p>
        <a href="callForPaper.php" class="button">Browse Conferences</a>
      </div>
      <div class="card">
        <div class="card-icon"></div>
        <h3>Submit Your Research</h3>
        <p>Publish your academic work and get feedback from experts in your field.</p>
        <a href="login.php" class="button">Submit Paper</a>
      </div>
      <div class="card">
        <div class="card-icon"></div>
        <h3>Explore Research</h3>
        <p>Access a vast collection of research papers and scholarly articles.</p>
        <a href="research.php" class="button">Browse Papers</a>
      </div>
    </div>
  </section>



  <section class="section">
    <h2>Why Choose Research Connect</h2>
    <p>We offer a comprehensive platform for researchers at all stages of their career.</p>
  </section>
  <!--------3nd---------->
 <section class="section">
    <div class="cards-container">

      <!-- Researchers Card -->
      <div class="card">
        <div class="card-title">
          <div class="circle"></div>
          <h1>For Researchers</h1>
        </div>
        <ul>
          <li>Submit your research papers to relevant conferences</li>
          <li>Receive feedback from expert reviewers</li>
          <li>Collaborate with peers in your field</li>
          <li>Get email updates on the status of your submission</li>
        </ul>
      </div>

      <!-- Institutions Card -->
      <div class="card">
        <div class="card-title">
          <div class="circle"></div>
          <h1>For Institutions</h1>
        </div>
        <ul>
          <li>Organize and promote academic conferences</li>
          <li>Manage paper submissions and reviews efficiently</li>
          <li>Showcase research achievements and publications</li>
          <li>Connect with researchers from around the world</li>
        </ul>
      </div>

    </div>

    <a href="about.php" class="about-btn">Learn More About Us</a>
  </section>

</body>
</html>
