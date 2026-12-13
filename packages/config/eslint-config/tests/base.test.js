import { test } from "node:test"
import assert from "node:assert/strict"
import { ESLint } from "eslint"
import { config } from "../base.js"
test("base parses TypeScript", async () => {
  const lint = new ESLint({ overrideConfigFile: true, overrideConfig: config })
  const [result] = await lint.lintText("export const value: number = 1;", {
    filePath: "src/sample.ts",
  })
  assert.equal(result.fatalErrorCount, 0)
})
