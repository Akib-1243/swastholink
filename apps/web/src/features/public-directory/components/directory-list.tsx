import { Alert, AlertDescription } from "@swastholink/ui/components/alert"
import { Button, buttonVariants } from "@swastholink/ui/components/button"
import { Card, CardContent, CardHeader, CardTitle } from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { Input } from "@swastholink/ui/components/input"
import Link from "next/link"
import { notFound } from "next/navigation"
import { listDirectory } from "../api/directory"
import type { DirectoryCategory } from "../types/directory-entry"

export async function DirectoryList({ category, query, filter, href }: {
  readonly category: DirectoryCategory
  readonly filter?: string
  readonly href: string
  readonly query: { page?: string | string[]; q?: string | string[] }
}) {
  const search = typeof query.q === "string" ? query.q.trim().slice(0, 100) : ""
  const value = typeof query.page === "string" && /^\d+$/.test(query.page) ? Number(query.page) : 1
  const page = Number.isSafeInteger(value) && value > 0 ? value : 1
  let result
  try {
    result = await listDirectory(category, { page, perPage: 20, q: search || undefined }, filter)
  } catch {
    return <Alert variant="destructive"><AlertDescription>This directory could not be loaded. <Link className="underline" href={href}>Try again</Link></AlertDescription></Alert>
  }
  if (!result) notFound()

  const pages = Math.max(1, Math.ceil(result.meta.total / result.meta.perPage))
  function pageHref(nextPage: number) {
    const params = new URLSearchParams({ page: String(nextPage) })
    if (search) params.set("q", search)
    return href + "?" + params.toString()
  }

  return (
    <div className="space-y-6">
      <form action={href} className="flex flex-col gap-2 sm:max-w-lg sm:flex-row" role="search">
        <Input name="q" defaultValue={search} aria-label={"Search " + category} placeholder={"Search " + category} maxLength={100} />
        <Button type="submit">Search</Button>
      </form>
      {result.data.length === 0 ? (
        <EmptyState icon="file-text" title="No results" description={search ? "Try another search term." : "There are no published entries on this page."} />
      ) : (
        <ul className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
          {result.data.map((item) => (
            <li key={item.id}>
              <Card className="h-full">
                <CardHeader>
                  <CardTitle><h2><Link className="hover:underline focus-visible:underline" href={item.href}>{item.name}</Link></h2></CardTitle>
                </CardHeader>
                {item.description || item.facts?.[0] ? (
                  <CardContent className="space-y-1 text-sm text-muted-foreground">
                    {item.description ? <p>{item.description}</p> : null}
                    {item.facts?.[0] ? <p className="capitalize">{item.facts[0].value}</p> : null}
                  </CardContent>
                ) : null}
              </Card>
            </li>
          ))}
        </ul>
      )}
      {page > 1 || pages > 1 ? (
        <nav className="flex flex-wrap items-center gap-3" aria-label="Directory pages">
          {page > 1 ? <Link href={pageHref(page - 1)} className={buttonVariants({ variant: "outline", size: "sm" })}>Previous</Link> : null}
          <span className="text-sm text-muted-foreground">Page {page} of {pages}</span>
          {page < pages ? <Link href={pageHref(page + 1)} className={buttonVariants({ variant: "outline", size: "sm" })}>Next</Link> : null}
        </nav>
      ) : null}
    </div>
  )
}
