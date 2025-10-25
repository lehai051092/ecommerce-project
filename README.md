# sway

### Installation

Run Docker-Compose
```bash
docker-compose up -d | docker compose up -d
```

Run Cli

```bash
docker-compose exec phpfpm bash | docker compose exec phpfpm bash
```

Copy env
```bash
cp -r app/etc/env.local app/etc/env.php
```

Composer install
```bash
composer install
```

Setup upgrade
```bash
bin/magento setup:upgrade
```

Fix /etc/hosts
```bash
127.0.0.1 dev.sway
```

Dump Database
```bash
docker compose run db mysqldump -umagento -pmagento -hdb magento > db_2-4-6-p1.sql
```

Adminer
```bash
http://localhost:81
```
