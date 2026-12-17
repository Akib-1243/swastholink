import { ApiError } from "@swastholink/api-client"
import { Alert, AlertDescription } from "@swastholink/ui/components/alert"
import { buttonVariants } from "@swastholink/ui/components/button"
import { Card, CardContent } from "@swastholink/ui/components/card"
import { PageHeader } from "@swastholink/ui/components/page-header"
import Link from "next/link"
import { notFound } from "next/navigation"
import { getDirectoryEntry } from "../api/directory"
import type { DirectoryCategory } from "../types/directory-entry"

export async function DirectoryDetails({ category, slug, filter, href }: {
  readonly category: DirectoryCategory
  readonly slug: string
  readonly filter?: string
  readonly href: string
}) {
  let item
  try {
    item = await getDirectoryEntry(category, slug, filter)
  } catch (error) {
    if (error instanceof ApiError && error.status === 404) notFound()
    return <Alert variant="destructive"><AlertDescription>This listing could not be loaded. <Link className="underline" href={href}>Return to directory</Link></AlertDescription></Alert>
  }
  if (!item) notFound()
  return (
    <div className="space-y-6">
      <PageHeader title={item.name} description={item.description ?? undefined} />
      {item.facts?.length ? (
        <Card><CardContent>
          <dl className="space-y-3">
            {item.facts.map((fact, index) => (
              <div className="capitalize" key={fact.label + "-" + index}>
                <dt className="text-sm text-muted-foreground">{fact.label}</dt>
                <dd>{fact.value}</dd>
              </div>
            ))}
          </dl>
        </CardContent></Card>
      ) : null}
      <Link href={href} className={buttonVariants({ variant: "outline", size: "sm" })}>Back to directory</Link>
    </div>
  )
}
