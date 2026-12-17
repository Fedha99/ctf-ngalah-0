# Learner briefing — Campaign 001: FTP to Root

## Mission

You are auditing a disposable training machine. Begin with the anonymous FTP service, follow the information it provides, and document each access boundary you cross until you can read the final root flag inside the target container.

## Learning goals

- Distinguish anonymous read access from write access on FTP.
- Use disclosed application details to assess a weak password with a small approved wordlist.
- Understand how a PHP session protects an admin dashboard.
- Explain why accepting executable uploads creates code execution as the web worker.
- Identify how exposed files can reveal another account's SSH credential.
- Read a sudoers rule and explain why broad `find` permission is dangerous.
- Keep all testing inside the local Docker lab.

## Lab addresses

- Web: `http://127.0.0.1:8080/`
- FTP: `127.0.0.1:2121` (anonymous, read-only)
- SSH: `127.0.0.1:2222` (credential discovered during the exercise)

Use the approved short wordlist at `wordlists/admin-small.txt` and get access details from the instructor. Do not scan or test any other host. Do not run large brute-force jobs. The dashboard upload stage is intentionally vulnerable; upload only a harmless training proof file supplied or approved by the instructor.

## Evidence to record

Keep a short lab log with the FTP notice, the authentication result markers, the session behavior, the upload response and execution identity, the Tono access proof, the sudo rule, and the two flags. Explain the root cause at each stage and one defense that would prevent it.
