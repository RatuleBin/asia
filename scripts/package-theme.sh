#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
SLUG="denson-construction"
OUT_ZIP="${1:-${ROOT_DIR}/${SLUG}.zip}"
TMP_DIR="$(mktemp -d)"

trap 'rm -rf "$TMP_DIR"' EXIT

mkdir -p "${TMP_DIR}/${SLUG}"

# Copy theme files while excluding git, dev tooling, and build artifacts.
tar -C "${ROOT_DIR}" \
  --exclude='.git' \
  --exclude='.gitignore' \
  --exclude='docker-compose.yml' \
  --exclude='scripts' \
  --exclude='tests' \
  --exclude='docs' \
  --exclude='node_modules' \
  --exclude='.playground' \
  --exclude='*.zip' \
  --exclude='.DS_Store' \
  -cf - . | tar -C "${TMP_DIR}/${SLUG}" -xf -

rm -f "${OUT_ZIP}"
(cd "${TMP_DIR}" && zip -rq "${OUT_ZIP}" "${SLUG}")

echo "Built WordPress theme package: ${OUT_ZIP} ($(du -h "${OUT_ZIP}" | cut -f1))"
