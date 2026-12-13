import { redirect } from "next/navigation"
import { routes } from "@/lib/routes"

export default function AccountHomePage() {
  redirect(routes.auth.login)
}
