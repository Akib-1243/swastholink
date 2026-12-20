import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"

/** Shows the recovery codes once, right after they are issued. */
export function MfaRecoveryCodes({
  codes,
}: {
  readonly codes: readonly string[]
}) {
  return (
    <Card>
      <CardHeader>
        <CardTitle className="text-base">Your backup codes</CardTitle>
        <CardDescription>
          Each code works once. Save them somewhere safe now; they are not shown
          again.
        </CardDescription>
      </CardHeader>
      <CardContent>
        <ul className="grid grid-cols-2 gap-2 font-mono text-sm sm:max-w-md">
          {codes.map((code) => (
            <li key={code} className="rounded-lg bg-muted/40 px-3 py-2">
              {code}
            </li>
          ))}
        </ul>
      </CardContent>
    </Card>
  )
}
