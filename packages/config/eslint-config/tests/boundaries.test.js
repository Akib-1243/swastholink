import { test } from "node:test"
import assert from "node:assert/strict"
import { ESLint } from "eslint"
import { config } from "../base.js"
test("rejects private AI import", async () => {
  const lint = new ESLint({ overrideConfigFile: true, overrideConfig: config })
  const [result] = await lint.lintText(
    'import "@swastholink/contracts/intelligence";',
    { filePath: "src/sample.ts" }
  )
  assert.ok(result.messages.some((m) => m.ruleId === "no-restricted-imports"))
})
