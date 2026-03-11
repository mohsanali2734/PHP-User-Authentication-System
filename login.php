<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container mt-5">
        <?php
        if(isset($_POST["login"])){
            $email = $_POST["email"];
            $password = $_POST["password"];
            require_once "database.php";
            $sql = "SELECT * FROM users WHERE email='$email'";
            $result = mysqli_query($conn, $sql);
            $user = mysqli_fetch_array($result, MYSQLI_ASSOC);
            
            if($user){
                if(password_verify($password, $user["password"])){
                    session_start();
                    $_SESSION["user"]="yes";
                    header("Location: index.php");
                    exit();
                } else {
                    echo "<div class='alert alert-danger'>Password does not match</div>";
                }
            } else {
                echo "<div class='alert alert-danger'>Email does not match</div>";
            }
        }
        ?>
        
        <form action="login.php" method="POST" autocomplete="off">
            <div class="form-group mb-3">
                <input type="email" name="email" placeholder="Enter your email" class="form-control" autocomplete="off" required>
            </div>
            
            <div class="form-group mb-3">
                <input type="password" name="password" placeholder="Enter your password" class="form-control" autocomplete="new-password" required>
            </div>
            <div class="form-btn">
                <input type="submit" value="Login" name="login" class="btn btn-primary">
            </div>
        </form>
        <div class="form-btn"><p>Not registered yet <a class="btn btn-primary" href="registration.php">Register Here</a></p></div>
    </div>
</body>
</html>