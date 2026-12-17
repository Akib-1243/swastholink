"use client"

import type { PrivacyPreference, PrivacyPreferenceKey } from "@swastholink/contracts"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { Switch } from "@swastholink/ui/components/switch"
import { useState } from "react"
import { useCreatePrivacyPreference } from "../hooks/use-create-privacy-preference"
import { usePrivacyPreferences } from "../hooks/use-privacy-records"
import { useUpdatePrivacyPreference } from "../hooks/use-update-privacy-preference"

/** Every choice the platform knows about, with the words a person reads. */
const CHOICES: readonly {
  key: PrivacyPreferenceKey
  label: string
  detail: string
}[] = [
  {
    key: "analytics",
    label: "Use my data to improve the service",
    detail: "Helps us understand which parts of the service people use.",
  },
  {
    key: "research",
    label: "Use my records for research",
    detail: "Allows research projects to use your records with an approval.",
  },
  {
    key: "marketing",
    label: "Send me product and service news",
    detail: "Turn off to stop news about the service and your care options.",
  },
  {
    key: "care_sharing",
    label: "Let connected providers see my records",
    detail: "Connected providers may read your records without asking each time.",
  },
  {
    key: "activity_visibility",
    label: "Show my account activity to me",
    detail: "Shows the audit trail of your own account activity.",
  },
  {
    key: "personalisation",
    label: "Personalise the service for me",
    detail: "Tailors what the service shows you to what you use.",
  },
]

/** The privacy choices of the signed-in account. */
export function PrivacyPreferenceList() {
  const { data, isPending, isError, refetch } = usePrivacyPreferences()
  const update = useUpdatePrivacyPreference()
  const create = useCreatePrivacyPreference()
  const [pendingKey, setPendingKey] = useState<string | null>(null)
  const [message, setMessage] = useState<string | null>(null)

  if (isPending) return <Skeleton className="h-48 w-full rounded-xl" />
  if (isError)
    return (
      <ErrorState
        description="Could not load your privacy choices."
        onRetry={() => void refetch()}
      />
    )

  const saved = new Map<string, PrivacyPreference>(
    (data?.data ?? []).map((preference) => [preference.preferenceKey, preference])
  )

  async function toggle(key: PrivacyPreferenceKey, enabled: boolean) {
    setPendingKey(key)
    setMessage(null)
    const label = CHOICES.find((choice) => choice.key === key)?.label ?? key
    try {
      const preference = saved.get(key)
      if (preference) {
        await update.mutateAsync({
          id: preference.id,
          enabled,
          version: preference.version,
        })
      } else {
        // A choice never made has no row yet, so it is set rather than changed.
        await create.mutateAsync({ preferenceKey: key, enabled })
      }
      setMessage(`Your choice for ${label} was saved.`)
    } catch {
      setMessage(`Your choice for ${label} could not be saved. Try again.`)
    } finally {
      setPendingKey(null)
    }
  }

  return (
    <div className="space-y-3">
      {message ? (
        <p className="text-sm text-muted-foreground" role="status">
          {message}
        </p>
      ) : null}

      <ul className="divide-y rounded-xl border">
        {CHOICES.map((choice) => {
          const preference = saved.get(choice.key)
          const enabled = preference ? preference.enabled : true

          return (
            <li
              key={choice.key}
              className="flex items-start justify-between gap-4 p-4"
            >
              <div className="min-w-0">
                <p className="text-sm font-medium">{choice.label}</p>
                <p className="text-sm text-muted-foreground">{choice.detail}</p>
              </div>
              <Switch
                checked={enabled}
                disabled={pendingKey === choice.key}
                aria-label={choice.label}
                onCheckedChange={(next) => void toggle(choice.key, next)}
              />
            </li>
          )
        })}
      </ul>
    </div>
  )
}
