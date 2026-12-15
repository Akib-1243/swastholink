import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { ChangeEmailForm } from "./change-email-form"

export function ChangeEmailCard() {
  return (
    <Card>
      <CardHeader>
        <CardTitle className="text-base">Change login email</CardTitle>
        <CardDescription>
          Verify the new address before switching. Confirmation signs you out on
          all devices.
        </CardDescription>
      </CardHeader>
      <CardContent>
        <ChangeEmailForm />
      </CardContent>
    </Card>
  )
}
