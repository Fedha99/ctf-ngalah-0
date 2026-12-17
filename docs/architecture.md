# Architecture

```text
Host loopback (default)
  127.0.0.1:8080 ──> web container: Apache + PHP 8.2 + OpenSSH + sudo
  127.0.0.1:2222 ──> same web container: sshd
  127.0.0.1:2121 ──> FTP container: vsftpd, anonymous read-only
  127.0.0.1:21100-21110 ──> FTP passive data ports
                 both services on ctf-ngalah_ctf (user-defined internal bridge)
```

The web and SSH services share the target container. FTP remains separate. Compose publishes only loopback ports by default, and the bridge is marked internal to prevent container egress. The admin hash is a read-only bind mount outside `DocumentRoot`; Tono's password and both flags enter the container as Compose file secrets. No Docker socket, host root mount, privileged mode, host network, or systemd is used.

`www-data` owns the upload directory. PHP execution there is deliberately enabled for the challenge. Tono has a discoverable password note and a `NOPASSWD` rule for `/usr/bin/find`; the final root privilege is inside this container. Container root is not host root, and the project provides no container escape mechanism.

For optional classroom LAN access, set `LAB_BIND_IP` and `FTP_PASV_ADDRESS` in ignored `.env` to the dedicated server's private address. This setting is not enabled by default. The instructor must independently confirm local network policy and passive FTP reachability before a class uses it.
