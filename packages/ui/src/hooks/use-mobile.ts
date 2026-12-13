"use client"

import { useMediaQuery } from "./use-media-query"

export const MOBILE_MEDIA_QUERY = "(width < 48rem)"

export function useIsMobile() {
  return useMediaQuery(MOBILE_MEDIA_QUERY)
}
