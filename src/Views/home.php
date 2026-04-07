<?php require_once __DIR__ . '/layout/header.php'; ?>


<div class="container-home">
    <div class="dog">
        <img src="uploads/dog-ascening.png" alt="">
    </div>

    <h1>🐾 Adoção e Resgate de Animais</h1>
    <p class="subtitulo">Ajude a salvar vidas. Encontre, cadastre e adote animais.</p>
    

    <div class="cards">

        <a href="/animal/listar" class="card">
            <h3> Ver Animais</h3>
            <p>Veja todos os animais disponíveis para adoção</p>
        </a>

        <a href="/animal/create" class="card">
            <h3> Cadastrar Animal</h3>
            <p>Registre um novo animal resgatado</p>
        </a>

        <?php if(isset($_SESSION['usuario_tipo']) && $_SESSION['usuario_tipo'] === 'admin'): ?>
            <a href="/dashboard" class="card admin">
                <h3> Dashboard</h3>
                <p>Gerencie usuários e sistema</p>
            </a>
        <?php endif; ?>

    </div>

</div>

</div>
<div class="info-destaque-1">

    <div class="info-img">
        <img src="/uploads/ebenezer-1.jpeg" alt="Animais">
    </div>

    <div class="info-img-1">
        <img src="/uploads/balao-de-dialogo.png" alt="Animais">
    </div>

    <div class="info-text">
        <h2>Seu novo amiguinho te espera</h2>

        <p>
            Adoção é um ato de responsabilidade e amor. Aqui, conectamos 
            protetores e adotantes para garantir que nenhum animal fique sem abrigo.
        </p>

        <p>
            Navegue pela nossa lista, conheça os perfis e descubra a conexão 
            especial que só um animal de estimação pode proporcionar.
        </p>

        <a href="/animal/listar" class="btn-main">
           Quero adotar agora
        </a>
    </div>

</div>

<div class="info-destaque-2">


     <div class="info-text">
        <h2>Amor não tem cor, nem superstição</h2>

        <p>
            Infelizmente, gatos pretos ainda são alvo de agressões e abandono devido a crenças antigas e sem sentido. 
            
        </p>


        <a href="/animal/listar" class="btn-main">
           Proteger um amiguinho
        </a>
    </div>

    <div class="info-img">
        <img src="/uploads/black-cat.png" alt="Animais">
    </div>

   
    <div class="info-text">
        <h2>Gato preto é sinal de sorte e amor</h2>

        <p>
           Por trás de cada gato preto existe um ser dócil que, muitas vezes, vive com medo do que a ignorância humana pode fazer. 
        </p>


        <a href="/animal/listar" class="btn-main">
           Quero adotar agora
        </a>
    </div>
   

</div>


<div class="info-destaque">

    <div class="info-img">
        <img src="/uploads/dog&cat.jpeg" alt="Animais">
    </div>

    <div class="info-text">
        <h2>Onde grandes histórias de amizade começam</h2>

        <p>
            Nosso objetivo é facilitar o resgate e a adoção de animais,
            conectando pessoas dispostas a ajudar animais que precisam de um novo lar.
        </p>

        <p>
            Aqui você pode cadastrar animais, visualizar os disponíveis e contribuir
            diretamente para uma causa importante.
        </p>

        <a href="/animal/listar" class="btn-main">
            Ver animais disponíveis
        </a>
    </div>

</div>

<div class="info-destaque-1">

    <div class="info-img">
        <img src="/uploads/gatos-fundacao.jpg" alt="Animais">
    </div>


    <div class="info-text">
        <h2 id="titulo-sucam">Gatinhos da FNS (SUCAM) buscam um lar</h2>

        <p>
           Atualmente, a Fundação Nacional de Saúde (SUCAM) acolhe um grande número de gatos que são constantemente abandonados na unidade. Devido à alta rotatividade e à quantidade de animais, muitos deles ainda não foram cadastrados em nossa lista online. </p>

        <p>
           Se você deseja adotar, a melhor forma de conhecer todos os nossos amiguinhos disponíveis é <br>vê-los de perto!<br>
         
        <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100 my-6">
    <h3 class="text-xl font-bold text-gray-800 mb-2 italic">Onde nos encontrar:</h3>
    <p class="text-gray-600 mb-4">
        A Unidade da SUCAM onde os gatinhos estão localiza-se no Jardim Acácia. 
        Podes vir visitar-nos no endereço abaixo:
    </p>
    
    <div class="flex flex-col md:flex-row items-center justify-between bg-gray-50 p-4 rounded-lg">
        <address class="not-italic text-gray-700 mb-4 md:mb-0">
            <strong>Rua Saturno, 57</strong><br>
            Jardim Acácia, Feira de Santana - BA
        </address>
        
        <a href="https://www.google.com/maps/dir/?api=1&destination=Rua+Saturno+57+Jardim+Acacia+Feira+de+Santana+BA" 
           target="_blank" 
           class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition duration-300 shadow-lg flex items-center">
            <span class="mr-2"></span> Ver no Mapa / Como Chegar
        </a>
    </div>
</div>  

    </div>

</div>

<h2 style="color: #0924ba; margin-top: 100px;">
        Mude o destino de um animal resgatado. Adote.
</h2>

<div class="secao-final">
    <img src="/uploads/abandono.jpg" alt="">
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>