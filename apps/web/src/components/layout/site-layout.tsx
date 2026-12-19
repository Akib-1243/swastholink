import type { ReactNode } from "react"
import { PublicFooter } from "@/components/navigation/footer"
import { PublicHeader } from "@/components/navigation/navbar"
import { QueryProvider } from "@/providers/query-provider"

/** One query cache per page, so the header and page controls share one session check. */
export function PublicSiteLayout({ children }: { children: ReactNode }) {
  return (
    <QueryProvider>
      <div className="flex min-h-svh flex-col">
        <PublicHeader />
        <main className="min-w-0 flex-1">{children}</main>
        <PublicFooter />
      </div>
    </QueryProvider>
  )
}
