# Production topology

**Status:** Proposed full-product requirement; approval and executable evidence pending.

Retain five mounted Next.js apps, Laravel HTTP API, private FastAPI, PostgreSQL and private object storage. Proposed additions: supervised durable queue worker and scheduler using a reviewed database-backed queue initially; introduce another broker only when justified. Separate staging and production credentials, data, domains and service accounts. Public upstreams independently authorize; restrict AI ingress and use scoped service credentials. Stable custom origin requires cookie/CSRF/redirect and direct-origin regression tests. Verify actual hosting plan, region, data processing terms, private connectivity, backup, capacity and cost before health data. Health: Laravel /api/health/live and /api/health/ready; AI /health/ready and proposed /health/live, no sensitive dependency details. Resolve actual registered paths first.
