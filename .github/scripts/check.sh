#!/usr/bin/env bash
# Dry-run check: logs in and confirms index.php exists in both site folders. Uploads nothing.
# Env: FTP_HOST FTP_USERNAME LFTP_PASSWORD TEST_DIR LIVE_DIR [FTP_PROTOCOL] [FTP_PORT]
set -uo pipefail
command -v lftp >/dev/null || { sudo apt-get update -qq && sudo apt-get install -y -qq lftp > /dev/null; }
proto="${FTP_PROTOCOL:-ftp}"
case "$proto" in sftp) port="${FTP_PORT:-22}" ;; *) port="${FTP_PORT:-21}" ;; esac
url="ftp://$FTP_HOST"; [ "$proto" = "sftp" ] && url="sftp://$FTP_HOST"
opts="set net:max-retries 2; set net:timeout 20; set sftp:auto-confirm yes; set ftp:passive-mode true;"
[ "$proto" = "ftps" ] && opts="$opts set ftp:ssl-force true; set ftp:ssl-protect-data true;"
[ "$proto" = "ftp" ] && opts="$opts set ftp:ssl-allow no;"
ok=true
for pair in "test:$TEST_DIR" "live:$LIVE_DIR"; do
  name="${pair%%:*}"; dir="${pair#*:}"; dir="${dir%/}"
  if out=$(lftp -u "$FTP_USERNAME" --env-password -p "$port" "$url" -e "$opts cls -1 \"$dir/index.php\" \"$dir/View/Layouts/\" ; bye" 2>&1); then
    echo "OK  $name: logged in and found $dir/index.php and $dir/View/Layouts" | tee -a "$GITHUB_STEP_SUMMARY"
  else
    echo "::error::$name: could not log in or find $dir/index.php and $dir/View/Layouts"
    echo "FAIL $name ($dir): $out" | tee -a "$GITHUB_STEP_SUMMARY"
    ok=false
  fi
done
$ok
