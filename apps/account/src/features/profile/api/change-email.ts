import { apiClient } from "@/lib/api/client"

interface ChangeEmailInput {
  readonly email: string
  readonly password: string
}

/** The API only accepts an email change shortly after the password is confirmed. */
export async function changeEmail({ email, password }: ChangeEmailInput) {
  await apiClient.platform.auth.confirmPassword(password)
  await apiClient.platform.governance.changeEmail(email)
}
