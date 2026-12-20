import Link from "next/link"
import { slugRoute } from "@/config/routes"
import type { Audience, HelpTopic } from "../types/content"
import { audienceLabels } from "../utils/audiences"

const order: readonly Audience[] = ["patients", "providers", "organizations"]

/** Topics grouped by audience. */
export function HelpTopicList({
  topics,
}: {
  readonly topics: readonly HelpTopic[]
}) {
  return (
    <div className="space-y-8">
      {order.map((audience) => {
        const group = topics.filter((topic) => topic.audience === audience)
        if (group.length === 0) return null
        return (
          <section
            key={audience}
            aria-labelledby={`help-${audience}`}
            className="space-y-3"
          >
            <h2
              id={`help-${audience}`}
              className="text-xl font-medium text-foreground"
            >
              {audienceLabels[audience]}
            </h2>
            <ul className="grid gap-3 sm:grid-cols-2">
              {group.map((topic) => (
                <li key={topic.slug}>
                  <Link
                    href={slugRoute.help(topic.slug)}
                    className="flex h-full flex-col gap-1 rounded-xl bg-card p-4 transition-shadow outline-none hover:shadow-md focus-visible:ring-3 focus-visible:ring-ring/50"
                  >
                    <span className="font-medium text-foreground">
                      {topic.title}
                    </span>
                    <span className="text-sm text-muted-foreground">
                      {topic.summary}
                    </span>
                  </Link>
                </li>
              ))}
            </ul>
          </section>
        )
      })}
    </div>
  )
}
