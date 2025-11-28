<?php
include 'db_config.php';

// Tenta criar a tabela 'cadastros' se ela não existir
$sql = "CREATE TABLE IF NOT EXISTS cadastros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    tipodecolaborador ENUM('admin', 'venda', 'logistica', 'usuario_producao') NOT NULL,
    data DATE NOT NULL,
    hora TIME NOT NULL
);";

if ($conn->query($sql) === TRUE) {
    echo "Tabela 'cadastros' criada com sucesso ou já existe.<br>";
} else {
    echo "Erro ao criar tabela: " . $conn->error . "<br>";
}

// Tenta inserir um usuário administrador inicial (apenas se o email não existir)
$admin_email = 'admin@fabrica.com';
$admin_senha_plana = 'admin123';
$admin_senha_hash = password_hash($admin_senha_plana, PASSWORD_DEFAULT);
$admin_nome = 'Administrador';
$admin_perfil = 'admin';
$data = date('Y-m-d');
$hora = date('H:i:s');

$check_stmt = $conn->prepare("SELECT id FROM cadastros WHERE email = ?");
$check_stmt->bind_param("s", $admin_email);
$check_stmt->execute();
$check_stmt->store_result();

if ($check_stmt->num_rows == 0) {
    $insert_stmt = $conn->prepare("INSERT INTO cadastros (nome, email, senha, tipodecolaborador, `data`, `hora`) VALUES (?, ?, ?, ?, ?, ?)");
    $insert_stmt->bind_param("ssssss", $admin_nome, $admin_email, $admin_senha_hash, $admin_perfil, $data, $hora);
    
    if ($insert_stmt->execute()) {
        echo "Usuário administrador inicial ('admin@fabrica.com', senha: 'admin123') inserido com sucesso.<br>";
    } else {
        echo "Erro ao inserir usuário administrador: " . $insert_stmt->error . "<br>";
    }
    $insert_stmt->close();
} else {
    echo "Usuário administrador já existe.<br>";
}

$check_stmt->close();
$conn->close();
?>
