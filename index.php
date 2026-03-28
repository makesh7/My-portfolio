<?php
// Portfolio index.php
$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Portfolio of a BCA Student | Web Developer | Data Analytics Enthusiast. Showcasing projects, skills, and internship experience.">
  <title>My Portfolio — Web Developer & BCA Student</title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Portfolio CSS -->
  <link rel="stylesheet" href="assets/css/portfolio.css">
</head>
<body>

<!-- ================================================================
     NAVIGATION
     ================================================================ -->
<nav class="pf-nav" id="pfNav">
  <div class="container">
    <a href="#hero" class="pf-logo">My<span>.</span>Portfolio</a>

    <ul class="pf-nav-links">
      <li><a href="#about">About</a></li>
      <li><a href="#skills">Skills</a></li>
      <li><a href="#experience">Experience</a></li>
      <li><a href="#projects">Projects</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>

    <a href="#contact" class="pf-nav-cta d-none d-lg-inline-flex">
      <i class="fa fa-paper-plane me-1"></i> Hire Me
    </a>

    <button class="pf-hamburger" id="pfHamburger" aria-label="Toggle menu">
      <span></span><span></span><span></span>
    </button>
  </div>

  <!-- Mobile menu -->
  <div class="pf-mobile-menu" id="pfMobileMenu">
    <a href="#about">About</a>
    <a href="#skills">Skills</a>
    <a href="#experience">Experience</a>
    <a href="#projects">Projects</a>
    <a href="#contact">Contact</a>
    <a href="#contact" style="color:var(--clr-primary);font-weight:700;">Hire Me →</a>
  </div>
</nav>


<!-- ================================================================
     HERO SECTION
     ================================================================ -->
<section class="hero" id="hero">
  <div class="hero-bg-gradient"></div>
  <canvas id="hero-canvas"></canvas>

  <div class="container">
    <div class="row align-items-center g-5">

      <!-- Left: Text Content -->
      <div class="col-lg-6 reveal-left">
        <div class="hero-eyebrow">
          <span class="dot"></span>
          Available for Internship & Freelance
        </div>

        <h1 class="hero-heading">
          Hi, I'm <span class="highlight">Makeshwaran C</span><br>
          Junior Developer
        </h1>

        <p class="hero-roles">
          I'm a&nbsp;<span class="typewriter" id="typewriter"></span>
        </p>

        <p class="hero-desc">
          A passionate BCA student building full-stack web applications, exploring data analytics,
          and crafting beautiful digital experiences. Currently looking for internship opportunities.
        </p>

        <div class="hero-actions">
          <a href="#projects" class="btn-primary-pf">
            <i class="fa fa-rocket"></i> View Projects
          </a>
          <a href="https://ik.imagekit.io/makesh7/sample/MAKESHWARAN%20C%20resume.pdf" class="btn-outline-pf" download>
            <i class="fa fa-download"></i> View Resume
          </a>
        </div>

        <div class="hero-social">
          <a href="https://github.com/makesh7" target="_blank" aria-label="GitHub"><i class="fab fa-github"></i></a>
          <a href="https://www.linkedin.com/in/makeshwaran-c-a1a657318?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" target="_blank" aria-label="LinkedIn"><i class="fab fa-linkedin"></i></a>
          <a href="mailto:smartmakeshes@gmail.com" aria-label="Email"><i class="fa fa-envelope"></i></a>
        </div>
      </div>

      <!-- Right: Profile Card -->
      <div class="col-lg-6 reveal-right">
        <div class="hero-card">
          <img src="assets/img/profile.jpg"
               onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=Rahul+Kumar&size=200&background=6c63ff&color=fff&bold=true&font-size=0.4'"
               alt="Makesh's - Profile Photo"
               class="hero-avatar">

          <div class="hero-card-name">MAKESHWARAN C</div>
          <div class="hero-card-role">BCA 3rd Year · Web Developer</div>

          <div class="hero-stat-row">
            <div class="hero-stat">
              <span class="num counter" data-target="2" data-suffix="+">2+</span>
              <span class="lbl">Internships</span>
            </div>
            <div class="hero-stat">
              <span class="num counter" data-target="2" data-suffix="+">2+</span>
              <span class="lbl">Projects</span>
            </div>
            <div class="hero-stat">
              <span class="num counter" data-target="5" data-suffix="+">0+</span>
              <span class="lbl">Certificates</span>
            </div>
          </div>

          <div class="hero-tags mt-3">
            <span class="badge-pill badge-purple">PHP</span>
            <span class="badge-pill badge-teal">MySQL</span>
            <span class="badge-pill badge-orange">Python</span>
            <span class="badge-pill badge-pink">Bootstrap</span>
            <span class="badge-pill badge-purple">JavaScript</span>
          </div>
        </div>
      </div>

    </div><!-- /row -->
  </div><!-- /container -->
