
<?php require_once __DIR__ . '/layout/header.php'; ?>

<div class="editar-usuario">

    <h2>Editar Usuário</h2>

        <form action="/usuario/atualizar" method="POST">

            <input type="hidden" name="id" value="<?= $usuario['id'] ?>">

            <input type="text" name="nome" value="<?= $usuario['nome'] ?>" required>

            <input type="email" name="email" value="<?= $usuario['email'] ?>" required>

            <button type="submit">Salvar</button>

            <a href="/dashboard">Voltar</a>
        </form>
</div>