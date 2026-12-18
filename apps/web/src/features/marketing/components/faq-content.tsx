import Link from "next/link"
import { routes } from "@/config/routes"
import type { FaqEntry } from "../types/content"
import { audienceLabels } from "../utils/audiences"
import { faqEntries } from "../utils/faq-entries"
import { FaqAccordion } from "./faq-accordion"

const groups: readonly FaqEntry["audience"][] = ["general", "patients", "providers", "organizations"]

export function FaqContent() {
  return (
    <div className="max-w-3xl space-y-10">
      {groups.map((audience) => {
        const entries = faqEntries.filter((entry) => entry.audience === audience)
        if (entries.length === 0) return null
        return (
          <section key={audience} aria-labelledby={`faq-${audience}`} className="space-y-3">
            <h2 id={`faq-${audience}`} className="text-xl font-medium text-foreground">
              {audienceLabels[audience]}
            </h2>
            <FaqAccordion entries={entries} />
          </section>
        )
      })}
      <p className="text-sm text-muted-foreground">
        Still have a question? Visit the{" "}
        <Link className="text-primary underline-offset-4 hover:underline" href={routes.public.help}>
          help center
        </Link>{" "}
        or{" "}
        <Link className="text-primary underline-offset-4 hover:underline" href={routes.public.contact}>
          contact us
        </Link>
        .
      </p>
    </div>
  )
}
