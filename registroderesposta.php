<?php
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);
$id_formulario = $data['id_formulario'];
$id_pergunta = $data['id_pergunta'];
$conteudo = $data['conteudo'];

$sql = "INSERT INTO Resposta (id_formulario, id_pergunta, conteudo) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iis", $id_formulario, $id_pergunta, $conteudo);

if ($stmt->execute()) {
    echo json_encode(["message" => "Resposta registrada com sucesso!"]);
} else {
    echo json_encode(["error" => $stmt->error]);
}
?>