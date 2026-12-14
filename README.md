# Laravel + Vue + Redis Word Dictionary

Laravel + Vue dictionary app (102,105 words) running in Docker with the dictionary loaded from SQLite into Redis.

## Build and start containers

```bash
docker compose build --progress=plain
docker compose up -d
```

## Verify containers are running

```bash
docker ps
```

## Check startup logs

```bash
docker logs -f dictionary-app
```

## Verify words loaded in Redis

```bash
docker exec dictionary-app php artisan tinker --execute="echo Illuminate\Support\Facades\Redis::hlen('dictionary:by_id');"
```

## Reload dictionary into Redis (if needed)

```bash
docker exec dictionary-app php artisan dictionary:load-redis --force
```

## URLs

- App: `http://localhost:8000`
- Search via Redis: `http://localhost:8000/api/search?q=verbose&driver=redis`
- Search via SQLite: `http://localhost:8000/api/search?q=verbose&driver=sqlite`

## Stop containers

```bash
docker compose down
```

To also remove volumes and reset the database/Redis data:

```bash
docker compose down -v
```