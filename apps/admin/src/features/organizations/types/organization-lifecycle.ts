export interface OrganizationStanding {
  readonly id: string
  readonly name: string
  readonly slug: string
  readonly status: string
}

export type LifecycleAction = "suspend" | "restore"
