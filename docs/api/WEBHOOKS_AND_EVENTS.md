# Reliable events and ingress

**Status:** Proposed full-product requirement; approval and executable evidence pending.

Proposed transactional outbox: business commit and event record atomic; workers claim with leases, bounded retry and dead-letter review; consumers deduplicate stable event IDs. Version envelope, source, occurrence time, correlation ID, tenant scope and minimal payload. For external ingress verify provider-specific signature against raw request, reject replay, validate size/schema, persist accepted event and reconcile resource state before acknowledgement. No PHI in general event logs. Catalog events, publisher, consumer, payload and retention before activation.
