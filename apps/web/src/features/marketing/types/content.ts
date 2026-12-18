import type { IconName } from "@swastholink/ui/icons"

export interface FeatureItem {
  readonly title: string
  readonly description: string
  readonly icon: IconName
}

export interface LinkCard extends FeatureItem {
  readonly href: string
  readonly linkLabel: string
}

export interface Step {
  readonly title: string
  readonly description: string
}

export type Audience = "patients" | "providers" | "organizations"

export interface FaqEntry {
  readonly audience: Audience | "general"
  readonly question: string
  readonly answer: string
}

/** Text of a content page. No HTML is stored, so nothing is injected into the page. */
export type ContentBlock =
  | { readonly kind: "heading"; readonly text: string }
  | { readonly kind: "paragraph"; readonly text: string }
  | { readonly kind: "list"; readonly items: readonly string[] }

export interface HelpTopic {
  readonly slug: string
  readonly audience: Audience
  readonly title: string
  readonly summary: string
  readonly body: readonly ContentBlock[]
  readonly related: readonly string[]
}

export interface LegalSection {
  readonly id: string
  readonly title: string
  readonly body: readonly ContentBlock[]
}

export interface LegalDocument {
  readonly title: string
  readonly summary: string
  /** `null` until the owner approves a version. */
  readonly lastUpdated: string | null
  readonly sections: readonly LegalSection[]
}
