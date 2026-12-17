# Prince Pentest Lab — Campaign 001

A small, intentionally vulnerable Linux target for one TKJ classroom. The campaign runs a PHP/Apache and SSH target plus a separate anonymous FTP service. All published ports bind to loopback by default.

## Local setup

The ignored `private/` directory contains the lab-only admin hash, Tono password, and flags. This checkout has local values already. For a fresh checkout, create them before starting Compose:

```sh
mkdir -p private
cp private/admin_credentials.php.example private/admin_credentials.php
php -r 'echo password_hash("password123", PASSWORD_DEFAULT), PHP_EOL;'
```

Put the generated hash in `private/admin_credentials.php`; create `private/tono_password`, `private/user_flag`, and `private/root_flag` with one value per file. Use dummy lab values only. Protect the files and directory:

For example, a fresh instructor setup can generate a dummy Tono password and random flags locally:

```sh
openssl rand -hex 8 > private/tono_password
printf 'CTF{user_%s}\n' "$(openssl rand -hex 8)" > private/user_flag
printf 'CTF{root_%s}\n' "$(openssl rand -hex 8)" > private/root_flag
cp instructor/credentials.example instructor/credentials.txt
```

Fill the ignored instructor record with the chosen admin password, Tono password, and flag values. Then protect the files and prepare local Compose settings:

```sh
chmod 700 private
chmod 644 private/admin_credentials.php
chmod 600 private/tono_password private/user_flag private/root_flag instructor/credentials.txt
cp .env.example .env
```

Keep `instructor/credentials.txt` and everything except the PHP example file in `private/` out of Git.

The admin hash file is mounted read-only at `/var/www/private/admin_credentials.php`, outside the public document root. Secrets are excluded from Git. `instructor/credentials.txt` is a local, ignored instructor record.

Start both services:

```sh
docker compose config
docker compose up -d --build
docker compose ps
```

Open <http://127.0.0.1:8080/>. SSH is available at `127.0.0.1:2222`; FTP control is at `127.0.0.1:2121`, with passive ports 21100–21110. Learners should use the credentials in the instructor-only local record.

## Campaign and safety

The learner path is: anonymous FTP notice → information disclosure → admin password audit → dashboard → authenticated PHP upload → execution as `www-data` → Tono credential discovery → SSH → `find` sudo rule → container root flag. The vulnerable upload and sudo rule are intentional and must only be used against this disposable lab.

See [learner briefing](learner/briefing.md), [hints](learner/hints.md), [architecture](docs/architecture.md), and the instructor-only materials under `instructor/`.

Reset the shared lab with:

```sh
./scripts/reset-lab.sh
```

The script asks for confirmation, then recreates only the two Compose services. It does not delete images, volumes, unrelated containers, or Docker resources. Resetting affects every student using this shared target.

## Classroom server (optional)

Local loopback is the default. For a dedicated classroom server only, copy `.env.example` to `.env`, then set `LAB_BIND_IP` and `FTP_PASV_ADDRESS` to that server's private classroom LAN IPv4 address. Keep the host firewall and school network policy under the instructor's control. Never use a public Internet address. Restart using the same Compose command. Passive FTP advertises `FTP_PASV_ADDRESS` and publishes the configured passive range on `LAB_BIND_IP`.

This optional LAN configuration is documented but not enabled or runtime-tested here.
