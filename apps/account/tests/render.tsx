import { render as renderPlain } from "@testing-library/react"
import type { ReactElement } from "react"
import { QueryProvider } from "@/providers/query-provider"

/** Renders with the providers the app layout gives every screen. */
export function render(screen: ReactElement) {
  return renderPlain(screen, { wrapper: QueryProvider })
}
