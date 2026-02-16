# michaelalves-2023

Personal website project (WordPress) with local Docker development.

## Requirements

- Docker Desktop

## Local setup

```bash
cp .env.example .env
docker compose up -d
```

Open: `http://localhost:8080`

## Restore bundled snapshot database (optional)

```bash
./scripts/import-snapshot-db.sh
```

## Stop local environment

```bash
docker compose down
```

## Repository notes

- `wp-config.php` is intentionally git-ignored (local secrets/config).
- Use `wp-config-sample.php` as the tracked template.
- `wp-snapshots/` is intentionally ignored (local backup artifacts).
