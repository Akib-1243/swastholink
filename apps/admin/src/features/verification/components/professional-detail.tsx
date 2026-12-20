import type {
  AccountVerificationRequest,
  Professional,
} from "@swastholink/contracts"
import { Alert, AlertDescription } from "@swastholink/ui/components/alert"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { ProfessionalReviewActions } from "./professional-review-actions"
import { ProfessionalStatusActions } from "./professional-status-actions"

export function ProfessionalDetail({
  profile,
  request,
  canReview = false,
}: {
  readonly profile: Professional | null
  readonly request: AccountVerificationRequest | null
  /** True for platform reviewers, who may suspend or restore the public profile. */
  readonly canReview?: boolean
}) {
  if (!profile && !request) {
    return (
      <Alert variant="destructive">
        <AlertDescription>
          This professional is not visible through the current professional
          profile API. Open the verification queue to review a submitted
          request.
        </AlertDescription>
      </Alert>
    )
  }

  return (
    <div className="space-y-6">
      {profile ? (
        <Card className="rounded-3xl">
          <CardHeader>
            <div className="flex flex-wrap items-center gap-2">
              <CardTitle>{profile.publicName}</CardTitle>
              <Badge variant={profile.verified ? "default" : "secondary"}>
                {profile.verified ? "Verified" : "Not verified"}
              </Badge>
            </div>
          </CardHeader>
          <CardContent className="space-y-2 text-sm">
            <p>Profession: {profile.professionCode.replaceAll("_", " ")}</p>
            <p>Publication: {profile.publicationStatus.replaceAll("_", " ")}</p>
            <p>
              Specialties:{" "}
              {profile.specialties.length
                ? profile.specialties.map(({ name }) => name).join(", ")
                : "Not available"}
            </p>
            {canReview ? <ProfessionalStatusActions profile={profile} /> : null}
          </CardContent>
        </Card>
      ) : (
        <Card className="rounded-3xl">
          <CardHeader>
            <CardTitle>{request?.subjectName}</CardTitle>
          </CardHeader>
          <CardContent>
            <p className="text-sm text-muted-foreground">
              Full profile details are not returned for unpublished
              professionals by the current profile read API.
            </p>
            <p className="mt-2 text-sm">
              Profession: {request?.subjectCategory ?? "Not available"}
            </p>
          </CardContent>
        </Card>
      )}

      {request ? (
        <Card className="rounded-3xl">
          <CardHeader>
            <CardTitle>Verification request</CardTitle>
          </CardHeader>
          <CardContent className="space-y-4">
            <p className="text-sm">
              Status: {request.status} · Submitted{" "}
              {request.createdAt
                ? new Date(request.createdAt).toLocaleDateString()
                : "date unavailable"}
            </p>
            {request.credential ? (
              <dl className="grid gap-2 text-sm sm:grid-cols-2">
                <dt className="font-medium">Credential issuer</dt>
                <dd>{request.credential.issuer}</dd>
                <dt className="font-medium">Credential type</dt>
                <dd>
                  {request.credential.credentialType.replaceAll("_", " ")}
                </dd>
                <dt className="font-medium">Credential identifier</dt>
                <dd>{request.credential.identifier}</dd>
              </dl>
            ) : (
              <p className="text-sm text-muted-foreground">
                No credential details were included in this request.
              </p>
            )}
            <ProfessionalReviewActions request={request} />
          </CardContent>
        </Card>
      ) : (
        <p className="text-sm text-muted-foreground">
          No verification request was selected.
        </p>
      )}
    </div>
  )
}
