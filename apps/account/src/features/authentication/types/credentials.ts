import type { apiClient } from "@/lib/api/client"

type AuthApi = typeof apiClient.platform.auth

export type LoginInput = Parameters<AuthApi["login"]>[0]
export type RegisterInput = Parameters<AuthApi["register"]>[0]
export type ResetPasswordInput = Parameters<AuthApi["resetPassword"]>[0]
export type UpdatePasswordInput = Parameters<AuthApi["updatePassword"]>[0]
export type VerifyEmailInput = Parameters<AuthApi["verifyEmail"]>[0]
