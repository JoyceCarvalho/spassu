# Desafio spassu - Portal Juridico

Desafio tecnico - Aplicação web para consulta de processos juridicos ficticios 

## Requisitos
- Docker
- Docker Compose (plugin `docker compose`)
- Git
- Portas livres: `8080` (aplicação) e `5432` (PostgreSQL)
Não é necessário instalar PHP, Composer, Node.js nem PostgreSQL na máquina. Tudo roda nos containers.

## Instalação (ambiente limpo)
Clone o repositório e entre na pasta do projeto:

```bash
git clone <URL_DO_REPOSITORIO> spassu
cd spassu
```

Crie o arquivo `.env.local` na raiz. Ele não vem no Git e é obrigatório para a conexão com o banco:

```bash
cat > .env.local << 'EOF'
DATABASE_URL="postgresql://spassu:admin@database:5432/spassu?serverVersion=16&charset=utf8"
EOF
```

Suba os containers (a primeira vez faz o build da imagem PHP 8.4):

```bash
docker compose up -d --build
```

Instale as dependências PHP. O Composer também baixa os assets do front (Bootstrap, Stimulus, ícones):

```bash
docker compose exec app composer install
```

Crie as tabelas:

```bash
docker compose exec app php bin/console doctrine:migrations:migrate --no-interaction
```

Carregue os dados fictícios de demonstração:

```bash
docker compose exec app php bin/console doctrine:fixtures:load --no-interaction
```

O comando de fixtures apaga os dados atuais do banco e recria o conjunto de demonstração.
## Execução

Com os containers no ar, abra:

- Consulta: http://localhost:8080
- Favoritos: http://localhost:8080/favoritos

### Portas ocupadas
Se `8080` ou `5432` já estiverem em uso:

```bash
HTTP_PORT=8081 POSTGRES_PORT=5433 docker compose up -d --build
```

A aplicação passa a responder em http://localhost:8081.

### Comandos úteis

```bash
docker compose exec app php bin/console doctrine:migrations:migrate --no-interaction
docker compose exec app php bin/console doctrine:fixtures:load --no-interaction
docker compose exec app php bin/console cache:clear
```

## Como usar
1. Na consulta, filtre por número do processo, nome da parte e situação.
2. Os indicadores mostram totais da busca atual.
3. No desktop a lista aparece em tabela; no celular, em cards.
4. Abra **Detalhes** para ver classe, partes, situação, distribuição e a linha do tempo das movimentações.
5. Use a estrela para favoritar. Os favoritos ficam em **Favoritos**.
Os dados de exemplo usam números no formato `0002101-18.2024.8.99.0001` e partes fictícias como `Liora Venn` e `Município de Porto Aurora`.

## Arquitetura
A aplicação é um monólito Symfony 7.4 com renderização no servidor (Twig) e comportamento de tela com Stimulus.

```
Navegador
   │
   ▼
Nginx (porta 8080)
   │
   ▼
PHP-FPM 8.4 (Symfony)
   │
   ▼
PostgreSQL 16
```

Serviços do Docker Compose:
| Serviço    | Função                                      |
|------------|---------------------------------------------|
| `nginx`    | Serve `public/` e encaminha PHP para `app`  |
| `app`      | PHP-FPM, Composer e console do Symfony      |
| `database` | PostgreSQL 16                               |

Pastas principais:

| Caminho | Conteúdo |
|---------|----------|
| `src/Controller` | Rotas HTTP: consulta (`/`) e favoritos (`/favoritos`) |
| `src/Entity` | Modelo: processo, parte, movimentação, tabelas de apoio e favorito |
| `src/Repository` | Consults Doctrine |
| `src/DataFixtures` | Carga dos 12 processos fictícios |
| `templates/` | Paginas Twig e componentes reutilizáveis |
| `assets/controllers` | Stimulus: consulta, detalhes e favorito |
| `migrations/` | Esquema do banco |
| `docker/` | Dockerfile do PHP e configuração do Nginx |

Fluxo da consulta:

1. `ProcessosController` lê os filtros da query string.
2. `ProcessoRepository::buscarParaConsulta` busca no PostgreSQL.
3. Partes e movimentações são carregadas em lote pelos IDs retornados.
4. O Twig renderiza a pagina e embute a lista completa em JSON.
5. O Stimulus filtra de novo no navegador, atualiza a URL e redesenha cards/tabela, sem recarregar a pagina.
Fluxo do favorito:
1. O botão de estrela envia `POST /favoritos/{id}/alternar` com token CSRF.
2. O sevidor inclui ou remove o registro em `favorito`.
3. O JavaScript atualiza as estrelas na tela.

Modelo de dados (resumo):
- `processo` liga-se a `classe`, `assunto` e `situacao`
- `processo_parte` liga processo, `parte` e `polo` (Ativo/Passivo)
- `movimentacao` liga processo e `tipo_movimento`
- `favorito` aponta para um processo, com unicidade por processo

## Decisões

- **Filtro no servidor e no cliente**: o backend aplica os filtros da URL; o JavaScript reaplica a busca na lista já enviada, com um estado curto de carregamento.
- **Favoritos persistidos no banco**, sem login. Qualquer pessoa que acesse a instância vê e altera a mesma lista.
- **CSRF** no `POST` de favoritar.
- **Layout responsivo**: tabela a partir de `lg`, cards abaixo disso; detalhes em offcanvas.

## Limitações
- Os dados são fictícios e entram só pelas fixtures. Não há cadastro, edição nem exclusão de processos pela interface.
- A busca por número e parte é parcial (`LIKE`), sem máscara obrigatória do número CNJ.
- A ordenação da lista segue a data da última movimentação. O seletor “Ordenar por” da tela ainda não altera a ordem.
- A consulta no navegador depende do JSON embutido na página. Com um volume grande de processos, essa lista deveria ir para uma API paginada.
- Não foram implementados testes automatizados de aplicação além do esqueleto do PHPUnit.
- A interface carrega fontes do Google Fonts; sem internet, o texto cai na fonte padrão do navegador.
- O `.env.local` precisa ser criado à mão. Sem ele a aplicação não encontra o banco.

## Tempo gasto
- Setup e dados: ~2h
- Layout e responsividade: ~6h;
- Componentes Twig: 5h;
- Filtros e integração: 6h;
- Modelagem e aplicação do banco de dados: ~1h;
- Detalhes/estados: 4h;
- README e revisão: ~2h;

Obs: O tempo em alguns itens foi aproximado, pois não tenho certeza quanto tempo executei algumas das atividades, pois fiz a maioria delas em paralelo


## Testes automatizados

Os testes ficam em `tests/` e rodam com PHPUnit, no ambiente `test`, contra o banco `spassu_test`. Esse banco é separado do `spassu` usado em http://localhost:8080.

Na primeira vez, com os containers no ar:

```bash
docker compose exec app php bin/console --env=test doctrine:database:create --if-not-exists
docker compose exec app php bin/console --env=test doctrine:migrations:migrate --no-interaction
docker compose exec app php bin/console --env=test doctrine:fixtures:load --no-interaction
```

Para rodar tudo de uma unica vez execute
```bash
docker compose exec app php bin/phpunit
```

Para rodar somente um arquivo:
```bash
docker compose exec app php bin/phpunit tests/Controller/ProcessosControllerTest.php
```

E para rodar um método especifico:
```bash
docker compose exec app php bin/phpunit --filter testFiltraPorParte
``` 

Os testes cobrem apenas a parte de consulta, favoritos e repositorios, não foram realizados testes autimatizados de comportamento do stimulus