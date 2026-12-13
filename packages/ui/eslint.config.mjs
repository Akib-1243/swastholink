import config from "@swastholink/eslint-config/react"

const composedComponentNames = [
  "attachment",
  "bubble",
  "code-block",
  "message",
  "message-scroller",
  "questionnaire",
  "trace",
]

const composedComponentImports = composedComponentNames.flatMap((name) => [
  `@swastholink/ui/components/${name}`,
  `./${name}`,
])

/** @type {import("eslint").Linter.Config} */
export default [
  ...config,
  {
    files: ["src/components/**/*.tsx"],
    rules: {
      "no-restricted-imports": [
        "error",
        {
          patterns: [
            {
              group: composedComponentImports,
              message:
                "Base UI components must not depend on composed domain components.",
            },
          ],
        },
      ],
    },
  },
]
