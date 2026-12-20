import { clampPageSize } from "@swastholink/contracts"
import {
  parseAccountSessionResponse,
  parseLoginResponse,
  type AccountAuditSummary,
  type AccountDevice,
  type AccountSessionResponse,
  type AccountSessionSummary,
  type MfaChallenge,
  type MfaConfirmation,
  type MfaRecoveryCodes,
  type MfaSetup,
  type MfaStatus,
  type OffsetPage,
} from "@swastholink/contracts"
import type { CsrfHelper } from "../../transport/csrf"
import type { Transport } from "../../transport/fetch"

export interface RegisterPayload {
  readonly name: string
  readonly email: string
  readonly password: string
  readonly password_confirmation: string
}

export interface LoginPayload {
  readonly email: string
  readonly password: string
}

export interface UpdatePasswordPayload {
  readonly current_password: string
  readonly password: string
  readonly password_confirmation: string
}

export interface ResetPasswordPayload {
  readonly email: string
  readonly token: string
  readonly password: string
  readonly password_confirmation: string
}

export interface VerifyEmailPayload {
  readonly id: string
  readonly hash: string
  readonly expires: number
  readonly signature: string
}

export function createPlatformAuthEndpoints(
  transport: Transport,
  csrf: CsrfHelper
) {
  return {
    csrf: () => csrf.fetchToken(),

    async register(payload: RegisterPayload): Promise<AccountSessionResponse> {
      const session = await csrf.withCsrf((token) =>
        transport.post<AccountSessionResponse>("/api/v1/auth/register", {
          headers: { "X-CSRF-TOKEN": token },
          body: payload,
          validate: parseAccountSessionResponse,
        })
      )
      csrf.clear()
      return session
    },

    async login(
      payload: LoginPayload
    ): Promise<AccountSessionResponse | MfaChallenge> {
      const result = await csrf.withCsrf((token) =>
        transport.post<AccountSessionResponse | MfaChallenge>(
          "/api/v1/auth/login",
          {
            headers: { "X-CSRF-TOKEN": token },
            body: payload,
            validate: parseLoginResponse,
          }
        )
      )
      // A challenge keeps the same session; the token is cleared only once the session exists.
      if (!("status" in result)) csrf.clear()
      return result
    },

    session(): Promise<AccountSessionResponse> {
      return transport.get<AccountSessionResponse>("/api/v1/auth/session", {
        validate: parseAccountSessionResponse,
      })
    },

    updateProfile(name: string): Promise<AccountSessionResponse> {
      return csrf.withCsrf((token) =>
        transport.patch<AccountSessionResponse>("/api/v1/identity/me", {
          headers: { "X-CSRF-TOKEN": token },
          body: { name },
          validate: parseAccountSessionResponse,
        })
      )
    },

    async updatePassword(
      payload: UpdatePasswordPayload
    ): Promise<{ status: string; csrfToken: string }> {
      const res = await csrf.withCsrf((token) =>
        transport.put<{ status: string; csrfToken: string }>(
          "/api/v1/auth/password",
          {
            headers: { "X-CSRF-TOKEN": token },
            body: payload,
          }
        )
      )
      if (res.csrfToken) {
        csrf.setToken(res.csrfToken)
      }
      return res
    },

    confirmPassword(
      password: string
    ): Promise<{ status: string; confirmedAt: string }> {
      return csrf.withCsrf((token) =>
        transport.post<{ status: string; confirmedAt: string }>(
          "/api/v1/auth/confirm-password",
          {
            headers: { "X-CSRF-TOKEN": token },
            body: { password },
          }
        )
      )
    },

    async logout(): Promise<{ status: string }> {
      const res = await csrf.withCsrf((token) =>
        transport.post<{ status: string }>("/api/v1/auth/logout", {
          headers: { "X-CSRF-TOKEN": token },
        })
      )
      csrf.clear()
      return res
    },

    forgotPassword(
      email: string
    ): Promise<{ status: string; message: string }> {
      return csrf.withCsrf((token) =>
        transport.post<{ status: string; message: string }>(
          "/api/v1/auth/password/forgot",
          {
            headers: { "X-CSRF-TOKEN": token },
            body: { email },
          }
        )
      )
    },

    resetPassword(payload: ResetPasswordPayload): Promise<{ status: string }> {
      return csrf.withCsrf((token) =>
        transport.post<{ status: string }>("/api/v1/auth/password/reset", {
          headers: { "X-CSRF-TOKEN": token },
          body: payload,
        })
      )
    },

    resendEmailVerification(): Promise<{
      status: string
      emailVerified: boolean
      message?: string
    }> {
      return csrf.withCsrf((token) =>
        transport.post<{
          status: string
          emailVerified: boolean
          message?: string
        }>("/api/v1/auth/email/resend", {
          headers: { "X-CSRF-TOKEN": token },
        })
      )
    },

    verifyEmail(
      payload: VerifyEmailPayload
    ): Promise<{ status: string; emailVerified: boolean }> {
      return csrf.withCsrf((token) =>
        transport.post<{ status: string; emailVerified: boolean }>(
          "/api/v1/auth/email/verify",
          {
            headers: { "X-CSRF-TOKEN": token },
            body: payload,
          }
        )
      )
    },

    sessions(): Promise<readonly AccountSessionSummary[]> {
      return transport.get<readonly AccountSessionSummary[]>(
        "/api/v1/auth/sessions"
      )
    },

    revokeSession(revocationHandle: string): Promise<void> {
      return csrf.withCsrf((token) =>
        transport.delete<void>(
          `/api/v1/auth/sessions/${encodeURIComponent(revocationHandle)}`,
          {
            headers: { "X-CSRF-TOKEN": token },
          }
        )
      )
    },

    devices() {
      return transport.get<{ data: readonly AccountDevice[] }>(
        "/api/v1/auth/devices"
      )
    },

    /** Also signs the account out on that device. */
    removeDevice(id: string): Promise<void> {
      return csrf.withCsrf((token) =>
        transport.delete<void>(
          `/api/v1/auth/devices/${encodeURIComponent(id)}`,
          {
            headers: { "X-CSRF-TOKEN": token },
          }
        )
      )
    },

    loginHistory(
      page = 1,
      perPage = 20
    ): Promise<OffsetPage<AccountAuditSummary>> {
      return transport.get<OffsetPage<AccountAuditSummary>>(
        "/api/v1/auth/login-history",
        {
          query: { page, perPage: clampPageSize(perPage) },
        }
      )
    },

    revokeOtherSessions(): Promise<{ status: string; revokedCount: number }> {
      return csrf.withCsrf((token) =>
        transport.post<{ status: string; revokedCount: number }>(
          "/api/v1/auth/sessions/revoke-others",
          {
            headers: { "X-CSRF-TOKEN": token },
          }
        )
      )
    },

    securityActivity(
      page = 1,
      perPage = 20
    ): Promise<OffsetPage<AccountAuditSummary>> {
      return transport.get<OffsetPage<AccountAuditSummary>>(
        "/api/v1/account/security-activity",
        { query: { page, perPage: clampPageSize(perPage) } }
      )
    },

    /** Authenticator-app two-factor authentication (gap G-22). */
    mfaStatus(): Promise<MfaStatus> {
      return transport.get<MfaStatus>("/api/v1/auth/mfa")
    },

    /** Starts an enrolment; the secret is shown once. */
    mfaSetup(): Promise<MfaSetup> {
      return csrf.withCsrf((token) =>
        transport.post<MfaSetup>("/api/v1/auth/mfa/totp/setup", {
          headers: { "X-CSRF-TOKEN": token },
        })
      )
    },

    /** Confirms the enrolment; the recovery codes are shown once. */
    mfaConfirm(code: string): Promise<MfaConfirmation> {
      return csrf.withCsrf((token) =>
        transport.post<MfaConfirmation>("/api/v1/auth/mfa/totp/confirm", {
          headers: { "X-CSRF-TOKEN": token },
          body: { code },
        })
      )
    },

    mfaDisable(code: string): Promise<{ status: string }> {
      return csrf.withCsrf((token) =>
        transport.post<{ status: string }>("/api/v1/auth/mfa/totp/disable", {
          headers: { "X-CSRF-TOKEN": token },
          body: { code },
        })
      )
    },

    mfaRecoveryCodes(code: string): Promise<MfaRecoveryCodes> {
      return csrf.withCsrf((token) =>
        transport.post<MfaRecoveryCodes>("/api/v1/auth/mfa/recovery-codes", {
          headers: { "X-CSRF-TOKEN": token },
          body: { code },
        })
      )
    },

    /** Completes a sign-in that answered 202 mfa_required. */
    async verifyMfa(code: string): Promise<AccountSessionResponse> {
      const session = await csrf.withCsrf((token) =>
        transport.post<AccountSessionResponse>("/api/v1/auth/mfa/verify", {
          headers: { "X-CSRF-TOKEN": token },
          body: { code },
          validate: parseAccountSessionResponse,
        })
      )
      csrf.clear()
      return session
    },
  }
}
