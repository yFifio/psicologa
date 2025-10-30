<?php

function checkAuth($tipoRequerido) {
  // Verifica se o usuário está logado E se é do tipo correto
  if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== $tipoRequerido) {
    // Se não estiver autenticado, redireciona para a página de login e encerra o script.
    header("Location: index.php?page=login");
    exit;
  }
}