# WordPress with Redis Cache - Docker Setup

This setup provides a local WordPress installation with Redis object caching using Docker.

## Stack Components

- **WordPress**: Latest official image
- **MariaDB**: Latest official image (MySQL-compatible database)
- **Redis**: Latest official image (in-memory cache)
- **phpMyAdmin**: Latest official image (database management tool)
- **WP-Cron**: WordPress CLI for reliable cron job execution

## Prerequisites

- Docker Engine 20.10+
- Docker Compose 2.0+

## Quick Start

1. Start the services:
```bash
docker-compose up -d
```

2. Access WordPress at: http://localhost:8080

3. Access phpMyAdmin at: http://localhost:8081

4. Complete the WordPress installation wizard

4. Install Redis Object Cache plugin:
   - Go to Plugins → Add New
   - Search for "Redis Object Cache"
   - Install and activate the plugin by Till Krüss
   - Go to Settings → Redis
   - Click "Enable Object Cache"

## Service Details

### WordPress
- **Port**: 8080 (mapped to container port 80)
- **Volume**: `wordpress_data` (persists WordPress files)
- **Redis Configuration**: Pre-configured via environment variables

### MariaDB
- **Database Name**: wordpress
- **Username**: wordpress
- **Password**: wordpress_password
- **Root Password**: root_password
- **Volume**: `mariadb_data` (persists database)

### Redis
- **Max Memory**: 256MB
- **Eviction Policy**: allkeys-lru (removes least recently used keys)
- **Volume**: `redis_data` (persists cache data)

### phpMyAdmin
- **Port**: 8081 (mapped to container port 80)
- **Login**: Use MariaDB credentials
  - Username: `wordpress` or `root`
  - Password: `wordpress_password` or `root_password`
- **Server**: Pre-configured to connect to MariaDB

### WP-Cron
- **Purpose**: Runs WordPress scheduled tasks reliably
- **Frequency**: Checks for due cron jobs every 60 seconds
- **Note**: WordPress's built-in WP-Cron is disabled (`DISABLE_WP_CRON = true`) in favor of this dedicated service
- **Benefits**: Ensures updates, scheduled posts, and plugin tasks run on time

### Must-Use Plugins (mu-plugins)
- **fix-is-mobile.php**: Compatibility shim for deprecated `is_mobile()` function
- **Purpose**: Allows older themes (like Fluida) to work with modern WordPress versions
- **Location**: `./mu-plugins/` directory (auto-loaded by WordPress)

## Useful Commands

### Start services
```bash
docker-compose up -d
```

### Stop services
```bash
docker-compose down
```

### View logs
```bash
docker-compose logs -f
```

### Restart services
```bash
docker-compose restart
```

### Remove all data (clean slate)
```bash
docker-compose down -v
```

### Access WordPress container shell
```bash
docker exec -it wordpress bash
```

### Access MariaDB shell
```bash
docker exec -it mariadb mysql -u wordpress -pwordpress_password wordpress
```

### Access Redis CLI
```bash
docker exec -it redis redis-cli
```

## Redis Object Cache Plugin

The recommended plugin is **Redis Object Cache** by Till Krüss:
- Compatible with WordPress 6.0+
- Supports Redis 5.0+
- Drop-in replacement for WordPress object cache
- Provides diagnostics and monitoring

### Verifying Redis Connection

After activating the plugin:
1. Navigate to Settings → Redis
2. Check the "Status" section
3. You should see "Connected" with Redis version info

## Security Notes

⚠️ **Important**: This configuration is for local development only!

For production use:
- Change all default passwords
- Use environment variables or secrets management
- Enable SSL/TLS
- Configure proper firewall rules
- Use specific version tags instead of `latest`

## Troubleshooting

### WordPress can't connect to database
- Ensure MariaDB container is running: `docker-compose ps`
- Check logs: `docker-compose logs mariadb`

### Redis not connecting
- Verify Redis container is running: `docker-compose ps`
- Check Redis logs: `docker-compose logs redis`
- Ensure Redis Object Cache plugin is installed and activated

### Port 8080 or 8081 already in use
Edit `docker-compose.yml` and change the port mapping:
```yaml
# For WordPress
ports:
  - "8082:80"  # Use 8082 instead

# For phpMyAdmin
ports:
  - "8083:80"  # Use 8083 instead
```

## Updating to Latest Versions

Pull the latest images:
```bash
docker-compose pull
docker-compose up -d
```

## Data Persistence

All data is stored in Docker volumes:
- `wordpress_data`: WordPress files and uploads
- `mariadb_data`: Database data
- `redis_data`: Redis cache (optional persistence)

To backup your data, use Docker volume backup commands or export from the containers directly.
