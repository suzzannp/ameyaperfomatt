<?php
// Handle form submission 
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  // Collect input safely
  $name = htmlspecialchars(trim($_POST['name']));
  $email = htmlspecialchars(trim($_POST['email']));
  $phone = htmlspecialchars(trim($_POST['phone']));
  $message = htmlspecialchars(trim($_POST['message']));

  if (!empty($name) && !empty($email) && !empty($message)) {
    /* ----------------------------
     * 1. Insert into Database
     * ---------------------------- */
    $servername = "localhost"; // Change if needed
    $username = "root";
    $password = "";
    $dbname = "AmeyaPerfomatt";

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
      die("Database connection failed: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("INSERT INTO Contact (Full_Name, Email, Phone, Message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $phone, $message);

    if ($stmt->execute()) {
      $form_status = "Your message has been sent and saved successfully!";
    } else {
      $form_status = "Database error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us</title>
  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <!-- Styles -->
  <link rel="stylesheet" href="../CSS/style.css">
  <meta name="theme-color" content="#092034">

  <link rel="stylesheet" href="../CSS/careers.css">
  <script src="../Javascript/nav.js"></script>
</head>

<body>

  <!-- NAV -->
  <header class="site-header">
    <div class="container nav-inner">
      <a class="brand" href="../HTML/index.html">
        <span class="brand-mark" aria-hidden="true"><img src="../assets/Logo1.png" alt="Ameya Perfomatt"></span>

      </a>

      <nav class="nav">
        <a href="../HTML/aboutus.html">About</a>
        <a href="../HTML/index.html#markets">Markets & Solutions</a>
      
        <a href="../HTML/careers.php">Careers</a>
        <a href="../HTML/contactus.php">Contact</a>
      </nav>

      <button class="nav-toggle" aria-expanded="false" aria-label="Open menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </header>



  <div class="header-section">
    <div class="header-content">
      <h1> <span style="color: white">Contact Us</span></h1>
      <p>Reach out to our corporate office or any of our branch offices. We’d love to hear from you!</p>
    </div>

  </div>
  <div class="contact-wrapper">

    <!-- Offices Section -->
    <div class="offices">
      <h2><span style="color: black;">Our Offices</span></h2>
      <h3 style="margin-top:24px;"><b>Corporate Office</b></h3>
      <div class="office-card">
        <p><a href="https://maps.app.goo.gl/pfPpMrwu9nb6eedx5?g_st=ipc"><span style="color: #7d8694;"><b>Ameya House,
                Vadodara</b></span></a></p>
        <p>Ameya House Plot no 55/8, Opp Zydex, Gotri Sevasi Road,Vadodara, Gujarat 390021</p>
        <p>Phone number: 9998222124</p>
      </div>

      <h3 style="margin-top:24px;">Branch Offices</h3>
      <div class="office-card">
        <p><b>Ranoli</b></p>
        <p>
          R. F. Patel Estate, 
          National Highway No.8, 
          Opposite L & T Nero,
          Padamla, Vadodara, Gujarat 391350
        </p>
        <p>Phone number: 9998226324</p>
      </div>
      <div class="office-card">
        <p><b>Ahmedabad</b></p>
        <p>
          Shed no i/3, Abhishek estate 2 Ahmedabad, Gujarat 380016
          Asarwa </p>
        <p>Phone number: 9998222126</p>
      </div>
      <div class="office-card">
        <p><b>Guwahati</b></p>
        <p>
          House no 387, Mahapurush Damodardev path, near Jama Masjid
          Khanamukh, Kamrup, North Jalukbari
          781014
        </p>
        <p>Phone number: 9510972243</p>

      </div>
      <div class="office-card">
        <p><b>Changodar</b></p>
        <p>
          Shed No 52 Shyam-2, Industrialhub, B/h Devang Steel, Nr Hof
          Furniture, Sarkhej Bavla Highway, Changodar
          Gujarat 382213
        </p>
        <p>Phone number: 8140111212</p>
      </div>
      <div class="office-card">
        <p><b>Bhivandi</b></p>
        <p>

          Gala No. A/16A,Ground Floor,Jai Mata Di Compound,
          Kalher Village, Bhivandi Dist. Thane
          Bhiwandi, Maharashtra 421302
        </p>
        <p>Phone number: 7486018411</p>
      </div>
      <div class="office-card">
        <p><b>Indore</b></p>
        <p>
          221 - Manavta Nagar, Kanadia Road
          Bicholi Hapsi
          Indore, Madhya Pradesh 452016
        </p>
        <p>Phone number: 9998222142</p>
      </div>
      <div class="office-card">
        <p><b>Rajkot</b></p>
        <p>
          Plot No.20, Besides National Pipes, Lohanagar Main Road
          Near Gondal Road, Rajkot
          Rajkot, Gujarat 360002
        </p>
        <p>Phone number: 9998226324</p>
      </div>
      
    </div>

    <!-- Contact Form -->
    <div class="contact-form">
      <h2><span style="color: black;">Send Us a Message</span></h2>

      <?php if (!empty($form_status)) {
        echo "<p style='color:green;'>$form_status</p>";
      } ?>

      <form method="post" action="">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" placeholder="Enter your full name" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Enter your email address" required>

        <label for="phone">Phone</label>
        <input type="tel" id="phone" name="phone" placeholder="Enter your phone number">

        <label for="message">Message</label>
        <textarea id="message" name="message" placeholder="Write your message here..." required></textarea>

        <button type="submit" class="btn primary" style="display: block; margin: 0 auto;">Submit</button>
        <br>
        <p style="text-align: center;">OR</p>
        <div class="contact-card">
          <h4>Call Us</h4>
          <p>+91 9998222124</p>
        </div>
        <br>
        <div class="contact-card">
          <h4>Mail Us : </h4>
          <p>info@ameyaindia.com</p>
        </div>
      </form>
    </div>

  </div>
  </div>

  <!-- FOOTER -->
  <footer class="site-footer">
    <div class="container footer-grid">
      <div class="footer-brand">
        <div class="brand-mark small"><img src="../assets/logo.png" alt="Ameya Perfomatt"></div>
        <div>
          <strong>Ameya Perfomatt</strong>
          <div class="muted">Industrial & specialty chemical solutions</div>
        </div>
      </div>
      <div class="footer-links">
        <a href="aboutus.html">About</a>
        <a href="index.html#markets">Industries</a>
        
        <a href="careers.php">Careers</a>
        <a href="contactus.php">Contact</a>
      </div>
      <div class="footer-contact">
        <div>Email: info@ameyaindia.com</div>
        <div>Phone: 0265 6196600</div>
        <div class="muted">© <span id="year"></span> Ameya Perfomatt</div>
      </div>
    </div>
  </footer>

  <script>document.getElementById("year").textContent = new Date().getFullYear();</script>
</body>
<script>
  // small helper: toggle nav on mobile
  const toggle = document.querySelector('.nav-toggle');
  const nav = document.querySelector('.nav');

  toggle.addEventListener('click', () => {
    nav.classList.toggle('open');
    const expanded = nav.classList.contains('open');
    toggle.setAttribute('aria-expanded', expanded);
  });
  // Smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', (e) => {
      const target = document.querySelector(a.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        // close nav if open
        if (nav.classList.contains('open')) nav.classList.remove('open');
      }
    });
  });
</script>

</html>