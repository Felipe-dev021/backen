# 💰 Sistema de Controle Financeiro

Sistema completo de gerenciamento financeiro pessoal desenvolvido com **Laravel 10**, **Docker** e **MySQL 8**. Controle suas receitas, despesas e visualize seus gastos em gráficos interativos!

![Laravel](https://img.shields.io/badge/Laravel-10-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-2496ED?style=for-the-badge&logo=docker&logoColor=white)

---

## ✨ Funcionalidades

### 📊 Dashboard Financeiro Completo
- **Cards de Resumo**: Visualização instantânea de receitas, despesas e saldo
- **Gráfico Interativo**: Pizza/Donut chart com gastos por categoria usando Chart.js
- **Modo Escuro**: Alternância entre tema claro e escuro com persistência
- **Histórico Detalhado**: Tabela completa de transações ordenadas por data

### 💳 Gerenciamento de Transações
- ➕ Adicionar receitas (salário, freelance, investimentos, etc)
- 💸 Registrar despesas (alimentação, transporte, moradia, etc)
- ✏️ Editar transações existentes
- 🗑️ Excluir transações com confirmação
- 📂 Categorização inteligente
- 📝 Campo de observações personalizadas

### 🎨 Interface Moderna
- Design responsivo e intuitivo
- Gradientes vibrantes e animações suaves
- Cores adaptativas para modo claro/escuro
- Badges e cards com visual profissional
- Emojis para melhor UX

---

## 🚀 Como Executar

### Pré-requisitos
- Docker e Docker Compose instalados
- Porta 9000 disponível (aplicação)
- Porta 3306 disponível (MySQL)
- Porta 8080 disponível (PHPMyAdmin)

### Passo 1: Clone e Configure
```bash
cd /c/Users/José/Desktop/backen
```

### Passo 2: Inicie os Containers
```bash
docker compose up -d
```

### Passo 3: Execute as Migrations
```bash
docker compose exec app php artisan migrate
```

### Passo 4: Acesse o Sistema
```
🌐 Aplicação:  http://localhost:9000
🗄️ PHPMyAdmin: http://localhost:8080
```

**Credenciais do Banco de Dados:**
- **Usuário**: `laravel`
- **Senha**: `laravel`
- **Database**: `laravel_db`
- **Root Password**: `root`

---

## 📁 Estrutura do Projeto

```
backend/
├── 🐳 Docker
│   ├── docker-compose.yml          # 3 serviços: App, MySQL, PHPMyAdmin
│   └── Dockerfile                   # PHP 8.2-cli com extensões PDO
│
├── 🗄️ Database
│   └── database/migrations/
│       ├── create_categorias_table.php
│       └── create_transacoes_table.php
│
├── 📦 Models
│   └── app/Models/
│       ├── Categoria.php
│       └── Transacao.php            # Fillable, casts, dates
│
├── 🎮 Controllers
│   └── app/Http/Controllers/
│       └── TransacaoController.php  # CRUD + cálculos financeiros
│
├── 🛣️ Routes
│   └── routes/web.php               # Resource routes com parâmetros
│
└── 🎨 Views
    └── resources/views/transacoes/
        ├── layout.blade.php         # Template base com Chart.js e tema
        ├── index.blade.php          # Dashboard com gráficos
        ├── create.blade.php         # Formulário de criação
        └── edit.blade.php           # Formulário de edição
```

---

## 🗄️ Estrutura do Banco de Dados

### Tabela: `transacoes`

| Campo | Tipo | Descrição |
|-------|------|-----------|
| `id` | BIGINT UNSIGNED | Chave primária auto-incremento |
| `tipo` | ENUM('receita','despesa') | Tipo da transação |
| `descricao` | VARCHAR(255) | Descrição da transação |
| `categoria` | VARCHAR(255) | Categoria (Alimentação, etc) |
| `valor` | DECIMAL(10,2) | Valor em reais |
| `data` | DATE | Data da transação |
| `observacao` | TEXT NULL | Observações opcionais |
| `created_at` | TIMESTAMP | Data de criação |
| `updated_at` | TIMESTAMP | Data de atualização |

---

## 🛠️ Tecnologias Utilizadas

### Backend
- **PHP 8.2** - Linguagem de programação
- **Laravel 10.49.1** - Framework MVC
- **Eloquent ORM** - Manipulação de dados
- **Blade Engine** - Template engine

### Frontend
- **HTML5** - Estrutura
- **CSS3** - Estilos com CSS Variables para temas
- **JavaScript** - Interatividade e tema
- **Chart.js** - Gráficos interativos

### Infraestrutura
- **Docker** - Containerização
- **MySQL 8.0** - Banco de dados relacional
- **PHPMyAdmin** - Interface de administração

---

## 🐳 Serviços Docker

| Serviço | Container | Porta | Descrição |
|---------|-----------|-------|-----------|
| **app** | `laravel_app` | 9000 | Servidor Laravel (PHP 8.2) |
| **db** | `mysql_db` | 3306 | MySQL 8.0 |
| **phpmyadmin** | `phpmyadmin` | 8080 | Interface web MySQL |

---

## 📊 Recursos do Dashboard

### Cards de Resumo
1. **💵 Total Receitas** - Soma de todas as entradas
2. **💸 Total Despesas** - Soma de todas as saídas
3. **💎 Saldo Atual** - Diferença entre receitas e despesas

### Gráfico Interativo
- Tipo: Donut/Pizza Chart
- Dados: Despesas agrupadas por categoria
- Cores: Paleta vibrante com 10 cores diferentes
- Legendas: Categoria + valor em reais
- Responsivo: Adapta ao tamanho da tela
- Tema: Atualiza cores no modo escuro

### Tabela de Transações
- Ordenação: Por data (mais recente primeiro)
- Colunas: Data, Tipo, Descrição, Categoria, Valor
- Ações: Botões de Editar e Excluir
- Badges: Cores diferentes para receita/despesa

---

## 🎨 Categorias Disponíveis

### 💰 Receitas
- 💼 Salário
- 💻 Freelance
- 📈 Investimentos
- 🎁 Outros

### 💸 Despesas
- 🍔 Alimentação
- 🚗 Transporte
- 🏠 Moradia
- 🏥 Saúde
- 📚 Educação
- 🎮 Lazer
- 💡 Contas
- 🛍️ Compras

---

## 🌙 Modo Escuro

O sistema possui um tema escuro completo que:
- Alterna entre modo claro e escuro com um clique
- Salva a preferência no localStorage do navegador
- Atualiza automaticamente os gráficos
- Melhora cores para melhor contraste e legibilidade
- Botão flutuante sempre visível

---

## ⚙️ Comandos Úteis

### Gerenciar Containers
```bash
docker compose up -d              # Iniciar serviços
docker compose down               # Parar serviços
docker compose ps                 # Ver status dos containers
docker compose logs app -f        # Ver logs em tempo real
docker compose restart app        # Reiniciar aplicação
```

### Laravel Artisan
```bash
docker compose exec app php artisan migrate          # Executar migrations
docker compose exec app php artisan migrate:fresh    # Resetar banco
docker compose exec app php artisan route:list       # Listar rotas
docker compose exec app php artisan tinker           # Console interativo
```

### Acessar Container
```bash
docker compose exec app bash      # Entrar no container da aplicação
docker compose exec db bash        # Entrar no container do MySQL
```

### Criar Transação via Tinker
```bash
docker compose exec app php artisan tinker --execute="
App\Models\Transacao::create([
    'tipo' => 'receita',
    'descricao' => 'Salário',
    'categoria' => 'Salário',
    'valor' => 5000,
    'data' => '2025-01-05'
]);
"
```

## 🎯 Rotas Disponíveis

| Método | URI | Ação | Nome |
|--------|-----|------|------|
| GET | `/` | Redireciona para dashboard | - |
| GET | `/transacoes` | Lista todas transações | `transacoes.index` |
| GET | `/transacoes/create` | Formulário de criação | `transacoes.create` |
| POST | `/transacoes` | Salva nova transação | `transacoes.store` |
| GET | `/transacoes/{transacao}/edit` | Formulário de edição | `transacoes.edit` |
| PUT/PATCH | `/transacoes/{transacao}` | Atualiza transação | `transacoes.update` |
| DELETE | `/transacoes/{transacao}` | Exclui transação | `transacoes.destroy` |

---
