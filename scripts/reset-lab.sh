#!/bin/sh
set -eu

project_dir=$(CDPATH= cd -- "$(dirname -- "$0")/.." && pwd)
cd "$project_dir"

printf '%s\n' 'This will recreate the shared Prince Pentest Lab web and FTP services.'
printf '%s' 'All students will lose container-local progress. Continue? Type yes: '
IFS= read -r answer || answer=
if [ "$answer" != 'yes' ]; then
    printf '%s\n' 'Reset cancelled.'
    exit 1
fi

exec docker compose up -d --build --force-recreate web ftp
