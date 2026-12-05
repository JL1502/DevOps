#!/usr/bin/env bash
# Laboratory 10 health checker (Git Bash). Nonsecret.
# Usage: bash monitor/check_health.sh [URL] [COUNT] [INTERVAL_SEC] [RESPONDER] [LOGFILE]
URL="${1:-http://localhost:8000/health/ready}"
COUNT="${2:-20}"
INTERVAL="${3:-5}"
RESPONDER="${4:-Raydan Tagub}"
LOG="${5:-monitor/results.log}"
SERVICE="laravel-request-system"
TIMEOUT=5; LATENCY_MS=500; ALERT_AFTER=2

ok=0; fast=0; consec=0; alerted=0
echo "# $SERVICE check of $URL: $COUNT checks every ${INTERVAL}s, timeout ${TIMEOUT}s" | tee -a "$LOG"
for i in $(seq 1 "$COUNT"); do
  ts=$(date '+%Y-%m-%d %H:%M:%S')
  res=$(curl --max-time "$TIMEOUT" -s -o /dev/null -w "%{http_code} %{time_total}" "$URL"); rc=$?
  code=${res%% *}; t=${res##* }
  ms=$(awk -v t="$t" 'BEGIN{printf "%d", t*1000}')
  if [ "$rc" -eq 0 ] && [ "$code" = "200" ]; then
    status="OK"; ok=$((ok+1)); [ "$ms" -le "$LATENCY_MS" ] && fast=$((fast+1))
    if [ "$alerted" -eq 1 ]; then echo "[$ts] RECOVERED: $SERVICE readiness is back to HTTP 200" | tee -a "$LOG"; fi
    consec=0; alerted=0
  else
    status="FAIL (curl exit $rc)"; consec=$((consec+1))
    if [ "$consec" -ge "$ALERT_AFTER" ] && [ "$alerted" -eq 0 ]; then
      echo "[$ts] ALERT: service=$SERVICE failure=\"readiness HTTP $code, $consec consecutive failures\" responder=\"$RESPONDER\"" | tee -a "$LOG"
      alerted=1   # no duplicate alerts until the condition changes
    fi
  fi
  echo "$ts check=$i HTTP $code Time ${ms}ms $status" | tee -a "$LOG"
  [ "$i" -lt "$COUNT" ] && sleep "$INTERVAL"
done

pct=$(awk -v a="$ok" -v b="$COUNT" 'BEGIN{printf "%.1f", a*100/b}')
fpct=$(awk -v a="$fast" -v b="$ok" 'BEGIN{ if (b==0) print "0.0"; else printf "%.1f", a*100/b}')
echo "SUMMARY successful=$ok/$COUNT (${pct}%) fast(<=${LATENCY_MS}ms)=$fast/$ok (${fpct}%)" | tee -a "$LOG"
if awk -v p="$pct" -v f="$fpct" 'BEGIN{exit !(p>=95 && f>=95)}'; then echo "SLO: MET" | tee -a "$LOG"; exit 0
else echo "SLO: NOT MET" | tee -a "$LOG"; exit 1; fi
