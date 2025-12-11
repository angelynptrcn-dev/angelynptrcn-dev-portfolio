<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>angelynptrcn-dev</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <div class="brand">angelynptrcn-dev</div>
    <button class="menu-btn" id="menuBtn">☰</button>
    <nav class="menu" id="menu">
        <a href="#home">ANGELYN</a>
        <a href="#about">ABOUT ME</a>
        <a href="#skills">SKILLS</a>
        <a href="#projects">PROJECTS</a>
        <a href="#contact">CONTACT ME</a>
    </nav>
</header>

<section id="home" class="hero">
  <div class="hero-content">
    <div class="hero-name">
      <h1>ANGELYN</h1>
      <h2>PATROCENIO</h2>
    </div>

    <hr class="hero-separator">

    <p class="hero-title">Front-End & Graphic Artist</p>

    <div class="hero-contacts">
      <a href="https://github.com/angelynptrcn-dev" target="_blank" class="contact-item">GitHub: angelynptrcn-dev</a>
      <a href="https://www.facebook.com/nglyn.ptrcn/" target="_blank" class="contact-item">Facebook: Angelyn Patrocenio</a>
      <a href="#" class="contact-item">Discord: Azura_AOP</a>
      <a href="mailto:angelyn.ptrcn.dev@gmail.com" target="_blank" class="contact-item">Gmail: angelyn.ptrcn.dev@gmail.com</a>
      <span class="contact-item">Contact Number: 0921-860-9332</span>
    </div>
  </div>
</section>



<section id="about" class="section">
  <h2>About Me</h2>
  <p>Hello! I'm Angelyn — a front-end development enthusiast with a love for clean design and simple, user-friendly websites. I recently graduated with a BSIT degree and have hands-on experience in HTML and CSS.</p>
  
  <p>My work has been recognized in two CodeCraft expos in UMDC, where my project placed in the Top 5 Best Projects (2024) and my poster design won Best Poster (2025). These experiences strengthened my passion for both coding and creative design.</p>
  
  <p>I'm always learning, improving, and building. My goal is to create interfaces that feel clear, modern, and enjoyable to use.</p>
</section>

<section id="skills" class="section alt">
    <h2>Skills, Certificates, & Achievements</h2>

    <div class="tabs">
        <button class="tab-btn active" data-tab="skills-tab">Skills</button>
        <button class="tab-btn" data-tab="certificates-tab">Certificates</button>
        <button class="tab-btn" data-tab="achievements-tab">UMDC-IT Achievements</button>
    </div>

    <div class="tab-content active" id="skills-tab">
        <h3>Programming Tools</h3>
        <div class="skills-category">
            <img src="images/vscode.png" alt="VSCode" title="VSCode">
            <img src="images/campp.png" alt="XAMPP" title="XAMPP">
            <img src="images/github.png" alt="GitHub" title="GitHub">
            <img src="images/css.png" alt="CSS" title="CSS">
        </div>

        <h3>Design Tools</h3>
        <div class="skills-category">
            <img src="images/figma.png" alt="Figma" title="Figma">
            <img src="images/canva.png" alt="Canva" title="Canva">
            <img src="images/procreate.png" alt="Procreate" title="Procreate">
            <img src="images/ibispaint.png" alt="IbisPaint" title="IbisPaint">
        </div>
    </div>

   <div class="tab-content" id="certificates-tab">
    <h3>TESDA Certificates</h3>
    <div class="certificate-card">
        <img src="images/Certificate 1.jpg" alt="Introduction to CSS" onclick="openFullImage(this)">
        <h4>Introduction to CSS</h4>
    </div>
    <div class="certificate-card">
        <img src="images/Certificate 2.jpg" alt="Installing and Configuring Computer Systems" onclick="openFullImage(this)">
        <h4>Installing and Configuring Computer Systems</h4>
    </div>
    <div class="certificate-card">
        <img src="images/Certificate 3.jpg" alt="Maintaining Computer Systems and Networks" onclick="openFullImage(this)">
        <h4>Maintaining Computer Systems and Networks/h4>
    </div>
    <div class="certificate-card">
        <img src="images/Certificate 4.jpg" alt="Setting Up Computer Servers" onclick="openFullImage(this)">
        <h4>Setting Up Computer Servers</h4>
    </div>
    <div class="certificate-card">
        <img src="images/Certificate 5.jpg" alt="Setting Up Computer Networks" onclick="openFullImage(this)">
        <h4>Setting Up Computer Networks</h4>
    </div>

    <h3>Cisco Certificates</h3>
    <div class="certificate-card">
        <img src="images/Certificate 6.jpg" alt="Introduction to Cybersecurity" onclick="openFullImage(this)">
        <h4>Introduction to Cybersecurity</h4>
    </div>
    <div class="certificate-card">
        <img src="images/Certificate b.png" alt="Network Defense" onclick="openFullImage(this)">
        <h4>Network Defense</h4>
    </div>
    <div class="certificate-card">
        <img src="images/Certificate c.png" alt="Cyber Threat Management" onclick="openFullImage(this)">
        <h4>Cyber Threat Management</h4>
    </div>
</div>


<div class="tab-content" id="achievements-tab">
    <div class="achievement-card">
        <h4>Code Craft Expo 2024</h4>
        <p><strong>Loksyon – TOP 5 BEST PROJECT:</strong> This was completely out of the script: the Top 5 awards were meant only for the selected groups who pitched during the event, yet my project, Loksyon, despite not being one of the pitchers, was unexpectedly moved up. The organizers created a spot for it, recognizing that the project truly deserved to be acknowledged as one of the Top 5 Best Projects at the first-ever Code Craft Expo 2024</p>
    </div>
    <div class="achievement-card">
        <h4>Code Craft Expo 2025</h4>
        <p><strong>CASSANGA – BEST PROJECT EXHIBIT Poster Design:</strong> The event was focused on 2nd-year projects, and we 3rd years were only asked to display past projects to fill the venue. It was a surprise that our group CASSANGA received the award for Best Project Exhibit Poster Design, which I designed, despite the focus being on 2nd-year students.</p>
    </div>
</div>


    </div>
</section>

<section id="projects" class="section">
    <h2>Projects</h2>
    <div class="projects-container">

        <div class="project-card">
            <div class="project-image" style="background-image: url('images/loksyonscreenshot.png');"></div>
            <h3>Loksyon: Lokasyon Aksyon</h3>
            <p>Android app for tourists and residents of Digos City to find/share locations offline, access local emergency contacts, and quickly send coordinates during emergencies.</p>
            <a href="https://github.com/angelynptrcn-dev/Loksyon-Offline-Emergency-Location-and-Contact-App" target="_blank" class="project-btn">Details</a>
        </div>

        <div class="project-card">
            <div class="project-image" style="background-image: url('images/higante.png');"></div>
            <h3>Higanteng Laagan Travels and Tours Booking Website</h3>
            <p>Static website design for Higanteng Laagan Travel and Tours, featuring a clean, responsive layout for bookings and travel info.</p>
            <a href="https://github.com/angelynptrcn-dev/Travel-Tours-Website-NO-FUNCTION" target="_blank" class="project-btn">Details</a>
        </div>

    </div>
</section>

<section id="contact" class="contact-section">
  <div class="contact-container">
    <h2>Contact Me</h2>
    <form class="contact-form">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" placeholder="Your email" required>

      <label for="message">Message</label>
      <textarea id="message" name="message" placeholder="Your message" rows="5" required></textarea>

      <button type="submit">Send</button>
    </form>
  </div>
</section>

<script src="script.js"></script>
</body>
</html>
