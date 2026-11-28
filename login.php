<?php
session_start();
include_once('db.php');
$message=NULL;
if(isset($_POST['user'])){
$user=$_POST['user'];
$password=$_POST['password'];
  foreach($conn->query("SELECT * FROM Users   ") as $row){
        $duser=$row['username'];
	$dpassword=$row['password'];
	$did=$row['id'];	
	if ($user==$duser && $password==$dpassword){			
			$_SESSION['username']= $user ;
			$_SESSION['userid']= $did ;
			
			$message=$_SESSION['username']."You are loged in";
			header("Location:index.php");					
		}else{
			$message="Wrong Action !!!. Fill Up your Credentials to login."  ;
		}	
	}
}
?>
<?php include_once('header.php'); ?>




<div class="panel"></div>
<div class="row">

<div class="large-4 columns">.</div>
<div class="panel large-4 columns centered-text">
<h3>Login Form</h3>

<form method="post" action="login.php" >
Username:<input type="text" name="user"  />
Paswword:<input type="password" name="password" />
<div class="panel callout radius"><?php echo $message ?></div>
<input type="submit" value="login" class="button" />
</form>
</div>
<div class="large-4 columns">.</div>
</div>
<?php include_once('footer.php'); ?>