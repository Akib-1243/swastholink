import { env } from "@/config/env"

export * from "../../config/routes"

/** Only native anchors and browser navigations need the mount prefix. */
export function accountPath(path: string): string {
  return env.basePath + path
}
