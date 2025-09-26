<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>VoteVibe</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    .reveal {
      opacity: 0;
      transform: translateY(50px);
      transition: opacity 0.6s ease, transform 0.6s ease;
    }

    .reveal.active {
      opacity: 1;
      transform: translateY(0);
    }
  </style>
</head>
<body>

  <header class="top-header reveal">
    <div class="logo">
      <img src="images/logo.png" alt="VoteVibe Logo" class="logo-img" />
    </div>
    <button class="login-btn" onclick="location.href='register.php'">Register</button>
  </header>

  <section class="hero reveal">
    <div class="overlay"></div>
    <div class="hero-content">
      <div class="school-info">
        <img src="images/Scc.png" alt="SCC Logo" class="school-logo">
        <div class="school-labels">
          <h1>St. Cecilia’s College–Cebu, Inc.</h1>
          <p class="subheading">De La Salle supervised school</p>
        </div>
      </div>
      <h2>Your Voice, Your Vote</h2>
      <p class="description">Secure, transparent and accessible voting system designed specifically for educational institution</p>
      <a href="#" class="cta-btn">Explore Our Platform</a>
    </div>
  </section>

  <section class="education-section reveal">
    <h2>Supporting All Educational Levels</h2>
    <p class="subtitle">Tailored voting solution for the unique needs of every educational institution</p>

    <div class="card-container">
      <div class="edu-card reveal">
        <div class="icon-wrapper">
          <div class="icon-circle">
            <img src="images/image-removebg-preview (17).png" alt="College Icon" />
          </div>
        </div>
        <h3>College</h3>
        <p class="level">Higher Education Election</p>
        <p class="desc">Comprehensive voting system for student government, department representative, and campus-wide initiatives.</p>
        <div class="tags">
          <span>Student Government</span>
          <span>Representatives</span>
          <span>Initiatives</span>
          <span>Graduate Programs</span>
        </div>
      </div>

      <div class="edu-card reveal">
        <div class="icon-wrapper">
          <div class="icon-circle">
            <img src="images/image-removebg-preview (18).png" alt="SHS Icon">
          </div>
        </div>
        <h3>Senior High School</h3>
        <p class="level">Grade 11–12 Election</p>
        <p class="desc">Empowering senior students through democratic participation in school governance and leadership in school.</p>
        <div class="tags">
          <span>Student Officers</span>
          <span>Representatives</span>
          <span>Honor Society</span>
          <span>Club Election</span>
        </div>
      </div>

      <div class="edu-card reveal">
        <div class="icon-wrapper">
          <div class="icon-circle">
            <img src="images/image-removebg-preview (19).png" alt="JHS Icon">
          </div>
        </div>
        <h3>Junior High School</h3>
        <p class="level">Grade 7–10 Election</p>
        <p class="desc">Building democratic values and leadership skills through age appropriate voting experience.</p>
        <div class="tags">
          <span>Class Officers</span>
          <span>Student Council</span>
          <span>Club Elections</span>
          <span>Peer Representatives</span>
        </div>
      </div>
    </div>
  </section>

  <section class="red-background reveal">
    <h2>Why Choose VoteVibe?</h2>
    <p class="sub">Build with security, accessibility, and user experience at the forefront</p>
    <div class="cards">
      <div class="card reveal">
        <div class="icon-circles">
          <img src="images/lock.png" alt="Lock Icon" />
        </div>
        <h3>Bank-Level Security</h3>
        <p>Advanced encryption and multi-factor authentication protect every vote with industry-leading security standards.</p>
      </div>
      <div class="card reveal">
        <div class="icon-circles">
          <img src="images/phone.png" alt="Mobile Icon" />
        </div>
        <h3>Universal Access</h3>
        <p>Responsive design ensures seamless voting experiences across all devices: desktop, tablet, and mobile.</p>
      </div>
      <div class="card reveal">
        <div class="icon-circles">
          <img src="images/lightning.png" alt="Clock Icon" />
        </div>
        <h3>Real-Time Transparency</h3>
        <p>Live vote counting with instant results and comprehensive audit trails for complete transparency.</p>
      </div>
    </div>

    <h2 class="how-title reveal">How It Works?</h2>
    <p class="how-subtitle reveal">Simple, secure, and straightforward voting process</p>
  </section>

  <section class="floating-box reveal">
    <div class="steps">
      <div class="step-header">
        <div class="step-number-circle">1</div>
        <h2>Voting Process</h2>
      </div>
      <ol class="steps-list">
        <li><strong>Authentication</strong><br><p>Secure login with your student credentials</p></li>
        <li><strong>Verification</strong><br><p>Identify and eligibility confirmation</p></li>
        <li><strong>Review</strong><br><p>Browse candidates and ballot measures</p></li>
        <li><strong>Vote</strong><br><p>Cast your ballot securely and privately</p></li>
        <li><strong>Confirmation</strong><br><p>Receive ballot verification</p></li>
        <li><strong>Results</strong><br><p>View outcomes when polls close</p></li>
      </ol>
    </div>

    <div class="cta">
      <div class="icon-circling">
        <img src="images/ballot.png" alt="Participate Icon" />
      </div>
      <h3>Ready to Participate?</h3>
      <p>Join your fellow students in shaping your institution’s future</p>
      <div class="app-download-box">
        <p class="app-label">Access the portal by downloading</p>
        <h4>our mobile app</h4>
        <button class="cta-button">Download App</button>
      </div>
    </div>
  </section>

  <section class="features-section reveal">
    <h2>Platform Features</h2>
    <p>Everything you need for successful participation</p>

    <div class="features-grid">
      <div class="feature-box reveal">
        <img src="images/users.png" alt="Multi-Institution" class="imagecon">
        <h4>Multi-Institution</h4>
        <p>Support of all educational levels</p>
      </div>
      <div class="feature-box reveal">
        <img src="images/authenticate.png" alt="Secure Authentication" class="imagecon">
        <h4>Secure Authentication</h4>
        <p>Student certified verification</p>
      </div>
      <div class="feature-box reveal">
        <img src="images/graph.png" alt="Live Analytics" class="imagecon">
        <h4>Live Analytics</h4>
        <p>Realtime voting statistics</p>
      </div>
      <div class="feature-box reveal">
        <img src="images/phone.png" alt="Mobile Optimized" class="imagecon">
        <h4>Mobile Optimized</h4>
        <p>Vote from any devices</p>
      </div>
      <div class="feature-box reveal">
        <img src="images/target.png" alt="Easy Configuration" class="imagecon">
        <h4>Easy Configuration</h4>
        <p>Quick election set-up</p>
      </div>
      <div class="feature-box reveal">
        <img src="images/reports.png" alt="Detailed Reports" class="imagecon">
        <h4>Detailed Reports</h4>
        <p>Comprehensive analysis</p>
      </div>
      <div class="feature-box reveal">
        <img src="images/notif.png" alt="Smart Notification" class="imagecon">
        <h4>Smart Notification</h4>
        <p>Election updates and reminders</p>
      </div>
      <div class="feature-box reveal">
        <img src="images/secure.png" alt="Complete Audit Trail" class="imagecon">
        <h4>Complete Audit Trail</h4>
        <p>Full transparency and accountability</p>
      </div>
    </div>
  </section>

  <div class="section-wrapper reveal">
    <div class="floating-boxs">
      <h2>Ready to Make Your Voice Heard?</h2>
      <p>Join thousands of students already participating in democratic governance through our secure platform</p>
      <div class="buttons">
        <button class="btn support-btn">Contact Support</button>
        <button class="btn demo-btn">Request Demo →</button>
      </div>
    </div>
    <section class="vote-section">
      <div class="footer">
        <div class="footer-column">
          <img src="images/logo.png" alt="VoteVibe Logo" class="logo" />
          <p class="foot">Secure, transparent voting<br>solutions for educational<br>institutions worldwide</p>
        </div>
        <div class="footer-column">
          <h4>Institutions</h4>
          <p>College</p>
          <p>Senior High School</p>
          <p>Junior High School</p>
        </div>
        <div class="footer-column">
          <h4>Support</h4>
          <p>Help Center</p>
          <p>Contact Us</p>
          <p>FAQ</p>
        </div>
        <div class="footer-column">
          <h4>Legal</h4>
          <p>Privacy Policy</p>
          <p>Terms of Service</p>
          <p>Security</p>
        </div>
      </div>
      <p class="copyright">©2025 VoteVibe. All rights reserved.</p>
    </section>
  </div>

  <script>
    const allCards = document.querySelectorAll('.edu-card, .card, .feature-box');

allCards.forEach(card => {
  card.addEventListener('mouseenter', () => {
    card.style.transform = 'scale(1.03)';
  });

  card.addEventListener('mouseleave', () => {
    card.style.transform = 'scale(1) translateZ(0)';
    card.style.boxShadow = 'none';
  });
});

    const reveals = document.querySelectorAll('.reveal');

    function revealOnScroll() {
      const windowHeight = window.innerHeight;
      const revealPoint = 100;

      reveals.forEach((el) => {
        const elementTop = el.getBoundingClientRect().top;
        if (elementTop < windowHeight - revealPoint) {
          el.classList.add('active');
        }
      });
    }

    window.addEventListener('scroll', revealOnScroll);
    revealOnScroll(); 
  </script>

</body>
</html>
