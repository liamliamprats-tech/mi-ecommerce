#!/usr/bin/env bash
set -e

# Install deps if node_modules not exists
if [ ! -d "node_modules" ]; then
  npm ci
fi

npm run dev -- --host 0.0.0.0
