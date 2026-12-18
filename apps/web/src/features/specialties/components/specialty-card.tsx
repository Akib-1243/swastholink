import type { PublicSpecialty } from "@swastholink/contracts"
import { slugRoute } from "@/config/routes"
import { DirectoryCard } from "@/features/public-directory"

export function SpecialtyCard({ specialty }: { readonly specialty: PublicSpecialty }) {
  return <DirectoryCard href={slugRoute.specialty(specialty.slug)} title={specialty.name} icon="heart" />
}
