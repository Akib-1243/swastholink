import Link from "next/link"
import { slugRoute } from "@/config/routes"
import { getContentPages } from "../api/get-published-content"
import { helpTopics } from "../utils/help-topics"
import { HelpTopicList } from "./help-topic-list"

/** Built-in topics by audience, then any help pages staff have published. */
export async function HelpContent() {
  const builtIn = new Set(helpTopics.map((topic) => topic.slug))
  const published = (await getContentPages("help")).filter(
    (page) => !builtIn.has(page.slug)
  )
  return (
    <div className="space-y-8">
      <HelpTopicList topics={helpTopics} />
      {published.length > 0 ? (
        <section aria-labelledby="help-more" className="space-y-3">
          <h2 id="help-more" className="text-xl font-medium text-foreground">
            More help
          </h2>
          <ul className="grid gap-3 sm:grid-cols-2">
            {published.map((page) => (
              <li key={page.slug}>
                <Link
                  href={slugRoute.help(page.slug)}
                  className="flex h-full flex-col gap-1 rounded-xl bg-card p-4 font-medium text-foreground transition-shadow outline-none hover:shadow-md focus-visible:ring-3 focus-visible:ring-ring/50"
                >
                  {page.title}
                </Link>
              </li>
            ))}
          </ul>
        </section>
      ) : null}
    </div>
  )
}
