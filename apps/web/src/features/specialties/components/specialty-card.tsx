import type { PublicSpecialty } from "@swastholink/contracts"
import { slugRoute } from "@/config/routes"
import { DirectoryCard } from "@/features/public-directory"

export function SpecialtyCard({
  specialty,
  view = "grid",
}: {
  readonly specialty: PublicSpecialty
  readonly view?: "grid" | "list"
}) {
  return <DirectoryCard view={view} href={slugRoute.specialty(specialty.slug)} title={specialty.name} icon="heart" />
}
