<?php
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id_pesquisa'];
$inicio = $data['data_inicio'];
$termino = $data['data_termino'];

$sql = "INSERT INTO Pesquisa (id_pesquisa, data_inicio, data_termino) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iss", $id, $inicio, $termino);

if ($stmt->execute()) {
    echo json_encode(["message" => "Pesquisa cadastrada com sucesso!"]);
} else {
    echo json_encode(["error" => $stmt->error]);
}
?>