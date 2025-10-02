<?php
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);
$id_formulario = $data['id_formulario'];
$id_pesquisa = $data['id_pesquisa'];
$cpf = $data['cpf'];
$data_preenchimento = $data['data_preenchimento'];

$sql = "INSERT INTO Formulario (id_formulario, id_pesquisa, cpf, data_preenchimento) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iiss", $id_formulario, $id_pesquisa, $cpf, $data_preenchimento);

if ($stmt->execute()) {
    echo json_encode(["message" => "Formulário registrado com sucesso!"]);
} else {
    echo json_encode(["error" => $stmt->error]);
}
?>