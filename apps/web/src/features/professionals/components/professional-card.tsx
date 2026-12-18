import type { PublicProfessional } from "@swastholink/contracts"
import { DirectoryCard, professionLabel } from "@/features/public-directory"
import { slugRoute } from "@/config/routes"

export function ProfessionalCard({ professional }: { readonly professional: PublicProfessional }) {
  return (
    <DirectoryCard
      href={slugRoute.profession(professional.professionCode, professional.slug)}
      title={professional.name}
      icon="stethoscope"
      label={professionLabel(professional.professionCode)}
      tags={professional.specialties.map(({ name }) => name)}
    />
  )
}
