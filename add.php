<?php
require 'connect.php';

$petname = '';
$speciess ='';
$error = ''

if($_SERVER["REQUEST_METHOD"] == "POST") {
  $petname = trim($_POST["petname"]);
  $speciess = trim($_POST["speciess"]);

  if($petname === ''){
  	$error = ('Pet name is required');
  }elseif ($speciess === '') {
  	$error = ('pet species is required');
  }elseif ($speciess != 'cat' || $speciess != 'dog'){
  	$error = ('pet speicess can only be dog, cat or other');
  }else{
  	$stmt = $pdo -> prepare('INSERT INTO exam_pets (petName, species) VALUES (?, ?)');
	$stmt -> execute([$petname,$speciess]);
  }
  header('location=index.php');
  exit();
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>add</title>
</head>
<body>
	<h1>ADD</h1>
	<?php if($error != ''):?>
		<p style="color: red;"><?= ($error)	?>
	<?php endif ?>
	<form method="post">
		Pet name :<input type="text" name="petname" value="<?=htmlspecialchars($petname)?>">

		Species :<input type="text" name="Speciess" value="<?=htmlspecialchars($speciess)?>">

		<input type="submit" value="Add">
		<a href="index.php">cancel</a>
	</form>

</body>
</html>