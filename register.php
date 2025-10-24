// register.php
include 'config.php';
if($_SERVER["REQUEST_METHOD"]=="POST"){
  $name=$_POST['name']; $email=$_POST['email'];
  $otp=rand(100000,999999);
  $pass=password_hash($_POST['password'],PASSWORD_DEFAULT);
  $stmt=$conn->prepare("INSERT INTO users(name,email,password,otp) VALUES(?,?,?,?)");
  $stmt->bind_param("ssss",$name,$email,$pass,$otp);
  $stmt->execute();
  mail($email,"Your OTP",$otp,"From:noreply@elearning.com");
  header("Location: verify_otp.php?email=$email");
}

