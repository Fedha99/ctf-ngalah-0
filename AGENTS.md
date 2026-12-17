
# Prince Pentest Lab - Project Rules

## Project Identity
Educational penetration testing lab for one TKJ classroom.

## Technology
- Debian Bookworm
- Docker Engine
- Docker Compose
- Apache
- PHP 8.2
- vsftpd
- OpenSSH

## Architecture Rules
- Preserve existing project structure unless a change is necessary.
- Keep FTP separate from the main Linux target.
- Web and SSH belong to the same target environment.
- Keep vulnerable targets isolated.
- Never expose Docker socket or host filesystem.
- Never use privileged containers.
- Do not use host network mode.

## Development Rules
- Inspect existing files before editing.
- Do not invent configuration or assume files exist.
- Explain the reason for every architectural change.
- Validate Docker Compose before deployment.
- Preserve working components.
- Do not reinstall dependencies unnecessarily.
- Avoid unnecessary abstraction.

## Safety Rules
- All vulnerability testing must stay within the authorized lab.
- Use dummy credentials only.
- Do not target external systems.
- Keep RCE and privilege escalation contained inside disposable targets.
- Require approval before destructive commands.

## Workflow
1. Inspect.
2. Explain findings.
3. Propose changes.
4. Wait for approval.
5. Implement one milestone.
6. Test.
7. Report changed files and results.

