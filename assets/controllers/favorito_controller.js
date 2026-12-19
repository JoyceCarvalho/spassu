import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static values = {
        id: Number,
        url: String,
        token: String,
        ativo: Boolean,
    };

    async alternar(event) {
        event.preventDefault();
        const body = new FormData();
        body.append('_token', this.tokenValue);
        
        const resposta = await fetch(this.urlValue, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body,
        });

        if (!resposta.ok) {
            return;
        }

        const dados = await resposta.json();

        this.atualizarEstrelas(dados.id, dados.favorito);
        this.atualizarJson(dados.id, dados.favorito);
        if (!dados.favorito && window.location.pathname === '/favoritos') {
            this.removerDaLista(dados.id);
        }
    }

    atualizarEstrelas(id, ativo) {
        document.querySelectorAll(`[data-favorito-id-value="${id}"]`).forEach(botao => {
            botao.dataset.favoritoAtivoValue = ativo ? 'true' : 'false';
            botao.classList.toggle('pj-favorito', ativo);
            botao.classList.toggle('text-secondary', !ativo);
            botao.setAttribute('aria-label', ativo ? 'Remover dos favoritos' : 'Adicionar aos favoritos');

            const icone = botao.querySelector('i');
            if (icone) {
                icone.classList.toggle('bi-star', !ativo);
                icone.classList.toggle('bi-star-fill', ativo);
            }
        });
    }

    atualizarJson(id, ativo) {
        ['processos-json', 'processos-todos'].forEach((idBloco) => {
            const bloco = document.getElementById(idBloco);
            if (!bloco) {
                return;
            }
            const lista = JSON.parse(bloco.textContent);
            const processo = lista.find((item) => item.id === id);
            if (processo) {
                processo.favorito = ativo;
                bloco.textContent = JSON.stringify(lista);
            }
        });
    }

    removerDaLista(id) {
        document.querySelectorAll(`[data-favorito-id-value="${id}"]`).forEach(botao => {
            botao.closest('li')?.remove();
            botao.closest('tr')?.remove();
        });

        const restantes = document.querySelectorAll('tbody [data-favorito-id-value]').length;
        const contador = document.querySelector('[data-favoritos-contador]');
        if (contador) {
            contador.textContent = `${restantes} processos`;
        }

        if (restantes === 0) {
            window.location.reload();
        }
    }
}