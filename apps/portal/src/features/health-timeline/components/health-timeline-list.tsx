import { Alert, AlertDescription } from "@swastholink/ui/components/alert"
import { Badge } from "@swastholink/ui/components/badge"
import { buttonVariants } from "@swastholink/ui/components/button"
import { Card, CardContent } from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import Link from "next/link"
import { routes } from "@/config/routes"
import { getTimeline } from "../api/get-timeline"

const formatDate = new Intl.DateTimeFormat("en-GB", {
  dateStyle: "medium", timeStyle: "short", timeZone: "Asia/Dhaka",
})

export async function HealthTimelineList({ page }: { readonly page: number }) {
  try {
    const result = await getTimeline(page)
    if (!result) return <EmptyState icon="file-text" title="No active patient profile" description="Your health timeline will be available when you have an active patient profile." />

    const { data, meta } = result
    const pages = Math.max(1, Math.ceil(meta.total / meta.perPage))
    return (
      <div className="space-y-4">
        {data.length ? (
          <ol className="space-y-3">
            {data.map(({ record }) => (
              <li key={record.id}>
                <Card>
                  <CardContent className="flex flex-wrap items-center justify-between gap-3">
                    <div className="space-y-1">
                      <h2 className="font-medium capitalize">{record.recordKind.replaceAll("_", " ")}</h2>
                      <p className="text-sm text-muted-foreground">
                        <time dateTime={record.eventAt}>{formatDate.format(new Date(record.eventAt))}</time>
                        {" · "}{record.source?.system ?? record.workspace.name ?? "Care record"}
                      </p>
                      <Badge variant={record.status === "entered_in_error" ? "destructive" : "secondary"}>
                        {record.status.replaceAll("_", " ")}
                      </Badge>
                    </div>
                    <Link className={buttonVariants({ variant: "outline", size: "sm" })} href={routes.health.record(record.id)}>View record</Link>
                  </CardContent>
                </Card>
              </li>
            ))}
          </ol>
        ) : <EmptyState icon="file-text" title="No timeline entries on this page" description="Health events will appear here as records are added." />}
        {page > 1 || pages > 1 ? (
          <nav aria-label="Timeline pages" className="flex flex-wrap items-center gap-3">
            {page > 1 ? <Link href={routes.health.timeline + "?page=" + (page - 1)} className={buttonVariants({ variant: "outline", size: "sm" })}>Previous</Link> : null}
            <span className="text-sm text-muted-foreground">Page {page} of {pages}</span>
            {page < pages ? <Link href={routes.health.timeline + "?page=" + (page + 1)} className={buttonVariants({ variant: "outline", size: "sm" })}>Next</Link> : null}
          </nav>
        ) : null}
      </div>
    )
  } catch {
    return <Alert variant="destructive"><AlertDescription>Your timeline could not be loaded.</AlertDescription></Alert>
  }
}
