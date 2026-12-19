"use client"

import { ApiError } from "@swastholink/api-client"
import type {
  CommunicationChannel,
  CommunicationPreference,
  NotificationCategory,
} from "@swastholink/contracts"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { Switch } from "@swastholink/ui/components/switch"
import { useState } from "react"
import { useCommunicationPreferences } from "../hooks/use-communication-preferences"

const CATEGORIES: readonly {
  readonly key: NotificationCategory
  readonly label: string
  readonly detail: string
}[] = [
  {
    key: "appointments",
    label: "Appointments",
    detail: "Reminders and changes to visits.",
  },
  {
    key: "results",
    label: "Results",
    detail: "New reports and results ready to review.",
  },
  {
    key: "billing",
    label: "Billing",
    detail: "Payment and invoice updates.",
  },
  {
    key: "care",
    label: "Care",
    detail: "Messages and updates about your care.",
  },
  {
    key: "security",
    label: "Security",
    detail: "Sign-in and account protection notices.",
  },
  {
    key: "news",
    label: "News",
    detail: "Product and service announcements.",
  },
]

const CHANNELS: readonly {
  readonly key: CommunicationChannel
  readonly label: string
}[] = [
  { key: "in_app", label: "In app" },
  { key: "email", label: "Email" },
  { key: "sms", label: "SMS" },
]

type Notice = {
  readonly tone: "success" | "error"
  readonly title: string
  readonly description?: string
}

function preferenceKey(category: NotificationCategory, channel: CommunicationChannel) {
  return `${category}:${channel}`
}

/** The signed-in account's communication choices. */
export function CommunicationPreferences() {
  const { preferences, set } = useCommunicationPreferences()
  const [notice, setNotice] = useState<Notice | null>(null)

  if (preferences.isPending) {
    return <Skeleton className="h-72 w-full" />
  }

  if (preferences.isError) {
    return (
      <ErrorState
        description="Could not load your communication preferences."
        onRetry={() => void preferences.refetch()}
      />
    )
  }

  const saved = new Map<string, CommunicationPreference>(
    preferences.data.data.map((preference) => [
      preferenceKey(preference.category, preference.channel),
      preference,
    ])
  )
  const pending =
    set.isPending && set.variables
      ? preferenceKey(set.variables.category, set.variables.channel)
      : null

  async function toggle(
    category: NotificationCategory,
    channel: CommunicationChannel,
    enabled: boolean
  ) {
    setNotice(null)
    try {
      await set.mutateAsync({ category, channel, enabled })
      setNotice({
        tone: "success",
        title: `Saved your ${channelLabel(channel)} choice for ${categoryLabel(category)}.`,
      })
    } catch (error) {
      setNotice({
        tone: "error",
        title: `Could not save your ${channelLabel(channel)} choice for ${categoryLabel(category)}.`,
        description:
          error instanceof ApiError ? error.message : "Try again.",
      })
    }
  }

  return (
    <Card>
      <CardHeader>
        <CardTitle className="text-base">How we contact you</CardTitle>
        <CardDescription>
          Without a choice, in-app messages are on and email and SMS are off.
          Security messages cannot be turned off.
        </CardDescription>
      </CardHeader>
      <CardContent className="space-y-4">
        {notice ? (
          <StatusBanner
            tone={notice.tone}
            title={notice.title}
            description={notice.description}
          />
        ) : null}
        <ul className="divide-y rounded-2xl bg-card shadow-sm shadow-foreground/5">
          {CATEGORIES.map((category) => (
            <li
              key={category.key}
              className="grid gap-3 p-4 sm:grid-cols-[minmax(0,1fr)_repeat(3,minmax(0,6rem))] sm:items-center"
            >
              <div className="min-w-0">
                <p className="text-sm font-medium">{category.label}</p>
                <p className="text-xs text-muted-foreground">
                  {category.detail}
                </p>
              </div>
              {CHANNELS.map((channel) => {
                const key = preferenceKey(category.key, channel.key)
                const preference = saved.get(key)
                const defaultEnabled = channel.key === "in_app"
                const enabled =
                  category.key === "security" &&
                  channel.key === "in_app"
                    ? true
                    : (preference?.enabled ?? defaultEnabled)
                const lockedOn =
                  category.key === "security" &&
                  (channel.key === "in_app" || enabled)

                return (
                  <div
                    key={channel.key}
                    className="flex items-center justify-between gap-3 sm:flex-col sm:gap-1"
                  >
                    <span className="text-xs text-muted-foreground sm:order-2">
                      {channel.label}
                    </span>
                    <Switch
                      checked={enabled}
                      disabled={pending === key || lockedOn}
                      aria-label={`${category.label} by ${channel.label}`}
                      className="sm:order-1"
                      onCheckedChange={(next) =>
                        void toggle(category.key, channel.key, next)
                      }
                    />
                  </div>
                )
              })}
            </li>
          ))}
        </ul>
        <p className="text-xs text-muted-foreground">
          In-app security messages are always on. Once you turn on another
          security channel, it stays on.
        </p>
      </CardContent>
    </Card>
  )
}

function categoryLabel(category: NotificationCategory): string {
  return CATEGORIES.find((item) => item.key === category)?.label ?? category
}

function channelLabel(channel: CommunicationChannel): string {
  return CHANNELS.find((item) => item.key === channel)?.label ?? channel
}
