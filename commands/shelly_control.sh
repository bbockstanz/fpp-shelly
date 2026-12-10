#!/bin/bash
IP="$1"
CHANNEL="${2:-0}"
ACTION="${3:-on}"

if [ -z "$IP" ]; then
  echo "Error: Missing Shelly IP address"
  exit 1
fi

curl -s -m 3 "http://${IP}/relay/${CHANNEL}?turn=${ACTION}" > /dev/null
