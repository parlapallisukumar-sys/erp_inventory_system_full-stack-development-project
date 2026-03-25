
<?php
session_start();
include("config/db.php");
$user=$_POST['username'];
$pass=$_POST['password'];
$sql="SELECT * FROM users WHERE username='$user' AND password='$pass'";
$result=mysqli_query($conn,$sql);
if(mysqli_num_rows($result)>0){
$_SESSION['user']=$user;
header("Location: dashboard/dashboard.php");
}else{
echo "Invalid Login";
}
?>
