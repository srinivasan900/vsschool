<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
       <link href='https://fonts.googleapis.com/css?family=Poppins:400,300,500,600,700' rel='stylesheet' type='text/css'>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="style.css">
</head>
<body>
  <div>
      <div class="container-fluid">
        <div class="col-sm-12">
                            <div class="mainmenu">
                                <div class="mainmenu">
                                    <nav>
                                    <nav class="navbar navbar-expand-sm navbar-dark bg-dark  fixed-top"> 
            <div class="container-fluid"> 
                                 <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
                     <span class="navbar-toggler-icon"></span> </button> 
                     <div class="collapse navbar-collapse" id="mynavbar">
                         <ul class="navbar-nav me-auto"> 
                      <li class="nav-item"> <a class="nav-link" href="login.php">back</a> </li>
                            </ul> 
                              </nav>
                                </div>
                                </div>
                                </div>
                                </div>
                                </div>

      </div><br><br><br>
 <div class="container-fluid">
  <div class="applicationbackground">
            <div class="Applicationform">
                <h2>Student Application</h2>
            </div>
            <form id="studentform" method="POST" action="mailer.php">
              <p><b>manitory fill this fields</h5><span style=color:red>(*)</span></b></p>
                 <div class="row">
       <div class="col-sm-4">
      <div class="mb-3 mt-3">
      <label for="studentname" class="form-label">Student Name <span class="text-danger">*</span></label>
          <input type="text" class="form-control border-info" id="studentname" name="studentname" required>
          <p id="errorstudent" class="text-danger small"></p>
      </div>
      </div>
      <div class="col-sm-4">
      <div class="mb-3 mt-3">
      <label for="studentlastname" class="form-label">Optional:</label>
      <input type="text" class="form-control border-info" id="studentlastname" placeholder="Student Lastname" name="Studentlastname">
      </div>
      </div>
      <div class="col-sm-4">
    <div class="mb-3 mt-3">
    <label for="date" class="form-label">Date of Birth<span style=color:red>*</span></label>
    <input type="date" class="form-control border-info" id="date"name="date" min="2015-01-01" max="2021-05-01" required>
      </div>
      </div>
      </div>
     <div class="row">
       <div class="col-sm-4">
      <div class="mb-3 mt-3">
      <label for="fathername" class="form-label">Father name<span style=color:red>*</span></label>
      <input type="text" class="form-control border-info" id="fathername" placeholder="Father firstname" name="fathername" required>
      <p id="errorfather"class="text-danger"></p>
     </div>
      </div>
      <div class="col-sm-4">
      <div class="mb-3 mt-3">
      <label for="fatherlastname" class="form-label">Optional:</label>
      <input type="text" class="form-control border-info" id="fatherlastname" placeholder="Father Lastname" name="fatherlastname">
      </div>
      </div>
      <div class="col-sm-4">
      <div class="mb-3 mt-3">
      <label for="fatheroccupation" class="form-label">Father Occupation<span style=color:red>*</span></label>
      <input type="text" class="form-control border-info " id="fatheroccupation" name="fatheroccupation" required>
      <p id="errorfatheroccupation"class="text-danger"></p>
      </div>
      </div>
        </div>    
            <div class="row">
       <div class="col-sm-4">
      <div class="mb-3 mt-3">
      <label for="mothername" class="form-label">Mother name<span style=color:red>*</span></label>
      <input type="text" class="form-control border-info" id="mothername" placeholder="Mother firstname" name="mothername" required>
      <p id="errormother"class="text-danger"></p>
      </div>
      </div>
      <div class="col-sm-4">
      <div class="mb-3 mt-3">
      <label for="motherlastname" class="form-label">Optional:</label>
      <input type="text" class="form-control border-info" id="motherlastname" placeholder="Mother Lastname" name="motherlastname">
      </div>
      </div>
      <div class="col-sm-4">
      <div class="mb-3 mt-3">
      <label for="motheroccupation" class="form-label">Mother Occupation<span style=color:red>*</span></label>
      <input type="text" class="form-control border-info" id="motheroccupation" name="motheroccupation" required>
      <p id="errormotheroccupation"class="text-danger"></p>
      </div>
      </div>
        </div>
         <div class="row">
     <div class="col-sm-4">
        <div class="mb-3 mt-3">
            <label for="mobile"class="form-label">Contact Number<span style=color:red>*</span></label>
             <div class="input-group">
        <span class="input-group-text">+91</span>
    <input type="text"class="form-control border-info"id="mobile"name="cell"placeholder= "Enter a valid 10-digit mobile number"maxlength="10" required>
    <p id="errornumber"class="text-danger"></p>
    </div>
        </div>
      </div>
      <div class="col-sm-4">
        <div class="mb-3 mt-3">
            <label for="cell"class="form-label">Alternative Number:</label>
             <div class="input-group">
        <span class="input-group-text">+91</span>
    <input type="tel"class="form-control border-info"id="cell"placeholder="Enter a valid 10-digit mobile number" maxlength="10">
    </div>
        </div>
      </div>
      <div class="col-sm-4">
        <div class="mb-3 mt-3">
      <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
          <input type="email" class="form-control border-info" id="email" name="email" required>
          <p id="erroremail" class="text-danger small"></p>
      </div>
      </div>
      <div class="row">
      <div class="col-sm-4">
         <div class="mb-3 mt-3">
          <div class="input-group">
            <label for="gender"class="form-label">Gender<span style=color:red>*</span></label><br>
          <div class="form-check">
            <input type="radio"class="form-check-input-group bg-danger"name="gender" id="male"value="male">
            <label for="male"class="form-check-label">Male</label>
            <input type="radio"class="form-check-input-group bg-danger"name="gender" id="female"value="female">
            <label for="female"class="form-check-label">Female</label>
          </div>
          </div>
        </div>
      </div>
      <div class="col-sm-4">
         <div class="mb-3 mt-3">
          <label for="Religion"class="form-label">Religion<span style=color:red>*</span></label><br>
      <select class="form-select border-info" id="Religion"name="Religion"required>
        <option value=""selected disabled>Select Religion </option>
        <option value="Hindu">Hindu</option>
        <option value="Christian">Christian</option>
        <option value="Muslim">Muslim</option>
        </select>
          </div>
        </div>
      <div class="col-sm-4">
         <div class="mb-3 mt-3">
      <label for="bloodgroup" class="form-label">Blood Group</label>
      <select class="form-select border-info" id="bloodgroup"name="bloodgroup">
        <option value=""selected disabled>Select Bloodgroup </option>
        <option value="A+">A+</option>
        <option value="A-">A-</option> 
        <option value="B+">B+</option>
        <option value="B-">B-</option>
        <option value="AB+">AB+</option>
        <option value="AB-">AB-</option>
        <option value="O+">O+</option>
        <option value="O-">O-</option>
      </select>
       </div>
      </div>
      </div>
      <p id="erroraddress">
      <label for="address" class="form-label"> Contact Address<span style=color:red>*</span></label><br>
      <div class="row">
      <div class="col-sm-4">
      <div class="mb-3 mt-3">
      <input type="text" class="form-control border-info" id="street" name="street" required>
       <label for="street" class="form-label">Street</label>
       </div>
       </div>
        <div class="col-sm-4">
         <div class="mb-3 mt-3">
          <input type="text" class="form-control border-info" id="line1" name="line1" required>
       <label for="line1" class="form-label">Addres Line1</label>
          </div>
          </div>
       <div class="col-sm-4">
       <div class="mb-3 mt-3">
      <input type="text" class="form-control border-info" id="city" name="city"required>
       <label for="city" class="form-label">city</label>
       </div>
       </div>
       </div>
       <div class="row">
       <div class="col-sm-4">
         <div class="mb-3 mt-3">
    <select class="form-select border-info" id="district" name="district"required>
      <option selected disabled>-- Choose a District --</option>
      <option value="Ariyalur">Ariyalur</option>
      <option value="Chengalpattu">Chengalpattu</option>
      <option value="Chennai">Chennai</option>
      <option value="Coimbatore">Coimbatore</option>
      <option value="Cuddalore">Cuddalore</option>
      <option value="Dharmapuri">Dharmapuri</option>
      <option value="Dindigul">Dindigul</option>
      <option value="Erode">Erode</option>
      <option value="Kallakurichi">Kallakurichi</option>
      <option value="Kanchipuram">Kanchipuram</option>
      <option value="Kanyakumari">Kanyakumari</option>
      <option value="Karur">Karur</option>
      <option value="Krishnagiri">Krishnagiri</option>
      <option value="Madurai">Madurai</option>
      <option value="Mayiladuthurai">Mayiladuthurai</option>
      <option value="Nagapattinam">Nagapattinam</option>
      <option value="Namakkal">Namakkal</option>
      <option value="Nilgiris">Nilgiris</option>
      <option value="Perambalur">Perambalur</option>
      <option value="Pudukkottai">Pudukkottai</option>
      <option value="Ramanathapuram">Ramanathapuram</option>
      <option value="Ranipet">Ranipet</option>
      <option value="Salem">Salem</option>
      <option value="Sivaganga">Sivaganga</option>
      <option value="Tenkasi">Tenkasi</option>
      <option value="Thanjavur">Thanjavur</option>
      <option value="Theni">Theni</option>
      <option value="Thoothukudi">Thoothukudi</option>
      <option value="Tiruchirappalli">Tiruchirappalli</option>
      <option value="Tirunelveli">Tirunelveli</option>
      <option value="Tirupathur">Tirupathur</option>
      <option value="Tiruppur">Tiruppur</option>
      <option value="Tiruvallur">Tiruvallur</option>
      <option value="Tiruvannamalai">Tiruvannamalai</option>
      <option value="Tiruvarur">Tiruvarur</option>
      <option value="Vellore">Vellore</option>
      <option value="Viluppuram">Viluppuram</option>
      <option value="Virudhunagar">Virudhunagar</option>
    </select>
    <label for="district" class="form-label">District</label>
       </div>
       </div>

       <div class="col-sm-4">
         <div class="mb-3 mt-3">
        <input type="text" class="form-control border-info" id="pincode"maxlength="6"required>
       <label for="pincode" class="form-label">Pincode</label>
       </div>
       </div>
       <div class="col-sm-4">
         <div class="mb-3 mt-3">
          
          <select id="class"name="class" class="form-select form-select-md border-info"required>
            <option value="select">--choose-your--class</option>
            <option value="I"select>I</option>
            <option value="II">II</option>
            <option value="III">III</option>
            <option value="IV">IV</option>
            <option value="V">V</option>
        </select>
        <label for="class">Class<span style=color:red>*</span></label>
       </div>
       </div>
          </div>
         </div>
          <div class="row">
          <div class="col-sm-4">
         <div class="mb-3 mt-3">
           <label for="file"class="form-label">image Upload (Jpg,Jpeg,png only)<span style=color:red>*</span></label>
          <input type="file"class="form-control border-info"id="fileimage"required>
         </div>
         </div>
         <div class="col-sm-4">
         <div class="mb-3 mt-3">
           <label for="file"class="form-label">Birth certificate Upload (Jpg,Jpeg,png only)<span style=color:red>*</span></label>
          <input type="file"class="form-control border-info"id="filebirth"required>
         </div>
         </div>
         </div>
         <div class="row">
          <div class="col-sm-12">
         <div class="mb-3 mt-3">
         <div class="form-check form-check-inline">
          <input class="form-check-input"type="checkbox"id="inlineCheckbox1"value="option"required>
          <label for="inlineCheckbox1"class="form-check-label"><div class="fw-bold text-Success"><span style="color:brown"> son/daughter information is correct agree to the terms and conditions and confirm that we have read the privacy policy</span></div></label>
          </div>
          </div>
         </div>
         </div>
         
         <div class="row">
            <div class="col-sm-6">
         <div class="mb-3 mt-3">
          <input type="reset" value="reset" class="btn btn-primary">
          <button type="submit" class="btn btn-primary">Submit</button>
         </div>
            </div> 
          </div>
            <!--end container-fluid-->
            </form>
            </div>
            </div>
            </div>
             <script>
              document.getElementById('studentform').addEventListener("submit",function(event){
                //student name
                const studentname = document.getElementById("studentname").value.trim();
                const errorstudent = document.getElementById("errorstudent");
                 errorstudent.textContent = "";
                 const nameRegexstudent = /^[A-Za-z]{2,50}$/;
                //father name
                const fathername = document.getElementById("fathername").value.trim();
                const errorfather = document.getElementById("errorfather");
                errorfather.textContent = "";
                const nameRegaxfather = /^[A-Za-z]{2,50}$/;
                //father occupation
                const fatheroccupation = document.getElementById("fatheroccupation").value.trim();
                const errorfatheroccupation = document.getElementById("errorfatheroccupation");
                errorfatheroccupation.textContent = "";
                const nameRegaxfatheroccupation = /^[a-zA-Z]{2,50}$/;
                //mother name 
                const mothername = document.getElementById("mothername").value.trim();
                const errormother = document.getElementById("errormother");
                errormother.textContent = "";
                const nameRegaxmother = /^[A-Za-z]{2,50}$/;
                //mother occupation
                const motheroccupation = document.getElementById("motheroccupation").value.trim();
                const errormotheroccupation = document.getElementById("errormotheroccupation");
                errormotheroccupation.textContent = "";
                const nameRegaxmotheroccupation = /^[a-zA-Z]{2,50}$/;
                //email valitate
                 const emailname = document.getElementById("email").value.trim();
                 const erroremail = document.getElementById("erroremail");
                 erroremail.textContent = "";
                 const nameRegaxemail = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;
                //contact validate
                const mobile = document.getElementById("mobile").value.trim();
                const errortext = document.getElementById("errornumber");
                errortext.textContent = "";
                const Regaxnumber = /^[6-9][0-9]{9}$/;
                let valid = true;
                //father validate
                if(!nameRegaxfather.test(fathername)){
                  errorfather.textContent = "invalid or empty father name";
                  return false
                }
                 
                
                //father occupation
                if(!nameRegaxfatheroccupation.test(fatheroccupation)){
                  errorfatheroccupation.textContent = "invalid or empty  father field";
                  return false
                }
                  
                
                //mother name
                if(!nameRegaxmother.test(mothername)){
                  errormother.textContent = "invalid or empty mother name";
                  return false
                }
                  
                
                //mother occupation
                if(!nameRegaxmotheroccupation.test(motheroccupation)){
                  errormotheroccupation.textContent = "invalid or empty mother field";
                  return false
                }
                
                //contact validate
                 if (!Regaxnumber.test(mobile)) {
                errortext.textContent = "Invalid or empty 10-digit mobile number starting with 6-9";
                return false;
                }
                    if(!nameRegex.test(studentname)){
                 document.getElementById("errorstudent").textContent = "Invalid name";
                 valid = false;
              } 
              else {
            document.getElementById("errorstudent").textContent = "";
             }

               if(!emailRegex.test(emailname)){
               document.getElementById("erroremail").textContent = "Invalid email";
                valid = false;
              } else 
              {
             document.getElementById("erroremail").textContent = "";
             }
             
      if(!valid) event.preventDefault();
      window.location.href = "login.php";
    });
  </script>
  </body>
  </html>
  