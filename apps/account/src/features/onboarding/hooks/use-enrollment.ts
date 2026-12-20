// This router starts the top loading bar on push and replace.
import { useRouter } from "nextjs-toploader/app"
import { useSubmit } from "@/hooks/use-submit"
import { routes } from "@/lib/routes"
import {
  enrollOrganization,
  enrollPatient,
  enrollProfessional,
} from "../api/enroll"

/** Submits an enrollment and moves to the completion step. */
function useEnrollment<TInput>(
  send: (input: TInput) => Promise<unknown>,
  fallback: string
) {
  const router = useRouter()
  const { pending, error, submit } = useSubmit(send, {
    fallback,
    navigates: true,
  })

  async function enroll(input: TInput) {
    if (await submit(input)) router.push(routes.onboarding.complete)
  }

  return { pending, error, enroll }
}

export function useEnrollPatient() {
  return useEnrollment(enrollPatient, "Could not complete patient enrollment.")
}

export function useEnrollProfessional() {
  return useEnrollment(
    enrollProfessional,
    "Could not complete professional enrollment."
  )
}

export function useEnrollOrganization() {
  return useEnrollment(enrollOrganization, "Could not register organization.")
}
