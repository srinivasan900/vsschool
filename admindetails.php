<?php 
// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'vsschool');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch all students ordered by class and then by name
$sql = "SELECT * FROM students ORDER BY student_class, student_name";
$result = $conn->query($sql);

// Group students by class
$classes = [];
while ($row = $result->fetch_assoc()) {
    $classes[$row['student_class']][] = $row;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Details</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body {
    background-color: #FF7F50;
  }

  .navbar-nav.center-nav {
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
  }

  table.student-table th {
    background-color: #df2b2bff;
  }

  table.student-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    margin-bottom: 2rem;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  }

  table.student-table thead {
    background: linear-gradient(90deg, #FF7F50, #FF6347);
    color: #fff;
    font-weight: bold;
    text-align: center;
  }

  table.student-table th, table.student-table td {
    text-align: center;
    padding: 0.75rem;
  }

  table.student-table tbody tr:nth-child(odd) {
    background-color: #fff0e5;
  }

  table.student-table tbody tr:nth-child(even) {
    background-color: #ffe6cc;
  }

  table.student-table tbody tr:hover {
    background-color: #ffdab3;
    transition: 0.3s;
  }

  .btn-class {
    margin: 0.25rem;
  }

  #searchInput {
    border-radius: 50px;
    padding: 0.5rem 1rem;
  }

  @media (max-width: 768px) {
    table.student-table th, table.student-table td {
      font-size: 0.85rem;
      padding: 0.5rem;
    }
    #searchInput {
      width: 90% !important;
    }
  }
</style>
</head>
<body>
<div class="container-fluid">
  <nav class="navbar navbar-expand-md navbar-dark bg-dark fixed-top">
    <div class="container-fluid position-relative">
      <a class="nav-link text-white me-auto" href="deplink.php" style="font-weight: bold;">&#8592; Back</a>
      <ul class="navbar-nav center-nav">
        <li class="nav-item"> 
          <a class="nav-link text-white fs-5 fw-bold" href="deplink.php">Student Details</a> 
        </li>
      </ul>
    </div>
  </nav>
</div>

<div class="container mt-5 pt-5">
  <!-- Search Box -->
  <div class="mb-3 text-center">
    <input type="text" id="searchInput" class="form-control w-50 d-inline" 
           placeholder="Search student by name, section, address, or mobile (overall)">
  </div>

  <!-- Class Buttons -->
  <div class="text-center mb-3">
    <?php foreach($classes as $class => $students): ?>
      <button class="btn btn-success btn-class" onclick="showClass('<?= $class ?>')">
        <?= $class ?>
      </button>
    <?php endforeach; ?>
    <button class="btn btn-primary btn-class" onclick="showAll()">Show All</button>
  </div>

  <!-- Student Tables -->
  <?php foreach($classes as $class => $students): ?>
    <table id="<?= $class ?>" class="table student-table">
      <thead>
        <tr>
          <th>Student ID</th>
          <th>Name</th>
          <th>Class</th>
          <th>Section</th>
          <th>Address</th>
          <th>Mobile Number</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($students as $s): ?>
          <tr>
            <td><?= htmlspecialchars($s['student_id']) ?></td>
            <td><?= htmlspecialchars($s['student_name']) ?></td>
            <td><?= htmlspecialchars($s['student_class']) ?></td>
            <td><?= htmlspecialchars($s['section']) ?></td>
            <td><?= htmlspecialchars($s['address']) ?></td>
            <td><?= htmlspecialchars($s['mobile_number']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endforeach; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Show selected class only
function showClass(classId) {
  document.querySelectorAll('.student-table').forEach(t => t.style.display = 'none');
  const table = document.getElementById(classId);
  if (table) table.style.display = 'table';
  document.getElementById('searchInput').value = "";
}

// Show all classes together
function showAll() {
  document.querySelectorAll('.student-table').forEach(t => t.style.display = 'table');
  document.getElementById('searchInput').value = "";
}

// By default show all
document.addEventListener('DOMContentLoaded', () => {
  showAll();
});

// Overall search across all visible tables
document.getElementById('searchInput').addEventListener('keyup', function () {
  const filter = this.value.toLowerCase();
  document.querySelectorAll(".student-table tbody tr").forEach(row => {
    const text = row.innerText.toLowerCase();
    row.style.display = text.includes(filter) ? "" : "none";
  });
});
</script>
</body>
</html>
