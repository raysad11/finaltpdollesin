<?php
require_once "inc/functions.php";
require_login();

$db = db_connect();

$filter = $_GET["filter"] ?? "";

if ($filter) {
    $filterSQL = "%$filter%";
    $stmt = $db->prepare("SELECT * FROM visitors WHERE visitor_name LIKE ? ORDER BY id DESC");
    $stmt->bind_param("s", $filterSQL);
} else {
    $stmt = $db->prepare("SELECT * FROM visitors ORDER BY id DESC");
}
$stmt->execute();
$visitors = $stmt->get_result();

// counts
$count_today = $db->query("SELECT COUNT(*) c FROM visitors WHERE visit_type='today'")->fetch_assoc()["c"];
$count_exam = $db->query("SELECT COUNT(*) c FROM visitors WHERE visit_type='exam'")->fetch_assoc()["c"];
$count_others = $db->query("SELECT COUNT(*) c FROM visitors WHERE visit_type='others'")->fetch_assoc()["c"];
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="top-bar">
  <h2>Welcome, <?= $_SESSION['username'] ?>!</h2>
  <a href="logout.php" class="logout">Logout</a>
</div>

<div class="container">

  <div class="header-actions">
    <form method="get" class="filter-box">
      <label>Filter:</label>
      <input type="text" name="filter" value="<?= htmlspecialchars($filter) ?>">
    </form>

    <form method="post" action="add_visitor.php" class="new-visitor">
      <input name="visitor_name" placeholder="Visitor name" required>
      <select name="visit_type">
        <option value="today">Today</option>
        <option value="exam">Exam</option>
        <option value="others">Others</option>
      </select>
      <button class="btn">New Visitor</button>
    </form>
  </div>

  <table class="vis-table">
    <tr>
      <th>Date</th>
      <th>Visitor Name</th>
      <th>Type</th>
      <th>Action</th>
    </tr>

    <?php foreach ($visitors as $v): ?>
    <tr>
      <td><?= $v["visit_date"] ?></td>
      <td><?= htmlspecialchars($v["visitor_name"]) ?></td>
      <td><?= ucfirst($v["visit_type"]) ?></td>
      <td>
        <form method="post" action="delete_visitor.php">
            <input type="hidden" name="id" value="<?= $v["id"] ?>">
            <button class="delete-btn">Delete</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>

  <div class="cards">
    <div class="card"><div class="label">TODAY</div><div class="num"><?= $count_today ?></div></div>
    <div class="card"><div class="label">EXAM</div><div class="num"><?= $count_exam ?></div></div>
    <div class="card"><div class="label">OTHERS</div><div class="num"><?= $count_others ?></div></div>
  </div>

</div>
</body>
</html>
