import type { ContentBlock } from "../types/content"

/** Renders typed text blocks. Headings start at h2 because the page title is the h1. */
export function RichText({
  blocks,
}: {
  readonly blocks: readonly ContentBlock[]
}) {
  return (
    <div className="max-w-prose space-y-4 text-base leading-7 text-foreground">
      {blocks.map((block, index) => {
        switch (block.kind) {
          case "heading":
            return (
              <h2
                key={index}
                className="pt-2 text-xl font-medium tracking-tight"
              >
                {block.text}
              </h2>
            )
          case "paragraph":
            return <p key={index}>{block.text}</p>
          case "list":
            return (
              <ul key={index} className="list-disc space-y-1 pl-6">
                {block.items.map((item) => (
                  <li key={item}>{item}</li>
                ))}
              </ul>
            )
        }
      })}
    </div>
  )
}
