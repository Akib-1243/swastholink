export function joinAriaIds(
  ...ids: (string | undefined | null)[]
): string | undefined {
  return (
    [
      ...new Set(
        ids.flatMap((id) => id?.trim().split(/\s+/).filter(Boolean) ?? [])
      ),
    ].join(" ") || undefined
  )
}
