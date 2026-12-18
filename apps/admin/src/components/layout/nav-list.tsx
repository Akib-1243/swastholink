import Link from "next/link"
import {
  NavList as SharedNavList,
  type NavListItem,
} from "@swastholink/ui/components/nav-list"

export type { NavListItem }

/** Navigation only: each destination page and the API check access themselves. */
export function NavList({
  label,
  links,
  variant = "grid",
  className,
}: {
  readonly label: string
  readonly links: readonly NavListItem[]
  readonly variant?: "grid" | "list"
  readonly className?: string
}) {
  return (
    <SharedNavList
      label={label}
      links={links}
      variant={variant}
      LinkComponent={Link}
      className={className}
    />
  )
}
