"use client"

import { Button, ButtonLink } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { accountPath, routes } from "@/lib/routes"
import { useEmailVerification } from "../hooks/use-email-verification"
import { EmailVerificationNotice } from "./email-verification-notice"

export function EmailVerification() {
  const { status, message, pending, resend } = useEmailVerification()

  return (
    <Card className="w-full max-w-md">
      <CardHeader>
        <CardTitle className="text-xl">Verify your email</CardTitle>
        <CardDescription>
          Open the link we emailed you to confirm your address. You need this
          before enrolling as a patient, professional, or organization.
        </CardDescription>
      </CardHeader>
      <CardContent className="space-y-4">
        <EmailVerificationNotice status={status} message={message} />
      </CardContent>
      <CardFooter className="flex flex-col gap-3">
        {status === "verified" ? (
          <ButtonLink
            href={accountPath(routes.account.overview)}
            className="w-full"
          >
            Continue to overview
          </ButtonLink>
        ) : (
          <Button
            loading={pending}
            type="button"
            className="w-full"
            disabled={pending || status === "verifying"}
            onClick={resend}
          >
            {pending ? "Sending..." : "Resend verification email"}
          </Button>
        )}
      </CardFooter>
    </Card>
  )
}
