"use client"

import {
  formNavigationTarget,
  routeProgressOptions,
} from "@swastholink/ui/lib/route-progress"
import NextTopLoader, { useTopLoader } from "nextjs-toploader"
import { useEffect } from "react"

/**
 * The thin bar at the top while a page changes. It starts on link clicks and
 * on `router.push` from `nextjs-toploader/app`; search and filter forms start
 * it here, because the loader itself does not watch forms. Mounted once, in
 * the root layout.
 */
export function RouteProgress() {
  return (
    <>
      <NextTopLoader {...routeProgressOptions} />
      <FormNavigationProgress />
    </>
  )
}

function FormNavigationProgress() {
  const loader = useTopLoader()

  useEffect(() => {
    function onSubmit(event: SubmitEvent) {
      if (!(event.target instanceof HTMLFormElement)) {
        return
      }
      const submitter =
        event.submitter instanceof HTMLElement ? event.submitter : null
      if (
        formNavigationTarget(event.target, submitter, window.location) !== null
      ) {
        loader.start()
      }
    }
    document.addEventListener("submit", onSubmit)
    return () => document.removeEventListener("submit", onSubmit)
  }, [loader])

  return null
}
