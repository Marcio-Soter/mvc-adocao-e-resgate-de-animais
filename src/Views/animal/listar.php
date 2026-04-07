<?php require_once __DIR__ . '/../layout/header.php' ?>

<h2>Lista de Animais</h2>

<div class="btn-listar">
    <a href="/" class="btn-voltar">
        <button>Voltar para o início</button>
    </a><br>

    <a href="/animal/create">
        <button>Cadastrar novo</button>
    </a>
</div>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Espécie</th>
        <th>Idade</th>
        <th>Sexo</th>
        <th>Descrição</th>
        <th>Status</th>
        <th>Ações</th>
        <th>Foto</th>
    </tr>

    <?php foreach($animais as $a): ?>
    <tr>
        <td><?= $a['id'] ?></td>
        <td><?= $a['especie'] ?></td>
        <td><?= $a['idade'] ?></td>
        <td><?= $a['sexo'] ?></td>
        <td><?= $a['descricao'] ?></td>

        <!-- STATUS -->
        <td>
            <?php if($a['adotado'] == 'sim'): ?>
                <span class="status-adotado">Adotado 🏠</span>
            <?php else: ?>
                <span class="status-disponivel">Disponível 🐾</span>
            <?php endif; ?>
        </td>

        <!-- AÇÕES -->
        <td>
            <?php if(isset($_SESSION['usuario_tipo']) && $_SESSION['usuario_tipo'] == 'admin'): ?>

                <!-- ADOTAR -->
                <?php if($a['adotado'] == 'nao'): ?>
                    <form action="/animal/adotar" method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?= $a['id'] ?>">
                        <button type="submit"></button>
                    </form>
                <?php else: ?>
                    <span>✔</span>
                <?php endif; ?>

                

                <!-- EDITAR -->
                <a href="/animal/editar?id=<?= $a['id'] ?>">
                    <button>Editar</button>
                </a>

                

                <!-- DELETAR -->
                <form action="/animal/deletar" method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $a['id'] ?>">
                    <button type="submit" onclick="return confirm('Tem certeza?')">Deletar</button>
                </form>

            <?php else: ?>
                <span style="color: gray;">Somente admin</span>
            <?php endif; ?>
        </td>

        <!-- FOTO -->
        <td>
            <?php if(!empty($a['foto'])): ?>
                <img src="/uploads/<?= $a['foto'] ?>" width="80">
            <?php else: ?>
                Sem foto
            <?php endif; ?>
        </td>

    </tr>
    <?php endforeach; ?>

</table>

<?php require_once __DIR__ . '/../layout/footer.php' ?>