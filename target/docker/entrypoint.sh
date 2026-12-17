#!/bin/sh
set -eu

if [ ! -r /run/secrets/tono_password ] || [ ! -r /run/secrets/user_flag ] || [ ! -r /run/secrets/root_flag ]; then
    echo "Required lab secrets are missing or unreadable under /run/secrets." >&2
    exit 1
fi

tono_password=$(cat /run/secrets/tono_password)
case "$tono_password" in
    ''|*[!A-Za-z0-9_-]*) echo "The Tono password secret must contain only letters, digits, underscore, or hyphen." >&2; exit 1 ;;
esac
printf 'tono:%s\n' "$tono_password" | chpasswd
unset tono_password

install -d -o tono -g tono -m 0755 /home/tono/.local/share
printf 'Account: tono\nSSH password: %s\n' "$(cat /run/secrets/tono_password)" > /home/tono/.local/share/maintenance.txt
chown tono:tono /home/tono/.local/share/maintenance.txt
chmod 0644 /home/tono/.local/share/maintenance.txt

install -o tono -g tono -m 0600 /run/secrets/user_flag /home/tono/user.txt
install -o root -g root -m 0600 /run/secrets/root_flag /root/root.txt

mkdir -p /run/sshd
/usr/sbin/sshd
exec apache2-foreground
