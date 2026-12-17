#!/usr/bin/env bash
# Dry-run check: logs in and confirms index.php exists in both site folders. Uploads nothing.
# Env: FTP_HOST FTP_USERNAME LFTP_PASSWORD TEST_DIR LIVE_DIR [FTP_PROTOCOL] [FTP_PORT]
set -uo pipefail
command -v lftp >/dev/null || { sudo apt-get update -qq && sudo apt-get install -y -qq lftp > /dev/null; }
proto="${FTP_PROTOCOL:-ftp}"
case "$proto" in sftp) port="${FTP_PORT:-22}" ;; *) port="${FTP_PORT:-21}" ;; esac
url="ftp://$FTP_HOST"; [ "$proto" = "sftp" ] && url="sftp://$FTP_HOST"
opts="set net:max-retries 2; set net:timeout 20; set net:reconnect-interval-base 5; set ftp:prefer-epsv no; set sftp:auto-confirm yes; set ftp:passive-mode true;"
[ "$proto" = "ftps" ] && opts="$opts set ftp:ssl-force true; set ftp:ssl-protect-data true;"
[ "$proto" = "ftp" ] && opts="$opts set ftp:ssl-allow no;"
ok=true
for pair in "test:$TEST_DIR" "live:$LIVE_DIR"; do
  name="${pair%%:*}"; dir="${pair#*:}"; dir="${dir%/}"
  if out=$(lftp -u "$FTP_USERNAME" --env-password -p "$port" "$url" -e "debug -t 9; $opts cls -1 \"$dir/index.php\" \"$dir/View/Layouts/\" ; bye" 2>&1); then
    echo "OK  $name: logged in and found $dir/index.php and $dir/View/Layouts" | tee -a "$GITHUB_STEP_SUMMARY"
  else
    echo "::error::$name: could not log in or find $dir/index.php and $dir/View/Layouts"
    echo "FAIL $name ($dir): $(echo "$out" | tail -1)" | tee -a "$GITHUB_STEP_SUMMARY"
    echo "--- connection log (passwords are not shown) ---"
    echo "$out" | grep -v "PASS " | grep -v "^\s*$" | head -40
    ok=false
  fi
done
if ! $ok && [ "$proto" = "ftps" ]; then
  echo "Certificate names offered by the server (use one of these as FTP_HOST):" | tee -a "$GITHUB_STEP_SUMMARY"
  timeout 20 openssl s_client -connect "$FTP_HOST:$port" -starttls ftp </dev/null 2>/dev/null \
    | openssl x509 -noout -subject -ext subjectAltName 2>/dev/null \
    | sed 's/^/    /' | tee -a "$GITHUB_STEP_SUMMARY" || true
fi
if ! $ok && [ "$proto" != "sftp" ]; then
  echo "### Diagnostics (nothing is uploaded)" | tee -a "$GITHUB_STEP_SUMMARY"
  dir="${TEST_DIR%/}"
  try() {
    label="$1"; shift
    if timeout 60 lftp -u "$FTP_USERNAME" --env-password -p "$port" "$url" \
        -e "set net:max-retries 1; set net:timeout 15; set ftp:prefer-epsv no; set ftp:passive-mode true; $*; cls -1 \"$dir/index.php\"; bye" >/dev/null 2>&1; then
      echo "- $label: WORKS" | tee -a "$GITHUB_STEP_SUMMARY"
    else
      echo "- $label: fails" | tee -a "$GITHUB_STEP_SUMMARY"
    fi
  }
  try "FTPS, encrypted login, unencrypted file data" "set ftp:ssl-force true; set ftp:ssl-protect-data false; set ftp:ssl-protect-list false"
  try "FTPS, passive address taken from server reply" "set ftp:ssl-force true; set ftp:ssl-protect-data true; set ftp:fix-pasv-address false"
  for p in 22 2083; do
    if timeout 8 bash -c "exec 3<>/dev/tcp/$FTP_HOST/$p" 2>/dev/null; then
      echo "- port $p reachable" | tee -a "$GITHUB_STEP_SUMMARY"
    else
      echo "- port $p not reachable" | tee -a "$GITHUB_STEP_SUMMARY"
    fi
  done
fi
$ok
