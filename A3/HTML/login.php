<?php
session_start();

// Database connection
$servername = "localhost"; 
$username = "root";          // change if needed
$password = "";              // change if needed
$dbname = "AmeyaPerfomatt";  // your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// When form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Prepared statement for security
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if user exists
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Simple password match (since plain text is stored)
        if ($password === $user['password']) {
            // Create session
            $_SESSION['uid'] = $user['uid'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];

            // Redirect to dashboard
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No user found with that email.";
    }

    $stmt->close();
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Ameya Perfomatt — Performance Materials</title>

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Styles -->
  <link rel="stylesheet" href="../CSS/style.css">
  <link rel="stylesheet" href="../CSS/login.css">

  <!-- SEO / Theme color -->
  <meta name="theme-color" content="#092034">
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
<?php if (!empty($error)): ?>
  <div style="color:red; text-align:center; margin-bottom:10px;">
    <?php echo $error; ?>
  </div>
<?php endif; ?>

      <div class="login-container">
        <form class="login-form" action="login.php" method="POST">
            <h2>Login</h2>
            <div class="input-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>
           <button type="submit" class="btn-primary">Login</button>

            
        </form>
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
        <a href="index.hrml#markets">Industries</a>

        <a href="careers.php">Careers</a>
        <a href="contactus.php">Contact</a>
      </div>

      <div class="footer-contact">
        <div>Email: frontdesk@ameyaindia.com</div>
        <div>Phone: +91 9998222124</div>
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

   

    // Footer year
    document.getElementById('year').textContent = new Date().getFullYear();


</script>


</body>

</html>
