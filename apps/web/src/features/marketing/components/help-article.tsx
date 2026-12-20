import { notFound } from "next/navigation"
import { PageIntro } from "@/components/common/page-intro"
import { routes, slugRoute } from "@/config/routes"
import { getContentPage } from "../api/get-published-content"
import { findHelpTopic } from "../utils/help-topics"
import { textToBlocks } from "../utils/text-blocks"
import { CtaBand } from "./cta-band"
import { RelatedLinks } from "./related-links"
import { RichText } from "./rich-text"

/** A help page staff published, when no built-in topic has the slug. */
async function PublishedHelp({ slug }: { readonly slug: string }) {
  const page = await getContentPage(slug).catch(() => null)
  if (!page || page.pageType !== "help") notFound()
  return (
    <div className="space-y-8">
      <PageIntro
        title={page.title}
        breadcrumb={[
          { label: "Help", href: routes.public.help },
          { label: page.title },
        ]}
      />
      <div lang={page.language}>
        <RichText blocks={textToBlocks(page.body)} />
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

/** One help topic: a built-in one, or else a published help page. An unknown slug is not found. */
export function HelpArticle({ slug }: { readonly slug: string }) {
  const topic = findHelpTopic(slug)
  if (!topic) return <PublishedHelp slug={slug} />
  const related = topic.related.flatMap((relatedSlug) => {
    const entry = findHelpTopic(relatedSlug)
    return entry
      ? [{ href: slugRoute.help(entry.slug), label: entry.title }]
      : []
  })

  return (
    <div className="space-y-8">
      <PageIntro
        title={topic.title}
        description={topic.summary}
        breadcrumb={[
          { label: "Help", href: routes.public.help },
          { label: topic.title },
        ]}
      />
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

export async function helpArticleTitle(slug: string) {
  const topic = findHelpTopic(slug)
  if (topic) return topic.title
  const page = await getContentPage(slug).catch(() => null)
  return page?.pageType === "help" ? page.title : null
}
