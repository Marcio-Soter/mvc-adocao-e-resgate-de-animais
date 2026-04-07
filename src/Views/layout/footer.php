<!-- <footer style="margin-top:50px; text-align:center;">
    <p>© <?= date('Y') ?> Sistema de Resgate de Animais</p>
</footer> -->

<footer class="footer" style="margin-top:50px; text-align:center;">
    <p>© <?= date('Y') ?> Adoção e Resgate | Desenvolvido por <strong>Marcio Vieira</strong></p>
</footer>



<?php if(isset($_SESSION['erro'])): ?>
    <p class="erro-admin"><?= $_SESSION['erro'] ?></p>
    <?php unset($_SESSION['erro']); ?>
<?php endif; ?>

<script src="/assets/js/script.js"></script>



</body>
</html>