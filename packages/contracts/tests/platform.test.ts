import { describe, expect, it } from "vitest"
import {
  createMembershipInputSchema,
  updateOrganizationInputSchema,
  updateWorkspaceInputSchema,
} from "../src/schemas/platform"

describe("platform request schemas", () => {
  it("accepts a valid organization rename", () => {
    expect(
      updateOrganizationInputSchema.parse({ name: "City General" })
    ).toEqual({
      name: "City General",
    })
  })

  it("accepts a valid workspace rename", () => {
    expect(updateWorkspaceInputSchema.parse({ name: "Outpatient" })).toEqual({
      name: "Outpatient",
    })
  })

  it("rejects an empty or over-long name", () => {
    expect(() => updateOrganizationInputSchema.parse({ name: "" })).toThrow()
    expect(() =>
      updateOrganizationInputSchema.parse({ name: "x".repeat(151) })
    ).toThrow()
  })

  it("accepts a valid membership creation", () => {
    expect(
      createMembershipInputSchema.parse({
        workspaceId: "3f1b0a5e-2c4d-4b6e-9a71-0c2d5e8f1a44",
        userId: "42",
        roleCode: "workspace_member",
      })
    ).toEqual({
      workspaceId: "3f1b0a5e-2c4d-4b6e-9a71-0c2d5e8f1a44",
      userId: 42,
      roleCode: "workspace_member",
    })
  })

  it("rejects a non-uuid workspace and a non-positive user", () => {
    expect(() =>
      createMembershipInputSchema.parse({
        workspaceId: "not-a-uuid",
        userId: "42",
        roleCode: "workspace_member",
      })
    ).toThrow()

    expect(() =>
      createMembershipInputSchema.parse({
        workspaceId: "3f1b0a5e-2c4d-4b6e-9a71-0c2d5e8f1a44",
        userId: "0",
        roleCode: "workspace_member",
      })
    ).toThrow()
  })
})
