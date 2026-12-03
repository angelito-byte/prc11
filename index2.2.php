
<?php

$host = "localhost";

try {
    // Conexión a la base de datos
    $pdo = new PDO(
        "mysql:host=$host;dbname=practicas;charset=utf8mb4",
        "root",
        ""
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. INSERTAR CLIENTE
    $sqlInsert = "INSERT INTO clientes (cliente_id, nombre_completo, telefono, email)
                  VALUES (:id, :nombre, :telefono, :email)";

    $stmt = $pdo->prepare($sqlInsert);

    $stmt->execute([
        ":id" => 500,
        ":nombre" => "Natalia Avila",
        ":telefono" => "55554",
        ":email" => "Nate@email.com"
    ]);

    $idCreado = 500;

    echo "1. Insertado Cliente Id: $idCreado <br>";

    // 2. ACTUALIZAR TELEFONO
    $sqlUpdate = "UPDATE clientes
                  SET telefono = :telefono
                  WHERE cliente_id = :id";

    $stmt = $pdo->prepare($sqlUpdate);

    $stmt->execute([
        ":telefono" => "55556",
        ":id" => $idCreado
    ]);

    echo "2. Actualizado Telefono del cliente Id: $idCreado <br>";

    // 3. CONSULTAR CLIENTE
    $sqlSelect = "SELECT * FROM clientes WHERE cliente_id = :id";

    $stmt = $pdo->prepare($sqlSelect);

    $stmt->execute([
        ":id" => $idCreado
    ]);

    $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

    echo "3. Datos del cliente:<br>";

    echo "<pre>";
    print_r($cliente);
    echo "</pre>";

    // 4. ELIMINAR CLIENTE (OPCIONAL)
    /*
    $sqlDelete = "DELETE FROM clientes WHERE cliente_id = :id";

    $stmt = $pdo->prepare($sqlDelete);

    $stmt->execute([
        ":id" => $idCreado
    ]);

    echo "4. Eliminado Id: $idCreado <br>";
    */

} catch (PDOException $e) {

    echo "Error en BD: " . $e->getMessage();

}
?>