</section>


<!-- ================================================================
     ABOUT SECTION
     ================================================================ -->
<section class="pf-section pf-section-alt" id="about">
  <div class="container">
    <div class="row g-5 align-items-start">

      <!-- Left: Bio + Objective -->
      <div class="col-lg-6 reveal-left">
        <span class="section-label">About Me</span>
        <h2 class="section-title">Who I Am &amp; <span>What I Do</span></h2>

        <p class="about-bio">
          I'm <strong>Makeshwaran</strong>, a BCA student in my final year with a strong passion
          for web development and data analytics. I enjoy building clean, functional web applications
          and turning data into actionable insights. My journey started with HTML &amp; CSS and has
          grown into full-stack development with PHP, MySQL, Python, and modern JavaScript.
        </p>

        <p class="about-bio">
          I've completed internships in <strong>Web Development</strong>, <strong>Data Analytics</strong>,
          and <strong>Cybersecurity</strong> — gaining real-world experience and building industry-ready
          skills. I believe in writing clean code, continuous learning, and collaborating with great teams.
        </p>

        <div class="about-objective">
          <strong>Career Objective:</strong> To secure a challenging role as a junior web developer or
          data analyst in a dynamic startup environment, where I can contribute my technical skills,
          grow alongside an innovative team, and make a meaningful impact through technology.
        </div>

        <div class="d-flex flex-wrap gap-2">
          <span class="badge-pill badge-purple"><i class="fa fa-map-marker-alt me-1"></i> Tamil Nadu</span>
          <span class="badge-pill badge-teal"><i class="fa fa-graduation-cap me-1"></i> BCA Final Year</span>
          <span class="badge-pill badge-orange"><i class="fa fa-briefcase me-1"></i> Open to Work</span>
        </div>
      </div>

      <!-- Right: Education Timeline -->
      <div class="col-lg-6 reveal-right">
        <span class="section-label">Education</span>
        <h3 class="section-title mb-4">Academic <span>Timeline</span></h3>

        <ul class="edu-timeline">
          <li>
            <div class="edu-year">2023 – 2026</div>
            <div class="edu-degree">Bachelor of Computer Applications (BCA)</div>
            <div class="edu-school">St Joseph's college(Autonomous) — CGPA: 7.8 / 10</div>
          </li>
          <li>
            <div class="edu-year">2021 – 2023</div>
            <div class="edu-degree">BHEL Higher Secondary School (Class XII)</div>
            <div class="edu-school">State Board — Science with Computer Science — 75%</div>
          </li>
          <li>
            <div class="edu-year">2020</div>
            <div class="edu-degree">BHEL Higher Secondary School (Class X)</div>
            <div class="edu-school">State Board — Pass </div>
          </li>
          <li>
            <div class="edu-year">2024 – 2025 (Online Certs)</div>
            <div class="edu-degree">Certifications</div>
            <div class="edu-school">
              Python for Data Science · Web Development Bootcamp · SQL Advanced
            </div>
          </li>
        </ul>
      </div>

    </div>
  </div>
</section>


<!-- ================================================================
     SKILLS SECTION
     ================================================================ -->
