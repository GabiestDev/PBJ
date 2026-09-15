# Guia de Produção — Paróquia Senhor Bom Jesus

Checklist para publicar o site em um servidor (VPS) com domínio e HTTPS.

## 1. Servidor
- VPS com Docker + Docker Compose instalados (qualquer distro Linux).
- Apontar o DNS do domínio para o IP do servidor.
- Clonar/copiar o projeto para o servidor (ex: `/opt/PBJ`).

## 2. Variáveis de ambiente (`.env` de produção)
Ajustar na cópia do servidor (nunca commitar senhas):
```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://SEU-DOMINIO
DB_PASSWORD=<senha-forte-nova>
MAIL_MAILER=smtp
MAIL_HOST=<provedor>
MAIL_PORT=587
MAIL_USERNAME=<usuario>
MAIL_PASSWORD=<senha>
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="psbj@diocesemontenegro.org.br"
```
Gerar nova chave: `docker compose exec app php artisan key:generate --force`

## 3. HTTPS
Opção simples: subir um proxy reverso (Caddy ou Traefik) na frente da porta 8000
do serviço `app`, com emissão automática de certificado (Let's Encrypt).

## 4. Subida inicial
```bash
docker compose up -d --build
docker compose exec app php artisan migrate --force
docker compose exec app php artisan db:seed --force   # só na 1ª vez (cria admin)
docker compose exec app php artisan storage:link
docker compose exec app php artisan filament:assets
docker compose exec app php artisan optimize
npm ci && npm run build
```
Criar o usuário admin inicial e **trocar a senha** em `/admin/usuarios`.

## 5. Rotina
- **Backup diário**: agendar `scripts/backup.sh` via cron (ver cabeçalho do script).
  Testar restauração ao menos 1x: `gunzip -c backups/db-ARQUIVO.sql.gz | docker compose exec -T pgsql psql -U sail parquia_bom_jesus`
- **Após `composer update` com Filament novo**: `filament:assets` + `optimize`.
- **Após editar PHP**: `docker compose restart app` (OPcache travado por performance).
- **robots.txt**: ajustar a linha do `Sitemap` com o domínio oficial.
- **Fila**: o envio de e-mail do "Fale conosco" é síncrono (sem worker necessário).
  Se um dia enfileirar (ShouldQueue), subir `php artisan queue:work` supervisionado.

## 6. O que NÃO levar para produção
- `APP_DEBUG=true`, Mailpit como SMTP, senhas fracas (`password`).
- Remover `scripts/backup.sh`? Não — manter, é a rotina de backup.
