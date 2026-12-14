# SwasthoLink — Account Specification

**Status:** Proposed implementation specification, not proof of implementation. Existing approved decisions take precedence; unresolved items require reconciliation before release.

## Purpose and layout

Central identity and participation; no clinical workspace.
Use approved Premium Homepage Concept B styling as visual direction, not proof of implemented UI. Search concept is pending approval. Responsive layout: desktop navigation, mobile drawer or compact navigation, visible focus, readable labels, keyboard access. Every page has loading, empty, denied, error and success states where applicable. Clinical data must not be cached publicly. All write actions require API validation and permission; no fake success. The following are page-level design requirements, not approved final field inventories. Exact page-specific DTOs and actions need review against API_CONTRACTS and schema.

## MVP page specification (20 routes)

### `/`

- Access: Own identity / session; P0 candidate.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/account/src/app/page.tsx`.

### `/forgot-password`

- Access: Guest / challenge or callback token; P0 candidate.
- Sections: Identity shell, single form, field errors, help, safe return link.
- Fields/actions: Email/password or one-time token as appropriate; submit, resend only when allowed.
- Integration: Authentication; generic errors; never expose tokens.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/account/src/app/(auth)/forgot-password/page.tsx`.

### `/identity`

- Access: Own identity / session; P0 candidate.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/account/src/app/(account)/identity/page.tsx`.

### `/login`

- Access: Guest / challenge or callback token; P0 candidate.
- Sections: Identity shell, single form, field errors, help, safe return link.
- Fields/actions: Email/password or one-time token as appropriate; submit, resend only when allowed.
- Integration: Authentication; generic errors; never expose tokens.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/account/src/app/(auth)/login/page.tsx`.

### `/memberships`

- Access: Own identity / session; P0 candidate.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/account/src/app/(account)/memberships/page.tsx`.

### `/onboarding/account-type`

- Access: Own identity / session; P0 candidate.
- Sections: Progress steps, participation choice, contextual form, review, completion.
- Fields/actions: Select patient/professional/organization intent; submit evidence where required.
- Integration: Identity and participation; no self-granted privileged role.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/account/src/app/(onboarding)/onboarding/account-type/page.tsx`.

### `/onboarding/complete`

- Access: Own identity / session; P0 candidate.
- Sections: Progress steps, participation choice, contextual form, review, completion.
- Fields/actions: Select patient/professional/organization intent; submit evidence where required.
- Integration: Identity and participation; no self-granted privileged role.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/account/src/app/(onboarding)/onboarding/complete/page.tsx`.

### `/onboarding/organization`

- Access: Own identity / session; P0 candidate.
- Sections: Progress steps, participation choice, contextual form, review, completion.
- Fields/actions: Select patient/professional/organization intent; submit evidence where required.
- Integration: Identity and participation; no self-granted privileged role.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/account/src/app/(onboarding)/onboarding/organization/page.tsx`.

### `/onboarding/patient`

- Access: Own identity / session; P0 candidate.
- Sections: Progress steps, participation choice, contextual form, review, completion.
- Fields/actions: Select patient/professional/organization intent; submit evidence where required.
- Integration: Identity and participation; no self-granted privileged role.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/account/src/app/(onboarding)/onboarding/patient/page.tsx`.

### `/onboarding/professional`

- Access: Own identity / session; P0 candidate.
- Sections: Progress steps, participation choice, contextual form, review, completion.
- Fields/actions: Select patient/professional/organization intent; submit evidence where required.
- Integration: Identity and participation; no self-granted privileged role.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/account/src/app/(onboarding)/onboarding/professional/page.tsx`.

### `/organizations`

- Access: Own identity / session; P0 candidate.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/account/src/app/(account)/organizations/page.tsx`.

### `/overview`

- Access: Own identity / session; P0 candidate.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/account/src/app/(account)/overview/page.tsx`.

### `/participation`

- Access: Own identity / session; P0 candidate.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/account/src/app/(account)/participation/page.tsx`.

### `/profile`

- Access: Own identity / session; P0 candidate.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/account/src/app/(account)/profile/page.tsx`.

### `/register`

- Access: Guest / challenge or callback token; P0 candidate.
- Sections: Identity shell, single form, field errors, help, safe return link.
- Fields/actions: Email/password or one-time token as appropriate; submit, resend only when allowed.
- Integration: Authentication; generic errors; never expose tokens.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/account/src/app/(auth)/register/page.tsx`.

### `/reset-password`

- Access: Guest / challenge or callback token; P0 candidate.
- Sections: Identity shell, single form, field errors, help, safe return link.
- Fields/actions: Email/password or one-time token as appropriate; submit, resend only when allowed.
- Integration: Authentication; generic errors; never expose tokens.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/account/src/app/(auth)/reset-password/page.tsx`.

### `/security/password`

- Access: Own identity / session; P0 candidate.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/account/src/app/(security)/security/password/page.tsx`.

### `/security/sessions`

- Access: Own identity / session; P0 candidate.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/account/src/app/(security)/security/sessions/page.tsx`.

### `/verification`

