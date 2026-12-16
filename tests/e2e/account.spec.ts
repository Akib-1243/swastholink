import { test, expect } from "@playwright/test"
import { createRequire } from "node:module"

const origin = process.env.TEST_ORIGIN || "http://localhost:3000"
if (!["http://localhost:3000"].includes(origin)) {
  throw new Error("Use only a disposable local synthetic-data test stack")
}

test("a synthetic user can sign in through the mounted account application", async ({
  page,
  request,
}) => {
  const csrf = await request.get("/api/v1/auth/csrf")
  const email = crypto.randomUUID() + "@example.test"
  const password = crypto.randomUUID()
  const registration = await request.post("/api/v1/auth/register", {
    headers: {
      Origin: origin,
      "X-CSRF-TOKEN": (await csrf.json()).token,
      Accept: "application/json",
    },
    data: {
      name: "Synthetic Browser",
      email,
      password,
      password_confirmation: password,
    },
  })
  expect(registration.status()).toBe(200)
  const errors: string[] = []
  page.on("pageerror", (e) => errors.push(e.name))
  await page.goto("/account/login")
  const username = page.getByLabel("Email address")
  await username.fill(email)
  await page.keyboard.press("Tab")
  await page.locator("#login-password").fill(password)
  await Promise.all([
    page.waitForURL(origin + "/account/overview", { timeout: 15000 }),
    page.getByRole("button", { name: "Sign in", exact: true }).click(),
  ])
  await expect(
    page.getByText("Synthetic Browser", { exact: true }).first()
  ).toBeVisible()
  await page.reload()
  await expect(page).toHaveURL(origin + "/account/overview")
  await page.goto("/account/profile")
  await expect(
    page.getByText("Change login email", { exact: true })
  ).toBeVisible()
  await page.goto("/account/memberships")
  await expect(page.getByText("No workspace memberships found.")).toBeVisible()
  await page.goto("/provider/workspaces")
  await expect(
    page.getByText("Your account has no eligible workspaces.")
  ).toBeVisible()
  expect((await page.goto("/portal/dashboard"))?.status()).toBe(200)
  // Without a patient profile, the portal sends the user to enrolment.
  await page.waitForURL(origin + "/account/onboarding/patient")
  await page.goto("/admin/users")
  await expect(page.getByText("User accounts", { exact: true })).toHaveCount(0)
  expect(errors).toEqual([])
})

test("mobile login form supports keyboard input and automated accessibility checks", async ({
  page,
}) => {
  await page.setViewportSize({ width: 375, height: 740 })
  await page.goto("/account/login")
  const email = page.getByLabel("Email address")
  await email.focus()
  await page.keyboard.type("a")
  await expect(email).toHaveValue("a")
  await page.addScriptTag({
    path: createRequire(process.cwd() + "/package.json").resolve(
      "axe-core/axe.min.js"
    ),
  })
  const violations = await page.evaluate(async () => {
    const { violations } = await (
      window as typeof window & { axe: typeof import("axe-core") }
    ).axe.run()
    return violations
      .filter((v) => ["critical", "serious"].includes(v.impact ?? ""))
      .map((v) => [v.id, v.nodes.map((n) => n.target)])
  })
  expect(violations).toEqual([])
})
