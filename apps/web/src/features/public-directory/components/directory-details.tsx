import { ApiError } from "@swastholink/api-client"
import { ButtonLink } from "@swastholink/ui/components/button"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { notFound } from "next/navigation"
import type { ReactNode } from "react"
import { PageBreadcrumb, type Crumb } from "@/components/common/page-breadcrumb"
import { PageIntro } from "@/components/common/page-intro"
import { AccountCta } from "@/components/marketing/account-cta"

/**
 * Frame of every directory detail page. `load` reads the item; a 404 from the
 * API, or `null`, shows the not-found page. `render` returns the title row and
 * sections, and the sign-in call to action follows them.
 */
export async function DirectoryDetails<T>({
  load,
  render,
  breadcrumb,
  backHref,
  backLabel,
}: {
  readonly load: () => Promise<T | null>
  /** `title` is the page h1 and the last crumb; `eyebrow` holds badges above it. */
  readonly render: (item: T) => {
    readonly title: string
    readonly description?: string
    readonly eyebrow?: ReactNode
    readonly actions?: ReactNode
    readonly body: ReactNode
  }
  readonly breadcrumb: readonly Crumb[]
  readonly backHref: string
  readonly backLabel: string
}) {
  let item: T | null
  try {
    item = await load()
  } catch (error) {
    if (error instanceof ApiError && error.status === 404) notFound()
    return (
      <div className="space-y-4">
        <PageBreadcrumb items={breadcrumb} />
        <ErrorState
          title="This listing could not be loaded"
          description="The directory is not answering right now. Try again in a moment."
         
        />
        <ButtonLink variant="outline" href={backHref}>
          {backLabel}
        </ButtonLink>
      </div>
    )
  }
  if (item === null) notFound()

  const { title, description, eyebrow, actions, body } = render(item)
  return (
    <div className="space-y-8">
      <div className="rounded-3xl border border-primary/10 bg-secondary/30 p-5 sm:p-8">
        <PageIntro
          title={title}
          description={description}
          eyebrow={eyebrow}
          actions={actions}
          breadcrumb={[...breadcrumb, { label: title }]}
        />
      </div>
      <div className="space-y-8">{body}</div>
      <AccountCta />
      <ButtonLink variant="outline" size="sm" href={backHref}>
        {backLabel}
      </ButtonLink>
    </div>
  )
}
