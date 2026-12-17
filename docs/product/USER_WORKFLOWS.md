# Full product workflows

All transitions must be enforced by backend authorization and domain rules; UI state is not authority. The following are target workflow sequences, not verified implementations.

## Health and consent

Register and verify identity → establish patient/delegated context under the approved policy → discover and connect → grant purpose-limited access → view authorized history → revoke → verify subsequent access denial. A family relationship alone grants neither clinical record access nor consent; authorization and consent are checked independently. The family-access policy and flow remain pending owner approval, including child guardian eligibility, adult delegation, age transition and any applicable legal exceptions, evidence, approval, expiry, revocation and disputes. This target workflow does not define those decisions or claim an implementation exists.

## Professional and Structure

Submit credentials → independent review → publish verified profile → join organization/workspace → grant scoped responsibilities → review or revoke membership.

## Provider and Care

Book slot → confirm → encounter/consultation → record findings → order diagnostics/prescription when authorized → review results → referral/follow-up → amend signed records with provenance.

## Access

Search verified catalogues → inspect service, test or package → request/booking/quotation → confirm availability and terms → track status and support.

## Finance

Create validated invoice → payment initiation through approved processor → reconcile signed callback and settlement → issue receipt → refund/claim adjustment with audit and segregation of duties.

## Supply

Approved requisition → supplier selection → purchase order → receipt and stock movement → reconcile quantity/lot/expiry → exception handling and audit.

## Response

Request assistance → validate location and consent as applicable → human triage/escalation → verified responder assignment → status and handover → incident review. Never promise unverified emergency coverage.

## Connect

Verify system and scoped credentials → map patient → validate payload → deduplicate → persist atomically → audit and reconcile → disclose authorized provenance.

## Intelligence

Authorize context → minimize and validate inputs → private AI operation → check grounding/safety → human review where required → recheck access → audit and display.

## Network and Governance

Verify participants → establish scoped relationships → monitor quality, investigate incidents, resolve support and review governance decisions without blanket clinical access.
