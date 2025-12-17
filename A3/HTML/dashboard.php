<?php
session_start();
if (!isset($_SESSION['uid'])) {
    header("Location: login.php");
    exit();
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "AmeyaPerfomatt";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error)
    die("Connection failed: " . $conn->connect_error);

// --- HANDLE JOB FORM SUBMISSION ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['job_id_submit'])) {
    $position = $conn->real_escape_string($_POST['position']);
    $location = $conn->real_escape_string($_POST['location']);
    $summary = $conn->real_escape_string($_POST['summary']);
    $responsibilities = $conn->real_escape_string($_POST['responsibilities']);
    $requirements = $conn->real_escape_string($_POST['requirements']);
    $job_details = $conn->real_escape_string($_POST['job_details']);
    $what_we_offer = $conn->real_escape_string($_POST['what_we_offer']);

    if (!empty($_POST['job_id'])) {
        $job_id = intval($_POST['job_id']);
        $sql = "UPDATE job_positions SET
                    job_position='$position',
                    location='$location',
                    job_summary='$summary',
                    key_responsibilities='$responsibilities',
                    candidate_requirements='$requirements',
                    job_details='$job_details',
                    what_we_offer='$what_we_offer'
                WHERE id=$job_id";
        $message = "Job updated successfully!";
    } else {
        $sql = "INSERT INTO job_positions 
            (job_position, location, job_summary, key_responsibilities, candidate_requirements, job_details, what_we_offer, status)
            VALUES ('$position', '$location', '$summary', '$responsibilities', '$requirements', '$job_details', '$what_we_offer', 'active')";
        $message = "Job created successfully!";
    }

    if (!$conn->query($sql))
        $error_message = "Error: " . $conn->error;
    else
        $success_message = $message;
}

// --- HANDLE JOB ACTIONS ---
if (isset($_GET['delete'])) {
    $job_id = intval($_GET['delete']);
    $conn->query("UPDATE job_positions SET status='closed' WHERE id=$job_id");
    header("Location: dashboard.php");
    exit();
}
if (isset($_GET['reopen'])) {
    $job_id = intval($_GET['reopen']);
    $conn->query("UPDATE job_positions SET status='active' WHERE id=$job_id");
    header("Location: dashboard.php");
    exit();
}

// --- FETCH JOBS ---
$activeJobs = $conn->query("SELECT * FROM job_positions WHERE status='active' ORDER BY created_at DESC");
$previousJobs = $conn->query("SELECT * FROM job_positions WHERE status='closed' ORDER BY created_at DESC");

// --- FETCH CONTACT REQUESTS ---
$contacts = $conn->query("SELECT * FROM Contact ORDER BY Full_Name DESC");

