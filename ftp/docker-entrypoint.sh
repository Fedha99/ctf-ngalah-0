#!/bin/sh
set -eu

address=${FTP_PASV_ADDRESS:-127.0.0.1}
case "$address" in
    ''|*[!0-9.]*|.*|*.)
        echo "FTP_PASV_ADDRESS must be an IPv4 address." >&2
        exit 1
        ;;
esac
old_ifs=$IFS
IFS=.
set -- $address
IFS=$old_ifs
if [ "$#" -ne 4 ]; then
    echo "FTP_PASV_ADDRESS must be a valid IPv4 address." >&2
    exit 1
fi
for octet in "$@"; do
    if [ -z "$octet" ] || [ "$octet" -gt 255 ]; then
        echo "FTP_PASV_ADDRESS must be a valid IPv4 address." >&2
        exit 1
    fi
done

cp /etc/vsftpd.conf.template /etc/vsftpd.conf
printf '%s\n' "pasv_address=$address" >> /etc/vsftpd.conf
exec /usr/sbin/vsftpd /etc/vsftpd.conf
