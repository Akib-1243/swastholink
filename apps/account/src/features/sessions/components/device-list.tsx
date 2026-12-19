import type { AccountDevice } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import { Button } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"

function formatTimestamp(value: string): string {
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) return value
  return `${date.toISOString().slice(0, 16).replace("T", " ")} UTC`
}

/** The signed-in account's non-revoked devices. */
export function DeviceList({
  devices,
  disabled,
  onRemove,
}: {
  readonly devices: readonly AccountDevice[]
  readonly disabled: boolean
  readonly onRemove: (id: string) => void
}) {
  return (
    <Card className="ui-feedback rounded-3xl transition duration-300 motion-reduce:transition-none hover:-translate-y-0.5 hover:shadow-lg hover:shadow-primary/10">
      <CardHeader>
        <CardTitle className="text-base">Your devices</CardTitle>
        <CardDescription>
          Browsers and devices signed in to your account. Removing a device
          also signs it out.
        </CardDescription>
      </CardHeader>
      <CardContent className="space-y-3">
        {devices.length === 0 ? (
          <p className="text-sm text-muted-foreground" role="status">
            No devices are recorded for your account.
          </p>
        ) : (
          devices.map((device) => (
            <div
              key={device.id}
              className="flex flex-col gap-3 rounded-2xl bg-muted/50 px-3.5 py-3 text-sm shadow-sm shadow-foreground/5 sm:flex-row sm:items-center sm:justify-between"
            >
              <div className="min-w-0 space-y-1">
                <div className="flex flex-wrap items-center gap-2">
                  <p className="break-words font-medium">{device.label}</p>
                  {device.isCurrent ? (
                    <Badge variant="secondary">Current device</Badge>
                  ) : null}
                  <Badge
                    variant={
                      device.trustStatus === "trusted" ? "success" : "outline"
                    }
                    className="capitalize"
                  >
                    {device.trustStatus}
                  </Badge>
                </div>
                <p className="text-xs text-muted-foreground">
                  Last seen {formatTimestamp(device.lastSeenAt)}
                </p>
                {device.firstSeenAt ? (
                  <p className="text-xs text-muted-foreground">
                    First seen {formatTimestamp(device.firstSeenAt)}
                  </p>
                ) : null}
              </div>
              {!device.isCurrent ? (
                <Button
                  variant="outline"
                  size="sm"
                  disabled={disabled}
                  aria-label={`Remove ${device.label}`}
                  onClick={() => onRemove(device.id)}
                >
                  Remove
                </Button>
              ) : null}
            </div>
          ))
        )}
        <p className="text-xs text-muted-foreground">
          You cannot remove the device you are using. Sign out to end the
          current session instead.
        </p>
      </CardContent>
    </Card>
  )
}
