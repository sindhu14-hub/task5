include 'config.php';
$email=$_GET['email'];
if($_SERVER["REQUEST_METHOD"]=="POST"){
  $otp=$_POST['otp'];
  $stmt=$conn->prepare("SELECT otp FROM users WHERE email=?");
  $stmt->bind_param("s",$email);
  $stmt->execute(); $r=$stmt->get_result()->fetch_assoc();
  if($otp==$r['otp']){
    $conn->query("UPDATE users SET verified=1 WHERE email='$email'");
    echo "Verified! <a href='login.php'>Login</a>";
  } else echo "Invalid OTP.";
}
?>
<form method="post">
  <input name="otp" placeholder="Enter OTP" required>
  <button>Verify</button>
</form>
