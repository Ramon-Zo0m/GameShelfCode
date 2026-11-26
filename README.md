# GameShelf

Aplicação web para gerenciamento de biblioteca pessoal de jogos, catálogo comunitário, reviews e moderação, construída com **Laravel 11 (PHP 8.2+)**, **MySQL**, **Blade**, **Sass/SCSS** e **Vite**.

## Funcionalidades

- **Estante Pessoal**: cadastro, edição e organização de jogos por status (`Quero Jogar`, `Jogando`, `Concluído` e `Abandonado`), plataforma, horas jogadas, datas e avaliações de 0 a 10.
- **Catálogo & Busca Online**: catálogo local e integração com a Steam Store API e Epic Games Store (CheapShark) para importar títulos.
- **Reviews & Comunidade**: feed público de avaliações, curtidas/descurtidas, perfis de jogadores com biografia, jogo favorito em destaque e distribuição de notas.
- **Temas de Consoles**: 6 temas visuais selecionáveis (GameShelf Escuro, PlayStation 2, Game Boy, NES, SNES e Mega Drive).
- **Suporte e Moderação**: envio de denúncias de reviews ou relatos de bugs e painel administrativo com notificações ao usuário.

## Estrutura do Projeto

```text
├── backend/          # Laravel 11 (Controllers, Services, Repositories, Models, Migrations, Seeders)
└── frontend/         # Views Blade, estilos SCSS e scripts JavaScript (Vite)
```

## Requisitos

- PHP 8.2+ e Composer
- Node.js 18+ e npm
- MySQL 8+ ou MariaDB

## Como Executar

1. **Instale as dependências do backend e configure o ambiente:**
   ```bash
   cd backend
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

2. **Configure o banco de dados no arquivo `backend/.env`** (banco padrão: `gameshelf_code`) e execute as migrations com seeders:
   ```bash
   php artisan migrate --seed
   ```

3. **Instale as dependências e compile os assets do frontend:**
   ```bash
   cd ../frontend
   npm install
   npm run build
   ```

4. **Inicie o servidor local:**
   ```bash
   cd ../backend
   php artisan serve
   ```

5. Acesse `http://127.0.0.1:8000`:
   - **Visitante**: página inicial em `/`
   - **Usuário padrão (seed)**: `teste@gameshelf.com` / `12345678`
   - **Administrador (seed)**: `admin@gameshelf.com` / `admin12345`
