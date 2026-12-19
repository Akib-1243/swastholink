import type { OrganizationDirectoryDetails } from "@swastholink/contracts"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Detail } from "@/components/shared"
import { formatDate, readable } from "@/lib/format"
import type { StatusAction } from "../types/organization-management"
import { StatusChangeButton } from "./status-change-button"

export function OrganizationSummaryCard({
  organization,
  disabled,
  onStatusChange,
}: {
  readonly organization: OrganizationDirectoryDetails
  readonly disabled: boolean
  readonly onStatusChange: (action: StatusAction) => void
}) {
  const { organizationType, verificationStatus } = organization

  return (
    <Card className="rounded-3xl">
      <CardHeader className="flex flex-row flex-wrap items-center justify-between gap-3">
        <div>
          <CardTitle>
            <h2>{organization.name}</h2>
          </CardTitle>
          <CardDescription>{organization.slug}</CardDescription>
        </div>
        <StatusChangeButton
          name={organization.name}
          status={organization.status}
          subject="organization"
          disabled={disabled}
          onConfirm={onStatusChange}
        />
      </CardHeader>
      <CardContent>
        <dl className="grid gap-3 text-sm sm:grid-cols-3">
          <Detail label="Status" value={readable(organization.status)} />
          <Detail
            label="Type"
            value={organizationType ? readable(organizationType) : "Not set"}
          />
          <Detail
            label="Latest verification request"
            value={verificationStatus ? readable(verificationStatus) : "None"}
          />
          <Detail label="Created" value={formatDate(organization.createdAt)} />
          <Detail label="Organization ID" value={organization.id} />
        </dl>
      </CardContent>
    </Card>
  )
}
