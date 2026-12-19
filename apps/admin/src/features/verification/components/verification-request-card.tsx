import type { AccountVerificationRequest } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import type { ReactNode } from "react"
import Link from "next/link"
import { routes } from "@/config/routes"
import { buttonVariants } from "@swastholink/ui/components/button"
import { readable } from "@/lib/format"
import { statusLabels } from "../utils/review-status"
import { VerificationRequestDetails } from "./verification-request-details"

function statusVariant(status: AccountVerificationRequest["status"]) {
  if (status === "approved") return "default"
  return status === "rejected" ? "destructive" : "secondary"
}

export function VerificationRequestCard({
  request,
  actions,
}: {
  readonly request: AccountVerificationRequest
  /** Shown only while the request is open and is not the reviewer's own. */
  readonly actions: ReactNode
}) {
  const isOpen = request.status === "submitted"

  return (
    <Card className="ui-feedback rounded-3xl transition duration-300 motion-reduce:transition-none hover:-translate-y-0.5 hover:shadow-lg hover:shadow-primary/10">
      <CardHeader className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <CardTitle className="text-base">{request.subjectName}</CardTitle>
          {request.subjectCategory ? (
            <CardDescription className="capitalize">
              {readable(request.subjectCategory)}
            </CardDescription>
          ) : null}
        </div>
        <div className="flex flex-wrap items-center gap-2">
          <Badge variant={statusVariant(request.status)}>
            {statusLabels[request.status]}
          </Badge>
          {request.status === "approved" && !request.subjectVerified ? (
            <Badge variant="outline">No longer verified</Badge>
          ) : null}
          {isOpen && request.requestedByMe ? (
            <span className="text-sm text-muted-foreground">
              Another reviewer must decide your own request.
            </span>
          ) : null}
          {request.subjectType === "professional" ? (
            <Link
              className={buttonVariants({ variant: "outline", size: "xs" })}
              href={
                routes.professionals.detail(request.subjectId) +
                "?verificationRequestId=" +
                encodeURIComponent(request.id)
              }
            >
              Open professional
            </Link>
          ) : null}
          {isOpen && !request.requestedByMe ? actions : null}
        </div>
      </CardHeader>
      <CardContent>
        <VerificationRequestDetails request={request} />
      </CardContent>
    </Card>
  )
}
