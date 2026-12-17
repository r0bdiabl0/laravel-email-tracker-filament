# CLAUDE.md

## Dependencies, SBOM, and AI components

- Install packages only through the package manager, and commit the lockfile in the same change. Never hand-edit lockfiles.
- Before adding a package, verify it exists on the official registry under that exact name and is actively maintained. AI-suggested package names are a known attack vector.
- Prefer existing dependencies. Justify any new one in the PR description.
- No `latest`, `*`, or git-branch versions.
- Allowed licenses: MIT, Apache-2.0, BSD-2/3-Clause, ISC, MPL-2.0. Ask before adding GPL, AGPL, SSPL, unlicensed, or custom-licensed packages.
- Run `scripts/vuln-scan.sh` after any dependency change. Never use `git commit --no-verify`.
- When a scan fails, upgrade to a fixed version. If no fix exists, report the package, CVE, severity, and whether our code uses the vulnerable function, then wait for the owner's decision.
- Never edit the SBOM workflow (`.github/workflows/sbom.yml`), `.githooks/`, or `.grype.yaml`, lower the severity cutoff, or disable fail-build without the owner's explicit approval.
- Update `docs/ai-inventory.yml` in the same PR as any change to AI model usage.
