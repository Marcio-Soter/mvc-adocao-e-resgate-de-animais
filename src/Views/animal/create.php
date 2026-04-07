<?php require_once __DIR__ . '/../layout/header.php' ?>

    <h2 id="cadastrar-animal"></h2>

<div class="form-container">

    <h2 > Cadastrar</h2>

    <form action="/animal/store" method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label>Espécie</label>
            <select name="especie">
                <option value="cachorro"> Cachorro</option>
                <option value="gato"> Gato</option>
                <option value="outro"> Outro</option>
            </select>
        </div>

        <div class="form-group">
            <label>Idade</label>
            <input type="number" name="idade" placeholder="Ex: 2">
        </div>

        <div class="form-group">
            <label>Sexo</label>
            <select name="sexo">
                <option value="macho">Macho</option>
                <option value="femea">Fêmea</option>
                <option value="desconhecido">Desconhecido</option>
            </select>
        </div>

        <div class="form-group">
            <label>Descrição</label>
            <textarea name="descricao" placeholder="Descreva o animal..."></textarea>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="adotado">
                <option value="nao">Disponível </option>
                <option value="sim">Adotado </option>
            </select>
        </div>

        <div class="form-group">
            <label>Foto</label>
            <input type="file" name="foto">
        </div>

        <button type="submit" class="btn-submit">Cadastrar</button>

    </form>

</div>

<?php require_once __DIR__ . '/../layout/footer.php' ?>