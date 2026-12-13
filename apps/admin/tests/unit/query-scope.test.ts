import { expect, it } from "vitest"
import { adminQueryScope } from "../../src/lib/query/query-scope"
it("isolates actor and organization contexts", () => {
  const s = {
    actorId: "a",
    authorizationContextId: "c",
    productScope: null,
    organizationScope: "o",
  }
  expect(adminQueryScope(s)).not.toEqual(
    adminQueryScope({ ...s, actorId: "b" })
  )
  expect(adminQueryScope(s)).not.toEqual(
    adminQueryScope({ ...s, organizationScope: "p" })
  )
})
