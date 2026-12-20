/**
 * One look and timing for the thin bar at the top of every app while a page
 * changes. Each app passes these to its top loader, so all five match.
 *
 * - No spinner: the bar alone says "moving"; the page's skeleton says what is coming.
 * - Starts at 8% and creeps, so a fast page looks instant and a slow one still moves.
 * - Above the sticky top bar (z-50) and dialogs, so it is never hidden.
 * - Not for hash links on the same page, which do not load anything.
 */
export const routeProgressOptions = {
  color: "var(--primary)",
  height: 3,
  showSpinner: false,
  crawl: true,
  crawlSpeed: 200,
  initialPosition: 0.08,
  easing: "ease",
  speed: 200,
  shadow: "0 0 10px var(--primary), 0 0 5px var(--primary)",
  zIndex: 1600,
  showForHashAnchor: false,
} as const

/**
 * The address a search or filter form will open, or `null` when submitting it
 * does not change the page.
 *
 * The top loader starts on link clicks but not on forms, so an app calls this
 * on `submit` and starts the bar itself. Only plain GET forms to this site
 * count: anything that posts data, opens a new tab or leaves the site does not.
 */
export function formNavigationTarget(
  form: HTMLFormElement,
  submitter: HTMLElement | null,
  current: Location
): URL | null {
  const method = (
    submitter?.getAttribute("formmethod") ??
    form.getAttribute("method") ??
    "get"
  ).toLowerCase()
  const target = submitter?.getAttribute("formtarget") ?? form.target
  if (method !== "get" || (target !== "" && target !== "_self")) {
    return null
  }

  const action =
    submitter?.getAttribute("formaction") ?? form.getAttribute("action")
  const next = new URL(action ?? current.href, current.href)
  if (next.origin !== current.origin) {
    return null
  }

  const query = new URLSearchParams()
  new FormData(
    form,
    submitter instanceof HTMLButtonElement ||
      submitter instanceof HTMLInputElement
      ? submitter
      : null
  ).forEach((value, name) => {
    if (typeof value === "string") {
      query.append(name, value)
    }
  })
  next.search = query.toString()

  return next.pathname === current.pathname && next.search === current.search
    ? null
    : next
}
