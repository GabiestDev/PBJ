# Paróquia Senhor Bom Jesus - Comandos de Desenvolvimento

>⚠️ Nada de Sail aqui: o ambiente usa `compose.yaml` próprio (imagem PHP enxuta).
> `composer`/`artisan` rodam **dentro do container** (`vendor` em volume Linux).

## 1. Subir / operar

```bash
cd D:\PBJ
docker compose up -d --build
docker compose exec app composer install
npm install && npm run build     # ou: npm run dev (HMR, terminal separado)
docker compose exec app php artisan migrate --seed
docker compose restart app       # após editar PHP (OPcache travado)
```

## 2. Comandos úteis

```bash
# Migrations / seeders (classes individuais são idempotentes)
docker compose exec app php artisan migrate --force
docker compose exec app php artisan db:seed --class=Database\Seeders\CommunitySeeder --force

# Cache / assets
docker compose exec app php artisan optimize
docker compose exec app php artisan filament:assets   # após update do Filament

# Criar usuário admin via tinker
docker compose exec app php artisan tinker
>>> App\Models\User::create(['name' => 'Admin', 'email' => 'admin@paroquiabomjesus.org', 'password' => 'password', 'role' => 'admin']);

# Testes
docker compose exec app php artisan test
```

## 3. Acessos

| Serviço | URL | Credenciais |
|---------|-----|-------------|
| Site | http://localhost:8000 | - |
| Painel Admin | http://localhost:8000/admin | admin@paroquiabomjesus.org / password |
| Mailpit | http://localhost:8025 | - |
| PostgreSQL | localhost:5432 | user: sail, pass: password, db: parquia_bom_jesus |

## 4. Estrutura

```
app/
├── Filament/
│   ├── Resources/   (Page, Pastoral, Agent, Event, Post, Community, Photo, User + Pages/*)
│   └── Pages/       (ManageSettings — Configurações do Site)
├── Http/Controllers/ (Page, Pastoral, Event, Post, Community, Photo, Sitemap)
├── Models/          (Page, Pastoral, Agent, Event, Post, Community, Photo, Setting, User)
├── Policies/        (Agent, Community, Event, Photo, Post, User — admin x social_media)
└── Providers/       (AuthServiceProvider, Filament/AdminPanelProvider)

resources/js/
├── Components/      (CoverImage, Carousel)
├── Layouts/         (AuthenticatedLayout — header/nav/rodapé)
└── Pages/           (Home, Page, Pastoral, Event, Post, Community, Gallery)
```

## 5. Identidade visual

- Títulos/destaques: Azul Escuro `#01204c` (`text-primary`, `bg-primary`)
- Texto base: `#1f2937` (`text-text`) · Fundo: branco
- Exceção global: títulos dentro de `.bg-primary` são brancos (ver `app.css`)

## 6. Controle de acesso

| Perfil | Permissões |
|------|------------|
| **Admin** | Tudo (conteúdo + comunidades + usuários + configurações) |
| **Social Media** | Posts, Eventos e Galeria |

## 7. Rotas públicas (web.php)

| Rota | Descrição |
|------|-----------|
| `/` | Home (história, 6 eventos, 6 notícias, 8 fotos em carrosséis) |
| `/agenda`, `/agenda/{event}` | Eventos futuros/passados (páginações independentes) |
| `/pastorais`, `/pastorais/{pastoral}` | Pastorais + agentes |
| `/comunidades`, `/comunidades/{community}` | Matriz e capelas |
| `/noticias`, `/noticias/{post}` | Notícias (só publicadas; rascunho dá 404) |
| `/galeria` | Fotos com lightbox |
| `/pagina/{page:slug}` | Páginas dinâmicas (história, informações) |
| `/sitemap.xml` | Sitemap dinâmico |
| `/admin` | Filament (reservado) |
