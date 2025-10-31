         <?php
         //email check
         $sql_check = "SELECT id FROM student WHERE email = ?";
        if ($stmt_check = mysqli_prepare($connection, $sql_check)) {
            mysqli_stmt_bind_param($stmt_check, "s", $email);
            
            
            if (mysqli_stmt_execute($stmt_check)) {
                mysqli_stmt_store_result($stmt_check);
                if (mysqli_stmt_num_rows($stmt_check) == 1) {
                    $email_err = "This email is already registered.";

                }
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }
            mysqli_stmt_close($stmt_check);
        }
         
         if(empty($email_err)){
          $sql=" INSERT INTO student(firstname,lastname,email,gender,password) VALUES(?,?,?,?,?)";
    $stmt=mysqli_prepare($connection,$sql);
    $bind=mysqli_stmt_bind_param($stmt,"sssss",$first_name,$last_name,$email,$gender,$hashed_password);
    $execute=mysqli_execute($stmt);
    if($execute)
    {
      echo"<script>
      alert('data inserted successfully');
      window.location.href='students.php';
      
      </script>";
    }else{
      echo"<script>
      alert('failed to insert data');
      window.location.href='assignment.php';
      
      </script>";
    }
         }