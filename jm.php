<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Registration Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow mt- mb-3">
                <div class="card-header bg-primary"><h2>Registration Form</h2></div>
                <div class="card-body">

                    <form action="" method="POST">
                <div class="form-group mb-2">
                    <label for="" class="fw-bold">First Name</label>
                    <input type="text" class="form-control<?php echo !empty($user_err) ? 'is
    invalid' : '';?>" placeholder="enter usname" name="fname">

                      <?php if(!empty($first_er)): ?> 
                              <div class="invalid-feedback"> 
                                <?php echo $first_er; ?> 
                              </div> 
                            <?php endif; ?>
                </div>

                <div class="form-group mb-2">
                    <label for="" class="fw-bold">Last Name</label>
                    <input type="text" class="form-control" placeholder="enter username" name="lname">
                </div>

                <div class="form-group mb-2">
                    <label for="" class="fw-bold">Email</label>
                    <input type="email" class="form-control" placeholder="email" name="email">
                </div>

                 <div class="form-group mb-2">
                    <label for=""class="fw-bold">Gender</label>
                    <input type="radio" name="gender" value="male">Male
                    <input type="radio" name="gender" value="female">Female

                <div class="form-group mb-2">
                    <label for="" class="fw-bold">Password</label>
                    <input type="password"class="form-control" placeholder="passwod" name="password">
                </div>
                
                <div class="form-group mb-2">
                    <label for="" class="fw-bold">confirm Password</label>
                    <input type="password"class="form-control" placeholder="passwod" name="cpassword">
                </div>

                <div class="form-group mb-2">
                    <button type="submit" class="btn btn-primary">SUBMIT</button>
                    <button type="clear" class="btn btn-danger">DELETE</button>                
                </div>

            </form>
              </div>
            </div>
        </div>
    </div>
</div>
