import js from "@eslint/js"
import tseslint from "typescript-eslint"
import prettier from "eslint-config-prettier"
import globals from "globals"
import turbo from "eslint-plugin-turbo"
import { typescriptRules } from "./rules/typescript.js"
import { importRules } from "./rules/imports.js"
export const config = [
  {
    ignores: [
      "**/dist/**",
      "**/node_modules/**",
      "**/coverage/**",
      "**/src/generated/**",
    ],
  },
  js.configs.recommended,
  ...tseslint.configs.recommended,
  {
    languageOptions: { globals: globals.node },
    plugins: { turbo },
    rules: { "turbo/no-undeclared-env-vars": "warn", ...importRules },
  },
  { files: ["**/*.{ts,tsx}"], rules: typescriptRules },
  prettier,
]