<section class="pf-section" id="skills">
  <div class="container">
    <div class="text-center mb-5 reveal">
      <span class="section-label">Technical Skills</span>
      <h2 class="section-title">What I <span>Work With</span></h2>
      <p class="section-desc mx-auto">
        A snapshot of my technical toolkit, built through coursework, internships, and personal projects.
      </p>
    </div>

    <div class="row g-4">

      <!-- Programming -->
      <div class="col-md-6 col-xl-3 reveal">
        <div class="skill-category-card">
          <div class="skill-cat-icon icon-purple"><i class="fa fa-code" style="color:#a99dff"></i></div>
          <div class="skill-cat-title">Programming</div>

          <div class="skill-item">
            <div class="skill-item-top"><span>Python</span><span>70%</span></div>
            <div class="skill-bar-bg"><div class="skill-bar-fill fill-purple" data-width="70"></div></div>
          </div>
          <div class="skill-item">
            <div class="skill-item-top"><span>PHP</span><span>50%</span></div>
            <div class="skill-bar-bg"><div class="skill-bar-fill fill-purple" data-width="50"></div></div>
          </div>
          <div class="skill-item">
            <div class="skill-item-top"><span>JavaScript</span><span>10%</span></div>
            <div class="skill-bar-bg"><div class="skill-bar-fill fill-purple" data-width="10"></div></div>
          </div>
          <div class="skill-item">
            <div class="skill-item-top"><span>C / C++</span><span>40%</span></div>
            <div class="skill-bar-bg"><div class="skill-bar-fill fill-purple" data-width="40"></div></div>
          </div>
        </div>
      </div>

      <!-- Web Development -->
      <div class="col-md-6 col-xl-3 reveal" style="transition-delay:0.1s">
        <div class="skill-category-card">
          <div class="skill-cat-icon icon-teal"><i class="fa fa-globe" style="color:#5eecd4"></i></div>
          <div class="skill-cat-title">Web Development</div>

          <div class="skill-item">
            <div class="skill-item-top"><span>HTML5 / CSS3</span><span>80%</span></div>
            <div class="skill-bar-bg"><div class="skill-bar-fill fill-teal" data-width="80"></div></div>
          </div>
          <div class="skill-item">
            <div class="skill-item-top"><span>Bootstrap 5</span><span>50%</span></div>
            <div class="skill-bar-bg"><div class="skill-bar-fill fill-teal" data-width="50"></div></div>
          </div>
          <div class="skill-item">
            <div class="skill-item-top"><span>PHP (Backend)</span><span>50%</span></div>
            <div class="skill-bar-bg"><div class="skill-bar-fill fill-teal" data-width="50"></div></div>
          </div>
          <div class="skill-item">
            <div class="skill-item-top"><span>REST APIs</span><span>40%</span></div>
            <div class="skill-bar-bg"><div class="skill-bar-fill fill-teal" data-width="40"></div></div>
          </div>
        </div>
      </div>

      <!-- Database -->
      <div class="col-md-6 col-xl-3 reveal" style="transition-delay:0.2s">
        <div class="skill-category-card">
          <div class="skill-cat-icon icon-orange"><i class="fa fa-database" style="color:#f5c86a"></i></div>
          <div class="skill-cat-title">Database</div>

          <div class="skill-item">
            <div class="skill-item-top"><span>MySQL</span><span>75%</span></div>
            <div class="skill-bar-bg"><div class="skill-bar-fill fill-orange" data-width="75"></div></div>
          </div>
          <div class="skill-item">
            <div class="skill-item-top"><span>SQL Queries</span><span>80%</span></div>
            <div class="skill-bar-bg"><div class="skill-bar-fill fill-orange" data-width="80"></div></div>
          </div>
          <div class="skill-item">
            <div class="skill-item-top"><span>phpMyAdmin</span><span>85%</span></div>
            <div class="skill-bar-bg"><div class="skill-bar-fill fill-orange" data-width="85"></div></div>
          </div>
          <div class="skill-item">
            <div class="skill-item-top"><span>NoSQL (MongoDB)</span><span>70%</span></div>
            <div class="skill-bar-bg"><div class="skill-bar-fill fill-orange" data-width="70"></div></div>
          </div>
        </div>
      </div>

      <!-- Tools & Concepts -->
      <div class="col-md-6 col-xl-3 reveal" style="transition-delay:0.3s">
        <div class="skill-category-card">
          <div class="skill-cat-icon icon-pink"><i class="fa fa-tools" style="color:#f87cbe"></i></div>
          <div class="skill-cat-title">Tools &amp; Concepts</div>

          <div class="skill-item">
            <div class="skill-item-top"><span>Git / GitHub</span><span>75%</span></div>
            <div class="skill-bar-bg"><div class="skill-bar-fill fill-pink" data-width="75"></div></div>
          </div>
          <div class="skill-item">
            <div class="skill-item-top"><span>XAMPP / Apache</span><span>85%</span></div>
            <div class="skill-bar-bg"><div class="skill-bar-fill fill-pink" data-width="85"></div></div>
          </div>
          <div class="skill-item">
            <div class="skill-item-top"><span>Data Analytics</span><span>50%</span></div>
            <div class="skill-bar-bg"><div class="skill-bar-fill fill-pink" data-width="50"></div></div>
          </div>
          <div class="skill-item">
            <div class="skill-item-top"><span>Cybersecurity Basics</span><span>40%</span></div>
            <div class="skill-bar-bg"><div class="skill-bar-fill fill-pink" data-width="40"></div></div>
          </div>
        </div>
      </div>

    </div><!-- /row -->
  </div><!-- /container -->
