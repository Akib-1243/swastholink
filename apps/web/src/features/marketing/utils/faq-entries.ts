import type { FaqEntry } from "../types/content"

export const faqEntries: readonly FaqEntry[] = [
  {
    audience: "general",
    question: "What is SwasthoLink?",
    answer:
      "SwasthoLink is a connected healthcare network. It helps patients find verified professionals and organizations, and keeps health records under the patient's consent.",
  },
  {
    audience: "general",
    question: "Do I need an account to search?",
    answer:
      "No. Anyone can search the public directory. You need an account to book, connect with a provider or see your own records.",
  },
  {
    audience: "patients",
    question: "Who can see my health records?",
    answer:
      "Only you, and the providers you give access to. You can see who has access and take it back at any time.",
  },
  {
    audience: "patients",
    question: "Can I book an appointment on this site?",
    answer:
      "Booking happens after you sign in. The public site shows who offers care; the patient portal is where you book and manage visits.",
  },
  {
    audience: "patients",
    question: "Is SwasthoLink a replacement for emergency care?",
    answer:
      "No. In an emergency, call your local emergency number or go to the nearest hospital.",
  },
  {
    audience: "providers",
    question: "How do I get listed as a professional?",
    answer:
      "Create an account, add your professional credentials for verification, and then join or create a workspace. You appear in the directory once you are verified and published.",
  },
  {
    audience: "providers",
    question: "Can I see a patient's records without their consent?",
    answer:
      "No. Access to a patient's records needs the patient's consent and is recorded each time.",
  },
  {
    audience: "organizations",
    question: "How does an organization join?",
    answer:
      'Send us a message through the contact form with the topic "Partnership". We will guide you through registration and verification.',
  },
  {
    audience: "organizations",
    question: "Can we list our own packages and prices?",
    answer:
      "Yes. Verified organizations can publish services, tests and packages with prices for patients to find.",
  },
]

/** The five questions shown on the home page. */
export const homeFaqEntries = faqEntries.filter((entry) =>
  [
    "What is SwasthoLink?",
    "Do I need an account to search?",
    "Who can see my health records?",
    "Can I book an appointment on this site?",
    "How does an organization join?",
  ].includes(entry.question)
)
