"use client"

import type { AccountVerificationRequest } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { useCallback, useEffect, useState } from "react"
import { apiClient } from "@/lib/api/client"

export default function VerificationPage() {
  const [items, setItems] = useState<readonly AccountVerificationRequest[]>([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState<string | null>(null)
  const [reloadKey, setReloadKey] = useState(0)

  const retry = useCallback(() => {
    setLoading(true)
    setError(null)
    setReloadKey((k) => k + 1)
  }, [])

  useEffect(() => {
    let active = true
    apiClient.platform.verification
      .list()
      .then((page) => {
        if (active) setItems(page.data)
      })
      .catch(() => {
        if (active) setError("Could not load verification requests.")
      })
      .finally(() => {
        if (active) setLoading(false)
      })
    return () => {
      active = false
    }
  }, [reloadKey])

  return (
    <div className="mx-auto max-w-4xl space-y-6">
      <PageHeader
        title="Verification"
        description="Track credential and organization verification status. Reviews are performed by platform reviewers."
      />
      {loading ? (
        <Skeleton className="h-44 w-full rounded-xl" />
      ) : error ? (
        <ErrorState description={error} onRetry={retry} />
      ) : items.length === 0 ? (
        <Card>
          <CardContent className="py-10 text-center text-sm text-muted-foreground">
            No verification requests submitted yet.
          </CardContent>
        </Card>
      ) : (
        <div className="space-y-3">
          {items.map((req) => (
            <Card key={req.id}>
              <CardHeader className="flex flex-row items-center justify-between gap-2">
                <div>
                  <CardTitle className="text-base capitalize">
                    {req.subjectType} verification
                  </CardTitle>
                  <CardDescription className="font-mono text-xs">
                    Request {req.id}
                  </CardDescription>
                </div>
                <Badge
                  variant={
                    req.status === "approved"
                      ? "default"
                      : req.status === "rejected"
                        ? "destructive"
                        : "secondary"
                  }
                  className="capitalize"
                >
                  {req.status === "submitted" ? "Pending review" : req.status}
                </Badge>
              </CardHeader>
              {req.reasonCode ? (
                <CardContent className="text-xs text-muted-foreground">
                  Reason: {req.reasonCode}
                </CardContent>
              ) : null}
            </Card>
          ))}
        </div>
      )}
    </div>
  )
}
