# Security baseline and release checklist

This checklist applies to the MANAINFO plugin repository. It is not a claim that the live manainfo.com website or its hosting environment has been audited.

## Scope separation

- The public plugin repository must contain distributable plugin source and documentation only.
- Never commit WordPress configuration files, database exports, backups, private uploads, server logs, API keys, salts, passwords, SSH keys, payment credentials, or customer/citizen records.
- Keep production credentials and deployment configuration outside the repository.
- Test changes on a staging or local WordPress installation before production deployment.
- Do not run unreviewed repository code against the production website.

## WordPress application checks

Before each release, verify:

- All privileged write operations check a nonce and the relevant capability.
- All input is validated and sanitized; all output is escaped for its output context.
- REST metadata permissions are limited to users who can edit the specific service post.
- Public endpoints do not expose private drafts, private metadata, or editor-only data.
- Official URLs accept only expected schemes and are escaped when rendered.
- Search input and query size are bounded.
- Errors do not disclose filesystem paths, credentials, SQL, or stack traces.
- The plugin does not collect Aadhaar numbers, OTPs, passwords, bank credentials, payment-card details, or identity documents.

## Repository checks

- Keep the repository public only for code intended for public distribution.
- Enable GitHub secret scanning and push protection where available.
- Enable Dependabot security updates and dependency review where dependencies are introduced.
- Use least-privilege GitHub Actions permissions; pin third-party actions to reviewed immutable commit SHAs.
- Require review of changes to workflows, release scripts, and security-sensitive PHP.
- Scan commits and release archives for secrets before publishing.
- Keep a supported-version policy and a private vulnerability-reporting route.

## Production website safeguards (site owner / hosting administrator)

These checks must be performed in the hosting and WordPress administration environment; a GitHub repository review cannot verify them:

- Confirm current, supported WordPress, PHP, theme, and plugin versions.
- Maintain tested off-site backups of both files and database; periodically test restoration.
- Enforce HTTPS and secure administrator access with unique passwords and multi-factor authentication.
- Remove unused plugins, themes, admin accounts, and stale application passwords.
- Use least-privilege WordPress roles; do not use shared administrator accounts.
- Protect hosting control panel, SFTP/SSH, database, DNS, and domain registrar accounts with MFA.
- Keep file permissions restrictive and disable dashboard file editing where operationally appropriate.
- Use hosting-level WAF/rate limiting and monitor authentication, PHP, and web-server logs.
- Never expose backups, debug logs, environment files, or database dumps from the web root.
- Review third-party plugins and extensions before updates; test updates on staging.

## Release gate

Do not describe the website as secure or audited until the relevant production checks have actually been completed and evidence recorded. Record the date, scope, tester, findings, and remediation for each review.

This document is operational guidance, not a penetration-test report or a guarantee of security.
