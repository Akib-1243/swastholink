import type { LegalDocument, LegalSection } from "../types/content"

/**
 * PLACEHOLDER: section outlines only. The binding text must be written or
 * approved by the owner or a legal reviewer, then `lastUpdated` is set.
 */
const pending = (id: string, title: string, covers: string): LegalSection => ({
  id,
  title,
  body: [
    {
      kind: "paragraph",
      text: `This section will explain ${covers}. The approved text has not been published yet.`,
    },
  ],
})

export const legalDocuments = {
  terms: {
    title: "Terms of use",
    summary: "The rules for using SwasthoLink.",
    lastUpdated: null,
    sections: [
      pending(
        "acceptance",
        "Accepting these terms",
        "when these terms apply and how you accept them"
      ),
      pending(
        "accounts",
        "Your account",
        "who can create an account and how to keep it secure"
      ),
      pending(
        "use",
        "Using the service",
        "what you may and may not do on SwasthoLink"
      ),
      pending(
        "medical-disclaimer",
        "Medical information",
        "that SwasthoLink does not give medical advice and is not for emergencies"
      ),
      pending(
        "provider-content",
        "Provider listings",
        "who is responsible for the information providers publish"
      ),
      pending(
        "liability",
        "Limits of liability",
        "the limits of SwasthoLink's responsibility"
      ),
      pending(
        "changes",
        "Changes to these terms",
        "how and when these terms may change"
      ),
      pending("contact", "Contact", "how to reach us about these terms"),
    ],
  },
  privacy: {
    title: "Privacy notice",
    summary: "How SwasthoLink handles personal and health information.",
    lastUpdated: null,
    sections: [
      pending(
        "collected",
        "Information we collect",
        "which personal and health information is collected, and why"
      ),
      pending(
        "consent",
        "Consent",
        "how consent controls who can see health records"
      ),
      pending(
        "access",
        "Who can see your records",
        "which people and providers may access information, and when"
      ),
      pending(
        "retention",
        "How long we keep information",
        "how long information is kept and when it is deleted"
      ),
      pending(
        "rights",
        "Your rights",
        "how to see, correct, download or delete your information"
      ),
      pending("contact", "Contact", "how to reach us about privacy"),
    ],
  },
  cookies: {
    title: "Cookie notice",
    summary: "The cookies SwasthoLink uses and how to control them.",
    lastUpdated: null,
    sections: [
      pending(
        "used",
        "Cookies we use",
        "each cookie, what it is for and how long it lasts"
      ),
      pending(
        "control",
        "Controlling cookies",
        "how to block or delete cookies, and what stops working if you do"
      ),
      pending("contact", "Contact", "how to reach us about cookies"),
    ],
  },
} as const satisfies Record<string, LegalDocument>

/** Cookies the apps set today. Names and lifetimes are confirmed when the notice is approved. */
export const cookiePurposes = [
  {
    name: "Session",
    purpose: "Keeps you signed in across SwasthoLink apps.",
    kind: "Strictly necessary",
  },
  {
    name: "CSRF protection",
    purpose: "Protects forms from being sent by other sites.",
    kind: "Strictly necessary",
  },
  {
    name: "Theme preference",
    purpose:
      "Remembers light or dark mode. Kept in your browser storage, not in a cookie.",
    kind: "Preference",
  },
] as const
