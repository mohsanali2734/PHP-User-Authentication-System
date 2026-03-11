<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container mt-5"> <?php
       
        if(isset($_POST["Register"])){ 
        
            $name = $_POST["fullname"];
            $email = $_POST["email"];
            $password = $_POST["password"];
            $passwordRepeat = $_POST["repeat-password"]; 
            $passwordhash=password_hash($password,PASSWORD_DEFAULT);
            $errors = array();
            if(empty($name) OR empty($email) OR empty($password) OR empty($passwordRepeat)){
                array_push($errors, "All Fields are Required");
            }
            if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
                array_push($errors, "Enter a Valid Email");
            }
            if(strlen($password) < 8){
                array_push($errors , "Password must be at least 8 characters long");
            }
            if($password !== $passwordRepeat){
                array_push($errors, "Passwords do not match");
            }
              require_once "database.php";
              $sql="SELECT *FROM users WHERE email='$email'";
              $result=mysqli_query($conn,$sql);
              $rowcount=mysqli_num_rows($result);
              if($rowcount>0){
                array_push($errors,"Email Already exist");
              }
            
            if(count($errors) > 0){
                foreach($errors as $error){
                    echo "<div class='alert alert-danger'>$error</div>";
                }
            }
        else {
                $sql="INSERT INTO users(name,email,password)VALUES(?,?,?)";
                $stmt=mysqli_stmt_init($conn);
                $prepareStmt=mysqli_stmt_prepare($stmt,$sql);
                if($prepareStmt){
                    mysqli_stmt_bind_param($stmt,"sss" ,$name,$email, $passwordhash);
                    mysqli_stmt_execute($stmt);
                    echo "<div class='alert alert-success'>You are Registration successfully</div>";
                }else{
                    die("Something went wrong");
                }
                }
        }
        ?>
        <form action="Registration.php" method="POST" autocomplete="off">
            <div class="form-group mb-3">
                <input type="text" class="form-control" name="fullname" placeholder="Enter name" autocomplete="off">
            </div>
            <div class="form-group mb-3">
                <input type="email" class="form-control" name="email" placeholder="Enter Email" autocomplete="off">
            </div>
            <div class="form-group mb-3">
                <input type="password" class="form-control" name="password" placeholder="Password" autocomplete="new-password">
            </div>
            <div class="form-group mb-3">
                <input type="password" class="form-control" name="repeat-password" placeholder="Repeat Password" autocomplete="new-password">
            </div>
            <div class="form-group">
                <input type="submit" class="btn btn-primary" name="Register" value="Submit">
            </div>
        </form>
        <div class="form-btn"><p>Already registered yet <a class="btn btn-primary" href="login.php">Login Here</a></p></div>
    </div>
</body>
</html>