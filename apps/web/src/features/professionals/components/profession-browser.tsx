import { slugRoute } from "@/config/routes"
import { professionOptions, TypeBrowser } from "@/features/public-directory"
import { professionDescriptions } from "../utils/profession-copy"

/** "Browse by profession": one card per profession Laravel publishes. */
export function ProfessionBrowser() {
  return (
    <TypeBrowser
      id="browse-professions"
      title="Browse by profession"
      items={professionOptions.map((option) => ({
        label: option.label,
        description: professionDescriptions[option.value],
        href: slugRoute.professionDirectory(option.value),
      }))}
    />
  )
}
