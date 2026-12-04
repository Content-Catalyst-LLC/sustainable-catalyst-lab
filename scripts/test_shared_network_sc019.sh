#!/usr/bin/env bash
# SC-019 Graph Studio shared network (opt-in): vendored runtime lock, adapter mapping, WordPress loader.
set -euo pipefail
cd "$(dirname "$0")/.."
lib=assets/lib/sc-shared-research-graph-3.84.0

echo "==> Shared network: lock and adapter (Node)"
node tests/test-shared-network-sc019.js

echo "==> Shared network: WordPress loader (PHP)"
php -l includes/class-sc-lab-graph-studio-shared-network-sc019.php >/dev/null
php tests/test-shared-network-sc019.php
tampered="$(mktemp -d)"
trap 'rm -rf "$tampered"' EXIT
mkdir -p "$tampered/assets/lib"
cp -R "$lib" "$tampered/assets/lib/"
echo "/* modified */" >> "$tampered/$lib/sc-shared-research-graph-runtime.js"
SC019_TAMPERED_DIR="$tampered" php tests/test-shared-network-sc019.php

echo "==> Native provenance contract unchanged"
php tests/test-v013585.php
