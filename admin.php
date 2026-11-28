<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $action = $_POST['action'] ?? '';

    if ($id && $action === 'status') {
        $status = $_POST['status'] ?? '';
        if (in_array($status, ['Pending', 'Confirmed', 'Cancelled'], true)) {
            $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
            $stmt->execute([$status, $id]);
        }
    } elseif ($id && $action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ?");
        $stmt->execute([$id]);
    }
    header('Location: admin.php');
    exit;
}

$bookings = $pdo->query("SELECT * FROM bookings ORDER BY created_at DESC")->fetchAll();
$total = count($bookings);
$pending = count(array_filter($bookings, fn($b) => $b['status'] === 'Pending'));
$confirmed = count(array_filter($bookings, fn($b) => $b['status'] === 'Confirmed'));
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Dashboard | BookEasy</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar"><div class="container nav">
  <a class="brand" href="index.php">BookEasy Admin</a><a class="navlink" href="index.php">Booking Form</a>
</div></header>
<main class="container dashboard">
  <div class="page-heading"><div><p class="eyebrow">MANAGEMENT</p><h1>Booking Dashboard</h1><p class="muted">View and manage customer booking requests.</p></div></div>
  <div class="stats">
    <div class="stat"><span>Total Bookings</span><strong><?= $total ?></strong></div>
    <div class="stat"><span>Pending</span><strong><?= $pending ?></strong></div>
    <div class="stat"><span>Confirmed</span><strong><?= $confirmed ?></strong></div>
  </div>
  <section class="panel table-panel">
    <h2>All Bookings</h2>
    <?php if (!$bookings): ?>
      <p class="muted">No bookings found. Submit a booking using the booking form first.</p>
    <?php else: ?>
    <div class="table-wrap"><table>
      <thead><tr><th>ID</th><th>Customer</th><th>Service</th><th>Date & Time</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach ($bookings as $b): ?>
        <tr>
          <td>#<?= h($b['id']) ?></td>
          <td><strong><?= h($b['customer_name']) ?></strong><br><small><?= h($b['email']) ?><br><?= h($b['phone']) ?></small></td>
          <td><?= h($b['service']) ?><br><small><?= h($b['message']) ?></small></td>
          <td><?= h($b['booking_date']) ?><br><?= h(substr($b['booking_time'],0,5)) ?></td>
          <td><span class="status <?= strtolower(h($b['status'])) ?>"><?= h($b['status']) ?></span></td>
          <td>
            <form class="inline-form" method="POST">
              <input type="hidden" name="id" value="<?= h($b['id']) ?>">
              <input type="hidden" name="action" value="status">
              <select name="status" aria-label="Booking status">
                <?php foreach (['Pending','Confirmed','Cancelled'] as $s): ?>
                  <option value="<?= $s ?>" <?= $b['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                <?php endforeach; ?>
              </select>
              <button class="small-btn" type="submit">Save</button>
            </form>
            <form class="inline-form" method="POST" onsubmit="return confirm('Delete this booking?');">
              <input type="hidden" name="id" value="<?= h($b['id']) ?>">
              <input type="hidden" name="action" value="delete">
              <button class="delete-btn" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
    <?php endif; ?>
  </section>
</main>
<footer>Online Booking Management System · Admin Panel</footer>
</body>
</html>
