<?php
require_once 'config.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = :id");
$stmt->execute([':id' => $id]);
$student = $stmt->fetch();
if (!$student) { http_response_code(404); echo "Student not found"; exit; }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Edit Student</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<div class="container">
  <div class="card header">
    <h1>Edit Student</h1>
    <div class="actions">
      <a class="btn secondary" href="index.php">← Back</a>
    </div>
  </div>

  <div class="card">
    <form method="post" action="update.php" class="form-grid">
      <input type="hidden" name="id" value="<?php echo (int)$student['id']; ?>">
      <div>
        <label>Matric Number</label>
        <input required name="matric_no" maxlength="50" value="<?php echo h($student['matric_no']); ?>">
      </div>
      <div>
        <label>First Name</label>
        <input required name="first_name" maxlength="100" value="<?php echo h($student['first_name']); ?>">
      </div>
      <div>
        <label>Last Name</label>
        <input required name="last_name" maxlength="100" value="<?php echo h($student['last_name']); ?>">
      </div>
      <div>
        <label>Email</label>
        <input required type="email" name="email" maxlength="150" value="<?php echo h($student['email']); ?>">
      </div>
      <div>
        <label>Department</label>
        <input name="department" maxlength="120" value="<?php echo h($student['department']); ?>">
      </div>
      <div style="grid-column: 1/-1; display:flex; gap:8px;">
        <input type="submit" value="Update">
        <a class="btn secondary" href="index.php">Cancel</a>
      </div>
    </form>
  </div>
</div>
</body>
</html>
