
<?php
$dns = "mysql:host=localhost;dbname=practicas;charset=utf8mb4";
$usuario = "root";
$password = "";
try {
$PDO = new PDO($dns, $usuario, $password, [
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC ]);
$stmt = $PDO->query("SELECT * FROM clientes");
$clientes = $stmt->fetchAll();
foreach ($clientes as $cliente) {
echo $cliente["cliente_id"] . " - " . $cliente["nombre_completo"] . "<br>";
}
} catch (PDOException $e) {
echo "Error de conexión: " . $e->getMessage();
}
?>
