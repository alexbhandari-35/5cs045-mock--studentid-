<?php
require 'connect.php';

 $stmt =$pdo->query('SELECT * FROM exam_pets ORDER BY petID');
 $pets =$stmt->fetchall();
?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>PETS</title>
</head>
<body>
	<h1>Pets</h1>
	<a href="add.php">Add pets</a>
	<table border="1">
	  <tr>
	    <th>Pet ID</th>
	    <th>Pet Name</th>
	    <th>Species</th>
	  </tr>
	  <tr>
	  <?php foreach($pets as $pet): ?>
	    <td><?=(int)($pet['petID'])?></td>
	    <td><?=htmlspecialchars($pet['petName'])?></td>
	    <td><?=htmlspecialchars($pet['species'])?></td>
	  </tr>
	<?php endforeach;?>
</table>

</body>
</html>
<?php
require 'connect.php';

