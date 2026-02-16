# Local Docker Setup (WordPress + MySQL)

## 1) Create env file

```bash
cp .env.example .env
```

Adjust values in `.env` if needed.
`WP_HOME` and `WP_SITEURL` are set to `http://localhost:8080` by default so old DB URLs from MAMP do not break local Docker access.

## 2) Start containers

```bash
docker compose up -d
```

Site URL: `http://localhost:8080` (or your `WORDPRESS_PORT`)

## 3) Restore the old site database (recommended)

This project already contains a Duplicator snapshot zip in `wp-snapshots/`.

```bash
./scripts/import-snapshot-db.sh
```

If you want to use a different snapshot file:

```bash
./scripts/import-snapshot-db.sh /path/to/your-archive.zip
```

## 4) Stop containers

```bash
docker compose down
```

To also remove the DB volume:

```bash
docker compose down -v
```
