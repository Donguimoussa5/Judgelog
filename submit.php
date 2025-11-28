<?php include "includes/db.php";
function pick($d,$a){return ($d!=="")?$d:$a;}
$req=pick($_POST['req_dev'],$_POST['req_acc']);
$tools=pick($_POST['tools_dev'],$_POST['tools_acc']);
$oral=pick($_POST['oral_dev'],$_POST['oral_acc']);
$team=pick($_POST['team_dev'],$_POST['team_acc']);
$total=$req+$tools+$oral+$team;
$stmt=$conn->prepare("INSERT INTO grades (judge_name,group_members,group_number,project_title,req_grade,tools_grade,oral_grade,team_grade,total,comments) VALUES (?,?,?,?,?,?,?,?,?,?)");
$stmt->bind_param("ssssiiiiis",$_POST['judge_name'],$_POST['group_members'],$_POST['group_number'],$_POST['project_title'],$req,$tools,$oral,$team,$total,$_POST['comments']);
$stmt->execute(); $stmt->close();
?>
<!DOCTYPE html><html><head><link rel="stylesheet" href="css/style.css"><title>Submitted</title></head>
<body><div class="container"><h2>Submitted</h2><p>Total Score: <?= $total ?></p>
<a href="login.php"><button>Back</button></a></div></body></html>