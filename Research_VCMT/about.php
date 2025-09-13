<?php include("includes/header.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us - Research Connect</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      background: #fff;
      color: #1e293b;
    }
    .container {
      max-width: 1200px;
      margin: auto;
      padding: 2rem;
    }
    h1, h2 {
      color: #1e293b;
      text-align: center;
    }
    .intro, .what-we-do, .team, .conferences, .footer {
      margin: 2rem 0;
    }
    .intro-content, .what-we-do-content, .team-members, .conference-list {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: 2rem;
    }
    .intro-text {
      flex: 2;
    }
    .intro-image {
      flex: 1;
    }
    .intro-image img {
      width: 100%;
      border-radius: 10px;
    }

    /* Updated What We Do Section */
    .what-we-do {
      padding: 3rem 1rem;
      background: linear-gradient(to right, #f8fafc, #e2e8f0);
      border-radius: 10px;
    }

    .what-we-do-content {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 2rem;
      margin-top: 2rem;
    }

    .card {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 2rem;
      text-align: center;
      color: #1e293b;
      transition: all 0.3s ease;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    }

    .card i {
      font-size: 2.5rem;
      color: #f97316;
      margin-bottom: 1rem;
      transition: color 0.3s ease, transform 0.3s ease;
    }

    .card:hover i {
      color: #0f172a;
      transform: scale(1.2);
    }

    .card h3 {
      font-size: 1.3rem;
      margin-bottom: 0.5rem;
    }

    .card p {
      font-size: 0.95rem;
      line-height: 1.5;
      color: #475569;
    }

    .key-achievements {
      background: #1e293b;
      color: white;
      padding: 1rem;
      border-radius: 10px;
      max-width: 400px;
      margin: auto;
      margin-bottom: 2rem;
    }
    .key-achievements ul {
      list-style: none;
      padding: 0;
    }
    .key-achievements li::before {
      content: '\2713';
      color: orange;
      padding-right: 0.5rem;
    }

    .team-members img {
      width: 100%;
      border-radius: 10px;
    }
    .team-card {
      flex: 1 1 22%;
      background: #f1f5f9;
      border-radius: 10px;
      overflow: hidden;
      text-align: center;
    }

    .conference-card {
      flex: 1 1 48%;
      background: #f9fafb;
      border-radius: 20px;
      overflow: hidden;
    }
    .conference-card img {
      width: 100%;
    }

    .footer {
      background: #1e293b;
      color: white;
      padding: 2rem;
    }
    .footer .columns {
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
    }
    .footer input[type="email"] {
      padding: 0.5rem;
      border: none;
      border-radius: 5px;
    }
    .footer button {
      background: orange;
      border: none;
      padding: 0.5rem;
      border-radius: 5px;
      cursor: pointer;
    }
    .social-icons i {
      margin-right: 0.5rem;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>About Us</h1>
    <p style="text-align:center">Learn more about our institution and the dedicated team working behind this platform.</p>

    <section class="intro">
      <div class="intro-content">
        <div class="intro-text">
          <h2>Our Institution</h2>
          <p>The Research Connect platform is an initiative from the Department of Science and Technology at National College of Technology. Established in 1985, our institution has been at the forefront of academic research and innovation for over three decades.</p>
          <p>Our mission is to foster collaboration among researchers, provide a platform for knowledge sharing, and promote scientific advancement across diverse fields of study.</p>
          <p>With state-of-the-art facilities and a team of distinguished faculty members, we strive to create an environment that nurtures intellectual curiosity and technological innovation.</p>
        </div>
        <div class="intro-image">
          <img src="assests/Images/campus.jpg" alt="Campus">
        </div>
      </div>
    </section>

    <section class="what-we-do">
      <h2>What We Do</h2>
      <div class="what-we-do-content">
        <div class="card">
          <i class="fas fa-book"></i>
          <h3>Research</h3>
          <p>Conducting cutting-edge research and publishing high-impact papers in reputed journals.</p>
        </div>
        <div class="card">
          <i class="fas fa-graduation-cap"></i>
          <h3>Education</h3>
          <p>Providing quality education and research opportunities to students and early-career researchers.</p>
        </div>
        <div class="card">
          <i class="fas fa-users"></i>
          <h3>Community</h3>
          <p>Building a vibrant research community through conferences and workshops.</p>
        </div>
        <div class="card">
          <i class="fas fa-globe"></i>
          <h3>Collaboration</h3>
          <p>International collaborations with leading academic and industry institutions.</p>
        </div>
      </div>
    </section>

    <section class="key-achievements">
      <h3>Key Achievements</h3>
      <ul>
        <li>Hosted over 50 international conferences</li>
        <li>Published 1000+ research papers</li>
        <li>Received 25+ research excellence awards</li>
        <li>Established collaborations with 30+ countries</li>
      </ul>
    </section>

    <section class="team">
      <h2>Our Team</h2>
      <div class="team-members">
        <div class="team-card">
          <img src="assests/Images/asif.png" alt="James Wilson">
          <h3>Vice Principal Asif Rampoorwala</h3>
          <p><a href="#">Director, Research Department</a></p>
          <p>AI & Machine Learning expert with 20+ years of experience.</p>
        </div>
        <div class="team-card">
          <img src="assests/Images/ujwala.png" alt="Sarah Chen">
          <h3>Dr. Ujwala Saav</h3>
          <p><a href="#">Head of Conference Committee</a></p>
          <p>Expert in environmental science and sustainable tech.</p>
        </div>
        <div class="team-card">
          <img src="assests/Images/prabal.jpg" alt="Robert Kumar">
          <h3>Prof. Prabal Das</h3>
          <p><a href="#">Senior Researcher</a></p>
          <p>Biomedical engineering with patents in imaging tech.</p>
        </div>
        <div class="team-card">
          <img src="assests/Images/kimaya.png" alt="Emily Zhao">
          <h3>Prof. Kimaya Shelar</h3>
          <p>Material Science and nanotech specialist.</p>
        </div>
      </div>
    </section>

    <section class="conferences">
      <h2>Past Conferences</h2>
      <div class="conference-list">
        <div class="conference-card">
          <img src="assests/Images/img3.jpg" alt="Summit 2022">
          <div class="card-text">
            <h3>International Technology Summit 2022</h3>
            <p><i class="fas fa-map-marker-alt"></i> VSIT campus, Wadala</p>
            <p>Over 500 attendees from different colleges of Mumbai discussing emerging technologies.</p>
          </div>
        </div>
        <div class="conference-card">
          <img src="assests/Images/img4.jpg" alt="Climate Forum 2021">
          <div class="card-text">
            <h3>Global Climate Research Forum 2021</h3>
            <p><i class="fas fa-map-marker-alt"></i> VSIT campus, Wadala</p>
            <p>Collaborative sustainability solutions with 200+ research presentations.</p>
          </div>
        </div>
      </div>
    </section>
  </div>
</body>
</html>

<?php include("includes/footer.php"); ?>