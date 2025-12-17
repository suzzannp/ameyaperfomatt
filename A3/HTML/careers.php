<?php
// Database Connection
$conn = new mysqli("localhost", "root", "", "AmeyaPerfomatt");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Fetch Active Jobs
$sql = "SELECT id, job_position, location, job_summary, job_details, key_responsibilities, candidate_requirements, what_we_offer 
        FROM job_positions 
        WHERE LOWER(status) = 'active'
        ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Ameya Perfomatt — Performance Materials</title>
  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <!-- Styles -->
  <link rel="stylesheet" href="../CSS/style.css">
  <link rel="stylesheet" href="../CSS/careers.css">
</head>

<body>
  <!-- NAV -->
  <header class="site-header">
    <div class="container nav-inner">
      <a class="brand" href="index.html">
        <span class="brand-mark" aria-hidden="true"><img src="../assets/Logo1.png" alt="Ameya Perfomatt"></span>
      </a>
      <nav class="nav">
        <a href="aboutus.html">About</a>
        <a href="index.html#markets">Markets & Solutions</a>
      
        <a href="careers.php">Careers</a>
        <a href="contactus.php">Contact</a>
      </nav>
      <button class="nav-toggle" aria-expanded="false" aria-label="Open menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </header>
  <!-- HEADER -->
  <div class="header-section">
    <div class="header-content">
      <h1><span style="color: white">Join Ameya Perfomatt</span></h1>
      <p>Grow with us and be a part of our innovative journey.</p>
    </div>
  </div>

  <main class="dashboard-container">
    <!-- Job Listings -->
    <section class="card-grid" aria-label="job_listings">
      <?php
      if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo '
          <div class="job-card">
            <h3>' . htmlspecialchars($row["job_position"]) . '</h3>
            <p><strong>Location:</strong> ' . htmlspecialchars($row["location"]) . '</p>
            <p><strong>Summary:</strong> ' . nl2br(htmlspecialchars($row["job_position"])) . '</p>
            <p><strong>Job Details:</strong> ' . nl2br(htmlspecialchars($row["job_details"])) . '</p>
            <p><strong>Key Responsibilities:</strong> ' . nl2br(htmlspecialchars($row["key_responsibilities"])) . '</p>
            <p><strong>Candidate Requirements:</strong> ' . nl2br(htmlspecialchars($row["candidate_requirements"])) . '</p>';

          if (!empty($row["what_we_offer"])) {
            echo '<p><strong>What We Offer:</strong> ' . nl2br(htmlspecialchars($row["what_we_offer"])) . '</p>';
          }

          echo '
            <div class="job-actions">
              <a href="mailto:careers@ameyaindia.com, hr@ameyaindia.com?subject=Application for ' . urlencode($row["job_position"]) . '"class="btn primary">
                Send us your CV
              </a>
            </div>
          </div>';
        }
      } else {
        echo '
        <div class="no-jobs">
          <h3>Didn’t find something you were looking for?</h3>
          <p>We’d still love to hear from you — your perfect role might be just around the corner.</p> <br>
          <a href="mailto:careers@ameyaindia.com , hr@ameyaindia.com?subject=Application for career Inquiry at Ameya Perfomatt" class="btn primary">
            Send us your CV
          </a>
        </div>';
      }

      $conn->close();
      ?>
    </section>
  </main>

</body>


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
      <a href="index.hrml#markets">Industries</a>
    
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

<!-- SCRIPTS -->
<script>
  // Mobile navigation
  const toggle = document.querySelector('.nav-toggle');
  const nav = document.querySelector('.nav');

  toggle.addEventListener('click', () => {
    const isExpanded = toggle.getAttribute('aria-expanded') === 'true';
    toggle.setAttribute('aria-expanded', !isExpanded);
    nav.classList.toggle('open');
  });

  // Close menu when clicking outside
  document.addEventListener('click', (e) => {
    if (!nav.contains(e.target) && !toggle.contains(e.target) && nav.classList.contains('open')) {
      nav.classList.remove('open');
      toggle.setAttribute('aria-expanded', 'false');
    }
  });

  // Close menu when clicking on a link
  nav.addEventListener('click', (e) => {
    if (e.target.tagName === 'A') {
      nav.classList.remove('open');
      toggle.setAttribute('aria-expanded', 'false');
    }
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


</body>

</html>