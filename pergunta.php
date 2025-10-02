<?php
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);
$id_pesquisa = $data['id_pesquisa'];
$numero = $data['numero'];
$enunciado = $data['enunciado'];

$sql = "INSERT INTO Pergunta (id_pesquisa, numero, enunciado) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iis", $id_pesquisa, $numero, $enunciado);

if ($stmt->execute()) {
    echo json_encode(["message" => "Pergunta cadastrada com sucesso!"]);
} else {
    echo json_encode(["error" => $stmt->error]);
}
?>