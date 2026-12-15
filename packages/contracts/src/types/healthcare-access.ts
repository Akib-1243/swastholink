/** Decimal text, never a number, so no amount is rounded. */
export interface Money {
  readonly amount: string
  readonly currency: string
}

/** An entry of a list that platform administrators maintain. */
export interface CatalogEntry {
  readonly id: string
  readonly code: string
  readonly name: string
  readonly slug: string
  readonly status: "active" | "inactive"
  readonly version: number
}

export interface HealthcareService extends CatalogEntry {
  readonly description: string | null
}

export interface DiagnosticTest extends CatalogEntry {
  readonly specimenType: string | null
}

export interface HealthcarePackage {
  readonly id: string
  readonly workspaceId: string
  readonly name: string
  readonly slug: string
  readonly price: Money | null
  readonly provider: {
    readonly kind: "organization" | "professional"
    readonly name: string | null
    readonly type: string | null
    readonly slug: string | null
  }
  readonly items: readonly {
    readonly kind: "service" | "test"
    readonly id: string
    readonly name: string
    readonly quantity: number
  }[]
  readonly publicationStatus: "draft" | "published"
  readonly version: number
}
