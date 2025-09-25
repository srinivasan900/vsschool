<?php
    $id = $_GET['id'];
     $conn = new mysqli("localhost", "root", "", "departmentdb");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $sql = "SELECT * FROM user WHERE id=$id";
    $result = $conn->query($sql);
    $user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>fees</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

  <link rel="stylesheet" href="style.css">
</head>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fees Structure</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
 <div class="container-fluid">
<header>
  <nav class="navbar navbar-expand-sm navbar-dark bg-dark fixed-top">
    <div class="container">
      <a class="navbar-brand" href="#">V.S. Primary School</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="mynavbar">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link active" href="#">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Admissions</a>
          </li>
          <li class="nav-item ms-2">
            <span class="nav-link text-warning">User id:
              <?= $user['username'] ?>
          <li class="nav-item ms-2">
            <span class="nav-link text-warning">Date of birth:
              <?= $user['dob'] ?>
           <li class="nav-item ms-2">
            <span class="nav-link text-warning">Mobile:
              <?= $user['phone'] ?> 
              <li class="nav-item ms-2">
            <span class="nav-link text-warning">Standard:
              <?= $user['class'] ?>  
            </span>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</header>
</div>

<!-- Fees Structure -->
<div class="container mt-5 pt-5">
  <div class="text-center feestructure">
    <h3 class="mt-4 animate__animated animate__bounce animate__infinite">
      <span style="color: antiquewhite;">V.S. Primary School Fees Structure</span>
    </h3>
  </div>

  <div class="fees mt-4">
    <div class="row">
      <div class="col-lg-12">
        <table class="table table-bordered table-striped table-md">
          <thead class="table-dark">
            <tr>
              <th>Fees Component</th>
              <th>Amount (INR)</th>
              <th>Frequency</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Admission Fee</td>
              <td>₹10,000</td>
              <td>One-time</td>
            </tr>
            <tr>
              <td>Tuition Fee</td>
              <td>₹3,000</td>
              <td>Monthly</td>
            </tr>
            <tr>
              <td>Term Fee</td>
              <td>₹5,000</td>
              <td>Twice a Year</td>
            </tr>
            <tr>
              <td>Transport Fee</td>
              <td>₹1,200</td>
              <td>Monthly (optional)</td>
            </tr>
            <tr>
              <td>Books & Stationery</td>
              <td>₹3,500</td>
              <td>Annual</td>
            </tr>
            <tr>
              <td>Uniforms</td>
              <td>₹2,000</td>
              <td>Annual</td>
            </tr>
            <tr>
              <td>Extra-Curricular Fee</td>
              <td>₹5,000</td>
              <td>Annual</td>
            </tr>
          </tbody>
        </table>
        <p class="fw-bold text-center bg-primary text-white p-2 rounded">
          Total Approx Annual Cost (Without Transport): ₹50,000 - ₹60,000
        </p>
      </div>
    </div>
  </div>
</div>
</body>
</html>

</html>                                                        