// --- FETCH JOB FOR EDIT ---
$editJob = null;
if (isset($_GET['edit'])) {
    $job_id = intval($_GET['edit']);
    $result = $conn->query("SELECT * FROM job_positions WHERE id=$job_id");
    $editJob = $result->fetch_assoc();
}
// --- HANDLE CONTACT DELETION ---
if (isset($_GET['delete_contact'])) {
    $contact_id = intval($_GET['delete_contact']);
    $conn->query("DELETE FROM Contact WHERE id=$contact_id");
    header("Location: dashboard.php#contacts");
    exit();
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Dashboard — Ameya Perfomatt</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
        <link rel="stylesheet" href="../css/dashboard.css">
        <link rel="stylesheet" href="../css/style.css">
    <style>
        
    </style>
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
        <a href="#markets">Markets & Solutions</a>
    
        <a href="careers.php">Careers</a>
        <a href="contactus.php">Contact</a>
          <a href="logout.php">Logout</a>
      </nav>

      <button class="nav-toggle" aria-expanded="false" aria-label="Open menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </header>

    <div class="dashboard-container">

        <h1 id="jobs" style="text-align: center;">Job Management</h1>

        <?php if (!empty($success_message))
            echo "<p class='success'>$success_message</p>"; ?>
        <?php if (!empty($error_message))
            echo "<p class='error'>$error_message</p>"; ?>

        <!-- Job Form -->
        <form method="POST" action="">
            <h2><?= $editJob ? "Edit Job Posting" : "Create Job Posting" ?></h2>
            <?php if ($editJob): ?>
                <input type="hidden" name="job_id" value="<?= $editJob['id'] ?>">
            <?php endif; ?>
            <input type="hidden" name="job_id_submit" value="1">

            <div class="form-group">
                <label>Job Position</label>
                <input type="text" name="position" value="<?= $editJob['job_position'] ?? '' ?>" required>
            </div>

            <div class="form-group">
                <label>Location</label>
                <input type="text" name="location" value="<?= $editJob['location'] ?? '' ?>" required>
            </div>

            <div class="form-group">
                <label>Job Details</label>
                <textarea name="job_details" rows="3" required><?= $editJob['job_details'] ?? '' ?></textarea>
            </div>

            <div class="form-group">
                <label>Job Summary</label>
                <textarea name="summary" rows="3" required><?= $editJob['job_summary'] ?? '' ?></textarea>
            </div>

            <div class="form-group">
                <label>Key Responsibilities</label>
                <textarea name="responsibilities" rows="3"
                    required><?= $editJob['key_responsibilities'] ?? '' ?></textarea>
            </div>

            <div class="form-group">
                <label>Candidate Requirements</label>
                <textarea name="requirements" rows="3"
                    required><?= $editJob['candidate_requirements'] ?? '' ?></textarea>
            </div>

            <div class="form-group">
                <label>What We Offer</label>
                <textarea name="what_we_offer" rows="3" required><?= $editJob['what_we_offer'] ?? '' ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary"><?= $editJob ? "Update Job" : "Save Job" ?></button>
            <?php if ($editJob): ?>
                <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
            <?php endif; ?>
        </form>

        <!-- Active Positions -->
        <h2 class="section-title">Active Positions</h2>
        <div class="job-list">
            <?php if ($activeJobs->num_rows > 0): ?>
                <?php while ($job = $activeJobs->fetch_assoc()): ?>
                    <div class="job-card">
                        <h3><?= $job['job_position'] ?></h3>
                        <p><strong>Location:</strong> <?= $job['location'] ?></p>
                        <p><strong>Summary:</strong> <?= $job['job_summary'] ?></p>
                        <p><strong>Details:</strong> <?= $job['job_details'] ?></p>
                        <p><strong>Responsibilities:</strong> <?= $job['key_responsibilities'] ?></p>
                        <p><strong>Requirements:</strong> <?= $job['candidate_requirements'] ?></p>
                        <p><strong>What We Offer:</strong> <?= $job['what_we_offer'] ?></p>
                        <div class="job-actions">
                            <a href="dashboard.php?edit=<?= $job['id'] ?>" class="btn btn-secondary">Edit</a>
                            <a href="dashboard.php?delete=<?= $job['id'] ?>" class="btn btn-danger"
                                onclick="return confirm('Are you sure to close this job?')">Close</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No active positions yet.</p>
            <?php endif; ?>
        </div>

        <!-- Previous Positions -->
        <h2 class="section-title">Previous Positions</h2>
        <div class="job-list">
            <?php if ($previousJobs->num_rows > 0): ?>
                <?php while ($job = $previousJobs->fetch_assoc()): ?>
                    <div class="job-card">
                        <h3><?= $job['job_position'] ?></h3>
                        <p><strong>Location:</strong> <?= $job['location'] ?></p>
                        <p><strong>Summary:</strong> <?= $job['job_summary'] ?></p>
                        <p><strong>Details:</strong> <?= $job['job_details'] ?></p>
                        <p><strong>Responsibilities:</strong> <?= $job['key_responsibilities'] ?></p>
                        <p><strong>Requirements:</strong> <?= $job['candidate_requirements'] ?></p>
                        <p><strong>What We Offer:</strong> <?= $job['what_we_offer'] ?></p>
                        <div class="job-actions">
                            <a href="dashboard.php?reopen=<?= $job['id'] ?>" class="btn btn-primary">Reopen</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No previous positions yet.</p>
            <?php endif; ?>
        </div>

        <!-- Contact Requests -->
        <h1 id="contacts" style="text-align: center;">Contact Requests</h1>

        <div class="contact-list">
            <?php if ($contacts->num_rows > 0): ?>
                <?php while ($c = $contacts->fetch_assoc()): ?>
                    <div class="contact-card">


                        <h3><?= htmlspecialchars($c['Full_Name']) ?></h3>
                        <p><strong>Email:</strong> <?= htmlspecialchars($c['Email']) ?></p>
                        <p><strong>Phone:</strong> <?= htmlspecialchars($c['Phone']) ?></p>
                        <p><strong>Message:</strong> <?= htmlspecialchars($c['Message']) ?></p>
                        <div class="job-actions">
                            <a href="dashboard.php?delete_contact=<?= $c['id'] ?>" class="btn btn-danger"
                                onclick="return confirm('Are you sure you want to delete this contact request?')">Delete</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No contact requests yet.</p>
            <?php endif; ?>

        </div>


    </div>
</body>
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

</html> 