<?php require_once __DIR__ . '/../layout/header.php' ?>

<div class="form-container">

    <h2>🐾 Editar Animal</h2>

    <form action="/animal/atualizar" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?= $animal['id'] ?>">

        <div class="form-group">
            <label>Espécie</label>
            <select name="especie">
                <option value="cachorro" <?= $animal['especie'] == 'cachorro' ? 'selected' : '' ?>>Cachorro</option>
                <option value="gato" <?= $animal['especie'] == 'gato' ? 'selected' : '' ?>>Gato</option>
                <option value="outro" <?= $animal['especie'] == 'outro' ? 'selected' : '' ?>>Outro</option>
            </select>
        </div>

        <div class="form-group">
            <label>Idade</label>
            <input type="number" name="idade" value="<?= $animal['idade'] ?>" placeholder="Ex: 2">
        </div>

        <div class="form-group">
            <label>Sexo</label>
            <select name="sexo">
                <option value="macho" <?= $animal['sexo'] == 'macho' ? 'selected' : '' ?>>Macho</option>
                <option value="femea" <?= $animal['sexo'] == 'femea' ? 'selected' : '' ?>>Fêmea</option>
                <option value="desconhecido" <?= $animal['sexo'] == 'desconhecido' ? 'selected' : '' ?>>Desconhecido</option>
            </select>
        </div>

        <div class="form-group">
            <label>Descrição</label>
            <textarea name="descricao" placeholder="Descreva o animal..."><?= htmlspecialchars($animal['descricao']) ?></textarea>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="adotado">
                <option value="nao" <?= $animal['adotado'] == 'nao' ? 'selected' : '' ?>>Disponível</option>
                <option value="sim" <?= $animal['adotado'] == 'sim' ? 'selected' : '' ?>>Adotado</option>
            </select>
        </div>

        <div class="form-group">
            <label>Foto (deixe vazio para manter a atual)</label>
            <input type="file" name="foto">
        </div>

        <button type="submit" class="btn-submit">Atualizar</button>

    </form>

</div>

<?php require_once __DIR__ . '/../layout/footer.php' ?>