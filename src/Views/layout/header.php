<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Resgate</title>

    <link rel="stylesheet" href="/assets/css/style.css">

    <!-- ÍCONES -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

</head>
<body>

    <nav>
    <a href="/">Início</a>
    <a href="/animal/listar">Animais para Adoção</a>

    <?php if(isset($_SESSION['usuario_id'])): ?>
        <?php if($_SESSION['usuario_tipo'] === 'admin'): ?>
            <a href="/dashboard">Usuários</a>
        <?php endif; ?>

        <span class="user-info">
            Olá, <?= $_SESSION['usuario_nome'] ?> (<?= $_SESSION['usuario_tipo'] ?>)
        </span>
        
        <a href="/logout" class="btn-sair">Sair</a>
    <?php else: ?>
        <a href="/login">Entrar</a>
        <a href="/usuario/create">Cadastrar-se</a>
    <?php endif; ?>
    
    <a href="/sobre">Sobre nós</a>
</nav>
