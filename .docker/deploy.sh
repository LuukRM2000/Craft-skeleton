#!/bin/bash

set -x

# Prepare
docker-compose pull
docker-compose build --pull

# Download dependencies with current user
docker-compose run -T --rm php composer install --no-progress --optimize-autoloader --no-dev

# Publish
docker-compose up -d --remove-orphans --force-recreate
docker-compose exec -T php php craft migrate/all
docker-compose exec -T php php craft project-config/apply
docker-compose exec -T php bash ./.docker/clear-caches.sh

set +x
