# Biobanco — Site Dinâmico em PHP
**Museu Nacional de História Natural de Moçambique**

---

## 📁 Estrutura de Ficheiros

```
biobanco/
├── index.php                  ← Ficheiro principal (abrir no browser)
├── config/
│   └── db.php                 ← Configuração da base de dados
├── pages/
│   ├── home.php               ← Página inicial (notícias, stats, amostras)
│   ├── sobre.php              ← Sobre nós
│   ├── noticias.php           ← Listagem de todas as notícias
│   ├── noticia_detail.php     ← Detalhe de uma notícia
│   ├── amostras.php           ← Amostras públicas + geografia + paginação AJAX
│   ├── galeria.php            ← Galeria de imagens públicas + lightbox
│   ├── artigos.php            ← Artigos científicos + abrir PDF
│   └── contato.php            ← Formulário de contacto (guarda na BD)
└── api/
    ├── samples_load.php       ← AJAX: carregar mais amostras (6 de cada vez)
    └── contact_submit.php     ← AJAX: guardar mensagem de contacto na BD
```

---

## ⚙️ Configuração

### 1. Base de Dados
Edite `config/db.php` com as credenciais correctas:

```php
define('DB_HOST',    'localhost');   // Host MySQL
define('DB_NAME',    'biobanco');    // Nome da base de dados
define('DB_USER',    'root');        // Utilizador MySQL
define('DB_PASS',    '');            // Palavra-passe MySQL
```

### 2. Imagens (Storage do Laravel)
O site Laravel guarda as imagens em `/storage`. Certifique-se de que:

- O link simbólico do Laravel está activo: `php artisan storage:link`
- Ou ajuste `STORAGE_BASE_URL` em `config/db.php` para apontar para onde as imagens estão:

```php
define('STORAGE_BASE_URL', '/storage');
// ou, se o Laravel está noutro caminho:
define('STORAGE_BASE_URL', 'http://seu-servidor.com/storage');
```

### 3. Copiar para o servidor
Coloque a pasta `biobanco/` dentro da `public/` do seu projeto Laravel
**ou** sirva-a como um site PHP separado com Apache/Nginx.

#### Exemplo de VirtualHost Apache:
```apache
<VirtualHost *:80>
    ServerName biobanco.local
    DocumentRoot /var/www/biobanco
    <Directory /var/www/biobanco>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

---

## ✅ Funcionalidades Implementadas

| Página | Funcionalidade |
|--------|---------------|
| **Home** | Últimas 3 notícias da BD; estatísticas reais (samples publicados, espécies, freezers, equipamentos); últimas 3 amostras publicadas |
| **Notícias** | Lista todas as notícias publicadas (`is_published = 1`) |
| **Detalhe Notícia** | Abre a notícia completa ao clicar em "Ler mais" |
| **Amostras** | Mostra 6 amostras públicas + botão "Ver Mais" via AJAX (carrega 6 de cada vez); Geografia calculada dinamicamente |
| **Galeria** | Imagens com `visibility = 'public'`; lightbox ao clicar |
| **Artigos** | Artigos com `is_public = 1`; botão "Ver Artigo" abre PDF em nova aba |
| **Contacto** | Formulário guarda na tabela `contact_requests` via AJAX |
| **Sobre Nós** | Conteúdo estático (não necessita BD) |

---

## 📋 Requisitos

- PHP 8.0+
- MySQL / MariaDB
- Base de dados `biobanco` importada (ficheiro `.sql` fornecido)
- Servidor web: Apache ou Nginx com PHP
