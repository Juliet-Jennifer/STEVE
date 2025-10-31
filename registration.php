<?php
// $host="localhost";
// $user="root";
// $pass="";
// $database="student";
// $connection=mysqli_connect($host,$user,$pass,$database);
// if(!$connection){
//   die("database connection failed".mysqli_connect);
// }


$first_name = $last_name =  $email = $gender =  $password = $confirm_password ="";
$first_name_err = $last_name_err =  $email_err = $gender_err =  $password_err = $confirm_password_err ="";
if($_SERVER['REQUEST_METHOD']==='POST'){
  $first_name=trim($_POST['firstname']);
  $last_name=trim($_POST['lastname']);
  $gender=trim($_POST['gender']);
  $email=trim($_POST['email']);
  $password=trim($_POST['password']);
  $confirm_password=trim($_POST['confirmpassword']);
  $hashed_password=password_hash($password,PASSWORD_DEFAULT);
  $valid=true;

  if(empty($first_name)){
    $first_name_err="name cannot be empty";
    $valid=false;
  }elseif(strlen($first_name)<3){
    $first_name_err="name should be greater than three characters";
    $valid=false;
  }


  if(empty($last_name)){
    $last_name_err="name cannot be empty";
    $valid=false;
  }elseif(strlen($last_name)<3){
    $last_name_err="name should be greater than three characters";
    $valid=false;
  }


  if(empty($email)){
    $email_err="email should not be empty";
    $valid=false;
  }elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
    $email_err="invalid email";
    $valid=false;
  }


  if(empty($gender)){
    $gender_err="select a valid gender";
    $valid=false;
  }elseif(strlen($gender)<2){
    $gender_err="gender name should be greater than two characters";
    $valid=false;
  }


  if(empty($password)){
    $password_err="password cannot be empty";
    $valid=false;
  }elseif(strlen($password)!= strlen($confirm_password)){
    $password_err="password and confirm password must be of the same length";
    $valid=false;
  }elseif(strlen($password) && strlen($confirm_password)<8){
    $password_err="password must be greater than 8 characters";
    $valid=false;
  }elseif($password != $confirm_password){
    $password_err="passowrd does not match with confirm password";
    $valid=false;
  }

  if($valid){


 }

 }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card shadow">
          <h1 class="text-center text-primary text-uppercase">Registration form</h1>
          <p class="text-center text-primary text-uppercase">Register with us here</p>
         <hr> 
          <div class="card-body">

          <form action="" method="POST">

            <div class="form-group mb-2">
              <label class="fw-bold mb-2" for="name">First Name</label>
              <input type="text" name="firstname" placeholder="Enter first name" class="form-control <?php echo !empty($firstname_err) ? 'is-invalid' : ''; ?>" value="<?php echo $first_name; ?>">
            
            <?php if(!empty($first_name_err)) : ?>
              <div class="invalid-feedback">
                <?php echo $first_name_err; ?>
              </div>

            <?php endif; ?>
            </div>


             <div class="form-group mb-2">
              <label class="fw-bold mb-2" for="name">Last Name</label>
              <input type="text" name="lastname" placeholder="Enter last name" class="form-control <?php echo !empty($last_name_err) ? 'is-invalid' : ''; ?>" value="<?php echo $last_name; ?>">
            
            <?php if(!empty($last_name_err)) : ?>
              <div class="invalid-feedback">
                <?php echo $last_name_err; ?>
              </div>

            <?php endif; ?>
            </div>


            <div class="form-group mb-2">
              <label class="fw-bold mb-2" for="name">Email</label>
              <input type="text" name="email" placeholder="eg cassie@gmail.com" class="form-control <?php echo !empty($email_err) ? 'is-invalid' : ''; ?>" value="<?php echo $email; ?>">
           
           <?php if(!empty($email_err)) : ?>
              <div class="invalid-feedback">
                <?php echo $email_err; ?>
              </div>

            <?php endif; ?>
            </div>


            <div class="form-group mb-2">
               <label class="fw-bold mb-2" for="gender">Gender</label>
                 <select name="gender" class="form-control <?php echo !empty($gender_err) ? 'is-invalid' : ''; ?>">
                   <option value="" disabled <?php echo empty($gender) ? 'selected' : ''; ?>>Select Gender</option>
                   <option value="Male" <?php echo ($gender == 'Male') ? 'selected' : ''; ?>>Male</option>
                   <option value="Female" <?php echo ($gender == 'Female') ? 'selected' : ''; ?>>Female</option>
                   <option value="Other" <?php echo ($gender == 'Other') ? 'selected' : ''; ?>>Other</option>
               </select>

         <?php if (!empty($gender_err)) : ?>
           <div class="invalid-feedback">
            <?php echo $gender_err; ?>
        </div>
          <?php endif; ?>
          </div>

            <div class="form-group mb-2">
              <label class="fw-bold mb-2" for="name">password</label>
              <input type="password" name="password" placeholder="eg Boss123@! " class="form-control <?php echo !empty($password_err) ? 'is-invalid' : ''; ?>" value="<?php echo $password; ?>">
           
           <?php if(!empty($password_err)) : ?>
              <div class="invalid-feedback">
                <?php echo $password_err; ?>
              </div>

            <?php endif; ?>
            </div>

            <div class="form-group mb-2">
              <label class="fw-bold mb-2" for="name">confirm password</label>
              <input type="password" name="confirmpassword" placeholder="forgot password" class="form-control <?php echo !empty($password_err) ? 'is-invalid' : ''; ?>" value="<?php echo $password; ?>">
           
           <?php if(!empty($password_err)) : ?>
              <div class="invalid-feedback">
                <?php echo $password_err; ?>
              </div>

            <?php endif; ?>
            </div>

            <div class="form-group mb-2">
              <button class="btn btn-success btn-sm" type="submit">Save</button>
              <button class="btn btn-danger btn-sm" type="clear">Reset</button>

            </div>

          </form>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>
</html>

