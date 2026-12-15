# SwasthoLink — Account Specification

**Status:** Specification; implementation and release evidence are tracked separately.

## Purpose and layout

Central identity and participation; no clinical workspace.
Use approved Premium Homepage Concept B styling as visual direction, not proof of implemented UI. Search concept is pending approval. Responsive layout: desktop navigation, mobile drawer or compact navigation, visible focus, readable labels, keyboard access. Every page has loading, empty, denied, error and success states where applicable. Clinical data must not be cached publicly. All write actions require API validation and permission; no fake success. The following are page-level design requirements, not approved final field inventories. Exact page-specific DTOs and actions need review against [API contracts](../api/API_CONTRACTS.md) and [schema](../database/DATABASE_SCHEMA.md).

## Full application page requirements (39 routes)

### `/`

- Access: Own identity / session.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/account/src/app/page.tsx`.

### `/access`

- Access: Own identity / session.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/account/src/app/(account)/access/page.tsx`.

### `/connected-apps`

- Access: Own identity / session.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/account/src/app/(account)/connected-apps/page.tsx`.

### `/forgot-password`

- Access: Guest / challenge or callback token.
- Sections: Identity shell, single form, field errors, help, safe return link.
- Fields/actions: Email/password or one-time token as appropriate; submit, resend only when allowed.
- Integration: Authentication; generic errors; never expose tokens.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/account/src/app/(auth)/forgot-password/page.tsx`.

### `/identity`

- Access: Own identity / session.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/account/src/app/(account)/identity/page.tsx`.

### `/invitations`

- Access: Own identity / session.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/account/src/app/(account)/invitations/page.tsx`.

### `/login`

- Access: Guest / challenge or callback token.
- Sections: Identity shell, single form, field errors, help, safe return link.
- Fields/actions: Email/password or one-time token as appropriate; submit, resend only when allowed.
- Integration: Authentication; generic errors; never expose tokens.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/account/src/app/(auth)/login/page.tsx`.

### `/memberships`

- Access: Own identity / session.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/account/src/app/(account)/memberships/page.tsx`.

### `/mfa`

- Access: Guest / challenge or callback token.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/account/src/app/(auth)/mfa/page.tsx`.

### `/notifications`

- Access: Own identity / session.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/account/src/app/(account)/notifications/page.tsx`.

### `/onboarding/account-type`

- Access: Own identity / session.
- Sections: Progress steps, participation choice, contextual form, review, completion.
- Fields/actions: Select patient/professional/organization intent; submit evidence where required.
- Integration: Identity and participation; no self-granted privileged role.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/account/src/app/(onboarding)/onboarding/account-type/page.tsx`.

### `/onboarding/complete`

- Access: Own identity / session.
- Sections: Progress steps, participation choice, contextual form, review, completion.
- Fields/actions: Select patient/professional/organization intent; submit evidence where required.
- Integration: Identity and participation; no self-granted privileged role.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/account/src/app/(onboarding)/onboarding/complete/page.tsx`.

### `/onboarding/identity`

- Access: Own identity / session.
- Sections: Progress steps, participation choice, contextual form, review, completion.
- Fields/actions: Select patient/professional/organization intent; submit evidence where required.
- Integration: Identity and participation; no self-granted privileged role.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/account/src/app/(onboarding)/onboarding/identity/page.tsx`.

### `/onboarding/organization`

- Access: Own identity / session.
- Sections: Progress steps, participation choice, contextual form, review, completion.
- Fields/actions: Select patient/professional/organization intent; submit evidence where required.
- Integration: Identity and participation; no self-granted privileged role.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/account/src/app/(onboarding)/onboarding/organization/page.tsx`.

### `/onboarding/patient`

