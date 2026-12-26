import './bootstrap';
import Swal from 'sweetalert2';

window.Swal = Swal;

// Funções para controle de Tema Claro/Escuro
window.toggleTheme = function () {
    const isLight = document.documentElement.classList.toggle('light');
    localStorage.setItem('theme', isLight ? 'light' : 'dark');
    updateThemeToggleButton();
};

window.updateThemeToggleButton = function () {
    const themeIcon = document.getElementById('theme-icon');
    if (themeIcon) {
        const isLight = document.documentElement.classList.contains('light');
        themeIcon.className = isLight ? 'fas fa-sun' : 'fas fa-moon';
    }
};

// Função para controle do Menu Mobile
window.toggleMobileMenu = function () {
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    if (sidebar && overlay) {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('open');
    }
};

// Inicialização e Interceptações
document.addEventListener('DOMContentLoaded', () => {
    // Atualizar o ícone do botão de tema na carga da página
    updateThemeToggleButton();

    // Interceptador global para caixas de confirmação de exclusão nativas (confirm)
    document.addEventListener('submit', function (e) {
        const form = e.target;
        
        // Se o formulário já foi confirmado pelo SweetAlert, permite o envio
        if (form.dataset.confirmed) {
            return;
        }

        // Buscar mensagem de confirmação no atributo onsubmit do formulário
        let confirmMsg = null;
        
        // Verifica se há um manipulador onsubmit inline que contém a chamada de confirm
        const onsubmitAttr = form.getAttribute('onsubmit');
        if (onsubmitAttr && onsubmitAttr.includes('confirm')) {
            // Extrair a string de dentro de confirm('...') ou confirm("...")
            const match = onsubmitAttr.match(/confirm\(['"](.*?)['"]\)/);
            if (match) {
                confirmMsg = match[1];
                // Remover o atributo onsubmit para evitar o confirm nativo ao reenviar
                form.removeAttribute('onsubmit');
            }
        }

        // Caso seja um formulário de exclusão (DELETE) sem mensagem extraída
        const isDelete = form.querySelector('input[name="_method"][value="DELETE"]');
        if (isDelete && !confirmMsg) {
            confirmMsg = 'Tem certeza que deseja excluir este registro permanentemente?';
        }

        if (confirmMsg) {
            e.preventDefault();

            Swal.fire({
                title: 'Confirmar ação?',
                text: confirmMsg,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#71717a',
                confirmButtonText: 'Sim, confirmar',
                cancelButtonText: 'Cancelar',
                background: '#18181b',
                color: '#f4f4f5'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.dataset.confirmed = 'true';
                    form.submit();
                } else if (onsubmitAttr) {
                    // Restaura o onsubmit original caso o usuário cancele
                    form.setAttribute('onsubmit', onsubmitAttr);
                }
            });
        }
    });
});
