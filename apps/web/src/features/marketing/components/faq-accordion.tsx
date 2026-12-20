"use client"

import {
  Accordion,
  AccordionContent,
  AccordionItem,
  AccordionTrigger,
} from "@swastholink/ui/components/accordion"
import type { FaqEntry } from "../types/content"

/** Questions that open one at a time. Keyboard and screen reader support come from the accordion. */
export function FaqAccordion({
  entries,
}: {
  readonly entries: readonly FaqEntry[]
}) {
  return (
    <Accordion className="rounded-3xl bg-card px-5 shadow-sm shadow-foreground/5">
      {entries.map((entry) => (
        <AccordionItem key={entry.question} value={entry.question}>
          <AccordionTrigger className="text-base">
            {entry.question}
          </AccordionTrigger>
          <AccordionContent className="text-muted-foreground">
            <p>{entry.answer}</p>
          </AccordionContent>
        </AccordionItem>
      ))}
    </Accordion>
  )
}
