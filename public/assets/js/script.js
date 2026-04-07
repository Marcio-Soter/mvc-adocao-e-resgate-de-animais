
//Mensagem de erro com efeito:
setTimeout(() => {
    const msg = document.getElementById('erro-admin');
    if(msg){
        msg.style.opacity = '0';
    }
}, 2000);

setTimeout(() => {
    const msg = document.getElementById('erro-admin');
    if(msg){
        msg.remove();
    }
}, 4000);



//Mensagem rotativa



//Cadastro de animais
document.addEventListener('DOMContentLoaded', () => {
    const titulo = document.querySelector('#cadastrar-animal');
    
       if (titulo) {
        const frases = [
            "Ajude um animalzinho a encontrar um lar",
            "Eles precisam de nós"
            
        ];

        let indice = 0;

        setInterval(() => {
            indice = (indice + 1) % frases.length;
            titulo.textContent = frases[indice];
        }, 2000);
    }
});

//================================


document.addEventListener('DOMContentLoaded', () => {
    const titulo = document.querySelector('#titulo-sucam');
    
    if (titulo) {
        const frases = [
            "Seu novo amiguinho te espera",
            "Adoção: um ato de responsabilidade",
            "Visite-nos no Jardim Acácia"
        ];

        let indice = 0;

        setInterval(() => {
            // Fade out
            titulo.style.opacity = 0;

            setTimeout(() => {
                // Troca o texto
                indice = (indice + 1) % frases.length;
                titulo.textContent = frases[indice];

                // Fade in
                titulo.style.opacity = 1;
            }, 500); // tempo do fade (igual ao CSS)
            
        }, 2000);
    }
});




