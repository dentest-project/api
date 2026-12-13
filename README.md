# Dentest API

Legacy HTTP endpoints kept for the VSCode and JetBrains extensions. Both answer through Ketal's JSON-RPC API, set with `KETAL_URL`:

- `GET /pull/features` calls `PullFeatures`.
- `GET /pull/paths` calls `PullFolders`.

Both read the pull token from `Authorization: Pull <token>`.

The database service still lives in this project's compose files. Ketal owns its schema (`ketal migrate`).

## Development

```bash
docker compose up --build
```
