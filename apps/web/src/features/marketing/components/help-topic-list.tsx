"use client"

import { EmptyState } from "@swastholink/ui/components/empty-state"
import { SearchBar } from "@swastholink/ui/components/search-bar"
import Link from "next/link"
import { useId, useState } from "react"
import { slugRoute } from "@/config/routes"
import type { Audience, HelpTopic } from "../types/content"
import { audienceLabels } from "../utils/audiences"

const order: readonly Audience[] = ["patients", "providers", "organizations"]

/** Topics grouped by audience; typing filters titles and summaries. */
export function HelpTopicList({ topics }: { readonly topics: readonly HelpTopic[] }) {
  const [filter, setFilter] = useState("")
  const statusId = useId()
  const needle = filter.trim().toLowerCase()
  const shown = needle
    ? topics.filter((topic) => `${topic.title} ${topic.summary}`.toLowerCase().includes(needle))
    : topics

  return (
    <div className="space-y-8">
      <SearchBar
        value={filter}
        onChange={(event) => setFilter(event.target.value)}
        aria-label="Filter help topics"
        aria-describedby={statusId}
        placeholder="Filter help topics"
        maxLength={100}
        className="max-w-xl"
      />
      <p id={statusId} className="sr-only" aria-live="polite">
        {shown.length === 1 ? "1 topic" : `${shown.length} topics`}
      </p>
      {shown.length === 0 ? (
        <EmptyState icon="help" title="No topics match" description="Try another word, or send us a message from the contact page." />
      ) : (
        order.map((audience) => {
          const group = shown.filter((topic) => topic.audience === audience)
          if (group.length === 0) return null
          return (
            <section key={audience} aria-labelledby={`help-${audience}`} className="space-y-3">
              <h2 id={`help-${audience}`} className="text-xl font-medium text-foreground">
                {audienceLabels[audience]}
              </h2>
              <ul className="grid gap-3 sm:grid-cols-2">
                {group.map((topic) => (
                  <li key={topic.slug}>
                    <Link
                      href={slugRoute.help(topic.slug)}
                      className="flex h-full flex-col gap-1 rounded-xl bg-card p-4 outline-none transition-shadow hover:shadow-md focus-visible:ring-3 focus-visible:ring-ring/50"
                    >
                      <span className="font-medium text-foreground">{topic.title}</span>
                      <span className="text-sm text-muted-foreground">{topic.summary}</span>
                    </Link>
                  </li>
                ))}
              </ul>
            </section>
          )
        })
      )}
    </div>
  )
}
