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
        this.aoTeclar = this.aoTeclar.bind(this);
        this.aoFechar = this.aoFechar.bind(this);
        this.element.addEventListener('shown.bs.offcanvas', this.aoAbrir);
        this.element.addEventListener('hidden.bs.offcanvas', this.aoFechar);
        document.addEventListener('keydown', this.aoTeclar);
    }

    disconnect() {
        this.element.removeEventListener('shown.bs.offcanvas', this.aoAbrir);
        this.element.removeEventListener('hidden.bs.offcanvas', this.aoFechar);
        document.removeEventListener('keydown', this.aoTeclar);
    }

    aoAbrir(event) {
        this.gatilho = event.relatedTarget;
        const origem = event.relatedTarget;
        const id = Number(origem?.dataset.processoId);
        const processo = this.lista().find((item) => item.id === id);
        if (!processo) {
            return;
        }

        this.numeroTarget.textContent = processo.numero ?? '';
        this.classeTarget.textContent = processo.classe ?? '';
        this.distribuicaoTarget.textContent = processo.distribuicao ?? '';
        this.preencherPartes(processo);
        this.preencherSituacao(processo);
        this.preencherTimeline(processo.movimentacoes ?? []);
        this.prepararEstrela(processo);
    }

    aoFechar() {
        if (this.gatilho && document.contains(this.gatilho)) {
            this.gatilho.focus();
            return;
        }

        const id = this.estrelaTarget.dataset.favoritoIdValue;
        const substituto = document.querySelector(
            `[data-processo-id="${id}"][data-bs-toggle="offcanvas"]`
        );
        substituto?.focus();
    }

    aoTeclar(event) {
        if (event.key !== ' ' && event.code !== 'Space') {
            return;
        }

        const gatilho = event.target.closest('[data-bs-toggle="offcanvas"][data-processo-id]');
        if (!gatilho || gatilho.tagName !== 'A') {
            return;
        }

        event.preventDefault();
        gatilho.click();
    }

    preencherPartes(processo) {
        const separador = document.createElement('span');
        separador.className = 'text-secondary';
        separador.textContent = 'x';

        this.partesTarget.replaceChildren(
            document.createTextNode(`${processo.parte_a ?? ''} `),
            separador,
            document.createTextNode(` ${processo.parte_b ?? ''}`),
        );
    }

    prepararEstrela(processo) {
        const ativo = Boolean(processo.favorito);
        const modelo = document.querySelector(
            `[data-consulta-target="tabela"] [data-favorito-id-value="${processo.id}"], [data-consulta-target="cards"] [data-favorito-id-value="${processo.id}"]`
        );
        this.estrelaTarget.dataset.favoritoIdValue = String(processo.id);
        this.estrelaTarget.dataset.favoritoUrlValue = modelo?.dataset.favoritoUrlValue
            ?? processo.favorito_url
            ?? '';
        this.estrelaTarget.dataset.favoritoTokenValue = modelo?.dataset.favoritoTokenValue
            ?? processo.csrf
            ?? '';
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

    preencherSituacao(processo) {
        const permitidas = ['andamento', 'aguardando', 'baixado'];
        const chave = permitidas.includes(processo.situacao) ? processo.situacao : 'andamento';

        const badge = document.createElement('span');
        badge.className = `badge rounded-pill badge-situacao badge-situacao--${chave}`;
        badge.textContent = rotulos[chave];

        this.situacaoTarget.replaceChildren(badge);
    }

    preencherTimeline(movimentacoes) {
        const itens = movimentacoes.map((mov, indice) => {
            const item = document.createElement('li');
            item.className = `pj-timeline-item${indice === 0 ? ' is-latest' : ''}`;

            const tipo = document.createElement('div');
            tipo.className = 'fw-semibold';
            tipo.textContent = mov.tipo ?? '';

            const quando = document.createElement('div');
            quando.className = 'small text-secondary';
            quando.textContent = mov.quando ?? '';

            const descricao = document.createElement('div');
            descricao.className = 'small text-secondary';
            descricao.textContent = mov.descricao ?? '';

            item.append(tipo, quando, descricao);
            return item;
        });

        this.timelineTarget.replaceChildren(...itens);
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
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#39;');
    }
}