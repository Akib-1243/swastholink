# SwasthoLink — Design System

**Status:** Proposed implementation specification, not proof of implementation. Existing approved decisions take precedence; unresolved items require reconciliation before release.

**Scope guard:** This guideline elaborates the supplied [master documentation](../../README.md). It does not authorize changes to existing routes, features, schemas or architecture. Unresolved choices require explicit reconciliation.

## Visual foundation

Approved homepage Premium Concept B is the visual direction. Proposed palette: deep forest #073C37, primary #087E70, mint #B7EBD2, soft surface #EAF5EE, heading #163D36, secondary #61756E, border #DCE8E1, background #FFFFFF. Verify contrast for each foreground/background pair before implementation. No status conveyed by color alone. Inter/Geist proposed, not final font commitment. Use clear hierarchy and generous whitespace; avoid marketing hero on operational screens.

## Tokens

Define CSS custom properties in packages/ui/src/tokens and themes; semantic names background, foreground, primary, muted, border, focus, danger, warning, success. Proposed spacing 4px base, radii 6/10/16px, typography 12/14/16/20/24/32/48px. Responsive breakpoints from actual Tailwind configuration; verify rather than assuming. Dark theme later unless approved. Shared primitives Button, Input, Select, Dialog, Table, Badge, Tabs, Card, Skeleton, Alert, Breadcrumb, Pagination, EmptyState. Use component variants, not per-app copies. Form errors link to fields. Focus visible and keyboard usable.

## Component rules

Buttons indicate loading and disabled; prevent duplicate submissions. Tables support accessible headers, sort announcements, pagination, mobile alternatives. Status badge label from server status. Clinical values include units and provenance; no color-only interpretation. Charts provide text alternatives. No fabricated ratings or availability. SVG/PNG previews per design decision, approval before next design. Only homepage B approved; search and remaining screens proposals. Preserve original preview assets if available, no implied final UI implementation.

## D19 — approved direction

Retain existing shadcn/Radix-compatible primitives, Tailwind, Lucide, shared tokens, light/dark themes and approved Homepage Premium Concept B. Existing Search Concept A remains pending. Responsive layouts and WCAG 2.2 AA are design targets, not measured certification. Do not redesign existing page scope or introduce new libraries without need.

## v1.1 engineering alignment

Follow the [F01–F12 gate register](../../README.md) and approved D01–D20 baseline. Preserve the existing specification above, including all feature, route, schema and design boundaries. Reconcile actual consumers and contracts before changes; unresolved compatibility is a blocker, not authority to expand scope. No implementation evidence is asserted by this refinement.
