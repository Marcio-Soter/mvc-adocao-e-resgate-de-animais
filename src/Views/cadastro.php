<?php require_once __DIR__ . '/layout/header.php'; ?>

<div class="form-container">

    <h2> Criar Conta</h2>

    <form action="/usuario" method="POST">

        <div class="form-group">
            <label>Nome</label>
            <input type="text" name="nome" placeholder="Seu nome">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="Seu email">
        </div>

        <div class="form-group">
            <label>Senha</label>
            <input type="password" name="senha" placeholder="Crie uma senha">
        </div>

        <button type="submit" class="btn-submit">Cadastrar</button>

    </form>

</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>