#!/usr/bin/env bash
#
# Backup do banco PostgreSQL + arquivos enviados (fotos).
# Uso: ./scripts/backup.sh   (rode a partir da raiz do projeto)
# Recomendado: agendar via cron no servidor de produção, ex. todo dia às 03h:
#   0 3 * * * cd /caminho/para/PBJ && ./scripts/backup.sh >> backups/backup.log 2>&1
#
set -euo pipefail

cd "$(dirname "$0")/.."

set -a
[ -f .env ] && . ./.env
set +a

STAMP=$(date +%Y%m%d-%H%M%S)
mkdir -p backups

echo "[${STAMP}] Backup do banco..."
docker compose exec -T pgsql pg_dump -U "${DB_USERNAME:-sail}" "${DB_DATABASE:-parquia_bom_jesus}" | gzip > "backups/db-${STAMP}.sql.gz"

echo "[${STAMP}] Backup dos arquivos..."
tar -czf "backups/files-${STAMP}.tar.gz" public/images public/build storage/app/public 2>/dev/null || true

echo "[${STAMP}] Limpando backups com mais de 30 dias..."
find backups -name 'db-*.sql.gz' -mtime +30 -delete
find backups -name 'files-*.tar.gz' -mtime +30 -delete

echo "[${STAMP}] OK: backups/db-${STAMP}.sql.gz + backups/files-${STAMP}.tar.gz"
