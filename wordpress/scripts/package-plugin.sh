#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
PLUGIN_DIR="${ROOT_DIR}/tald-directory"
DIST_DIR="${ROOT_DIR}/dist"
ZIP_PATH="${DIST_DIR}/tald-directory.zip"

echo "==> Checking JS syntax..."
node --check "${PLUGIN_DIR}/assets/js/tald-directory.js"

if command -v php >/dev/null 2>&1; then
  echo "==> Checking PHP syntax across tald-directory/..."
  find "${PLUGIN_DIR}" -name '*.php' -print0 | xargs -0 -n 1 php -l
else
  echo "==> Note: local php CLI not installed; skipping php -l."
fi

mkdir -p "${DIST_DIR}"
rm -f "${ZIP_PATH}"

echo "==> Building ${ZIP_PATH}..."
(
  cd "${ROOT_DIR}"
  zip -r "${ZIP_PATH}" tald-directory \
    -x "*.DS_Store" "*__MACOSX*" "*.git*"
)

ls -lh "${ZIP_PATH}"
echo "==> Done."
