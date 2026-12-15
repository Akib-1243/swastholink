import { useRouter } from "next/navigation"
import { useSubmit } from "@/hooks/use-submit"
import { routes } from "@/lib/routes"

/** Submits an enrollment and moves to the completion step. */
export function useEnrollment(fallback: string) {
  const router = useRouter()
  const { pending, error, submit } = useSubmit({ fallback, navigates: true })

  async function enroll(action: () => Promise<unknown>) {
    if (await submit(action)) router.push(routes.onboarding.complete)
  }

  return { pending, error, enroll }
}
