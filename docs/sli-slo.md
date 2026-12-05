# SLI and SLO (Laboratory 10)
- **SLI (availability):** share of readiness checks (`GET /health/ready`) that return HTTP 200.
- **SLI (latency):** share of successful checks with total time of 500 ms or less.
- **SLO:** at least 95% successful across 20 checks, and at least 95% of the successful checks at 500 ms or less.
- **Sampling:** one check every 5 seconds, 20 checks, timeout 5 seconds.
- **Alert threshold:** 2 consecutive readiness failures; one notification until the condition changes (no duplicates), naming time, service, observed failure and responder.
- **Terms:** availability = fraction of time the service answers correctly; error rate = fraction of failed checks; latency = time to answer. Too many repeated alerts cause alert fatigue, so people start ignoring them.
