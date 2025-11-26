<?php
session_start();
include 'db.php';

// ensure session array exists
if (!isset($_SESSION['cust_array'])) {
    $_SESSION['cust_array'] = [];
}

$error = '';
$db_msg = '';

// handle POST (coming from index.php)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $note  = trim($_POST['note'] ?? '');

    // validation
    if ($name === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid name and email.";
    } else {
        // add to session array
        $entry = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'note' => $note,
            'added_at' => date("Y-m-d H:i:s")
        ];
        $_SESSION['cust_array'][] = $entry;

        // insert into DB
        $stmt = $conn->prepare("INSERT INTO customers (name, email, phone, note) VALUES (?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("ssss", $name, $email, $phone, $note);
            if ($stmt->execute()) {
                $db_msg = "Saved to database.";
            } else {
                $db_msg = "DB execute failed: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $db_msg = "DB prepare failed: " . $conn->error;
        }
    }
}

// current array for display
$entries = $_SESSION['cust_array'] ?? [];
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Submitted — Array & DB</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style> body{background:#f8fafc;} </style>
</head>
<body>
<div class="container" style="max-width:1000px; margin-top:30px;">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Entries in Session Array (<?php echo count($entries); ?>)</h4>
    <div>
      <a href="index.php" class="btn btn-outline-secondary">Add More</a>
      <a href="show_db.php" class="btn btn-outline-primary">View Database Table</a>
    </div>
  </div>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <?php if (!empty($db_msg)): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($db_msg); ?></div>
  <?php endif; ?>

  <?php if (empty($entries)): ?>
    <p class="text-muted">No entries in session array.</p>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-bordered">
        <thead class="table-light"><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Note</th><th>Added At</th></tr></thead>
        <tbody>
          <?php foreach ($entries as $i => $e): ?>
            <tr>
              <td><?php echo $i+1; ?></td>
              <td><?php echo htmlspecialchars($e['name']); ?></td>
              <td><?php echo htmlspecialchars($e['email']); ?></td>
              <td><?php echo htmlspecialchars($e['phone']); ?></td>
              <td><?php echo htmlspecialchars($e['note']); ?></td>
              <td><?php echo htmlspecialchars($e['added_at']); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>

  <div class="mt-3">
    <form method="post" action="clear_array.php" style="display:inline-block;">
      <button class="btn btn-warning">Clear Session Array</button>
    </form>
    <a href="index.php" class="btn btn-secondary">Back to Form</a>
  </div>
</div>
</body>
</html>
