import type { StructuredData } from "@/lib/seo/structured-data"

/** One JSON-LD script. `<` is escaped so text from the API cannot close the tag. */
export function JsonLd({ data }: { readonly data: StructuredData }) {
  return (
    <script
      type="application/ld+json"
      dangerouslySetInnerHTML={{
        __html: JSON.stringify(data).replaceAll("<", "\\u003c"),
      }}
    />
  )
}
