#!/bin/bash
# Essaie le site comme un vrai visiteur. Avant : docker compose up -d
set -euo pipefail
SITE="http://localhost:8091/index.php"
COMPTE="username=essai&email=essai@example.com&password=essai"
SESSION=$(mktemp)

echo "1. Je crée un compte"
curl -fsS "$SITE?action=register" -d "$COMPTE" > /dev/null

echo "2. Je me connecte"
curl -fsS "$SITE?action=login" -d "$COMPTE" -c "$SESSION" > /dev/null

echo "3. Je cherche une pomme"
PAGE=$(curl -fsS "$SITE?action=searchWithCode" -d "query=Pomme" -b "$SESSION")

if [[ "$PAGE" == *"Red_Apple.jpg"* ]]; then
    echo "Le site fonctionne."
else
    echo "Erreur : la pomme n'apparaît pas."
    exit 1
fi
