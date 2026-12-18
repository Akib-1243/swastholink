import { EmptyState } from "@swastholink/ui/components/empty-state"

/**
 * PLACEHOLDER: no public articles API exists yet, and posts are never
 * invented, so the page stays empty and is hidden from the footer.
 */
export function NewsContent() {
  return <EmptyState icon="file-text" title="No news yet" description="Announcements and articles will appear here once they are published." />
}
