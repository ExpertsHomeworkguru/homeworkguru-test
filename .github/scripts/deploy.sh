#!/usr/bin/env bash
# Uploads the files listed in upload.txt to $REMOTE_DIR on the server via lftp.
# Env: FTP_HOST FTP_USERNAME LFTP_PASSWORD REMOTE_DIR [FTP_PROTOCOL] [FTP_PORT]
set -euo pipefail

if [ ! -s upload.txt ]; then
  echo "Nothing to upload."; exit 0
fi
if ! command -v lftp >/dev/null; then
  sudo apt-get update -qq && sudo apt-get install -y -qq lftp > /dev/null
fi

proto="${FTP_PROTOCOL:-ftp}"
case "$proto" in
  sftp) port="${FTP_PORT:-22}" ;;
  *)    port="${FTP_PORT:-21}" ;;
esac
remote="${REMOTE_DIR%/}"

{
  echo "set cmd:fail-exit yes"
  echo "set net:max-retries 3"
  echo "set net:timeout 30"
  echo "set sftp:auto-confirm yes"
  echo "set ftp:passive-mode true"
  echo "set ftp:prefer-epsv no"
  echo "set net:reconnect-interval-base 5"
  if [ "$proto" = "ftps" ]; then
    echo "set ftp:ssl-force true"
    echo "set ftp:ssl-protect-data true"
  elif [ "$proto" = "ftp" ]; then
    echo "set ftp:ssl-allow no"
  fi
  while IFS= read -r f; do
    d=$(dirname "$f")
    q=${f//\"/\\\"}
    qd=${d//\"/\\\"}
    if [ "$d" != "." ]; then echo "mkdir -p -f \"$remote/$qd\""; fi
    echo "put \"$q\" -o \"$remote/$q\""
  done < upload.txt
  echo "bye"
} > deploy.lftp

url="ftp://$FTP_HOST"
[ "$proto" = "sftp" ] && url="sftp://$FTP_HOST"
lftp -u "$FTP_USERNAME" --env-password -p "$port" "$url" -f deploy.lftp
echo "Uploaded $(wc -l < upload.txt) file(s) to $remote" | tee -a "$GITHUB_STEP_SUMMARY"
