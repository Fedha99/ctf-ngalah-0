# Instructor solution — Campaign 001: FTP to Root

## Credentials and flags

Use the ignored local record in `instructor/credentials.txt` for the actual lab values. The admin application stores only a `password_hash()` value. Flags are random per this lab setup; their current values are in the local instructor record and `private/` files. Do not distribute that record to learners.

## Intended chain and evidence

1. Connect anonymously to FTP on port 2121 and retrieve `notice.txt`. Anonymous reads work; write operations must receive a 550 rejection.
2. Browse the disclosed public operations memo at `/secret_dir/ops-readme.txt`. It identifies the admin account, form fields, and response markers without revealing the password.
3. Audit only the root form with `wordlists/admin-small.txt`. The lab password is one entry in the approved list; Hydra-compatible failure marker is `AUTH_FAILED`, and a successful dashboard response contains `AUTH_OK`. Use the loopback-only command below; do not use an external address or an expanded wordlist.

   ```sh
   hydra -l admin -P wordlists/admin-small.txt 127.0.0.1 -s 8080 http-post-form \
     "/:username=^USER^&password=^PASS^:F=AUTH_FAILED" -V
   ```

4. Submit the credentials by HTTP POST. Success renders the dashboard directly (no redirect), regenerates the session ID, and sets a session cookie.
5. Upload a small harmless PHP proof file through `/admin/upload.php`. It should print `id -un`; the output must be `www-data`. The weakness is missing file-type/content validation combined with PHP execution in the upload directory.
6. From the web worker context, inspect `/home/tono/.local/share/maintenance.txt`. It reveals the dummy Tono SSH password. Connect to `127.0.0.1:2222` as `tono`; `cat ~/user.txt` yields the user flag.
7. Run `sudo -l` as Tono. The rule permits `/usr/bin/find` as root without a password. In this disposable container, the standard `find -exec` feature can run a command with that root identity. To demonstrate the final boundary using only the flag, run:

   ```sh
   sudo -n /usr/bin/find /root -maxdepth 1 -name root.txt -exec /bin/cat {} \;
   ```

   The root flag is mode 0600 and owned by root.

## Root causes and remediation

- Weak admin password: enforce long unique passphrases, rate limits, lockout controls, MFA where appropriate, and monitor failed attempts.
- Upload execution: allowlist extensions and content types, inspect content, generate server-side names, store uploads outside the web root, disable script handlers there, and apply size limits.
- Credential disclosure: never store reusable credentials in web-readable files; use a protected secret store and rotate credentials after exposure.
- SSH password access: prefer key-based access, disable password authentication where practical, use least privilege, and monitor login attempts.
- Sudo `find`: remove broad interpreters and escape-capable utilities from NOPASSWD rules. Grant only a fixed, root-owned wrapper with validated arguments when automation is necessary.
- Container boundaries: retain loopback bindings, an internal bridge, no host mounts, no Docker socket, and no privileged mode. Rebuild the disposable target after each class.

## Reset

Explain that reset affects every student, then run `./scripts/reset-lab.sh` and confirm. It recreates the two Compose services without deleting volumes, images, or unrelated Docker resources. Validate with `docker compose ps`, then recheck HTTP and FTP before the next session.
