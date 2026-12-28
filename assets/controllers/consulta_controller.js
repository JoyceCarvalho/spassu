import { Controller } from '@hotwired/stimulus';

const mapaSituacao = {
    'Em andamento': 'andamento',
    'Aguardando ato': 'aguardando',
    'Baixado': 'baixado',
};

const rotulos = {
    andamento: 'Em andamento',
    aguardando: 'Aguardando ato',
    baixado: 'Baixado',
};

export default class extends Controller {
    static targets = [
        'form', 'numero', 'parte', 'situacao',
        'mensagens', 'carregando', 'vazio', 'erro', 'resultados',
        'cards', 'tabela', 'contador', 'indicador', 'ordem',
    ];

    connect() {
        this.todos = this.lerJson('processos-todos');
        this.ultimaBusca = {
            numero: this.numeroTarget.value.trim(),
            parte: this.parteTarget.value.trim(),
            situacao: this.situacaoTarget.value,
        };
        const atalho = new URLSearchParams(window.location.search).get('estado');
        if (['carregando', 'vazio', 'erro'].includes(atalho)) {
            this.mostrarEstado(atalho);
        }

        const ordem = new URLSearchParams(window.location.search).get('ordem') || 'movimentacao';
        if (this.hasOrdemTarget) {
            this.ordemTarget.value = ordem;
        }
    }

    buscar(event) {
        event.preventDefault();
        this.aplicar();
    }

    limpar(event) {
        event.preventDefault();
        this.numeroTarget.value = '';
        this.parteTarget.value = '';
        this.situacaoTarget.value = 'Todas';
        this.aplicar();
    }

    tentarNovamente(event) {
        event.preventDefault();
        this.numeroTarget.value = this.ultimaBusca.numero;
        this.parteTarget.value = this.ultimaBusca.parte;
        this.situacaoTarget.value = this.ultimaBusca.situacao;
        this.aplicar();
    }

    ordenar() {
        this.aplicar();
    }

    async aplicar() {
        const numero = this.numeroTarget.value.trim();
        const parte = this.parteTarget.value.trim();
        const situacao = this.situacaoTarget.value;

        this.ultimaBusca = { numero, parte, situacao };
        this.mostrarEstado('carregando');

        try {
            await new Promise((resolve) => setTimeout(resolve, 300));

            this.todos = this.lerJson('processos-todos');
            if (!Array.isArray(this.todos)) {
                throw new Error('Lista de processos inválida');
            }

            const ordem = this.hasOrdemTarget ? this.ordemTarget.value : 'movimentacao';
            const filtrados = this.ordenarLista(
                this.filtrar(this.todos, numero, parte, situacao),
                ordem,
            );
            this.atualizarUrl(numero, parte, situacao);
            this.atualizarJson(filtrados);
            this.atualizarIndicadores(filtrados);

            if (filtrados.length === 0) {
                this.mostrarEstado('vazio');
                return;
            }

            this.desenhar(filtrados);
            this.mostrarEstado('resultados');
        } catch (erro) {
            this.mostrarEstado('erro');
        }
    }

    mostrarEstado(nome) {
        this.carregandoTarget.hidden = nome !== 'carregando';
        this.vazioTarget.hidden = nome !== 'vazio';
        this.erroTarget.hidden = nome !== 'erro';
        this.resultadosTarget.hidden = nome !== 'resultados';
        this.mensagensTarget.setAttribute('aria-busy', nome === 'carregando' ? 'true' : 'false');
    }

    filtrar(lista, numero, parte, situacao) {
        const n = numero.toLowerCase();
        const p = parte.toLowerCase();
        const chave = mapaSituacao[situacao] ?? null;

        return lista.filter((item) => {
            const okNumero = n === '' || item.numero.toLowerCase().includes(n);
            const okParte = p === ''
                || item.parte_a.toLowerCase().includes(p)
                || item.parte_b.toLowerCase().includes(p);
            const okSituacao = !chave || item.situacao === chave;
            return okNumero && okParte && okSituacao;
        });
    }

    ordenarLista(lista, ordem) {
        const texto = (valor) => (valor ?? '').toLocaleLowerCase('pt-BR');
        return [...lista].sort((a, b) => {
            if (ordem === 'numero') {
                return texto(a.numero).localeCompare(texto(b.numero), 'pt-BR');
            }
            if (ordem === 'classe') {
                return texto(a.classe).localeCompare(texto(b.classe), 'pt-BR');
            }
            if (ordem === 'situacao') {
                return texto(a.situacao).localeCompare(texto(b.situacao), 'pt-BR');
            }
            return texto(b.quando_iso).localeCompare(texto(a.quando_iso));
        });
    }

