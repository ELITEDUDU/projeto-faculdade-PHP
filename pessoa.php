<?php
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);
$cpf = $data['cpf'];
$nome = $data['nome'];
$endereco = $data['endereco'];
$telefone = $data['telefone'];
$email = $data['email'];

$sql = "INSERT INTO Pessoa (cpf, nome, endereco, telefone, email) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss", $cpf, $nome, $endereco, $telefone, $email);

if ($stmt->execute()) {
    echo json_encode(["message" => "Pessoa cadastrada com sucesso!"]);
} else {
    echo json_encode(["error" => $stmt->error]);
}
?>