import { createHash } from "node:crypto"
import { readFileSync } from "node:fs"
import { mkdtemp, readFile, rmdir, unlink, writeFile } from "node:fs/promises"
import { createRequire } from "node:module"
import { tmpdir } from "node:os"
import { isAbsolute, join, resolve } from "node:path"
import { fileURLToPath } from "node:url"

const verifiedWeights = {
  eng: "45b4cb346724ac1774f1c36f42f182b887bcdb28ebe63e6fff90ac41f3fcff91",
  ben: "a7c1fd170b796d6b8d01b401d4bfcc54409f47b313a200e9e3756ce20d742725",
}

export async function openOcr(toolRoot) {
  if (!toolRoot || !isAbsolute(toolRoot)) throw new Error("Missing local OCR tools.")
  const requireTools = createRequire(join(toolRoot, "package.json"))
  const { createWorker } = requireTools("tesseract.js")
  const weights = await mkdtemp(join(tmpdir(), "swastholink-ocr-weights-"))
  const paths = []
  let worker

  async function close() {
    try {
      await worker?.terminate()
    } finally {
      await Promise.all(paths.map((path) => unlink(path)))
      await rmdir(weights)
    }
  }

  try {
    for (const [language, expectedHash] of Object.entries(verifiedWeights)) {
      const name = language + ".traineddata.gz"
      const source = requireTools.resolve("@tesseract.js-data/" + language + "/4.0.0_best_int/" + name)
      const raw = await readFile(source)
      if (createHash("sha256").update(raw).digest("hex") !== expectedHash) {
        throw new Error("OCR weight integrity check failed.")
      }
      const destination = join(weights, name)
      await writeFile(destination, raw)
      paths.push(destination)
    }
    if (requireTools("tesseract.js/package.json").version !== "6.0.1") {
      throw new Error("Unexpected OCR engine version.")
    }
    worker = await createWorker(["eng", "ben"], 1, { langPath: weights, cacheMethod: "none" })
    await worker.setParameters({ tessedit_pageseg_mode: "6", user_defined_dpi: "144" })
    return { worker, modelHashes: verifiedWeights, close }
  } catch (error) {
    await close()
    throw error
  }
}

if (fileURLToPath(import.meta.url) === resolve(process.argv[1] ?? "")) {
  try {
    const image = readFileSync(0)
    if (!image.length || image.length > 2 * 1024 * 1024) throw new Error("Invalid image size.")
    const engine = await openOcr(process.env.SWASTHOLINK_OCR_TOOLS)
    try {
      const text = (await engine.worker.recognize(image)).data.text.trim()
      if (text.length > 12000) throw new Error("OCR suggestion is too long.")
      process.stdout.write(JSON.stringify({ text }))
    } finally {
      await engine.close()
    }
  } catch {
    process.exitCode = 1
  }
}
