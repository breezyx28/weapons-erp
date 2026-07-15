#!/usr/bin/env bash
# Encrypt .env.production -> .env.enc (commit .env.enc only; never commit plaintext env files)
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

INPUT="${1:-.env.production}"
OUTPUT="${2:-.env.enc}"
KEY_FILE="deploy/.env.encryption-key"

if [[ ! -f "$INPUT" ]]; then
  echo "ERROR: $INPUT not found. Create your production env file first."
  exit 1
fi

mkdir -p deploy

if [[ ! -f "$KEY_FILE" ]]; then
  umask 077
  openssl rand -base64 48 | tr -d '\n\r' > "$KEY_FILE"
  echo "Generated new key -> $KEY_FILE (gitignored)"
fi

PASSPHRASE="$(tr -d '\r\n' < "$KEY_FILE")"
if [[ -z "$PASSPHRASE" ]]; then
  echo "ERROR: $KEY_FILE is empty."
  exit 1
fi

openssl enc -aes-256-cbc -pbkdf2 -iter 200000 -salt \
  -in "$INPUT" \
  -out "$OUTPUT" \
  -pass pass:"$PASSPHRASE"

chmod 600 "$OUTPUT" 2>/dev/null || true

echo "Wrote $OUTPUT from $INPUT"
echo "Add $KEY_FILE contents as GitHub secret ENV_ENCRYPTION_KEY."
echo "Then commit and push .env.enc only."
