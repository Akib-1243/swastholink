import { notFound } from "next/navigation"
import { PageBreadcrumb } from "@/components/common/page-breadcrumb"
import { routes, slugRoute } from "@/config/routes"
import { audienceLabels } from "../utils/audiences"
import { findHelpTopic } from "../utils/help-topics"
import { CtaBand } from "./cta-band"
import { RelatedLinks } from "./related-links"
import { RichText } from "./rich-text"

/** One help topic. An unknown slug is not found. */
export function HelpArticle({ slug }: { readonly slug: string }) {
  const topic = findHelpTopic(slug)
  if (!topic) notFound()
  const related = topic.related.flatMap((relatedSlug) => {
    const entry = findHelpTopic(relatedSlug)
    return entry ? [{ href: slugRoute.help(entry.slug), label: entry.title }] : []
  })

  return (
    <div className="space-y-8">
      <PageBreadcrumb items={[{ label: "Help", href: routes.public.help }, { label: topic.title }]} />
      <div className="grid gap-8 lg:grid-cols-[1fr_18rem]">
        <RichText blocks={topic.body} />
        <RelatedLinks links={related} />
      </div>
      <CtaBand
        title="Still need help?"
        description="Send us a message and we will reply by email."
        primary={{ label: "Contact us", href: routes.public.contact }}
        secondary={{ label: "All help topics", href: routes.public.help }}
      />
    </div>
  )
}

export function helpArticleTitle(slug: string) {
  return findHelpTopic(slug)?.title ?? null
}