    atualizarUrl(numero, parte, situacao) {
        const url = new URL(window.location.href);
        url.search = '';

        if (numero) url.searchParams.set('numero', numero);
        if (parte) url.searchParams.set('parte', parte);
        if (situacao && situacao !== 'Todas') url.searchParams.set('situacao', situacao);

        history.replaceState({}, '', url);
    }

    atualizarJson(lista) {
        const bloco = document.getElementById('processos-json');
        if (bloco) {
            bloco.textContent = JSON.stringify(lista);
        }
    }

    lerJson(id) {
        const bloco = document.getElementById(id);
        if (!bloco) {
            throw new Error('JSON de processos não encontrado');
        }
        return JSON.parse(bloco.textContent);
    }

    atualizarIndicadores(lista) {
        const totais = {
            total: lista.length,
            andamento: lista.filter((i) => i.situacao === 'andamento').length,
            aguardando: lista.filter((i) => i.situacao === 'aguardando').length,
            baixado: lista.filter((i) => i.situacao === 'baixado').length,
        };

        this.indicadorTargets.forEach((el) => {
            el.textContent = totais[el.dataset.indicador] ?? 0;
        });

        if (this.hasContadorTarget) {
            this.contadorTarget.textContent = `${lista.length} processos`;
        }
    }

    desenhar(lista) {
        this.cardsTarget.replaceChildren(...lista.map((item) => {
            const li = document.createElement('li');
            li.append(this.criarCard(item));
            return li;
        }));

        this.tabelaTarget.replaceChildren(...lista.map((item) => this.criarLinha(item)));
    }

    criar(tag, classe = '', texto) {
        const elemento = document.createElement(tag);
        if (classe) {
            elemento.className = classe;
        }
        if (texto !== undefined) {
            elemento.textContent = texto;
        }
        return elemento;
    }

    criarBadge(situacao) {
        const permitidas = ['andamento', 'aguardando', 'baixado'];
        const chave = permitidas.includes(situacao) ? situacao : 'andamento';
        return this.criar(
            'span',
            `badge rounded-pill badge-situacao badge-situacao--${chave}`,
            rotulos[chave],
        );
    }

    criarCard(item) {
        const artigo = this.criar('article', 'card pj-resultado-card');
        const corpo = this.criar('div', 'card-body');

        const topo = this.criar('div', 'd-flex justify-content-between align-items-start gap-2');
        const numero = this.criar('a', 'pj-numero', item.numero ?? '');
        numero.href = '#';
        numero.dataset.bsToggle = 'offcanvas';
        numero.dataset.bsTarget = '#detalhesProcesso';
        numero.dataset.processoId = String(item.id);
        numero.setAttribute('aria-controls', 'detalhesProcesso');
        numero.dataset.action = 'keydown.space->detalhes#abrirPorEspaco';
        topo.append(numero, this.criarEstrela(item));

        const lista = this.criar('ul', 'list-unstyled d-flex flex-column gap-2 small mt-3 mb-0');

        const partes = this.criar('li', 'd-flex gap-2 text-secondary');
        const iconePartes = this.criar('i', 'bi bi-people pj-resultado-icone');
        iconePartes.setAttribute('aria-hidden', 'true');
        partes.append(
            iconePartes,
            document.createTextNode(`${item.parte_a ?? ''} `),
            this.criar('span', 'text-muted', 'x'),
            document.createTextNode(` ${item.parte_b ?? ''}`),
        );

        const classe = this.criar('li', 'd-flex gap-2');
        const iconeClasse = this.criar('i', 'bi bi-file-earmark-text pj-resultado-icone');
        iconeClasse.setAttribute('aria-hidden', 'true');
        classe.append(iconeClasse, this.criar('span', '', item.classe ?? ''));

        const situacao = this.criar('li', 'd-flex gap-2');
        situacao.append(this.criar('span', 'pj-resultado-icone'), this.criarBadge(item.situacao));

        const movimento = this.criar('li', 'd-flex gap-2');
        const iconeMov = this.criar('i', 'bi bi-calendar3 pj-resultado-icone');
        iconeMov.setAttribute('aria-hidden', 'true');
        const textosMov = this.criar('span');
        textosMov.append(
            this.criar('span', 'fw-semibold d-block', item.movimento ?? ''),
            this.criar('span', 'text-secondary', item.quando ?? ''),
        );
        movimento.append(iconeMov, textosMov);

        lista.append(partes, classe, situacao, movimento);

        const detalhes = this.criar('button', 'btn pj-botao btn-outline-primary pj-resultado-detalhes w-100 rounded-pill mt-3');
        detalhes.type = 'button';
        detalhes.dataset.bsToggle = 'offcanvas';
        detalhes.dataset.bsTarget = '#detalhesProcesso';
        detalhes.dataset.processoId = String(item.id);
        detalhes.setAttribute('aria-controls', 'detalhesProcesso');
        const iconeOlho = this.criar('i', 'bi bi-eye');
        iconeOlho.setAttribute('aria-hidden', 'true');
        detalhes.append(iconeOlho, document.createTextNode(' Ver detalhes'));

        corpo.append(topo, lista, detalhes);
        artigo.append(corpo);
        return artigo;
    }

