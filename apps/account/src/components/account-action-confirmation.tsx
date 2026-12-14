"use client"

import { useEffect, useState } from "react"
import { VerifiedAction } from "@/components/verified-action"
import {
  Card,
  CardHeader,
  CardContent,
  CardTitle,
  CardDescription,
} from "@swastholink/ui/components/card"

export function AccountActionConfirmation() {
  const [visible, setVisible] = useState(false)
  useEffect(() => {
    const check = () => {
      const fragment = new URLSearchParams(window.location.hash.slice(1))
      setVisible(
        Boolean(fragment.get("invitation")) !== Boolean(fragment.get("email"))
      )
    }
    check()
    window.addEventListener("hashchange", check)
    return () => window.removeEventListener("hashchange", check)
  }, [])
  if (!visible) return null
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
        <VerifiedAction confirmation />
      </CardContent>
    </Card>
  )
}
