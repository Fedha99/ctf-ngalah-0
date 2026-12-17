# Remediation checklist

- Replace the weak admin password with a unique, high-entropy credential. Keep the password hash outside the public root and restrict access to it.
- Add login rate limiting, monitoring, and multi-factor authentication for real administrative systems.
- Reject executable uploads. Validate extension, MIME type, file signature, size, and authorization. Store files outside the web root with non-executable permissions and serve them through a controlled download handler.
- Remove credentials from user-readable files and rotate any credential that may have been exposed. Prefer short-lived secrets and SSH keys.
- Disable SSH password authentication for production and restrict SSH reachability to a management network.
- Remove `NOPASSWD: /usr/bin/find`; use a narrowly scoped, root-owned command with fixed arguments if an automation exception is justified.
- Keep targets unprivileged, without host mounts or Docker socket access. Bind development ports to loopback and use an internal bridge.
- After the lesson, reset the shared target and review instructor access to the ignored local secrets.
