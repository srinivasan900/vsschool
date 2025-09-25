<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Application</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Poppins:400,300,500,600,700" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  
  <!-- Navbar -->
  <nav class="navbar navbar-expand-sm navbar-dark bg-dark fixed-top">
    <div class="container">
      <a class="navbar-brand" href="index.html">Home</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mynavbar">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Logo Section -->
  <div class="container text-center mt-5 pt-5">
    <a href="index.html">
      <img src="logo.png" class="rounded-circle" style="max-width:150px;" alt="logo">
    </a>
  </div>

  <!-- Application Form -->
  <div class="container mt-4">
    <div class="p-4 shadow rounded bg-light">
      <h2 class="mb-3">Student Application</h2>
      <form id="studentform" method="POST" action="mailer.php">
        
        <!-- Student Name -->
        <div class="mb-3">
          <label for="studentname" class="form-label">Student Name <span class="text-danger">*</span></label>
          <input type="text" class="form-control border-info" id="studentname" name="studentname" required>
          <p id="errorstudent" class="text-danger small"></p>
        </div>

        <!-- Email -->
        <div class="mb-3">
          <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
          <input type="email" class="form-control border-info" id="email" name="email" required>
          <p id="erroremail" class="text-danger small"></p>
        </div>

        <!-- Submit -->
        <button type="submit" class="btn btn-primary">Submit</button>
      </form>
    </div>
  </div>

  <!-- Validation Script -->
  <script>
    document.getElementById('studentform').addEventListener("submit", function(event){
      const studentname = document.getElementById("studentname").value.trim();
      const emailname   = document.getElementById("email").value.trim();

      const nameRegex = /^[A-Za-z\s]{2,50}$/;
      const emailRegex = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;

      let valid = true;

      if(!nameRegex.test(studentname)){
        document.getElementById("errorstudent").textContent = "Invalid name";
        valid = false;
      } else {
        document.getElementById("errorstudent").textContent = "";
      }

      if(!emailRegex.test(emailname)){
        document.getElementById("erroremail").textContent = "Invalid email";
        valid = false;
      } else {
        document.getElementById("erroremail").textContent = "";
      }

      if(!valid) event.preventDefault();
    });
  </script>

</body>
</html>
