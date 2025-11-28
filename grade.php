<?php if(!isset($_POST['judge_name'])){ header("Location: login.php"); exit;} $judge=$_POST['judge_name']; ?>
<!DOCTYPE html><html><head><link rel="stylesheet" href="css/style.css"><title>Grading</title>
<script>
function validateForm(){
 let rows=["req","tools","oral","team"];
 for(let r of rows){
  let d=document.querySelector(`[name=${r}_dev]`).value;
  let a=document.querySelector(`[name=${r}_acc]`).value;
  if(d && a){ alert("Choose only one per row."); return false; }
  if(!d && !a){ alert("Each row needs a grade."); return false; }
 }
 return true;
}
</script></head><body>
<div class="container"><h2>Computer Science Project</h2><h3>Judge: <?= $judge ?></h3>
<form action="submit.php" method="POST" onsubmit="return validateForm();">
<input type="hidden" name="judge_name" value="<?= $judge ?>">
<label>Group Members:</label><input type="text" name="group_members" required>
<label>Group Number:</label><input type="text" name="group_number" required>
<label>Project Title:</label><input type="text" name="project_title" required>
<table>
<tr><th>Criteria</th><th>Developing</th><th>Accomplished</th></tr>
<tr><td>Requirements</td><td><input type="number" name="req_dev" min="0" max="10"></td><td><input type="number" name="req_acc" min="11" max="15"></td></tr>
<tr><td>Tools</td><td><input type="number" name="tools_dev" min="0" max="10"></td><td><input type="number" name="tools_acc" min="11" max="15"></td></tr>
<tr><td>Oral</td><td><input type="number" name="oral_dev" min="0" max="10"></td><td><input type="number" name="oral_acc" min="11" max="15"></td></tr>
<tr><td>Teamwork</td><td><input type="number" name="team_dev" min="0" max="10"></td><td><input type="number" name="team_acc" min="11" max="15"></td></tr>
</table>
<label>Comments:</label><textarea name="comments"></textarea>
<button type="submit">Submit</button></form></div></body></html>