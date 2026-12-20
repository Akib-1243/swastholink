"use client"

import { Button } from "@swastholink/ui/components/button"
import { icons } from "@swastholink/ui/icons"
import { usePathname, useRouter, useSearchParams } from "next/navigation"
import { useState } from "react"

/**
 * Asks the browser for the visitor's position only when they tap, then lists
 * the closest places first. The point stays in the page address and goes only
 * to the SwasthoLink directory; nothing is saved.
 */
export function NearMeButton() {
  const router = useRouter()
  const pathname = usePathname()
  const params = useSearchParams()
  const [state, setState] = useState<"idle" | "busy" | "denied">("idle")
  const Icon = icons["map-pin"]
  const active = params.get("sort") === "nearest" && params.has("lat")

  if (typeof navigator !== "undefined" && !("geolocation" in navigator))
    return null

  function locate() {
    setState("busy")
    navigator.geolocation.getCurrentPosition(
      ({ coords }) => {
        const next = new URLSearchParams(params.toString())
        next.set("lat", coords.latitude.toFixed(4))
        next.set("lng", coords.longitude.toFixed(4))
        next.set("sort", "nearest")
        next.delete("page")
        setState("idle")
        router.push(`${pathname}?${next.toString()}`)
      },
      () => setState("denied"),
      { maximumAge: 300_000, timeout: 10_000 }
    )
  }

  function clear() {
    const next = new URLSearchParams(params.toString())
    for (const key of ["lat", "lng", "sort", "page"]) next.delete(key)
    router.push(next.size > 0 ? `${pathname}?${next.toString()}` : pathname)
  }

  return (
    <div className="flex flex-wrap items-center gap-3">
      {active ? (
        <Button variant="outline" size="sm" onClick={clear}>
          <Icon aria-hidden="true" />
          Showing nearest first · Clear
        </Button>
      ) : (
        <Button
          variant="outline"
          size="sm"
          onClick={locate}
          disabled={state === "busy"}
        >
          <Icon aria-hidden="true" />
          {state === "busy" ? "Finding you…" : "Near me"}
        </Button>
      )}
      <p className="text-sm text-muted-foreground" role="status">
        {state === "denied"
          ? "Location was not shared. Use the area filter instead."
          : null}
      </p>
    </div>
  )
}
