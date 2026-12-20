import type { PublicSpecialty } from "@swastholink/contracts"
import { icons, type IconName } from "@swastholink/ui/icons"
import { slugRoute } from "@/config/routes"
import { DirectoryCard } from "@/features/public-directory"

/** Admin picks an icon name; anything the icon set lacks falls back to a heart. */
function iconOf(key: string | null): IconName {
  return key && key in icons ? (key as IconName) : "heart"
}

export function SpecialtyCard({
  specialty,
  view = "grid",
}: {
  readonly specialty: PublicSpecialty
  readonly view?: "grid" | "list"
}) {
  return (
    <DirectoryCard
      view={view}
      href={slugRoute.specialty(specialty.slug)}
      title={specialty.name}
      icon={iconOf(specialty.iconKey)}
      label={specialty.parent?.name ?? undefined}
      description={specialty.description}
      tags={specialty.commonProblems}
    />
  )
}
