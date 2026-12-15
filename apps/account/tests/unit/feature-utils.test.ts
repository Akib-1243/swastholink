import { expect, it } from "vitest"
import { loginDestination } from "@/features/authentication/utils/login-destination"
import { readConfirmLink } from "@/features/identity/utils/read-confirm-link"
import { toSlug } from "@/features/onboarding/utils/to-slug"

it("keeps an emailed token through sign-in and otherwise uses returnTo", () => {
  expect(loginDestination("#invitation=a", "/account/profile")).toBe(
    "/account/overview#invitation=a"
  )
  expect(loginDestination("#email=b", "/account/profile")).toBe(
    "/account/overview#email=b"
  )
  expect(loginDestination("", "/account/profile")).toBe("/account/profile")
  expect(loginDestination("#invitation=a&email=b", "/account/profile")).toBe(
    "/account/profile"
  )
})

it("rejects a confirmation link that names both kinds or neither", () => {
  expect(readConfirmLink("#email=b")).toEqual({ kind: "email", token: "b" })
  expect(readConfirmLink("#invitation=a&email=b")).toBeNull()
  expect(readConfirmLink("")).toBeNull()
})

it("builds a URL slug from an organization name", () => {
  expect(toSlug("Dhaka Care & Clinic!")).toBe("dhaka-care-clinic")
})
