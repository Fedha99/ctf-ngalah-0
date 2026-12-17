FROM debian:bookworm-slim

RUN apt-get update \
    && apt-get install -y --no-install-recommends vsftpd \
    && rm -rf /var/lib/apt/lists/* \
    && mkdir -p /srv/ftp /var/run/vsftpd/empty

COPY files/ /srv/ftp/
COPY vsftpd.conf /etc/vsftpd.conf.template
COPY docker-entrypoint.sh /usr/local/bin/vsftpd-lab-entrypoint

RUN chmod -R a-w /srv/ftp \
    && chmod 0755 /usr/local/bin/vsftpd-lab-entrypoint

EXPOSE 21 21100-21110

CMD ["/usr/local/bin/vsftpd-lab-entrypoint"]
