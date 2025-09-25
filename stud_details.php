<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'departmentdb');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Students table la save pannirukra details fetch pannum
$sql = "SELECT * FROM user ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Applications</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    .navbar-nav.center-nav {
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
  }
</style>

</head>
<div class="container-fluid">
  <nav class="navbar navbar-expand-md navbar-dark bg-dark fixed-top">
    <div class="container-fluid position-relative">
      <a class="nav-link text-white me-auto" href="deplink.php" style="font-weight: bold;">&#8592; Back</a>
      <ul class="navbar-nav center-nav">
        <li class="nav-item"> 
          <a class="nav-link text-white fs-5 fw-bold" href="deplink.php">Applied Student Details</a> 
        </li>
      </ul>
    </div>
  </nav>
</div>
  <div class="container mt-5"><br><br><br>
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Mobile</th>
          <th>class</th>
          <th>Date of birth</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['username']}</td>
                    <td>{$row['phone']}</td>
                    <td>{$row['class']}</td>
                    <td>{$row['dob']}</td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='6' class='text-center'>No applications found</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</body>
</html>
