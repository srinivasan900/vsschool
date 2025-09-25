<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Portal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #6a11cb, #2575fc);
      color: white;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      font-family: 'Segoe UI', sans-serif;
    }
    h1 {
      font-size: 3rem;
      margin-bottom: 2rem;
      text-shadow: 2px 2px 10px rgba(0,0,0,0.3);
    }
    .btn-custom {
      width: 250px;
      margin: 10px;
      font-size: 1.2rem;
      font-weight: bold;
      border-radius: 50px;
      transition: transform 0.3s;
    }
    .btn-custom:hover {
      transform: scale(1.1);
    }
  </style>
</head>
<body>
  <div class="container-fluid">
  <nav class="navbar navbar-expand-md navbar-dark bg-dark fixed-top">
    <div class="container-fluid position-relative">
      <a class="nav-link text-white me-auto" href="department.php" style="font-weight: bold;">&#8592; Back</a>
      
    </div>
  </nav>
</div>
  <h1>Welcome to Student Portal</h1>
  <a href="admindetails.php" class="btn btn-primary btn-custom">Student Details</a>
  <a href="stud_details.php" class="btn btn-success btn-custom">Admission Student Details</a>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js">
    
  </script>
</body>
</html>

