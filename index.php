<?php
require 'config.php';
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['customer_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $service = trim($_POST['service'] ?? '');
    $date = $_POST['booking_date'] ?? '';
    $time = $_POST['booking_time'] ?? '';
    $message = trim($_POST['message'] ?? '');

    $allowedServices = ['Doctor Appointment', 'Salon Booking', 'Hotel Booking', 'Consultation'];
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $phone === '' || !in_array($service, $allowedServices, true) ||
        $date === '' || $time === '') {
        $error = 'Please fill in all required fields with valid information.';
    } elseif ($date < date('Y-m-d')) {
        $error = 'Please select today or a future date.';
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO bookings (customer_name,email,phone,service,booking_date,booking_time,message)
             VALUES (:name,:email,:phone,:service,:date,:time,:message)"
        );
        $stmt->execute([
            ':name' => $name, ':email' => $email, ':phone' => $phone,
            ':service' => $service, ':date' => $date, ':time' => $time,
            ':message' => $message
        ]);
        $success = 'Your booking has been submitted successfully! Booking ID: ' . $pdo->lastInsertId();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Online Booking Management System</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
  <div class="container nav">
    <a class="brand" href="index.php">BookEasy</a>
    <a class="navlink" href="admin.php">Admin Dashboard</a>
  </div>
</header>
<main class="container hero">
  <section class="intro">
    <p class="eyebrow">SIMPLE • FAST • ONLINE</p>
    <h1>Book your service<br><span>in a few clicks.</span></h1>
    <p class="muted">Choose a service, select your preferred date and time, and submit your booking request.</p>
    <div class="feature-row">
      <span>✓ Easy booking</span><span>✓ Quick confirmation</span><span>✓ Online records</span>
    </div>
  </section>
  <section class="panel">
    <h2>Make a Booking</h2>
    <p class="muted small">Fields marked * are required.</p>
    <?php if ($success): ?><div class="alert success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST" action="index.php">
      <label>Full Name *</label>
      <input type="text" name="customer_name" maxlength="100" required placeholder="Enter your name">
      <div class="two">
        <div><label>Email *</label><input type="email" name="email" maxlength="120" required placeholder="you@example.com"></div>
        <div><label>Phone *</label><input type="tel" name="phone" maxlength="20" required placeholder="Phone number"></div>
      </div>
      <label>Select Service *</label>
      <select name="service" required>
        <option value="">Choose a service</option>
        <option>Doctor Appointment</option>
        <option>Salon Booking</option>
        <option>Hotel Booking</option>
        <option>Consultation</option>
      </select>
      <div class="two">
        <div><label>Booking Date *</label><input type="date" name="booking_date" min="<?= date('Y-m-d') ?>" required></div>
        <div><label>Booking Time *</label><input type="time" name="booking_time" required></div>
      </div>
      <label>Message (optional)</label>
      <textarea name="message" rows="3" placeholder="Any additional details..."></textarea>
      <button type="submit">Submit Booking</button>
    </form>
  </section>
</main>
<footer>Online Booking Management System · College Project</footer>
</body>
</html>
