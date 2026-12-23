<?php
require_once 'connect.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $snackName = trim($_POST['name']);
    $price = trim($_POST['price']);
    

    if ($name === '' || $price === '') {

        $error = 'All fields are required.';

    } elseif (!is_numeric($price) || $price < 0) {

        $error = 'Please enter a valid price.';

    } 
     else {

        $sql = "INSERT INTO exam_snacks
                (name, price,)
                VALUES
                (:name, :price,)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'name' => $name,
            'price' => $price,
        ]);

        header('Location: index.php');
        exit;

    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Snacks</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Add snacks</h1>
<form method="POST" class="snacks-form">

    <p class="error"> <?= htmlspecialchars($error) ?> </p>
   
    <label for="name">snackName</label>
    <input type="text"
           id="name"
           name="name"
           placeholder="Enter snacks name"
           maxlength="100"
           required>

    <label for="price">price</label>
    <input type="number"
           id="price"
           name="price"
           placeholder="Enter price"
           step="0.01"
           min="0"
           max="99999999.99"
           required>

    <button type="submit">Add Snacks</button>
    <a href="index.php">Back to Home</a>

</form>
</body>
</html>