</section>


<!-- ================================================================
     EXPERIENCE SECTION
     ================================================================ -->
<section class="pf-section pf-section-alt" id="experience">
  <div class="container">
    <div class="row">
      <div class="col-lg-5 mb-5 mb-lg-0 reveal-left">
        <span class="section-label">Work Experience</span>
        <h2 class="section-title">Internship <span>Journey</span></h2>
        <p class="section-desc">
          Hands-on experience gained across three domains — each internship added a new layer
          to my technical and professional skill set.
        </p>
      </div>
      <div class="col-lg-7">
        <div class="exp-timeline">

          <!-- Internship 1 -->
          <div class="exp-item reveal" style="transition-delay:0.0s">
            <div class="exp-dot-wrap"><div class="exp-dot"></div></div>
            <div class="exp-card">
              <div class="exp-header">
                <div>
                  <div class="exp-role">Web Development Intern</div>
                  <div class="exp-company"><i class="fa fa-building me-1"></i>CodeBind Technologies</div>
                </div>
                <span class="exp-duration"><i class="fa fa-calendar me-1"></i>2025</span>
              </div>
              <ul class="exp-desc">
                <li>Built and maintained dynamic web pages using HTML, CSS, Bootstrap, and PHP.</li>
                <li>Developed a portfolio with phpMyAdmin</li>
                <li>Collaborated with senior developers using Git for version control and code reviews.</li>
                <li>Optimized SQL queries reducing page load time by ~30% on the admin panel.</li>
              </ul>
            </div>
          </div>

          <!-- Internship 2 -->
          <div class="exp-item reveal" style="transition-delay:0.15s">
            <div class="exp-dot-wrap"><div class="exp-dot"></div></div>
            <div class="exp-card">
              <div class="exp-header">
                <div>
                  <div class="exp-role">Data Analytics Intern</div>
                  <div class="exp-company"><i class="fa fa-building me-1"></i>NoviTech R&D private Limitted</div>
                </div>
                <span class="exp-duration"><i class="fa fa-calendar me-1"></i>2025</span>
              </div>
              <ul class="exp-desc">
                <li>Cleaned and analyzed large datasets using Python (Pandas, NumPy) and Excel.</li>
                <li>Created interactive dashboards and visualizations using Matplotlib and Power BI.</li>
                <li>Presented weekly data reports to the business intelligence team.</li>
              </ul>
            </div>
          </div>

          <!-- Internship 3 -->
          <div class="exp-item reveal" style="transition-delay:0.3s">
            <div class="exp-dot-wrap"><div class="exp-dot"></div></div>
            <div class="exp-card">
              <div class="exp-header">
                <div>
                  <div class="exp-role">Cybersecurity Intern</div>
                  <div class="exp-company"><i class="fa fa-building me-1"></i>NoviTech R&D private Limitted</div>
                </div>
                <span class="exp-duration"><i class="fa fa-calendar me-1"></i>2025</span>
              </div>
              <ul class="exp-desc">
                <li>Learned fundamentals of ethical hacking, penetration testing, and network security.</li>
                <li>Performed vulnerability assessments on test web applications using OWASP methodology.</li>
                <li>Documented security findings and prepared remediation reports for the team.</li>
                <li>Explored tools like Burp Suite, Wireshark, and Nmap for security analysis.</li>
              </ul>
            </div>
          </div>

        </div><!-- /exp-timeline -->
      </div>
    </div>
  </div>
</section>


<!-- ================================================================
     PROJECTS SECTION
     ================================================================ -->
