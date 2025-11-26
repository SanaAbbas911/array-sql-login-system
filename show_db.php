<?php
include 'db.php';
$res = $conn->query("SELECT id, name, email, phone, created_at FROM customers ORDER BY id DESC LIMIT 100");
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Customers in DB</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container" style="margin-top:30px;">
  <h4>Customers in Database</h4>
  <?php if ($res && $res->num_rows>0): ?>
    <div class="table-responsive">
      <table class="table table-bordered">
        <thead class="table-light"><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Created</th></tr></thead>
        <tbody>
          <?php while($r = $res->fetch_assoc()): ?>
          <tr>
            <td><?php echo $r['id']; ?></td>
            <td><?php echo htmlspecialchars($r['name']); ?></td>
            <td><?php echo htmlspecialchars($r['email']); ?></td>
            <td><?php echo htmlspecialchars($r['phone']); ?></td>
            <td><?php echo $r['created_at']; ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <p class="text-muted">No customers yet.</p>
  <?php endif; ?>
  <a href="index.php" class="btn btn-secondary mt-2">Back</a>
</div>
</body>
</html>
