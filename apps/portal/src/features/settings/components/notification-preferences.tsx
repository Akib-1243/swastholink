"use client"

import type {
  CommunicationChannel,
  NotificationCategory,
} from "@swastholink/contracts"
import { Card, CardContent } from "@swastholink/ui/components/card"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { Switch } from "@swastholink/ui/components/switch"
import { icons, type IconName } from "@swastholink/ui/icons"
import { LoadErrorText } from "./load-error-text"
import { QueryScope } from "@/components/common/query-scope"
import {
  useCommunicationPreferences,
  useSetCommunicationPreference,
} from "../hooks/use-communication-preferences"

const categories: readonly {
  key: NotificationCategory
  label: string
  description: string
  icon: IconName
}[] = [
  {
    key: "appointments",
    label: "Appointments",
    description: "Bookings, changes and reminders",
    icon: "calendar",
  },
  {
    key: "results",
    label: "Results",
    description: "When a report or result is ready",
    icon: "flask",
  },
  {
    key: "billing",
    label: "Billing",
    description: "Invoices, payments and refunds",
    icon: "wallet",
  },
  {
    key: "care",
    label: "Care",
    description: "Care plans, medicines and follow-ups",
    icon: "heart",
  },
  {
    key: "security",
    label: "Security",
    description: "Sign-ins and account changes. Always on.",
    icon: "shield",
  },
  {
    key: "news",
    label: "News",
    description: "Health tips and service updates",
    icon: "bell",
  },
]

const channels: readonly { key: CommunicationChannel; label: string }[] = [
  { key: "in_app", label: "In app" },
  { key: "email", label: "Email" },
  { key: "sms", label: "SMS" },
]

function Preferences() {
  const preferences = useCommunicationPreferences()
  const set = useSetCommunicationPreference()

  if (preferences.isPending) {
    return <Skeleton className="h-96 w-full" />
  }
  if (preferences.isError) {
    return <LoadErrorText />
  }

  const chosen = new Map(
    preferences.data.data.map((row) => [
      `${row.category}:${row.channel}`,
      row.enabled,
    ])
  )
  const isOn = (
    category: NotificationCategory,
    channel: CommunicationChannel
  ) =>
    category === "security" ||
    (chosen.get(`${category}:${channel}`) ?? channel === "in_app")

  return (
    <Card className="py-0">
      <CardContent className="px-0">
        <table className="w-full text-sm">
          <caption className="sr-only">
            Where each kind of notification is sent
          </caption>
          <thead>
            <tr className="border-b text-left text-muted-foreground">
              <th scope="col" className="px-4 py-3 font-medium">
                Notification
              </th>
              {channels.map((channel) => (
                <th
                  key={channel.key}
                  scope="col"
                  className="px-4 py-3 text-center font-medium"
                >
                  {channel.label}
                </th>
              ))}
            </tr>
          </thead>
          <tbody>
            {categories.map((category) => {
              const Icon = icons[category.icon]
              return (
                <tr key={category.key} className="border-b last:border-0">
                  <th scope="row" className="px-4 py-4 text-left font-normal">
                    <span className="flex items-start gap-3">
                      <Icon
                        className="mt-0.5 size-5 shrink-0 text-primary"
                        aria-hidden="true"
                      />
                      <span>
                        <span className="block font-medium">
                          {category.label}
                        </span>
                        <span className="block text-muted-foreground">
                          {category.description}
                        </span>
                      </span>
                    </span>
                  </th>
                  {channels.map((channel) => (
                    <td key={channel.key} className="px-4 py-4 text-center">
                      <Switch
                        aria-label={`${category.label} by ${channel.label}`}
                        checked={isOn(category.key, channel.key)}
                        disabled={category.key === "security" || set.isPending}
                        onCheckedChange={(enabled: boolean) =>
                          set.mutate({
                            category: category.key,
                            channel: channel.key,
                            enabled,
                          })
                        }
                      />
                    </td>
                  ))}
                </tr>
              )
            })}
          </tbody>
        </table>
        {set.isError ? (
          <p role="alert" className="px-4 pb-4 text-sm text-destructive">
            That change was not saved. Try again.
          </p>
        ) : null}
      </CardContent>
    </Card>
  )
}

/** Where each kind of notification is sent. Security notices cannot be turned off. */
export function NotificationPreferences() {
  return (
    <QueryScope>
      <Preferences />
    </QueryScope>
  )
}
