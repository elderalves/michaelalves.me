#!/usr/bin/env bash

set -euo pipefail

DEFAULT_SNAPSHOT="wp-snapshots/20230220_michaelalves_86773a30dd2a85de1193_20230220163111_archive.zip"
SNAPSHOT_ZIP="${1:-$DEFAULT_SNAPSHOT}"

if [[ ! -f "$SNAPSHOT_ZIP" ]]; then
  echo "Snapshot zip not found: $SNAPSHOT_ZIP" >&2
  exit 1
fi

if ! command -v unzip >/dev/null 2>&1; then
  echo "Missing required command: unzip" >&2
  exit 1
fi

if ! command -v docker >/dev/null 2>&1; then
  echo "Missing required command: docker" >&2
  exit 1
fi

SQL_PATH="$(unzip -Z1 "$SNAPSHOT_ZIP" | grep -E '^dup-installer/dup-database.*\.sql$' | head -n 1 || true)"

if [[ -z "$SQL_PATH" ]]; then
  echo "Could not find a SQL dump in: $SNAPSHOT_ZIP" >&2
  exit 1
fi

echo "Importing SQL dump from: $SQL_PATH"

unzip -p "$SNAPSHOT_ZIP" "$SQL_PATH" | docker compose exec -T db sh -c \
  'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"'

echo "Import completed."
