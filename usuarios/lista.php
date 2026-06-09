<?php
include("../DB/conexion.php");

$sql = "SELECT * FROM usuarios";
$result = $pdo->query($sql);
$usuarios = $result->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table>
        <?php foreach($usuarios as $u): ?>
            <tr>
            <td><?= $u["nombre"] ?></td>
            <td><?= $u["email"] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>