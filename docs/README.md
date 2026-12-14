# Documentation

Start with the [root README](../README.md), then [MVP scope](product/MVP_SCOPE.md), [system architecture](architecture/SYSTEM_ARCHITECTURE.md) and [development guide](development/DEVELOPMENT_GUIDE.md). For deployment, use the [deployment guide](development/DEPLOYMENT_GUIDE.md); for release readiness, use [status](mvp/IMPLEMENTATION_STATUS.md) and [verification](development/VERIFICATION_REPORT.md).

## Document authority

- Runtime behavior is established by source, registered routes, actual migrations, manifests and executed tests.
- MVP specifications preserve 190 frontend page files, 13 Laravel domains / 47 modules, eight AI feature groups, 62 business-table definitions and the 190 Laravel + nine FastAPI business-operation baseline. These are inventory targets, not working-feature counts. Supporting operations may exist. R01–R10 refinements are included; dedicated demo functionality is excluded.
- Full-project route, schema and structure documents are historical expansion references, not deployment instructions. Candidate designs, contracts and timings require implementation and verification. Do not silently change protected scope.
- Operational guides describe the current native Vercel/Render/Neon/R2 candidate. Release gates are tracked in [testing strategy](development/TESTING_STRATEGY.md#release-gate-register). Use synthetic data only.

## Reference library

### Product

- [Business Rules](product/BUSINESS_RULES.md)
- [MVP Scope](product/MVP_SCOPE.md)
- [Project Idea](product/PROJECT_IDEA.md)
- [User Workflows](product/USER_WORKFLOWS.md)

### Architecture

- [Architecture Decisions](architecture/ARCHITECTURE_DECISIONS.md)
- [Integration Map](architecture/INTEGRATION_MAP.md)
- [MVP Structure](architecture/MVP_STRUCTURE.md)
- [Package Specification](architecture/PACKAGE_SPECIFICATION.md)
- [Project Structure](architecture/PROJECT_STRUCTURE.md)
- [System Architecture](architecture/SYSTEM_ARCHITECTURE.md)

### API reference

- [API Contracts](api/API_CONTRACTS.md)
- [MVP Routes](api/MVP_ROUTES.md)
- [Project All Routes](api/PROJECT_ALL_ROUTES.md)

### Database reference

- [MVP Schema](database/MVP_SCHEMA.md)
- [Project Full Schema](database/PROJECT_FULL_SCHEMA.md)

### Application specifications

- [Account Specification](applications/ACCOUNT_SPECIFICATION.md)
- [Admin Specification](applications/ADMIN_SPECIFICATION.md)
- [Portal Specification](applications/PORTAL_SPECIFICATION.md)
- [Provider Specification](applications/PROVIDER_SPECIFICATION.md)
- [Web Specification](applications/WEB_SPECIFICATION.md)

### Design

- [Design System](design/DESIGN_SYSTEM.md)
- [UI/UX Guidelines](design/UI_UX_GUIDELINES.md)

### Security

- [Authentication](security/AUTHENTICATION.md)
- [Authorization](security/AUTHORIZATION.md)
- [Security Privacy](security/SECURITY_PRIVACY.md)

### Integrations

- [AI Architecture](integrations/AI_ARCHITECTURE.md)
- [Interoperability](integrations/INTEROPERABILITY.md)

### Development and operations

- [Coding Standards](development/CODING_STANDARDS.md)
- [Configuration](development/CONFIGURATION.md)
- [Deployment Guide](development/DEPLOYMENT_GUIDE.md)
- [Development Guide](development/DEVELOPMENT_GUIDE.md)
- [Development Roadmap](development/DEVELOPMENT_ROADMAP.md)
- [Testing Strategy](development/TESTING_STRATEGY.md)
- [Verification Report](development/VERIFICATION_REPORT.md)

### MVP acceptance

- [Implementation Status](mvp/IMPLEMENTATION_STATUS.md)
- [MVP Acceptance Criteria](mvp/MVP_ACCEPTANCE_CRITERIA.md)
- [MVP Demo Guide](mvp/MVP_DEMO_GUIDE.md)
