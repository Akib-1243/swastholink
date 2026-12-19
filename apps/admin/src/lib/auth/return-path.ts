import "server-only"
import { headers } from "next/headers"
import { RETURN_PATH_HEADER } from "@/config/return-path"

/** The page the visitor opened. It only chooses where to land after sign-in, never access. */
export async function getReturnPath(fallback: string): Promise<string> {
  return (await headers()).get(RETURN_PATH_HEADER) ?? fallback
}