<section class="pf-section" id="projects">
  <div class="container">
    <div class="text-center mb-5 reveal">
      <span class="section-label">Portfolio</span>
      <h2 class="section-title">My <span>Projects</span></h2>
      <p class="section-desc mx-auto">
        Projects built with real technologies and real-world use cases — from HR portals to analytics tools.
      </p>
    </div>

    <div class="row g-4">

      <!-- Project 1: Portfolio Website (Featured) -->
      <div class="col-lg-8 reveal">
        <div class="project-card featured">
          <div class="project-card-img img-purple">
            <span class="proj-icon">🌐</span>
            <span class="featured-badge">⭐ Featured</span>
          </div>
          <div class="project-card-body">
            <div class="project-name">Personal Portfolio Website</div>
            <p class="project-desc">
              A responsive personal portfolio website built with HTML, CSS, Bootstrap, PHP, and MySQL.
              Features a dynamic hero section with typewriter animation, animated skill progress bars,
              internship experience timeline, project showcase, and a live feedback/contact form
              powered by a PHP + MySQL backend. Designed with a dark glassmorphism theme and
              full mobile responsiveness.
            </p>
            <div class="project-tech">
              <span class="tech-badge">PHP</span>
              <span class="tech-badge">MySQL</span>
              <span class="tech-badge">Bootstrap 5</span>
              <span class="tech-badge">HTML5</span>
              <span class="tech-badge">CSS3</span>
              <span class="tech-badge">JavaScript</span>
              <span class="tech-badge">XAMPP</span>
            </div>
            <div class="project-links">
              <a href="https://localhost/portfolio" class="proj-btn proj-btn-primary"><i class="fa fa-eye me-1"></i>view</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Project 2: Enterprise Portal -->
      <div class="col-lg-4 reveal" style="transition-delay:0.1s">
        <div class="project-card">
          <div class="project-card-img img-teal">
            <span class="proj-icon">🏢</span>
          </div>
          <div class="project-card-body">
            <div class="project-name">Product Sales & Employee Referral Portal</div>
            <p class="project-desc">
              A multi-role enterprise management system with dedicated dashboards for Employee, Manager,
              HR, and CEO. Includes employee referral workflow, task management, and analytics.
            </p>
            <div class="project-tech">
              <span class="tech-badge">PHP</span>
              <span class="tech-badge">MySQL</span>
              <span class="tech-badge">Bootstrap</span>
              <span class="tech-badge">Chart.js</span>
            </div>
            <div class="project-links">
              <a href="https://makesh777.fwh.is/?i=1" class="proj-btn proj-btn-primary"><i class="fa fa-eye me-1"></i> View</a>
            </div>
          </div>
        </div>
      </div>


<!-- ================================================================
     CONTACT / FEEDBACK SECTION
     ================================================================ -->
