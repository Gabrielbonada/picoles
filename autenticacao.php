<?php
session_start();

include 'db_config.php';

// Inicia a sessão (já estava na linha 2)
// session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = $_POST['email'];
    $senhadigitada = $_POST['senha'];
    // O perfil escolhido no formulário não é usado na lógica de autenticação,
// pois o perfil correto deve vir do banco de dados.
// Manter a variável apenas para referência, mas não usá-la para decisão.
$tipodecolaboradorescolhido = $_POST['colaborador'] ?? '';

    $stmt = $conn->prepare("SELECT senha, tipodecolaborador FROM cadastros WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows == 1) {

        $row = $resultado->fetch_assoc();
        $senhaDoBanco = $row["senha"];
        $perfilDoBanco = $row["tipodecolaborador"];

        // Verifica a senha
        if (password_verify($senhadigitada, $senhaDoBanco)) {

            // Salvar sessão
            $_SESSION['usuario_email'] = $email;
            $_SESSION['usuario_perfil'] = $perfilDoBanco;

            // Redirecionamento baseado no perfil
            if ($perfilDoBanco === "admin") {
                header("Location: indexadm.html");
                exit();
            } elseif ($perfilDoBanco === "venda") {
                header("Location: indexvendedor.html");
                exit();
            } elseif ($perfilDoBanco === "logistica") {
                header("Location: indexlogistica.html");
                exit();
            } elseif ($perfilDoBanco === "usuario_producao") {
                header("Location: indexusuario.html");
                exit();
            } else {
                // Caso o perfil exista no banco mas não esteja mapeado
                echo "Perfil de colaborador não mapeado: " . $perfilDoBanco;
            }

        } else {
            echo "Senha incorreta.";
        }

    } else {
        echo "Usuário não encontrado.";
    }

    $stmt->close();
}

$conn->close();
?>
