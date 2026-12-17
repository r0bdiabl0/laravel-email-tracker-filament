#!/usr/bin/env bash
# Local vulnerability scan of this repo's dependencies with Grype.
# Fails on HIGH or CRITICAL findings. CI (.github/workflows/sbom.yml) is the
# hard gate, so a missing grype only warns.
set -euo pipefail

root="$(git rev-parse --show-toplevel 2>/dev/null || (cd "$(dirname "$0")/.." && pwd))"
cd "$root"

if ! command -v grype >/dev/null 2>&1; then
  echo "warning: grype is not installed, so the local vulnerability scan was skipped." >&2
  echo "         Install it with: brew install grype" >&2
  echo "         CI still scans every pull request." >&2
  exit 0
fi

exec grype dir:. --fail-on high \
  --exclude './**/node_modules/**' \
  --exclude './**/vendor/**' \
  --exclude './**/.next/**'
