
<?php

header("Content-Type: application/json; charset=UTF-8");

$host = "localhost";
$dbname = "practicas";
$user = "root";
$password = "";

try {

    // CONEXION
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // METODO HTTP
    $metodo = $_SERVER["REQUEST_METHOD"];

    // OBTENER DATOS JSON
    $datos = json_decode(file_get_contents("php://input"), true);

    switch ($metodo) {

        // GET: CONSULTAR CLIENTES
        case "GET":

            if (isset($_GET["id"])) {

                $sql = "SELECT * FROM clientes WHERE cliente_id = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([":id" => $_GET["id"]]);

                $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

            } else {

                $sql = "SELECT * FROM clientes";
                $stmt = $pdo->query($sql);

                $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }

            echo json_encode($resultado);
            break;


        // POST: INSERTAR CLIENTE
        case "POST":

            if (
                !isset($datos["nombre_completo"]) ||
                !isset($datos["telefono"]) ||
                !isset($datos["email"])
            ) {
                http_response_code(400);
                echo json_encode(["error" => "Faltan datos"]);
                break;
            }

            $sql = "INSERT INTO clientes
                    (nombre_completo, telefono, email)
                    VALUES (:nombre, :telefono, :email)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":nombre" => $datos["nombre_completo"],
                ":telefono" => $datos["telefono"],
                ":email" => $datos["email"]
            ]);

            http_response_code(201);

            echo json_encode([
                "mensaje" => "Cliente insertado correctamente",
                "id" => $pdo->lastInsertId()
            ]);

            break;


        // PUT: ACTUALIZAR CLIENTE
        case "PUT":

            if (
                !isset($datos["id"]) ||
                !isset($datos["telefono"])
            ) {
                http_response_code(400);
                echo json_encode(["error" => "Faltan datos"]);
                break;
            }

            $sql = "UPDATE clientes
                    SET telefono = :telefono
                    WHERE cliente_id = :id";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":telefono" => $datos["telefono"],
                ":id" => $datos["id"]
            ]);

            echo json_encode([
                "mensaje" => "Cliente actualizado correctamente"
            ]);

            break;


        // DELETE: ELIMINAR CLIENTE
        case "DELETE":

            if (!isset($datos["id"])) {
                http_response_code(400);
                echo json_encode(["error" => "Falta el ID"]);
                break;
            }

            $sql = "DELETE FROM clientes WHERE cliente_id = :id";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":id" => $datos["id"]
            ]);

            echo json_encode([
                "mensaje" => "Cliente eliminado correctamente"
            ]);

            break;


        default:

            http_response_code(405);

            echo json_encode([
                "error" => "Metodo no permitido"
            ]);

            break;
    }

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "error" => "Error en la base de datos"
    ]);

}
?>
