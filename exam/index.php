<?php
require 'connect.php';

$sql = "SELECT * FROM exam_snacks ORDER BY snackID DESC";
$stmt = $pdo->query($sql);
$exam_snacks = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" type="text/css" href="style.css">
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>
		<h1>Exan_Snacks</h1>
	</title>
</head>
<body>

	<div class="container">
	    <h1>Snacks</h1>
	    <a href="add.php" class="btn">Add Snacks</a>

	    <table>
	        <tr>
	            <th>snackID</th>
	            <th>snackName</th>
	            <th>price</th>
	        </tr>

	        <?php if (empty($exam_snacks)): ?>
	            <tr> <td colspan="7">No psnacks found.</td> </tr>

	        <?php endif; ?>
	        <?php foreach ($exam_snacks as $exam_snack): ?>

	        <tr>
	            <td> <?= htmlspecialchars($exam_snack['snackID']) ?> </td>
	            <td> <?= htmlspecialchars($exam_snack['snackName']) ?> </td>
	            <td> Rs. <?= htmlspecialchars($exam_snack['price']) ?> </td>
	        </tr>
	          <?php endforeach; ?>
	    </table>    
	</div>    

</body>
</html>
