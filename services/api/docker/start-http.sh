#!/bin/sh
set -eu
port="${PORT:-8000}"
case "$port" in ''|*[!0-9]*) exit 1;; esac
sed "s/__PORT__/$port/g" /app/docker/nginx.conf > /etc/nginx/sites-available/default
nginx -t
exec supervisord -c /app/docker/supervisord.conf
