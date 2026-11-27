# Tailwind Admin / Laravel

[Read in English](./README.md)

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](./LICENSE) ![Free](https://img.shields.io/badge/price-free-brightgreen)

Painel administrativo Laravel 11 com Filament v3 de verdade (Livewire/Alpine), no visual da família Tailwind Admin. CRUD completo (Clientes, Produtos, Pedidos, Usuários): forms em seções/grids, RichEditor, upload de imagem, repeater de itens reativo, infolists + páginas de visualização, relation managers, filtros, bulk e ações condicionais, soft deletes, busca global e widgets de dashboard. Demo ao vivo roda como app PHP real (logável).

## Destaques

- Laravel 11 + Filament v3 (Livewire/Alpine) — painel real, não estático
- CRUD completo: forms (seções/grids), RichEditor, upload, repeater reativo
- Infolists + páginas View, relation managers, tabs com contadores
- Filtros, bulk actions, ações condicionais, soft deletes, busca global
- Widgets de dashboard (stats, gráfico, tabela)
- Tema Tailwind CSS 4 + dark mode + Vite

## Telas em destaque

- Dashboard: KPIs, receita, origens de tráfego
- Integrações: ApexCharts, tabela, editor, uploads
- Inbox & Faturas: E-mail client, invoice, billing
- Landing Page: Hero, Features, Pricing, FAQ, Contato

## Stack

- Laravel 11
- PHP 8.4
- Filament v3
- Livewire
- Alpine.js
- Tailwind CSS 4
- Vite

## Requisitos

- PHP 8.2 ou mais novo, com Composer
- Node.js 20 ou mais novo, com npm
- MySQL/MariaDB, ou SQLite para rodar rápido localmente

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

O `.env.example` aponta para MySQL. Crie o banco e preencha as variáveis `DB_*` antes do migrate, ou troque para SQLite com `DB_CONNECTION=sqlite` removendo as outras linhas `DB_*` (o arquivo `database/database.sqlite` já vem no repositório).

Durante o desenvolvimento, use `npm run dev` no lugar de `npm run build` para ter hot reload dos assets.

Conta de demonstração:

- `admin@example.com` / `password`

## Estrutura do projeto

```
app/
├── Filament/  Auth, Pages, Resources, Support, Widgets
├── Http/  Controllers
├── Models/
├── Providers/  Filament
resources/  css/, js/, views/
routes/  console.php, web.php
```

## Outras tecnologias

Este template também existe em outras 4 tecnologias, com as mesmas telas e a mesma identidade visual. Todas são gratuitas:

- React 19: https://github.com/danilo62x/tailwind-admin-react
- Vue 3: https://github.com/danilo62x/tailwind-admin-vue3
- Angular 19: https://github.com/danilo62x/tailwind-admin-angular
- HTML estático: https://github.com/danilo62x/tailwind-admin-html

Mais templates gratuitos (painéis admin, sistemas por segmento e apps Flutter): https://github.com/danilo62x?tab=repositories

## Licença

[MIT](./LICENSE), copyright 2026 Danilo Quinelato.
