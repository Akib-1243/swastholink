import "server-only"
import { headers } from "next/headers"
import { RETURN_PATH_HEADER } from "@/config/return-path"
import { routes } from "@/config/routes"

/** The page the visitor opened. It only chooses where to land after sign-in, never access. */
export async function getReturnPath(): Promise<string> {
  return (await headers()).get(RETURN_PATH_HEADER) ?? routes.dashboard
}
