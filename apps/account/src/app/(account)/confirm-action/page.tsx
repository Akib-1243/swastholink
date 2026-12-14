import { VerifiedAction } from "@/components/verified-action"
import {
  Card,
  CardHeader,
  CardContent,
  CardTitle,
  CardDescription,
} from "@swastholink/ui/components/card"

export default function ConfirmActionPage() {
  return (
    <Card className="mx-auto max-w-lg">
      <CardHeader>
        <CardTitle>Confirm your request</CardTitle>
        <CardDescription>
          Continue only if you expected this invitation or requested a change to
          your login email. For invitations, use the account matching the
          recipient address.
        </CardDescription>
      </CardHeader>
      <CardContent>
        <VerifiedAction confirmation />
      </CardContent>
    </Card>
  )
}
