<?php require_once __DIR__ . '/layout/header.php'; ?>

<div class="form-container">

    <h2> Login</h2>

    <form action="/login" method="POST">

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="Digite seu email">
        </div>

        <div class="form-group">
            <label>Senha</label>
            <input type="password" name="senha" placeholder="Digite sua senha">
        </div>

        <button type="submit" class="btn-submit">Entrar</button>

    </form>

</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>