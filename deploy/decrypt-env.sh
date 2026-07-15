#!/usr/bin/env bash
# Decrypt .env.enc -> .env (used on the VPS during deploy)
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

INPUT="${1:-.env.enc}"
OUTPUT="${2:-.env}"

if [[ ! -f "$INPUT" ]]; then
  echo "ERROR: $INPUT not found."
  exit 1
fi

if [[ -z "${ENV_ENCRYPTION_KEY:-}" ]]; then
  if [[ -f deploy/.env.encryption-key ]]; then
    ENV_ENCRYPTION_KEY="$(tr -d '\r\n' < deploy/.env.encryption-key)"
  else
    echo "ERROR: ENV_ENCRYPTION_KEY is not set."
    exit 1
  fi
fi

PASSPHRASE="$(printf '%s' "$ENV_ENCRYPTION_KEY" | tr -d '\r\n')"
if [[ -z "$PASSPHRASE" ]]; then
  echo "ERROR: encryption passphrase is empty."
  exit 1
fi

TMP="$(mktemp)"
trap 'rm -f "$TMP"' EXIT

openssl enc -d -aes-256-cbc -pbkdf2 -iter 200000 \
  -in "$INPUT" \
  -out "$TMP" \
  -pass pass:"$PASSPHRASE"

mv -f "$TMP" "$OUTPUT"
chmod 640 "$OUTPUT"
trap - EXIT

echo "Decrypted $INPUT -> $OUTPUT"
