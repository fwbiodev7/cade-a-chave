# 🔑 Cadê a chave? — Sistema PWA/SPA de Reserva e Rastreamento de Chaves Escolares

<div align="center">

![Cadê a chave?](public/pwa-192x192.svg)

**Aplicação Web Progressiva (PWA) e SPA moderna em Laravel + Vue 3 (Inertia.js) + Tailwind CSS para gestão e rastreamento físico em tempo real de chaves e projetores escolares.**

[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![Vue.js](https://img.shields.io/badge/Vue.js-3.x-4FC08D?style=for-the-badge&logo=vue.js&logoColor=white)](https://vuejs.org)
[![Inertia.js](https://img.shields.io/badge/Inertia.js-3.x-9553E9?style=for-the-badge&logo=inertia&logoColor=white)](https://inertiajs.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![PWA Ready](https://img.shields.io/badge/PWA-Ready-0284C7?style=for-the-badge&logo=pwa&logoColor=white)](https://web.dev/progressive-web-apps/)

</div>

---

## 📖 Visão Geral

Nas escolas, a troca de salas e a utilização de projetores exige agilidade. O **Cadê a chave?** resolve o problema clássico de procurar quem está com a chave no momento da troca de aula:
- 📱 **Mobile-First & PWA**: Professores no corredor descobrem em menos de 3 segundos quem está com a chave.
- 🔴 **Rastreamento em Tempo Real**: Se a chave da Sala 07 estiver em uso, o sistema exibe: *"Em posse de Prof. Renan (Retirada às 08:15 para as aulas dos 2º e 3º horários)"*.
- ⚡ **Painel Portaria 1-Clique**: Vice-Diretoria e portaria aprovam, dão baixa de saída e baixa de retorno com 1 clique.
- 📅 **Grade Interativa 12x9**: Matriz visual de 12 salas por 9 horários diários com códigos de cores instantâneos.

---

## 🕒 Grade de Horários e Intervalos

| Período | Horário | Turno / Intervalo |
|:---:|:---:|:---|
| **1º Horário** | `07:00 - 07:50` | Aula Manhã (50 min) |
| **2º Horário** | `07:50 - 08:40` | Aula Manhã (50 min) |
| **3º Horário** | `08:40 - 09:30` | Aula Manhã (50 min) |
| ☕ **Intervalo** | `09:30 - 09:50` | **Recreio da Manhã (20 min)** |
| **4º Horário** | `09:50 - 10:40` | Aula Manhã (50 min) |
| **5º Horário** | `10:40 - 11:30` | Aula Manhã (50 min) |
| 🍽️ **Almoço** | `11:30 - 12:30` | **Intervalo de Almoço (60 min)** |
| **6º Horário** | `12:30 - 13:20` | Aula Tarde (50 min) |
| **7º Horário** | `13:20 - 14:10` | Aula Tarde (50 min) |
| **8º Horário** | `14:10 - 15:00` | Aula Tarde (50 min) |
| 🥪 **Intervalo** | `15:00 - 15:20` | **Intervalo da Tarde (20 min)** |
| **9º Horário** | `15:20 - 16:10` | Aula Tarde (50 min) |
| 🚪 **Saída** | `16:10` | **Encerramento das Atividades** |

---

## 🎨 Código de Cores do Sistema

- 🟡 **Amarelo**: Aguardando Aprovação da Coordenação
- 🔵 **Azul**: Reserva Aprovada (Aguardando Retirada)
- 🔴 **Vermelho / Rosa**: Chave Retirada (Em Posse de Professor)
- 🟢 **Verde**: Devolvida / Disponível na Diretoria
- ⚠️ **Alerta Pulsante**: Devolução Atrasada (+X minutos após o término da aula)

---

## 🚀 Instalação e Execução Local

### Pré-requisitos
- PHP >= 8.2 (com extensões `pdo_sqlite` e `zip`)
- Composer >= 2.x
- Node.js >= 18.x e NPM

### 1. Clonar o repositório
```bash
git clone https://github.com/fwbiodev7/cade-a-chave.git
cd cade-a-chave
```

### 2. Instalar dependências PHP e Node
```bash
composer install
npm install
```

### 3. Configurar o arquivo `.env`
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Executar Migrações e Seeders
```bash
php artisan migrate:fresh --seed
```

### 5. Compilar os Assets e Iniciar o Servidor
```bash
# Compilar frontend
npm run build

# Iniciar servidor Laravel
php artisan serve
```

Acesse em seu navegador: **`http://127.0.0.1:8000`**

---

## 🔐 Credenciais de Demonstração

| Papel | Email | Senha | Acesso |
|---|---|---|---|
| **Vice-Diretoria (Admin)** | `admin@escola.edu.br` | `senha123` | Painel de Portaria, Entregas & Devoluções |
| **Prof. Renan** | `prof.renan@escola.edu.br` | `senha123` | Painel do Professor, Grade & Reservas |
| **Profª. Maria** | `prof.maria@escola.edu.br` | `senha123` | Painel do Professor, Grade & Reservas |
| **Prof. Carlos** | `prof.carlos@escola.edu.br` | `senha123` | Painel do Professor, Grade & Reservas |

---

## 🛠️ Tecnologias Utilizadas

- **Laravel 13** — Framework PHP robusto e elegante
- **Vue.js 3** (Composition API, `<script setup>`) — Reatividade e componentização
- **Inertia.js** — Conexão perfeita SPA sem a complexidade de APIs client-side separadas
- **Tailwind CSS** — Design responsivo com estética dark mode & glassmorphism
- **Lucide Icons** — Conjunto de ícones leves e consistentes
- **Vite PWA Plugin** — Manifesto web, service workers e cache offline

---

## 📄 Licença

Este projeto é de código aberto sob a licença [MIT](LICENSE).
