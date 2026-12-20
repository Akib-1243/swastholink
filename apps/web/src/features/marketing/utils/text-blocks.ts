import type { ContentBlock } from "../types/content"

/**
 * Turns stored plain text into blocks: a blank line ends a paragraph, a line
 * starting "## " is a heading and lines starting "- " form a list. Nothing is
 * read as HTML, so staff text can never inject markup.
 */
export function textToBlocks(text: string): ContentBlock[] {
  const blocks: ContentBlock[] = []
  for (const chunk of text.replace(/\r\n/g, "\n").split(/\n{2,}/)) {
    const lines = chunk
      .split("\n")
      .map((line) => line.trim())
      .filter(Boolean)
    if (lines.length === 0) continue
    if (lines.every((line) => /^[-*] /.test(line))) {
      blocks.push({
        kind: "list",
        items: lines.map((line) => line.slice(2).trim()),
      })
    } else if (lines.length === 1 && /^#{1,3} /.test(lines[0]!)) {
      blocks.push({ kind: "heading", text: lines[0]!.replace(/^#{1,3} /, "") })
    } else {
      blocks.push({ kind: "paragraph", text: lines.join(" ") })
    }
  }
  return blocks
}

const dateFormat = new Intl.DateTimeFormat("en-GB", {
  day: "numeric",
  month: "long",
  year: "numeric",
  timeZone: "Asia/Dhaka",
})

/** "12 March 2026"; null for no date. */
export function formatDate(value: string | null) {
  if (!value) return null
  const date = new Date(value)
  return Number.isNaN(date.getTime()) ? null : dateFormat.format(date)
}
