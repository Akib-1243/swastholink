# Bounded AI task design

**Status:** Proposed full-product requirement; approval and executable evidence pending.

See feature registry and original AI architecture for all 17 features. Every task requires initiating authority, purpose, source allowlist, model/version, exact input/output schemas, abstention behavior, deadline, cost bound, human review rule and task-specific evaluation. Agents/workflows may use only explicitly authorized tools; no credential transfer or clinical writes. Retrieval and embeddings require tenant/document-version filters before ranking, source verification, revocation and deletion. Classification/extraction are drafts until reviewed where consequential. Aggregate insights require disclosure thresholds. Log metadata, not raw sensitive prompts. Release feature individually only after evaluated groundedness, privacy and outage tests.
