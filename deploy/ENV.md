# Encrypt production env and ship ciphertext with deploys
#
# Source of truth on your machine:  .env.production  (gitignored)
# Artifacts in git:                 .env.enc         (ciphertext only)
# Passphrase:                       deploy/.env.encryption-key (gitignored)
#                                   → also GitHub secret ENV_ENCRYPTION_KEY
#
# Encrypt / re-encrypt after editing .env.production:
#      bash deploy/encrypt-env.sh
#
# GitHub → Settings → Secrets → Actions:
#      ENV_ENCRYPTION_KEY = contents of deploy/.env.encryption-key
#
# On each deploy the workflow syncs .env.enc, decrypts to /var/www/html/guns/.env
#
# Rotate passphrase:
#      rm deploy/.env.encryption-key
#      bash deploy/encrypt-env.sh
#      update GitHub secret ENV_ENCRYPTION_KEY
#      commit/push new .env.enc