- Access: Own identity / session.
- Sections: Progress steps, participation choice, contextual form, review, completion.
- Fields/actions: Select patient/professional/organization intent; submit evidence where required.
- Integration: Identity and participation; no self-granted privileged role.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/account/src/app/(onboarding)/onboarding/patient/page.tsx`.

### `/onboarding/professional`

- Access: Own identity / session.
- Sections: Progress steps, participation choice, contextual form, review, completion.
- Fields/actions: Select patient/professional/organization intent; submit evidence where required.
- Integration: Identity and participation; no self-granted privileged role.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/account/src/app/(onboarding)/onboarding/professional/page.tsx`.

### `/onboarding/provider`

- Access: Own identity / session.
- Sections: Progress steps, participation choice, contextual form, review, completion.
- Fields/actions: Select patient/professional/organization intent; submit evidence where required.
- Integration: Identity and participation; no self-granted privileged role.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/account/src/app/(onboarding)/onboarding/provider/page.tsx`.

### `/organizations`

- Access: Own identity / session.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/account/src/app/(account)/organizations/page.tsx`.

### `/overview`

- Access: Own identity / session.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/account/src/app/(account)/overview/page.tsx`.

### `/participation`

- Access: Own identity / session.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/account/src/app/(account)/participation/page.tsx`.

### `/preferences`

- Access: Own identity / session.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/account/src/app/(account)/preferences/page.tsx`.

### `/privacy`

- Access: Own identity / session.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/account/src/app/(account)/privacy/page.tsx`.

### `/profile`

- Access: Own identity / session.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/account/src/app/(account)/profile/page.tsx`.

### `/register`

- Access: Guest / challenge or callback token.
- Sections: Identity shell, single form, field errors, help, safe return link.
- Fields/actions: Email/password or one-time token as appropriate; submit, resend only when allowed.
- Integration: Authentication; generic errors; never expose tokens.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/account/src/app/(auth)/register/page.tsx`.

### `/reset-password`

- Access: Guest / challenge or callback token.
- Sections: Identity shell, single form, field errors, help, safe return link.
- Fields/actions: Email/password or one-time token as appropriate; submit, resend only when allowed.
- Integration: Authentication; generic errors; never expose tokens.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/account/src/app/(auth)/reset-password/page.tsx`.

### `/security`

- Access: Own identity / session.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/account/src/app/(security)/security/page.tsx`.

### `/security/activity`

- Access: Own identity / session.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/account/src/app/(security)/security/activity/page.tsx`.

### `/security/authenticator`

- Access: Own identity / session.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/account/src/app/(security)/security/authenticator/page.tsx`.

### `/security/backup-codes`

- Access: Own identity / session.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/account/src/app/(security)/security/backup-codes/page.tsx`.

### `/security/devices`

- Access: Own identity / session.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/account/src/app/(security)/security/devices/page.tsx`.

### `/security/mfa`

- Access: Own identity / session.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/account/src/app/(security)/security/mfa/page.tsx`.

### `/security/password`

- Access: Own identity / session.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/account/src/app/(security)/security/password/page.tsx`.

### `/security/recovery`

- Access: Own identity / session.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/account/src/app/(security)/security/recovery/page.tsx`.

### `/security/sessions`

- Access: Own identity / session.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/account/src/app/(security)/security/sessions/page.tsx`.

### `/verification`

- Access: Own identity / session.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/account/src/app/(account)/verification/page.tsx`.

### `/verify-email`

- Access: Guest / challenge or callback token.
- Sections: Identity shell, single form, field errors, help, safe return link.
- Fields/actions: Email/password or one-time token as appropriate; submit, resend only when allowed.
- Integration: Authentication; generic errors; never expose tokens.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/account/src/app/(auth)/verify-email/page.tsx`.

### `/verify-otp`

- Access: Guest / challenge or callback token.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/account/src/app/(auth)/verify-otp/page.tsx`.

### `/verify-phone`

- Access: Guest / challenge or callback token.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/account/src/app/(auth)/verify-phone/page.tsx`.

### `/welcome`

- Access: Own identity / session.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/account/src/app/(onboarding)/welcome/page.tsx`.
