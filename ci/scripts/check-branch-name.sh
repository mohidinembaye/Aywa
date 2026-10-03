#!/bin/sh
set -e

BRANCH="${CI_COMMIT_REF_NAME:-$(git rev-parse --abbrev-ref HEAD)}"
echo "Vérification du nom de la branche : $BRANCH"

if echo "$BRANCH" | grep -Eq "^(main|develop|(feat|fix|test|docs|ci|chore|hotfix)/i[0-9]{2}-[a-z0-9-]+|release/i12-[a-z0-9-]+)$"; then
  echo "Nom de branche valide."
else
  echo "ERREUR : Le nom de branche '$BRANCH' ne respecte pas la convention AYWA."
  echo "Format attendu : (feat|fix|test|docs|ci|chore)/iNN-description ou hotfix/vX.Y.Z-sujet"
  exit 1
fi
