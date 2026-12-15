
import { redirect } from "next/navigation"
import { routes } from "@/lib/routes"

export default function ProviderHomePage() {
  redirect(routes.workspaces)
}
