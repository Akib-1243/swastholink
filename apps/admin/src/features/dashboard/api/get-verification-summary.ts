import "server-only"
import { createServerApiClient } from "@/lib/api/server"

export async function getVerificationSummary() {
  try {
    const client = await createServerApiClient()
    const [professionals, organizations] = await Promise.all([
      client.platform.verification.list(1, 1, {
        subjectType: "professional",
        status: "submitted",
      }),
      client.platform.verification.list(1, 1, {
        subjectType: "organization",
        status: "submitted",
      }),
    ])
    return {
      status: "ok" as const,
      pendingProfessionals: professionals.meta.total,
      pendingOrganizations: organizations.meta.total,
    }
  } catch (error) {
    return {
      status: "error" as const,
      message:
        error instanceof Error
          ? error.message
          : "Verification counts could not be loaded.",
    }
  }
}
