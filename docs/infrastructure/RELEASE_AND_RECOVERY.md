# Deployment and recovery gates

**Status:** Proposed full-product requirement; approval and executable evidence pending.

Pin runtime dependencies and image digests as practical; scan secrets, dependencies and images; run lint/types/tests, migration dry run, contract validation and browser mounted-origin checks. Deploy compatible schema expansion, application, backfill, validation and only later destructive contraction. Use staged rollout and disable unsafe features independently. Monitor error/latency, job lag, DB saturation, failed callbacks, auth abuse and AI failures. Define rollback limits for stateful writes, forward fix and restore drills; never promise lossless rollback without test evidence.
