export type AccessReviewDecision = "keep" | "reduce" | "remove"

/** A recommendation. The membership itself is changed separately. */
export interface AccessReview {
  readonly id: string
  readonly workspaceId: string
  readonly membershipId: string
  readonly memberName: string | null
  readonly reviewerName: string | null
  readonly decision: AccessReviewDecision
  readonly comment: string | null
  readonly reviewedAt: string
  readonly version: number
}

export type AdministrativeAreaLevel = "division" | "district" | "upazila"

/** One value of a short shared list, or an administrative area. */
export interface MasterDataEntry {
  readonly id: string
  /** `administrative_area` for divisions, districts and upazilas. */
  readonly namespace: string
  readonly code: string
  readonly display: string
  readonly displayBn: string | null
  readonly release: string
  readonly status: "active" | "retired"
  /** Only areas have a level and a parent. */
  readonly level: AdministrativeAreaLevel | null
  readonly parentId: string | null
}

export interface WorkspaceSettingValues {
  readonly time_zone: string
  readonly week_starts_on: "saturday" | "sunday" | "monday"
}

export type WorkspaceSettingKey = keyof WorkspaceSettingValues

export interface WorkspaceSetting<
  TKey extends WorkspaceSettingKey = WorkspaceSettingKey,
> {
  readonly id: string
  readonly workspaceId: string
  readonly settingKey: TKey
  readonly value: WorkspaceSettingValues[TKey]
  readonly updatedAt: string | null
  readonly version: number
}

export interface OrganizationLocation {
  readonly id: string
  readonly organizationId: string
  readonly facilityId: string | null
  readonly name: string
  readonly area: {
    readonly id: string
    readonly level: AdministrativeAreaLevel
    readonly name: string
  } | null
  readonly addressLine: string | null
  readonly latitude: number | null
  readonly longitude: number | null
  readonly status: "active" | "inactive"
  readonly version: number
}
