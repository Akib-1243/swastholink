import { QueryClient } from "@tanstack/react-query"

/**
 * The public site sends two kinds of browser request today: the contact form
 * and the header's signed-in check.
 * Nothing is retried or kept after the screen that used it closes, the same
 * limits the signed-in apps use.
 */
export function createQueryClient() {
  return new QueryClient({
    defaultOptions: {
      queries: { retry: false, gcTime: 0, refetchOnWindowFocus: false },
      mutations: { retry: false, gcTime: 0 },
    },
  })
}
