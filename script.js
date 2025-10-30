/**
 * script.js - Validação de Formulários e Interatividade Visual
 *
 * Requisitos:
 * - Validação de formulários antes do envio.
 * - Interação visual (ex: mensagens dinâmicas).
 */

document.addEventListener('DOMContentLoaded', function() {
    // ------------------------------------------------------------------
    // 1. Validação de Formulário (index.php e editar.php)
    // ------------------------------------------------------------------
    const formCadastro = document.getElementById('form-cadastro');
    const formEdicao = document.getElementById('form-edicao');

    if (formCadastro) {
        formCadastro.addEventListener('submit', function(event) {
            if (!validarFormulario(formCadastro)) {
                event.preventDefault(); // Impede o envio se a validação falhar
            }
        });
    }

    if (formEdicao) {
        formEdicao.addEventListener('submit', function(event) {
            if (!validarFormulario(formEdicao)) {
                event.preventDefault(); // Impede o envio se a validação falhar
            }
        });
    }

    function validarFormulario(form) {
        let isValid = true;
        
        // Validação do campo Nome
        const nome = form.querySelector('#nome');
        if (nome && nome.value.trim() === '') {
            alert('Por favor, preencha o campo Nome.');
            nome.focus();
            isValid = false;
            return isValid;
        }

        // Validação do campo E-mail
        const email = form.querySelector('#email');
        if (email && (email.value.trim() === '' || !validarEmail(email.value))) {
            alert('Por favor, insira um E-mail válido.');
            email.focus();
            isValid = false;
            return isValid;
        }

        // Validação do campo Telefone (Opcional, mas se preenchido, deve ter um formato básico)
        const telefone = form.querySelector('#telefone');
        if (telefone && telefone.value.trim() !== '' && !validarTelefone(telefone.value)) {
            alert('Por favor, insira um Telefone válido (apenas números, mínimo 8 dígitos).');
            telefone.focus();
            isValid = false;
            return isValid;
        }

        return isValid;
    }

    function validarEmail(email) {
        // Regex simples para validação de e-mail
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(String(email).toLowerCase());
    }

    function validarTelefone(telefone) {
        // Regex para validar telefone (apenas números, mínimo 8 dígitos)
        const re = /^\d{8,}$/;
        return re.test(String(telefone).replace(/\D/g, '')); // Remove caracteres não-dígitos antes de testar
    }


    // ------------------------------------------------------------------
    // 2. Interatividade Visual: Mensagens Dinâmicas (Fade Out)
    // ------------------------------------------------------------------
    const mensagens = document.querySelectorAll('.mensagem');
    
    mensagens.forEach(function(mensagem) {
        // Faz a mensagem desaparecer após 5 segundos
        setTimeout(function() {
            mensagem.style.opacity = '0';
            mensagem.style.transition = 'opacity 1s ease-out';
            
            // Remove o elemento do DOM após a transição
            setTimeout(function() {
                mensagem.remove();
            }, 1000); 
        }, 5000);
    });
});
