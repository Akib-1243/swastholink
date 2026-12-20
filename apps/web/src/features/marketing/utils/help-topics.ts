import type { HelpTopic } from "../types/content"

export const helpTopics: readonly HelpTopic[] = [
  {
    slug: "create-an-account",
    audience: "patients",
    title: "Create an account",
    summary: "Sign up once and use the same account across SwasthoLink.",
    body: [
      {
        kind: "paragraph",
        text: "Your SwasthoLink account is managed in Account. The same sign-in opens the patient portal and, for professionals, the provider workspace.",
      },
      { kind: "heading", text: "Steps" },
      {
        kind: "list",
        items: [
          "Select Get started at the top of any page.",
          "Enter your details and choose a strong password.",
          "Confirm your email address from the message we send you.",
          "Sign in and complete your profile.",
        ],
      },
    ],
    related: ["keep-your-account-secure", "find-care"],
  },
  {
    slug: "keep-your-account-secure",
    audience: "patients",
    title: "Keep your account secure",
    summary: "Protect your sign-in and review where you are signed in.",
    body: [
      {
        kind: "paragraph",
        text: "Your account protects your health information, so keep your sign-in private.",
      },
      {
        kind: "list",
        items: [
          "Use a password you do not use anywhere else.",
          "Turn on two-step sign-in in Account security settings.",
          "Review your signed-in devices and sign out of any you do not recognise.",
        ],
      },
      {
        kind: "paragraph",
        text: "SwasthoLink will never ask for your password by phone, message or email.",
      },
    ],
    related: ["create-an-account"],
  },
  {
    slug: "find-care",
    audience: "patients",
    title: "Find care",
    summary:
      "Search professionals, organizations, services, tests and packages.",
    body: [
      {
        kind: "paragraph",
        text: "You can search the directory without signing in. Use Find care at the top of the page, or open a directory from the menu.",
      },
      {
        kind: "list",
        items: [
          "Search by name, specialty, service or test.",
          "Narrow professionals by profession and specialty.",
          "Narrow organizations by type and district.",
          "Open a listing to see its details.",
        ],
      },
    ],
    related: ["book-and-connect"],
  },
  {
    slug: "book-and-connect",
    audience: "patients",
    title: "Book and connect with a provider",
    summary: "Booking and connecting happen after you sign in.",
    body: [
      {
        kind: "paragraph",
        text: "The public site shows who offers care. To book or connect, sign in and continue in the patient portal.",
      },
      {
        kind: "paragraph",
        text: "Connecting with a provider does not share your records by itself. You choose separately what they may see.",
      },
    ],
    related: ["share-records-with-consent", "find-care"],
  },
  {
    slug: "share-records-with-consent",
    audience: "patients",
    title: "Share your records with consent",
    summary:
      "Decide which providers can see your records, and take access back.",
    body: [
      {
        kind: "paragraph",
        text: "Providers see your records only after you give consent. Each access is recorded.",
      },
      {
        kind: "list",
        items: [
          "Open the patient portal and go to your privacy settings.",
          "Choose the provider and what they may see.",
          "Take access back at any time from the same place.",
        ],
      },
    ],
    related: ["book-and-connect"],
  },
  {
    slug: "get-verified-as-a-professional",
    audience: "providers",
    title: "Get verified as a professional",
    summary:
      "Add your credentials so patients and organizations can trust your listing.",
    body: [
      {
        kind: "paragraph",
        text: "Verification confirms that your professional credentials are valid before you are listed.",
      },
      {
        kind: "list",
        items: [
          "Create your account in Account.",
          "Add your profession, registration details and specialties.",
          "Upload the documents requested for verification.",
          "You are told when verification is complete.",
        ],
      },
    ],
    related: ["join-a-workspace"],
  },
  {
    slug: "join-a-workspace",
    audience: "providers",
    title: "Join a workspace",
    summary: "Work on your own or inside an organization's workspace.",
    body: [
      {
        kind: "paragraph",
        text: "A workspace is where you see patients, bookings and records. An organization invites you to its workspace with a role; you accept the invitation in Account.",
      },
    ],
    related: ["get-verified-as-a-professional"],
  },
  {
    slug: "register-your-organization",
    audience: "organizations",
    title: "Register your organization",
    summary: "Bring a hospital, clinic, lab or pharmacy onto SwasthoLink.",
    body: [
      {
        kind: "paragraph",
        text: 'Organizations join through a guided onboarding. Start by sending us a message with the topic "Partnership".',
      },
      {
        kind: "list",
        items: [
          "Tell us about your organization and its facilities.",
          "Register the organization and submit it for verification.",
          "Invite your team and assign roles.",
          "Publish your services, tests and packages.",
        ],
      },
    ],
    related: ["join-a-workspace"],
  },
]

export function findHelpTopic(slug: string) {
  return helpTopics.find((topic) => topic.slug === slug) ?? null
}
