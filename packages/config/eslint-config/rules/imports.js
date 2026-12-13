export const importRules = {
  "no-restricted-imports": [
    "error",
    {
      patterns: [
        {
          group: ["**/apps/*/src/**", "@swastholink/contracts/intelligence"],
          message:
            "Use approved public interfaces; private AI contracts are not frontend interfaces.",
        },
      ],
    },
  ],
}
