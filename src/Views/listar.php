
<?php require_once __DIR__ . '/layout/header.php'; ?>


<style>
    .catalogo {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }
    .card-aluno {
        border: 1px solid #ccc;
        border-radius: 10px;
        padding: 20px;
        width: 200px;
        text-align: center;
        box-shadow: 2px 2px 10px rgba(0,0,0,0.1);
    }
    .badge {
        font-size: 0.8em;
        padding: 5px;
        background: #e0e0e0;
        border-radius: 5px;
    }
</style>

<h1>Lista de Usuarios</h1>

<div class="catalogo">
    <?php foreach ($usuarios as $u): ?>
        <div class="card-aluno">
            <h3><?php echo $u['nome']; ?></h3>
            <p><?php echo $u['email']; ?></p>
            <span class="badge"><?php echo $u['tipo']; ?></span>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
