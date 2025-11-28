<?php session_start(); include "includes/db.php";
if(!isset($_SESSION['admin'])){
 if($_POST){
  $u=$_POST['username']; $p=md5($_POST['password']);
  $q=$conn->query("SELECT * FROM admin WHERE username='$u' AND password='$p'");
  if($q->num_rows>0){ $_SESSION['admin']=$u; header("Location: admin.php"); exit; }
  else $error="Invalid credentials";
 }
?>
<!DOCTYPE html><html><head><link rel="stylesheet" href="css/style.css"></head><body>
<div class="container"><h2>Admin Login</h2><p class="error"><?= $error ?? "" ?></p>
<form method="POST"><input name="username" placeholder="User"><input name="password" type="password" placeholder="Pass">
<button>Login</button></form></div></body></html>
<?php exit;} 
$res=$conn->query("SELECT group_number, AVG(total) AS avg_grade FROM grades GROUP BY group_number");
?>
<!DOCTYPE html><html><head><link rel="stylesheet" href="css/style.css"></head><body>
<div class="container"><h2>Group Averages</h2>
<table><tr><th>Group</th><th>Average</th></tr>
<?php while($r=$res->fetch_assoc()): ?><tr><td><?= $r['group_number'] ?></td><td><?= number_format($r['avg_grade'],2) ?></td></tr><?php endwhile; ?>
</table><br><a href="logout.php"><button>Logout</button></a></div></body></html>