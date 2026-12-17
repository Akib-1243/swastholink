import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import type { DataSubjectRequest } from "@swastholink/contracts"

const TYPE_LABELS: Record<string, string> = {
  access: "Access my data",
  correction: "Correct my data",
  deletion: "Delete my data",
  restriction: "Restrict use of my data",
  portability: "Take my data elsewhere",
}

/** One request the person raised about their own data. */
export function DataSubjectRequestCard({
  subjectRequest,
}: {
  readonly subjectRequest: DataSubjectRequest
}) {
  return (
    <Card>
      <CardHeader className="flex flex-row items-start justify-between gap-2">
        <div>
          <CardTitle className="text-base">
            {TYPE_LABELS[subjectRequest.requestType] ??
              subjectRequest.requestType}
          </CardTitle>
          <CardDescription>
            Raised {subjectRequest.createdAt?.slice(0, 10) ?? "recently"}
          </CardDescription>
        </div>
        <Badge variant="secondary" className="capitalize">
          {subjectRequest.status.replace("_", " ")}
        </Badge>
      </CardHeader>
      {subjectRequest.details ? (
        <CardContent className="text-sm text-muted-foreground">
          {subjectRequest.details}
        </CardContent>
      ) : null}
    </Card>
  )
}
