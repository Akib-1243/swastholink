import { siteConfig } from "@/config/site"

export type StructuredData = Readonly<Record<string, unknown>>

const absolute = (path: string) => new URL(path, siteConfig.webUrl).toString()

export function websiteData(): StructuredData {
  return {
    "@context": "https://schema.org",
    "@type": "WebSite",
    name: siteConfig.name,
    url: absolute("/"),
    potentialAction: {
      "@type": "SearchAction",
      target: `${absolute("/search")}?q={query}`,
      "query-input": "required name=query",
    },
  }
}

export function organizationData(input: {
  readonly name: string
  readonly path: string
  readonly addresses: readonly {
    readonly name: string
    readonly address: string | null
    readonly city: string | null
    readonly district: string | null
  }[]
}): StructuredData {
  return {
    "@context": "https://schema.org",
    "@type": "MedicalOrganization",
    name: input.name,
    url: absolute(input.path),
    location: input.addresses.map((site) => ({
      "@type": "Place",
      name: site.name,
      address: {
        "@type": "PostalAddress",
        streetAddress: site.address ?? undefined,
        addressLocality: site.city ?? undefined,
        addressRegion: site.district ?? undefined,
        addressCountry: "BD",
      },
    })),
  }
}

export function professionalData(input: {
  readonly name: string
  readonly path: string
  readonly specialties: readonly string[]
}): StructuredData {
  return {
    "@context": "https://schema.org",
    "@type": "Physician",
    name: input.name,
    url: absolute(input.path),
    medicalSpecialty: input.specialties,
  }
}

export function medicalTestData(input: {
  readonly name: string
  readonly path: string
}): StructuredData {
  return {
    "@context": "https://schema.org",
    "@type": "MedicalTest",
    name: input.name,
    url: absolute(input.path),
  }
}
