/** Facts about one record. A missing value is named, never left blank. */
export function DetailList({
  items,
}: {
  readonly items: readonly {
    readonly label: string
    readonly value?: string | null
  }[]
}) {
  return (
    <dl className="grid gap-x-6 gap-y-4 sm:grid-cols-[repeat(auto-fit,minmax(13rem,1fr))]">
      {items.map(({ label, value }) => (
        <div key={label} className="min-w-0 space-y-1">
          <dt className="text-sm text-muted-foreground">{label}</dt>
          <dd className="font-medium break-words">
            {value || "Not available"}
          </dd>
        </div>
      ))}
    </dl>
  )
}
