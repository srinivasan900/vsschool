<?php
    $msg = isset( $_GET["msg"] ) ? $_GET["msg"] :"";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>index page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
       <link href='https://fonts.googleapis.com/css?family=Poppins:400,300,500,600,700' rel='stylesheet' type='text/css'>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

      <link rel="stylesheet" href="style.css">
</head>
<body data-msg="<?= $msg ?>">
       <div class="container-fluid">
       <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="images/logo.png" alt="logo" class="rounded-circle me-2" width="50" height="50">
      <span>V.S. Primary School</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar" aria-controls="mynavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mynavbar">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="infrastructure.php">Infrastructure</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="contact.php">Contact</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="loginDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Login
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="loginDropdown">
            <li><a class="dropdown-item" href="login.php">Student Login</a></li>
            <li><a class="dropdown-item" href="department.php">Department Login</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>
      </div><br><br><br>
            
    
   <div class="container-fluid">
    <div class="homebackground">
    <h2 class="schoolname">V.S. PRIMARY SCHOOL</h2>
<div class="login">
      <form id="loginpage" method="POST" action="userlogin.php">
  <fieldset class="field p-3 border rounded w-50 mx-auto animate__animated  animate__tada ">
    <legend class="bg-danger text-light p-2 mb-bg-dark">Student Login</legend>

    <label for="username" class="form-label">Username</label>
    <input type="text" id="username" name="username" class="form-control mb-3 w-30px;" required>

    <label for="password" class="form-label">Password</label>
    <input type="password" id="password" name="password" class="form-control mb-3" required>
    <button type="reset" class="btn btn-primary mt-2">Reset</button>
    <button type="submit" class="btn btn-primary mt-2">Login</button><br><br>
    <p class="signup-link">If you haven't registered yet,<a href="application.php"><span style="color: brown;">click here to sign up</a></span>.
  </p>
  </fieldset>
</form>
    </div><br><br>
  <footer class="three ">
        <div class="container-fluid">
            <div class="upper-box">
                <div class="row">
                    <div class="info-box col-md-4">
                        <div class="box-inner">
                            <div class="con">
                                <strong><img src="icons/homelogo.png">Address</strong>
                                <div class="add text-danger">871, North street,<br> near New bustand,<br>Thanjavur-613001.</div>
                            </div>
                        </div>
                    </div>
                    <div class="info-box col-md-4">
                        <div class="box-inner">
                            <div class="con">
                                <strong><img src="icons/gmail.png">Email Address</strong><br>
                                <div class="add">
                                    <a class="text-danger" href="mailto: v.s.primaryschool@gmail.com"><img src="icons/email.png">v.s.primaryschool@gmail.com</a><br>
                                    <a class="text-danger"href="mailto: support@v.s.primaryschool@gmail.com"><img src="icons/email.png">v.s.official@gmail.com</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="info-box col-md-4">
                        <div class="box-inner">
                            <div class="con">
                                <strong><img src="icons/phone.png">Phone</strong>
                                <div class="add">
                                    <a class="text-danger" href="tel:+91 9566332211">
                                        +91 9566332211</a><br>
                                        <a class="text-danger" href="tel:+91 9566332211">
                                        +91 7010887766</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div><br><br>
            <div class="widgets-section">
                <div class="row">
                    <div class="col-md-4">
                            <h4><img src="icons/links.png">Quick Links</h4>
                                    <ul class="linking text-danger">
                                         <li> <a class="nav-link"a href="#"><img src="icons/home.png">Home</a> </li>   
                              <li> <a class="nav-link"a href="infrastructure.php"><img src="icons/infrastructure.png">Infrastructure</a> </li> 
                              <li> <a class="nav-link" href="contact.php"><img src="icons/contact.png">contact</a> </li> 
                               <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="loginDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
             <img src="icons/application.png">Login</a> 
            </a>
            <ul class="dropdown-menu" aria-labelledby="loginDropdown">
              <li><a class="dropdown-item" href="login.php">Student Login</a></li>
              <li><a class="dropdown-item" href="department.php">Department Login</a></li>
            </ul>
          </li> 
                                    </ul>
                                </div>
                                
                             <div class="col-md-4">
                            <h4><img src="icons/global.png">Website</h4>
                         <a class="text-danger" href="index.php"><img src="icons/web.png">www.v.s.primaryschool.in</a><br>
                          <a class="text-danger" href="index.php"><img src="icons/web.png">www.v.s.primaryschool.in</a>
                          </div>
                            <div class="col-md-4">
                            <h4><img src="icons/location.png">Location</h4>
                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3886.0311101341244!2d80.23668741430552!3d13.09721491565438!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a5265ceba5eef45%3A0xacc08eeff1e86851!2s15%2C%202nd%20Cross%20St%2C%20Pudhu%20Nagar%2C%20Venkatesapuram%20Colony%2C%20Ayanavaram%2C%20Chennai%2C%20Tamil%20Nadu%20600023!5e0!3m2!1sen!2sin!4v1678186916667!5m2!1sen!2sin" width="350" height="120" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>
                        </div>
                        </div>
                            <br><br>
            <div class="footer-bottom">
                <div class="row">
                    <div class="col-sm-12">
                   <div class="copyright text-center text-success fw-bold"> &copy; Copyright  
                    srini Products , Designed by  <a href="https://cryptographicsolutions.in">srinigraphic Solutions</a></div> 
                </div>
                </div>
            </div>
            </div>
            </footer>
            <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <script>
        $(document).ready(function()
            {
                let msg = $('body').attr('data-msg');
                if(msg != '')
                    {
                        alert('Invalid Username and Password');
                    }
            })
        
  const loginField = document.getElementById('fees');
  loginField.addEventListener('click', () => {
    loginField.classList.remove('animate__animated', 'animate__tada');
  });
</script>
</body>
</html>