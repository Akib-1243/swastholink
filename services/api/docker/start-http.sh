#!/bin/sh
set -eu
port="${PORT:-8000}"
case "$port" in ''|*[!0-9]*) exit 1;; esac
[ "$port" -gt 0 ] && [ "$port" -le 65535 ] || exit 1
sed "s/__PORT__/$port/g" /app/docker/nginx.conf > /tmp/nginx/nginx.conf
nginx -t -c /tmp/nginx/nginx.conf
exec supervisord -c /app/docker/supervisord.conf
