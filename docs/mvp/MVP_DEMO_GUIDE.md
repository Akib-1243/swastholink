# SwasthoLink — Mvp Demo Guide

**Status:** Proposed implementation specification, not proof of implementation. Existing approved decisions take precedence; unresolved items require reconciliation before release.

## Preparation
Use fictional patient, clinician, unauthorized second clinician, administrator, synthetic organization and lab system. Reset isolated demo database via approved seed command only; no destructive commands against shared environments. Confirm app ports, login, health, FHIR fixture, AI mode and audit. Hide secrets and do not disclose real patient data. Keep offline screenshots labelled as fallback, not live proof.

## Suggested walkthrough
1. Web: search cardiology; show six categories and profile.
2. Account: sign in as synthetic patient; enter Portal.
3. Portal: request connection. Provider accepts in own workspace.
4. Demonstrate denied record read before consent; patient grants limited access.
5. Provider opens allowed record and creates authorized encounter.
6. Import simulated FHIR diagnostic report; show provenance and duplicate receipt handling.
7. Portal: Timeline, Profile, Graph, Passport reflect authorized records.
8. Explain report with AI, display sources and demo/model label.
9. Revoke consent; show provider denied.
10. Admin: verification/audit metadata, not clinical contents.

## Fallback and claims
If dependency unavailable, display error and explain limitation. If using deterministic response, say synthetic demo, not live LLM. If no real API, call screen prototype only. Do not claim FHIR certification, production readiness or national integration. Judges should see continuity, trust and interoperability rather than count of routes. Record which acceptance gates actually passed.

## v1.1 hosted/local readiness (F10/F11)
Use `https://app.swastholink.workers.dev` only after gateway and hosting gates pass; Web `/`, Account `/account`, Portal `/portal`, Provider `/provider`, Admin `/admin`, existing API `/api/*`. Preserve the walkthrough above exactly. Verify links, assets, login/logout and synthetic fixtures before judging. Prepare tested local Compose fallback at its actual configured origin; do not imply it proves hosted deployment. Clearly distinguish live model, deterministic demo and prototype. Do not show private tokens, real patients or unsupported claims. Record actual acceptance results and recovery rehearsal before presentation.
