<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Smart Raw Material Tracking System | Metall Structures Pvt. Ltd.</title>
  <link rel="icon" type="image/png" href="/Smart Raw Material Tracking System/MSPL1.png">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Google Fonts for better typography -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #243548;
      --primary-dark: #16202c;
      --accent: #ee8244;
      --accent-dark: #d66e2f;
      --bg-light: #f4f6fb;
      --text-light: #fff;
      --shadow: 0 8px 30px rgba(30,40,60,0.08);
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    html { scroll-behavior: smooth; }

    body {
      font-family: 'Montserrat', 'Roboto', Arial, sans-serif;
      line-height: 1.6;
      background: var(--bg-light);
      color: #2d3642;
    }

    header {
      width: 100%;
      position: sticky;
      top: 0;
      z-index: 999;
      background: var(--primary);
      color: var(--text-light);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0.7em 2.5em;
      box-shadow: var(--shadow);
      transition: background 0.6s;
    }
    .nav__logo img {height:50px;}
    nav {
      display: flex;
      gap: 20px;
    }
    nav a {
      color: var(--text-light);
      text-decoration: none;
      font-weight: 600;
      letter-spacing: 1px;
      padding: 8px 12px;
      border-radius: 6px;
      transition: background .3s, color .3s;
    }
    nav a:hover, nav a.active {
      background: var(--accent);
      color: var(--text-light);
    }

    /* Hero Section */
    .hero {
    position: relative;
    height: 500px;
    background: linear-gradient(rgba(32,40,54,0.85),rgba(32,40,54,0.82)), url('assets/img/bg.png') no-repeat center center/cover;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    text-align: center;
  }

    #particles-js {
      position: absolute;
      top:0;left:0;width:100%;height:100%; pointer-events: none;
      z-index:1;
    }
    .hero-content {
      position: relative;
      z-index: 2;
      color: var(--text-light);
      text-shadow: 0 0 14px #0007;
    }
    .hero-content h1 {
      font-size: 2.8em;
      font-weight: 700;
      letter-spacing: 2px;
      margin-bottom: 10px;
      animation: slideDown 1s cubic-bezier(0.19,1,0.22,1) 0.15s both;
    }
    .hero-content p {
      font-size: 1.2em;
      margin-bottom: 23px;
      line-height: 1.8;
      animation: fadeIn 1.2s both;
    }
    .hero-buttons {
      display: flex;
      gap: 15px;
      justify-content: center;
      margin-top: 5px;
    }
    .btn {
      padding: 12px 34px;
      border: none;
      border-radius: 5px;
      background: var(--accent);
      color: var(--text-light);
      font-family: inherit;
      font-weight: 700;
      font-size: 1em;
      cursor: pointer;
      box-shadow: 0 3px 13px #0002;
      transition: background .2s, transform .2s;
    }
    .btn:hover {background: var(--accent-dark); transform: scale(1.05);}
    .scroll-down {
      position: absolute;
      bottom: 24px; left: 50%;
      transform: translateX(-50%);
      font-size: 2em; color: #eee;
      animation: bounce 2s infinite;
      cursor: pointer; z-index:3;
    }

    /* About/Stats section */
    .section {
      padding: 64px 20px 44px 20px;
      background: #fff;
      text-align: center;
      box-shadow: var(--shadow);
    }
    .section h2 {
      color: var(--accent);
      font-weight:700;
      margin-bottom: 26px;
      font-size: 2em;
      letter-spacing: 1px;
    }
    .stats {
      display: flex;
      gap: 40px;
      justify-content: center;
      flex-wrap: wrap;
      margin-bottom: 36px;
    }
    .stat-card {
      background: var(--bg-light);
      padding: 26px 30px;
      border-radius: 16px;
      min-width: 180px;
      box-shadow: 0 2px 14px #dfdfdf70;
      margin-bottom: 1em;
      transition: transform .18s;
    }
    .stat-card:hover {transform:scale(1.06);}
    .stat-card .number {
      font-size:2em;font-weight:700;color:var(--primary-dark);margin-bottom:9px;
      transition: color .4s;
      font-family: 'Montserrat',sans-serif;
    }
    .stat-card .label {
      font-size:1em;
      font-weight:500;
      color:#666;
    }

    /* Timeline/History */
    .timeline {
      display: flex;
      justify-content: center;
      align-items: flex-start;
      gap: 40px;
      flex-wrap: wrap;
      margin: 48px 0 16px 0;
    }
    .timeline-event {
      background: var(--bg-light);
      padding: 20px 32px;
      border-radius: 12px;
      border-left: 8px solid var(--accent);
      box-shadow: var(--shadow);
      min-width:230px;
      text-align:left;
    }
    .timeline-event strong {color:var(--primary);}
    .timeline-event .year {
      font-weight:700;font-size:.98em;
      color:var(--accent);margin-bottom:0.3em;display:inline-block
    }
    .timeline-event .event-desc {
      font-size:.98em;line-height:1.5;
    }
    /* Features/Modules */
    #products.section {background: var(--bg-light);}
    .products {
      display: flex;
      gap: 26px;
      justify-content: center;
      flex-wrap: wrap;
      margin-top: 22px;
    }
    .card {
      background: #fff;
      padding: 28px 18px;
      min-width:240px;max-width:265px;
      border-radius: 13px;
      border-top: 4px solid var(--accent);
      box-shadow: 0 4px 32px rgba(0,0,0,0.12);
      transition:transform .2s,box-shadow .2s;
      text-align:left;
      animation: fadeUp .6s;
    }
    .card:hover {
      transform: translateY(-7px) scale(1.04);
      box-shadow: 0 8px 22px 0 #00000022;
      border-color: var(--accent-dark);
    }
    .card h3 {
      margin-bottom: 10px;
      color: var(--accent);
      font-weight: 700;
      font-size:1.16em;
    }
    .card p {font-size:1em; color:#222; line-height:1.5;}

    /* Values & Mission */
    .values-container {
      display: flex;justify-content: center; gap: 32px; flex-wrap: wrap;
      margin:40px 0 0 0;
    }
    .value-box {
      background: #fff;
      border-left:6px solid var(--primary);
      border-radius: 12px;
      padding: 20px 24px 11px 24px;
      box-shadow: 0 0 13px #bbbbbb22;
      width:320px;max-width:92vw;
      margin-bottom:20px;text-align:left;
      transition:box-shadow .22s;
      animation: fadeIn .8s;
    }
    .value-box:hover{box-shadow:0 8px 30px #bbbbbb44}
    .value-box h4 {color:var(--primary);margin-bottom:7px;font-size:1.12em}
    .value-box p {color:#555;line-height:1.58;}

    /* Testimonial Carousel */
    .testimonial-section {
      background: linear-gradient(90deg, #fff 30%, #e3f5fb 100%);
      padding: 52px 20px 52px 20px;
      text-align: center;
    }
    .testimonial-carousel {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 30px;
      margin-top: 30px;
      flex-wrap: wrap;
      min-height:180px;
    }
    .testimonial {
      background: #fff;
      border-radius: 14px;
      padding: 29px 30px 19px 30px;
      min-width:260px;max-width:380px;
      margin:0 12px; box-shadow:0 0 16px #0001;
      font-size:1em; color:#333; position:relative;
      animation:fadeIn 0.8s;
    }
    .testimonial:before {
      content: "“";
      position: absolute; left: 12px; top: 10px;
      color:var(--accent);font-size:2em;font-family:serif;
      opacity:.2;
    }
    .testimonial .author {
      margin-top:12px;font-weight:600;color:var(--primary);
      font-size:.98em; font-style:italic;
    }
    .arrow-btn {
      background: var(--accent);
      border: none;
      color: #fff;
      font-size: 1.7em;
      border-radius: 50%;
      width:45px;height:45px; line-height:40px;
      cursor: pointer;
      box-shadow: 0 3px 7px #0002;
      transition: background .3s, transform .2s;
    }
    .arrow-btn:hover { background: var(--accent-dark); transform: scale(1.13); }

    /* Contact/CTA */
    .contact-section {
      background: #fafafc;
      padding: 55px 20px 44px 20px;
      color: #223;
      text-align: center;
    }
    .contact-section h2 {color:var(--accent)}
    .contact-details p {
      font-size: 1.1em;
      margin: 7px 0;
    }
    .contact-details a {color:var(--accent)}
    .contact-form {margin-top: 18px;}
    .contact-form input, .contact-form textarea {
      width:95%;max-width:380px;
      padding: 11px;
      margin-bottom: 14px;
      border-radius: 6px;
      border: 1px solid #bbb;
      font-family:inherit;font-size:1em;
      font-weight:500;
      outline:none;
      transition:border .2s;
    }
    .contact-form input:focus, .contact-form textarea:focus {border: 1.4px solid var(--accent); }
    .contact-form button {min-width:150px;}

    /* Footer */
    footer {
      background: var(--primary-dark);
      color: #fff;
      padding: 16px 0 13px 0;
      text-align: center;
      font-weight: 500;
      font-size: 1.08em;
    }
    .back-to-top {
      position: fixed;
      right: 24px; bottom: 24px;
      font-size: 2em;
      background: var(--accent);
      color: #fff;
      border-radius: 50%;
      width: 46px;height: 46px;display: flex;
      align-items: center;justify-content:center;
      transition: opacity .28s, background .2s;
      opacity:0; z-index: 1999;
      cursor:pointer;
      box-shadow: 0 6px 18px #0003;
    }
    .back-to-top.show { opacity: 0.96; }
    /* Responsive */
    @media (max-width: 900px) {
      .stats, .products, .timeline, .values-container {flex-direction: column;gap:15px;}
      .section, .testimonial-section, .contact-section {padding: 45px 5vw;}
      .hero {height:350px;}
    }
    @media (max-width: 600px) {
      header{flex-direction:column;align-items:flex-start;padding: 1em;}
      .nav__logo img{height:36px;}
      .hero{height:310px;}
      .hero-content h1{font-size:1.5em;}
      .card,.stat-card,.timeline-event{padding:20px;min-width:unset;}
    }
    /* Animations */
    @keyframes fadeIn {
      0% { opacity: 0; transform: scale(0.98);}
      100% { opacity: 1; transform: scale(1);}
    }
    @keyframes slideDown {
      0% { transform: translateY(-40px); opacity: 0;}
      100%{ transform: translateY(0); opacity: 1;}
    }
    @keyframes fadeUp {
      0% {opacity:0;transform:translateY(55px);}
      100%{ opacity:1; transform:translateY(0);}
    }
    @keyframes bounce {
      0%,100%{transform:translateX(-50%) translateY(0);}
      38%{transform:translateX(-50%) translateY(9px);}
      65%{transform:translateX(-50%) translateY(0);}
      85%{transform:translateX(-50%) translateY(6px);}
    }
  </style>
</head>
<body>
<header>
  <div class="nav__logo">
    <img src="assets/img/MSPL1.png" alt="Metall Structures Pvt. Ltd Logo">
  </div>
  <nav>
    <a href="#hero" class="active">Home</a>
    <a href="#about">Company</a>
    <a href="#products">Modules</a>
    <a href="#timeline">Milestones</a>
    <a href="#values">Values</a>
    <a href="#testimonials">Feedback</a>
    <a href="#contact">Contact</a>
    <a href="login.php">Login</a>
    <a href="register.php">Register</a>
  </nav>
</header>
<!-- Hero Section -->
<section class="hero" id="hero">
  <div id="particles-js"></div>
  <div class="hero-content">
    <h1>Smart Raw Material Tracking System (SRMTS)<br><small style="font-size:.45em;font-weight:400">Metall Structures Pvt. Ltd.</small></h1>
    <p>
      <span style="background:rgba(34,39,55,.7);padding:3px 11px;border-radius:7px;">
      <b>An ISO 9001:2015 Company</b> – <br>
      Heavy Welded Beams/Columns • Lighter Structures • Prefabricated Buildings <br>
      Technological Structures • Bridge Girders & more</span>
    </p>
    <div class="hero-buttons">
      <a href="register.php" class="btn">Register</a>
      <a href="login.php" class="btn">Login</a>
    </div>
  </div>
  <div class="scroll-down" onclick="document.getElementById('about').scrollIntoView({behavior:'smooth'})">&#8595;</div>
</section>

<!-- COMPANY ABOUT + STATS -->
<section class="section" id="about">
  <h2>About Metall Structures Pvt. Ltd.</h2>
  <p style="max-width:800px;margin:auto;font-size:1.09em;">
    Established in 2009, Metall Structures is a highly motivated manufacturing unit specializing in <b>standard and custom structural fabrication</b> across India.<br>
    We cater to diverse sectors like power, bridges, and infrastructure, upholding <b>quality, precision, and on-time delivery</b> as core promises.<br>
    Prestigious clients include <b>BHEL, Jindal, L&T, NTPC, SAIL, RVNL</b> and many more.
  </p>
  <div class="stats">
    <div class="stat-card">
      <div class="number" data-count="2009">0</div>
      <div class="label">Founded</div>
    </div>
    <div class="stat-card">
      <div class="number" data-count="5000" data-plus="true">0</div>
      <div class="label">Metric Tons/year Production</div>
    </div>
    <div class="stat-card">
      <div class="number" data-count="40" data-plus="true">0</div>
      <div class="label">Dedicated Team</div>
    </div>
    <div class="stat-card">
      <div class="number" data-count="20" data-plus="true">0</div>
      <div class="label">Major Projects</div>
    </div>
  </div>
</section>

<!-- MILESTONES / HISTORY / TIMELINE -->
<section class="section" id="timeline">
  <h2>Our Milestones</h2>
  <div class="timeline">
    <div class="timeline-event">
      <span class="year">2009</span><br>
      <span class="event-desc">
        Metall Structures Pvt Ltd incorporated.<br>
        <strong>Foundation laid at Murmunda, Chhattisgarh.</strong>
      </span>
    </div>
    <div class="timeline-event">
      <span class="year">2010</span><br>
      <span class="event-desc">
        <strong>Commenced manufacturing</strong><br>
        Delivered first major orders in power sector steel structures.
      </span>
    </div>
    <div class="timeline-event">
      <span class="year">2016</span><br>
      <span class="event-desc">
        <strong>ISO 9001:2015 certified</strong> production systems.
      </span>
    </div>
    <div class="timeline-event">
      <span class="year">2023</span><br>
      <span class="event-desc">
        Successful supply for prestigious clients: BHEL, NTPC, SAIL, RVNL.<br>
        <em>Commencement of digital material tracking (launch of SRMTS)</em>
      </span>
    </div>
  </div>
</section>

<!-- FEATURES -->
<section class="section" id="products">
  <h2>Our SRMTS Modules</h2>
  <div class="products">
    <div class="card">
      <h3>📋 Material Management</h3>
      <p>Add, view, and issue raw materials like plates, beams, and angles. Maintain organized records to streamline storage and minimize errors.</p>
    </div>
    <div class="card">
      <h3>🔐 User Login System</h3>
      <p>Simple email-based login for all users. One admin manages the system, while registered users can access core functionalities securely.</p>
    </div>
    <div class="card">
      <h3>📊 Dashboard & Alerts</h3>
      <p>Live dashboards, graphical analytics, usage summary, and real-time low-stock alerts.</p>
    </div>
    <div class="card">
      <h3>📇 Lot-wise QR Tracking</h3>
      <p>View and scan QR codes for each lot to instantly check stacked materials — improving visibility and reducing confusion during audits.</p>
    </div>
    <div class="card">
      <h3>📝 Reports & Logs</h3>
      <p>Keep track of issued material history and lot assignments. Basic report access is available; detailed PDF/Excel exports under development.</p>
    </div>
    <div class="card">
      <h3>❤️‍🔥 Support & Maintenance</h3>
      <p>Dedicated after-sales support, online helpdesk, and training for staff to maximize efficiency.</p>
    </div>
  </div>
</section>

<!-- VALUES & MISSION -->
<section class="section" id="values">
  <h2>Our Vision, Mission & Values</h2>
  <div class="values-container">
    <div class="value-box">
      <h4>Vision</h4>
      <p>To be a recognized leader in innovative, reliable structural fabrication and plant steel supplies across India.</p>
    </div>
    <div class="value-box">
      <h4>Mission</h4>
      <p>To deliver quality, customized steel structures on time, every time, fueling the growth of India's infrastructure.</p>
    </div>
    <div class="value-box">
      <h4>Core Values</h4>
      <p><b>Integrity</b>, <b>Precision</b>, <b>Commitment</b>, <b>Safety</b> and <b>Customer Satisfaction</b> are our foundation stones.</p>
    </div>
  </div>
</section>

<!-- TESTIMONIALS/FEEDBACK -->
<section class="testimonial-section" id="testimonials">
  <h2>What Our Clients & Team Say</h2>
  <div class="testimonial-carousel" id="testimonial-carousel">
    <!-- testimonials will be inserted by JS -->
  </div>
  <div style="margin-top:12px;">
    <button class="arrow-btn" onclick="prevTestimonial()">&larr;</button>
    <button class="arrow-btn" onclick="nextTestimonial()">&rarr;</button>
  </div>
</section>

<!-- CONTACT -->
<!-- CONTACT -->
<section class="contact-section" id="contact">
  <h2>Contact Us</h2>
  <div class="contact-details">
    <p>Email: <a href="mailto:support@mspl.com">support@mspl.com</a></p>
    <p>Phone: +91-9876543210</p>
    <p>Location: Murmunda, Chhattisgarh, <b>India</b></p>
  </div>

  <div class="contact-form">
    <form action="contact_submit.php" method="POST">
      <input type="text" name="name" placeholder="Your Name" required><br>
      <input type="email" name="email" placeholder="Your Email" required><br>
      <textarea name="message" placeholder="Your Message" rows="4" required></textarea><br>
      <button type="submit" class="btn">Send Message</button>
    </form>
  </div>
</section>


<footer>
  &copy; <span id="year"></span> Metall Structures Pvt. Ltd. | SRMTS &nbsp;|&nbsp; Developed by Trayambak Kumar Dewangan
</footer>
<div class="back-to-top" id="backToTop" onclick="window.scrollTo({top:0, behavior:'smooth'});">&#8679;</div>
<!-- JS: Animated stats, testimonials, particles, navigation, scroll -->
<script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
<script>
  // Animated counters for stats
  function animateValue(el, end, duration, plus=false) {
    let start = 0, startTime = null;
    function animate(timestamp) {
      if (!startTime) startTime = timestamp;
      let progress = Math.min((timestamp - startTime) / duration, 1);
      el.textContent = Math.floor(progress * (end-start) + start) + (plus&&progress===1?'+':'');
      if (progress < 1) requestAnimationFrame(animate);
      else el.textContent = end + (plus ? '+' : '');
    }
    requestAnimationFrame(animate);
  }
  document.querySelectorAll('.number').forEach(num=>{
    let end = +num.getAttribute('data-count'), plus=!!num.getAttribute('data-plus');
    animateValue(num, end, 1100+Math.random()*500, plus);
  });

  // Testimonials Carousel
  const testimonials = [
    {msg:"SRMTS transformed our material planning, improved traceability, and reduced delays. The dashboard is a lifesaver.", author:"Store Manager, BHEL"},
    {msg:"Barcode-based movement cut audit time by 80%! Amazing system and quick support from MSPL team.", author:"Audit Supervisor"},
    {msg:"The team at Metall Structures always delivers quality and on-time. SRMTS makes processes transparent.", author:"Project Engineer, NTPC"},
    {msg:"Neat UI, fast login, and the alerts save from stock-outs. Role-based access is a big plus.", author:"Inventory User"},
    {msg:"As a developer, integrating this system was seamless. Well documented and logical workflow!", author:"SRMTS IT Consultant"}
  ];
  let activeTestimonial = 0;
  function showTestimonial(idx) {
    const el = document.getElementById('testimonial-carousel');
    el.innerHTML = `<div class="testimonial">
      ${testimonials[idx].msg}
      <div class="author">- ${testimonials[idx].author}</div>
    </div>`;
  }
  function prevTestimonial() { activeTestimonial = (activeTestimonial-1+testimonials.length)%testimonials.length; showTestimonial(activeTestimonial);}
  function nextTestimonial() { activeTestimonial = (activeTestimonial+1)%testimonials.length; showTestimonial(activeTestimonial);}
  showTestimonial(activeTestimonial);

  // Sticky Header change on scroll
  window.addEventListener('scroll', ()=>{
    let hd=document.querySelector('header');
    if (window.scrollY>35) hd.style.background='var(--primary-dark)';
    else hd.style.background='var(--primary)';
    // back-to-top visibility
    document.getElementById('backToTop').classList.toggle('show', window.scrollY>260);
  });

  // Set active nav
  document.querySelectorAll('nav a').forEach(a=>{
    a.addEventListener('click', function(){
      document.querySelectorAll('nav a').forEach(x=>x.classList.remove('active'));
      this.classList.add('active');
    });
  });

  // Current year in footer
  document.getElementById('year').textContent = new Date().getFullYear();

  // Particles.js background for hero
  particlesJS("particles-js", {
    "particles": {
      "number": { "value": 57, "density": { "enable": true, "value_area": 850 }},
      "color": {"value": "#ffffff"},
      "shape": {"type": "circle"},
      "opacity": {"value": 0.32, "random": true},
      "size": {"value": 4,"random": true},
      "move": {"enable": true, "speed": 1.2, "direction": "none", "random": true, "out_mode": "out"}
    },
    "interactivity": {
      "detect_on": "canvas",
      "events": {
        "onhover": {"enable": false},
        "onclick": {"enable": false}
      }
    },
    "retina_detect": true
  });
</script>
</body>
</html>
