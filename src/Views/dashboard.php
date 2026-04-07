
<?php require_once __DIR__ . '/layout/header.php' ?>

<h1>Dashboard do Admin</h1>

<div class="btn-adm">
    <a href="/">
        <button>
            Ir para pagina inicial
        </button>
    </a>
</div>

<h3>Usuários</h3>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Email</th>
        <th>Ações</th>
    </tr>

    <?php foreach($usuarios as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= $u['nome'] ?></td>
            <td><?= $u['email'] ?></td>
            
            <td>
                <a href="/usuario/editar?id=<?= $u['id'] ?>">
                    <button>Editar</button>
                </a>

                <form action="/usuario/deletar" method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $u['id'] ?>">
                    <button type="submit" onclick="return confirm('Tem certeza?')">
                        Deletar
                    </button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
        
    </table>
 
    
<?php require_once __DIR__ . '/layout/footer.php'; ?>
