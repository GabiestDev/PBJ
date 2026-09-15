# Paróquia Senhor Bom Jesus — Site + Painel Admin

Site institucional da paróquia (Diocese de Montenegro/RS) com painel administrativo
para autonomia total da igreja na gestão do conteúdo.

**Stack:** Laravel 11 · Vue 3 + Inertia v1 · Tailwind v4 · Filament v3 ·
PostgreSQL 16 · Redis · Mailpit · Docker (imagem PHP enxuta própria)

## Subir o ambiente

```bash
cd D:\PBJ
docker compose up -d --build
docker compose exec app composer install
npm install
npm run build        # produção (manifest) — ou: npm run dev (HMR)
docker compose exec app php artisan migrate --seed
```

## Acessos

| Serviço | URL | Credenciais |
|---|---|---|
| Site | http://localhost:8000 | — |
| Painel Admin | http://localhost:8000/admin | `admin@paroquiabomjesus.org` / `password` (admin) · `comunicacao@paroquiabomjesus.org` / `password` (social media) |
| Mailpit | http://localhost:8025 | — |
| PostgreSQL | localhost:5432 | `sail` / `password` / `parquia_bom_jesus` |
| Redis | localhost:6379 | — |

## Regras de operação (importante)

```bash
# composer/artisan SEMPRE dentro do container (vendor mora em volume Linux)
docker compose exec app composer install
docker compose exec app php artisan migrate
docker compose exec app php artisan optimize

# Após editar qualquer PHP: restart (OPcache travado por performance)
docker compose restart app

# Após update do Filament: republicar assets
docker compose exec app php artisan filament:assets
```

## Rotas públicas

`/` · `/agenda` · `/pastorais` · `/comunidades` · `/noticias` · `/galeria` ·
`/pagina/{slug}` · `/sitemap.xml` — `/admin` é do Filament.

## Backup e produção

```bash
./scripts/backup.sh        # (no servidor Linux) dump do banco + fotos
```
Ver checklist completo em [`DEPLOY.md`](DEPLOY.md). Comandos do dia a dia em [`COMANDOS.md`](COMANDOS.md).
