FROM php:8.2-apache-bookworm

RUN apt-get update \
    && apt-get install -y --no-install-recommends openssh-server sudo iproute2 iputils-ping vim \
    && rm -rf /var/lib/apt/lists/*

RUN useradd --uid 10001 --create-home --shell /bin/bash tono \
    && chmod 0755 /home/tono \
    && install -d -m 0755 /run/sshd /var/www/private \
    && install -d -o www-data -g www-data -m 0755 /var/www/html/uploads \
    && printf '%s\n' \
      'Port 22' \
      'PasswordAuthentication yes' \
      'PermitRootLogin no' \
      'KbdInteractiveAuthentication no' \
      > /etc/ssh/sshd_config.d/00-prince-lab.conf \
    && printf '%s\n' 'tono ALL=(root) NOPASSWD: /usr/bin/find' > /etc/sudoers.d/tono-lab \
    && chmod 0440 /etc/sudoers.d/tono-lab \
    && visudo -c \
    && sshd -t

COPY src/ /var/www/html/
COPY docker/entrypoint.sh /usr/local/bin/prince-lab-entrypoint

RUN install -d -o www-data -g www-data -m 0755 /var/www/html/uploads \
    && chmod 0755 /var/www/html \
    && chmod 0755 /usr/local/bin/prince-lab-entrypoint

EXPOSE 80 22

CMD ["/usr/local/bin/prince-lab-entrypoint"]