<section class="pf-section pf-section-alt" id="contact">
  <div class="container">
    <div class="text-center mb-5 reveal">
      <span class="section-label">Get In Touch</span>
      <h2 class="section-title">Contact <span>&amp; Feedback</span></h2>
      <p class="section-desc mx-auto">
        Have a project in mind, an internship offer, or just want to say hi? I'd love to hear from you!
      </p>
    </div>

    <div class="row g-4">

      <!-- Contact Info -->
      <div class="col-lg-5 reveal-left">
        <div class="contact-info-card">
          <h4>Let's Connect</h4>
          <p>I'm currently open to internships, freelance projects, and collaborative work.
             Feel free to reach out and I'll respond within 24 hours.</p>

          <div class="contact-item">
            <div class="contact-item-icon"><i class="fa fa-envelope"></i></div>
            <div class="contact-item-text">
              <strong>Email</strong>
              <span>smartmakeshes@gmail.com</span>
            </div>
          </div>
          <div class="contact-item">
            <div class="contact-item-icon"><i class="fa fa-phone"></i></div>
            <div class="contact-item-text">
              <strong>Phone</strong>
              <span>+91 96774 16217</span>
            </div>
          </div>
          <div class="contact-item">
            <div class="contact-item-icon"><i class="fa fa-map-marker-alt"></i></div>
            <div class="contact-item-text">
              <strong>Location</strong>
              <span>Trichy — Thuvakudi(south)</span>
            </div>
          </div>
          <div class="contact-item">
            <div class="contact-item-icon"><i class="fa fa-clock"></i></div>
            <div class="contact-item-text">
              <strong>Response Time</strong>
              <span>Usually within 24 hours</span>
            </div>
          </div>

          <div class="contact-social">
            <a href="https://github.com/makesh7" target="_blank" aria-label="GitHub"><i class="fab fa-github"></i></a>
            <a href="https://www.linkedin.com/in/makeshwaran-c-a1a657318/" target="_blank" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
            <a href="https://www.instagram.com/_makeshwaran_/" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          </div>
        </div>
      </div>

      <!-- Feedback Form -->
      <div class="col-lg-7 reveal-right">
        <div class="form-card">
          <h4><i class="fa fa-comment-dots me-2" style="color:var(--clr-primary)"></i>Send a Message</h4>

          <!-- Flash Messages -->
          <?php if ($msg === 'success'): ?>
            <div class="pf-alert pf-alert-success">
              <i class="fa fa-check-circle"></i>
              Thank you! Your message has been sent successfully. I'll get back to you soon.
            </div>
          <?php elseif ($msg === 'error'): ?>
            <div class="pf-alert pf-alert-error">
              <i class="fa fa-exclamation-circle"></i>
              Oops! Something went wrong. Please try again or email me directly.
            </div>
          <?php elseif ($msg === 'db_error'): ?>
            <div class="pf-alert pf-alert-error">
              <i class="fa fa-database"></i>
              Database not connected. Please import <code>portfolio.sql</code> in phpMyAdmin first.
            </div>
          <?php endif; ?>

          <form method="POST" action="submit_feedback.php" id="pfFeedbackForm" novalidate>

            <div class="row g-3">
              <div class="col-sm-6">
                <div class="pf-form-group">
                  <label class="pf-form-label" for="pf_name">Your Name</label>
                  <div class="pf-input-wrap">
                    <input type="text" id="pf_name" name="name"
                           class="pf-form-control" placeholder="Ex : Rahul Kumar" required
                           maxlength="100">
                    <i class="fa fa-user pf-input-icon"></i>
                  </div>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="pf-form-group">
                  <label class="pf-form-label" for="pf_email">Email Address</label>
                  <div class="pf-input-wrap">
                    <input type="email" id="pf_email" name="email"
                           class="pf-form-control" placeholder="Ex : you@example.com" required
                           maxlength="150">
                    <i class="fa fa-envelope pf-input-icon"></i>
                  </div>
                </div>
              </div>
            </div>

            <div class="pf-form-group">
              <label class="pf-form-label" for="pf_subject">Subject</label>
              <div class="pf-input-wrap">
                <input type="text" id="pf_subject" name="subject"
                       class="pf-form-control" placeholder="Ex : Internship Opportunity / Collaboration / Feedback"
                       maxlength="200">
                <i class="fa fa-tag pf-input-icon"></i>
              </div>
            </div>

            <div class="pf-form-group">
              <label class="pf-form-label" for="pf_message">Message</label>
              <div class="pf-input-wrap">
                <textarea id="pf_message" name="message" class="pf-form-control"
                          rows="5" placeholder="Ex : Tell me about your project, internship offer, or any feedback..."
                          required style="padding-left:2.6rem; resize:vertical"></textarea>
                <i class="fa fa-comment pf-input-icon pf-textarea-icon"></i>
              </div>
            </div>

            <!-- Star Rating -->
            <div class="pf-form-group">
              <label class="pf-form-label">Rate This Portfolio</label>
              <div class="star-rating">
                <input type="radio" id="star5" name="rating" value="5">
                <label for="star5" title="5 stars">&#9733;</label>
                <input type="radio" id="star4" name="rating" value="4">
                <label for="star4" title="4 stars">&#9733;</label>
                <input type="radio" id="star3" name="rating" value="3" checked>
                <label for="star3" title="3 stars">&#9733;</label>
                <input type="radio" id="star2" name="rating" value="2">
                <label for="star2" title="2 stars">&#9733;</label>
                <input type="radio" id="star1" name="rating" value="1">
                <label for="star1" title="1 star">&#9733;</label>
              </div>
            </div>

            <button type="submit" class="btn-primary-pf" style="width:100%;justify-content:center;">
              <i class="fa fa-paper-plane"></i> Send Message
            </button>

          </form>
        </div>
      </div>

    </div><!-- /row -->
  </div><!-- /container -->
</section>


<!-- ================================================================
     FOOTER
     ================================================================ -->
<footer class="pf-footer">
  <div class="container">
    <div class="pf-footer-top">
      <div class="pf-footer-logo">Dev<span>.</span>Portfolio</div>
      <ul class="pf-footer-links">
        <li><a href="#hero">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#skills">Skills</a></li>
        <li><a href="#experience">Experience</a></li>
        <li><a href="#projects">Projects</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </div>
    <p class="pf-footer-copy">
      © <?php echo date('Y'); ?> Rahul Kumar — Built with ❤️ using PHP, Bootstrap &amp; Vanilla JS
      &nbsp;·&nbsp; <a href="../index.php" style="color:var(--clr-primary)">Back to ProductCo Portal</a>
    </p>
  </div>
</footer>


<!-- Scroll to Top Button -->
<button class="scroll-top-btn" id="scrollTopBtn" aria-label="Back to top">
  <i class="fa fa-arrow-up"></i>
</button>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Portfolio JS -->
<script src="assets/js/portfolio.js"></script>
</body>
</html>
