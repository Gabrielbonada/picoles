<?php
session_start();

// Define a função para verificar a sessão e o perfil
function check_session($required_profile = null) {
    if (!isset($_SESSION['usuario_email']) || !isset($_SESSION['usuario_perfil'])) {
        // Se não estiver logado, redireciona para a página de login
        header("Location: cadastro.html");
        exit();
    }

    if ($required_profile && $_SESSION['usuario_perfil'] !== $required_profile) {
        // Se o perfil não for o esperado, redireciona para a página de login
        // Isso impede que um usuário logado em um perfil acesse a página de outro perfil
        // e evita loops de redirecionamento.
        header("Location: cadastro.html?error=unauthorized");
        exit();
    }
}
?>