- Access: Own identity / session; P0 candidate.
- Sections: Account shell, identity summary, scoped list/detail or settings form, security notices.
- Fields/actions: Review/update permitted profile fields; revoke own session/membership when authorized.
- Integration: Platform identity, memberships, workspaces, verification, security.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/account/src/app/(account)/verification/page.tsx`.

### `/verify-email`

- Access: Guest / challenge or callback token; P0 candidate.
- Sections: Identity shell, single form, field errors, help, safe return link.
- Fields/actions: Email/password or one-time token as appropriate; submit, resend only when allowed.
- Integration: Authentication; generic errors; never expose tokens.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/account/src/app/(auth)/verify-email/page.tsx`.

## Full-project additional page inventory

| Path                      | Access                              | Sections                                                                               | Actions                                                                               | Integration                                                        |
| ------------------------- | ----------------------------------- | -------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------- | ------------------------------------------------------------------ |
| `/access`                 | Own identity / session              | Account shell, identity summary, scoped list/detail or settings form, security notices | Review/update permitted profile fields; revoke own session/membership when authorized | Platform identity, memberships, workspaces, verification, security |
| `/connected-apps`         | Own identity / session              | Account shell, identity summary, scoped list/detail or settings form, security notices | Review/update permitted profile fields; revoke own session/membership when authorized | Platform identity, memberships, workspaces, verification, security |
| `/invitations`            | Own identity / session              | Account shell, identity summary, scoped list/detail or settings form, security notices | Review/update permitted profile fields; revoke own session/membership when authorized | Platform identity, memberships, workspaces, verification, security |
| `/mfa`                    | Guest / challenge or callback token | Account shell, identity summary, scoped list/detail or settings form, security notices | Review/update permitted profile fields; revoke own session/membership when authorized | Platform identity, memberships, workspaces, verification, security |
| `/notifications`          | Own identity / session              | Account shell, identity summary, scoped list/detail or settings form, security notices | Review/update permitted profile fields; revoke own session/membership when authorized | Platform identity, memberships, workspaces, verification, security |
| `/onboarding/identity`    | Own identity / session              | Progress steps, participation choice, contextual form, review, completion              | Select patient/professional/organization intent; submit evidence where required       | Identity and participation; no self-granted privileged role        |
| `/onboarding/provider`    | Own identity / session              | Progress steps, participation choice, contextual form, review, completion              | Select patient/professional/organization intent; submit evidence where required       | Identity and participation; no self-granted privileged role        |
| `/preferences`            | Own identity / session              | Account shell, identity summary, scoped list/detail or settings form, security notices | Review/update permitted profile fields; revoke own session/membership when authorized | Platform identity, memberships, workspaces, verification, security |
| `/privacy`                | Own identity / session              | Account shell, identity summary, scoped list/detail or settings form, security notices | Review/update permitted profile fields; revoke own session/membership when authorized | Platform identity, memberships, workspaces, verification, security |
| `/security`               | Own identity / session              | Account shell, identity summary, scoped list/detail or settings form, security notices | Review/update permitted profile fields; revoke own session/membership when authorized | Platform identity, memberships, workspaces, verification, security |
| `/security/activity`      | Own identity / session              | Account shell, identity summary, scoped list/detail or settings form, security notices | Review/update permitted profile fields; revoke own session/membership when authorized | Platform identity, memberships, workspaces, verification, security |
| `/security/authenticator` | Own identity / session              | Account shell, identity summary, scoped list/detail or settings form, security notices | Review/update permitted profile fields; revoke own session/membership when authorized | Platform identity, memberships, workspaces, verification, security |
| `/security/backup-codes`  | Own identity / session              | Account shell, identity summary, scoped list/detail or settings form, security notices | Review/update permitted profile fields; revoke own session/membership when authorized | Platform identity, memberships, workspaces, verification, security |
| `/security/devices`       | Own identity / session              | Account shell, identity summary, scoped list/detail or settings form, security notices | Review/update permitted profile fields; revoke own session/membership when authorized | Platform identity, memberships, workspaces, verification, security |
| `/security/mfa`           | Own identity / session              | Account shell, identity summary, scoped list/detail or settings form, security notices | Review/update permitted profile fields; revoke own session/membership when authorized | Platform identity, memberships, workspaces, verification, security |
| `/security/recovery`      | Own identity / session              | Account shell, identity summary, scoped list/detail or settings form, security notices | Review/update permitted profile fields; revoke own session/membership when authorized | Platform identity, memberships, workspaces, verification, security |
| `/verify-otp`             | Guest / challenge or callback token | Account shell, identity summary, scoped list/detail or settings form, security notices | Review/update permitted profile fields; revoke own session/membership when authorized | Platform identity, memberships, workspaces, verification, security |
| `/verify-phone`           | Guest / challenge or callback token | Account shell, identity summary, scoped list/detail or settings form, security notices | Review/update permitted profile fields; revoke own session/membership when authorized | Platform identity, memberships, workspaces, verification, security |
| `/welcome`                | Own identity / session              | Account shell, identity summary, scoped list/detail or settings form, security notices | Review/update permitted profile fields; revoke own session/membership when authorized | Platform identity, memberships, workspaces, verification, security |
