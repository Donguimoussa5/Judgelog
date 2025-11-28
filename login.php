<?php include "includes/db.php"; ?>
<!DOCTYPE html><html><head><link rel="stylesheet" href="css/style.css"><title>Judge Login</title></head><body>
<div class="container"><h2>Judge Login</h2>
<form action="grade.php" method="POST"><label>Select Judge:</label>
<select name="judge_name" required>
<option value="">-- Select Judge --</option>
<?php $q=$conn->query("SELECT judge_name FROM judges"); while($j=$q->fetch_assoc()): ?>
<option value="<?= $j['judge_name'] ?>"><?= $j['judge_name'] ?></option>
<?php endwhile; ?></select><br><br><button>Continue</button></form></div></body></html>