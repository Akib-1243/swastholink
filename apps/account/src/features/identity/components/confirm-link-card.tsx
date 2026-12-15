"use client"

import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { useHasConfirmLink } from "../hooks/use-has-confirm-link"
import { ConfirmLinkForm } from "./confirm-link-form"

export function ConfirmLinkCard() {
  if (!useHasConfirmLink()) return null
  return (
    <Card>
      <CardHeader>
        <CardTitle>Confirm your request</CardTitle>
        <CardDescription>
          Continue only if you expected this invitation or email change. Use the
          matching signed-in account.
        </CardDescription>
      </CardHeader>
      <CardContent>
        <ConfirmLinkForm />
      </CardContent>
    </Card>
  )
}
