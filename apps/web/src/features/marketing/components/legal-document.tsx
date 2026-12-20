import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import type { ReactNode } from "react"
import { PageIntro } from "@/components/common/page-intro"
import type { LegalDocument as LegalDocumentContent } from "../types/content"
import { RichText } from "./rich-text"

/** Title, draft banner, table of contents and numbered sections. */
export function LegalDocument({
  document,
  children,
}: {
  readonly document: LegalDocumentContent
  /** Extra content after the sections, such as the cookie table. */
  readonly children?: ReactNode
}) {
  return (
    <div className="space-y-8">
      <PageIntro
        title={document.title}
        description={
          document.lastUpdated
            ? `${document.summary} Last updated ${document.lastUpdated}.`
            : document.summary
        }
      />
      {document.lastUpdated === null ? (
        <Alert>
          <AlertTitle>Draft, pending review</AlertTitle>
          <AlertDescription>
            This page shows the outline only. The approved text will be
            published here after legal review.
          </AlertDescription>
        </Alert>
      ) : null}
      <nav
        aria-label="Contents"
        className="rounded-xl border border-border bg-card p-4"
      >
        <h2 className="mb-2 text-sm font-medium text-muted-foreground">
          Contents
        </h2>
        <ol className="list-decimal space-y-1 pl-5 text-sm">
          {document.sections.map((section) => (
            <li key={section.id}>
              <a
                className="text-primary underline-offset-4 hover:underline"
                href={`#${section.id}`}
              >
                {section.title}
              </a>
            </li>
          ))}
        </ol>
      </nav>
      <div className="space-y-8">
        {document.sections.map((section, index) => (
          <section
            key={section.id}
            id={section.id}
            aria-labelledby={`${section.id}-title`}
            className="scroll-mt-24 space-y-3"
          >
            <h2
              id={`${section.id}-title`}
              className="text-xl font-medium text-foreground"
            >
              {index + 1}. {section.title}
            </h2>
            <RichText blocks={section.body} />
          </section>
        ))}
      </div>
      {children}
    </div>
  )
}
