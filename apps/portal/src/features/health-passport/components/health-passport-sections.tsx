import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { icons } from "@swastholink/ui/icons"
import type { HealthPassport, HealthRecord } from "@swastholink/contracts"
import {
  PASSPORT_SECTION_LABELS,
  formatPassportDate,
  passportSections,
} from "../utils/passport-display"

function entryTitle(entry: HealthRecord): string {
  const content = entry.content
  if (content === null) {
    return "Entry"
  }
  if ("display" in content && typeof content.display === "string") {
    return content.display
  }
  if ("substance" in content && typeof content.substance === "string") {
    return content.substance
  }
  if ("encounterType" in content) {
    return content.encounterType.replaceAll("_", " ")
  }
  return "Entry"
}

export function HealthPassportSections({
  passport,
}: {
  readonly passport: HealthPassport
}) {
  const sections = passportSections(passport)

  if (sections.length === 0) {
    return (
      <EmptyState
        icon="file-text"
        title="This passport has no sections"
        description="No section could be prepared from your records."
      />
    )
  }

  return (
    <div className="space-y-6">
      {sections.map(({ name, section }) => (
        <section key={name} className="space-y-3">
          <div className="flex flex-wrap items-center gap-2">
            <h2 className="text-lg font-medium break-words">
              {PASSPORT_SECTION_LABELS[name]}
            </h2>
            <Badge variant="outline">{section.total} total</Badge>
            {!section.complete ? (
              <Badge variant="warning">Not fully shared</Badge>
            ) : null}
          </div>

          {!section.complete ? (
            <Alert>
              <icons.alert aria-hidden="true" />
              <AlertTitle>Some records are not shared with you</AlertTitle>
              <AlertDescription>
                You can open only part of this section, so an empty list here
                does not mean that you have none.
              </AlertDescription>
            </Alert>
          ) : null}

          {section.items.length === 0 ? (
            <Card size="sm">
              <CardHeader>
                <CardDescription>
                  Nothing in this section yet. This does not mean that you have
                  none.
                </CardDescription>
              </CardHeader>
            </Card>
          ) : (
            <ul className="space-y-2">
              {section.items.map((item) => (
                <li key={item.record.id}>
                  <Card size="sm">
                    <CardHeader>
                      <CardTitle>
                        <h3 className="break-words">
                          {entryTitle(item as HealthRecord)}
                        </h3>
                      </CardTitle>
                      <CardDescription>
                        {new Date(item.record.eventAt).toLocaleDateString(
                          "en-GB",
                          {
                            dateStyle: "medium",
                            timeZone: "Asia/Dhaka",
                          }
                        )}
                      </CardDescription>
                    </CardHeader>
                  </Card>
                </li>
              ))}
            </ul>
          )}
        </section>
      ))}

      <Card size="sm">
        <CardHeader>
          <CardTitle>
            <h2 className="break-words">About this passport</h2>
          </CardTitle>
          <CardDescription>
            Generated {formatPassportDate(passport.generatedAt)}.
            {passport.outdated
              ? " Your records have changed since then, so a new passport would be different."
              : " It matches your records today."}
          </CardDescription>
        </CardHeader>
      </Card>
    </div>
  )
}