    criarLinha(item) {
        const tr = document.createElement('tr');

        const tdNumero = this.criar('td', 'text-nowrap');
        const numero = this.criar('a', 'pj-numero', item.numero ?? '');
        numero.href = '#';
        numero.dataset.bsToggle = 'offcanvas';
        numero.dataset.bsTarget = '#detalhesProcesso';
        numero.dataset.processoId = String(item.id);
        numero.setAttribute('aria-controls', 'detalhesProcesso');
        tdNumero.append(numero);

        const tdPartes = this.criar('td');
        tdPartes.append(
            document.createTextNode(`${item.parte_a ?? ''} `),
            this.criar('span', 'text-secondary', 'x'),
            document.createTextNode(` ${item.parte_b ?? ''}`),
        );

        const tdClasse = this.criar('td', 'd-none d-lg-table-cell', item.classe ?? '');

        const tdSituacao = this.criar('td');
        tdSituacao.append(this.criarBadge(item.situacao));

        const tdMov = this.criar('td', 'd-none d-lg-table-cell');
        tdMov.append(
            this.criar('div', '', item.movimento ?? ''),
            this.criar('div', 'small text-secondary', item.quando ?? ''),
        );

        const tdAcoes = this.criar('td', 'text-nowrap');
        const detalhes = this.criar('button', 'btn pj-botao btn-outline-primary btn-sm');
        detalhes.type = 'button';
        detalhes.dataset.bsToggle = 'offcanvas';
        detalhes.dataset.bsTarget = '#detalhesProcesso';
        detalhes.dataset.processoId = String(item.id);
        detalhes.setAttribute('aria-controls', 'detalhesProcesso');
        const iconeOlho = this.criar('i', 'bi bi-eye');
        iconeOlho.setAttribute('aria-hidden', 'true');
        const rotulo = document.createTextNode('span');
        rotulo.className = 'd-none d-lg-inline';
        rotulo.textContent = 'Detalhes';
        detalhes.setAttribute('aria-label', rotulo.textContent);
        detalhes.append(iconeOlho, rotulo);
        tdAcoes.append(detalhes, this.criarEstrela(item));

        tr.append(tdNumero, tdPartes, tdClasse, tdSituacao, tdMov, tdAcoes);
        return tr;
    }

    criarEstrela(item) {
        const ativo = Boolean(item.favorito);
        const botao = this.criar(
            'button',
            `btn pj-botao btn-link btn-sm ${ativo ? 'pj-favorito' : 'text-secondary'}`,
        );
        botao.type = 'button';
        botao.dataset.controller = 'favorito';
        botao.dataset.action = 'click->favorito#alternar';
        botao.dataset.favoritoIdValue = String(item.id);
        botao.dataset.favoritoUrlValue = item.favorito_url ?? '';
        botao.dataset.favoritoTokenValue = item.csrf ?? '';
        botao.dataset.favoritoAtivoValue = ativo ? 'true' : 'false';
        botao.setAttribute('aria-label', ativo ? 'Remover dos favoritos' : 'Adicionar aos favoritos');

        const icone = this.criar('i', `bi ${ativo ? 'bi-star-fill' : 'bi-star'}`);
        icone.setAttribute('aria-hidden', 'true');
        botao.append(icone);

        return botao;
    }

    badgeHtml(situacao) {
        const permitidas = ['andamento', 'aguardando', 'baixado'];
        const chave = permitidas.includes(situacao) ? situacao : 'andamento';
        return `<span class="badge rounded-pill badge-situacao badge-situacao--${chave}">${this.escapar(rotulos[chave])}</span>`;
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