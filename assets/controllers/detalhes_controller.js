import { Controller } from '@hotwired/stimulus';

const rotulos = {
    andamento: 'Em andamento',	
    aguardando: 'Aguardando ato',
    baixado: 'Baixado',
};

export default class extends Controller {
    static targets = ['numero', 'partes', 'classe', 'situacao', 'distribuicao', 'timeline', 'estrela'];

    connect() {
        this.aoAbrir = this.aoAbrir.bind(this);
        this.element.addEventListener('shown.bs.offcanvas', this.aoAbrir);
    }

    disconnect() {
        this.element.removeEventListener('shown.bs.offcanvas', this.aoAbrir);
    }

    aoAbrir() {
        const origem = event.relatedTarget;
        const id = Number(origem?.dataset.processoId);
        const processo = this.lista().find((item) => item.id === id);
        if (!processo) {
            return;
        }
        this.numeroTarget.textContent = processo.numero;
        this.classeTarget.textContent = processo.classe;
        this.partesTarget.innerHTML = `${this.escapar(processo.parte_a)} <span class="text-secondary">x</span> ${this.escapar(processo.parte_b)}`;
        this.distribuicaoTarget.textContent = processo.distribuicao;

        const chave = processo.situacao;
        this.situacaoTarget.innerHTML = `<span class="badge rounded-pill badge-situacao badge-situacao--${chave}">${rotulos[chave] ?? chave}</span>`;

        this.timelineTarget.innerHTML = processo.movimentacoes.map((mov, indice) => `
            <li class="pj-timeline-item${indice === 0 ? ' is-latest' : ''}">
                <div class="fw-semibold">${this.escapar(mov.tipo)}</div>
                <div class="small text-secondary">${this.escapar(mov.quando)}</div>
                <div class="small text-secondary">${this.escapar(mov.descricao)}</div>
            </li>
        `).join('');

        this.prepararEstrela(processo);
    }

    prepararEstrela(processo) {
        const modelo = document.querySelector(`[data-favorito-id-value="${processo.id}"]`);
        const ativo = modelo
            ? modelo.dataset.favoritoAtivoValue === 'true'
            : false;
        
        this.estrelaTarget.dataset.favoritoIdValue = String(processo.id);
        this.estrelaTarget.dataset.favoritoUrlValue = modelo?.dataset.favoritoUrlValue ?? '';
        this.estrelaTarget.dataset.favoritoTokenValue = modelo?.dataset.favoritoTokenValue ?? '';
        this.estrelaTarget.dataset.favoritoAtivoValue = ativo ? 'true' : 'false';
        this.estrelaTarget.classList.toggle('pj-favorito', ativo);
        this.estrelaTarget.classList.toggle('text-secondary', !ativo);
        this.estrelaTarget.setAttribute('aria-label', ativo ? 'Remover dos favoritos' : 'Adicionar aos favoritos');

        const icone = this.estrelaTarget.querySelector('i');
        if (icone) {
            icone.classList.toggle('bi-star', !ativo);
            icone.classList.toggle('bi-star-fill', ativo);
        }
    }

    lista() {
        const bloco = document.getElementById('processos-json');
        return bloco ? JSON.parse(bloco.textContent) : [];
    }

    escapar(texto) {
        return String(texto ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;');
    }
}