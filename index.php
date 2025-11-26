<?php
// index.php - simple form page
session_start();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Customer Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container" style="max-width:700px; margin-top:40px;">
  <div class="card p-4">
    <h4 class="mb-3">Add Customer</h4>
    <form method="POST" action="submit.php">
      <div class="mb-2">
        <label class="form-label">Name *</label>
        <input type="text" name="name" class="form-control" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Email *</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control">
      </div>
      <div class="mb-2">
        <label class="form-label">Note</label>
        <textarea name="note" class="form-control" rows="3"></textarea>
      </div>

      <button type="submit" class="btn btn-primary w-100">Submit</button>
    </form>

    <div class="mt-3 text-muted small">
      Entries are temporarily stored in a session array and also saved to database.
    </div>
  </div>
</div>
</body>
</html>
