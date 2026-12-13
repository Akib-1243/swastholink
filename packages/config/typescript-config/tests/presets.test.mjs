import { test } from "node:test"
import assert from "node:assert/strict"
import ts from "typescript"
import { fileURLToPath } from "node:url"
for (const name of ["base", "nextjs", "node", "library", "react-library"])
  test(name, () => {
    const path = fileURLToPath(new URL(`../${name}.json`, import.meta.url))
    const raw = ts.readConfigFile(path, ts.sys.readFile)
    assert.equal(raw.error, undefined)
    const parsed = ts.parseJsonConfigFileContent(
      raw.config,
      ts.sys,
      fileURLToPath(new URL("../", import.meta.url))
    )
    assert.equal(parsed.options.strict, true)
    assert.deepEqual(
      parsed.errors.filter((e) => e.code !== 18003),
      []
    )
  })
