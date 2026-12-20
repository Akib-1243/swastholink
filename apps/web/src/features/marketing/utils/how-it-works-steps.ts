import type { Audience, Step } from "../types/content"

export const howItWorksTracks: readonly {
  readonly audience: Audience
  readonly label: string
  readonly steps: readonly Step[]
}[] = [
  {
    audience: "patients",
    label: "Patients",
    steps: [
      {
        title: "Find care",
        description:
          "Search professionals, organizations, services, tests and packages without signing in.",
      },
      {
        title: "Create your account",
        description:
          "Sign up once in Account. The same account works across SwasthoLink.",
      },
      {
        title: "Book and connect",
        description:
          "Book a visit or connect with a provider from the patient portal.",
      },
      {
        title: "Control your records",
        description:
          "Give a provider access to your records, and take it back whenever you want.",
      },
    ],
  },
  {
    audience: "providers",
    label: "Professionals",
    steps: [
      {
        title: "Create your account",
        description: "Sign up in Account with your own details.",
      },
      {
        title: "Get verified",
        description:
          "Add your professional credentials so they can be checked.",
      },
      {
        title: "Join a workspace",
        description:
          "Practise on your own or join an organization's workspace by invitation.",
      },
      {
        title: "See patients with consent",
        description:
          "Open a patient's records only after they grant you access.",
      },
    ],
  },
  {
    audience: "organizations",
    label: "Organizations",
    steps: [
      {
        title: "Contact us",
        description: "Tell us about your hospital, clinic, lab or pharmacy.",
      },
      {
        title: "Register and verify",
        description:
          "Register the organization and its facilities for verification.",
      },
      {
        title: "Invite your team",
        description:
          "Add professionals and staff to your workspace with the right roles.",
      },
      {
        title: "Publish your services",
        description:
          "List your services, tests and packages so patients can find them.",
      },
    ],
  },
]
