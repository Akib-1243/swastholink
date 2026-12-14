import type { NextConfig } from "next"
const isProduction = process.env.NODE_ENV === "production"
const basePath = process.env.NEXT_PUBLIC_BASE_PATH || undefined
const config: NextConfig = {
  output: "standalone",
  poweredByHeader: false,
  ...(basePath ? { basePath } : {}),
  transpilePackages: [
    "@swastholink/ui",
    "@swastholink/contracts",
    "@swastholink/api-client",
    "@swastholink/auth",
    "@swastholink/permissions",
  ],
  async headers() {
    return [
      {
        source: "/:path*",
        headers: [
          { key: "X-Content-Type-Options", value: "nosniff" },
          { key: "X-Frame-Options", value: "DENY" },
          { key: "Referrer-Policy", value: "strict-origin-when-cross-origin" },
          {
            key: "Permissions-Policy",
            value: "camera=(), microphone=(), geolocation=()",
          },
          ...(isProduction
            ? [
                {
                  key: "Strict-Transport-Security",
                  value: "max-age=31536000; includeSubDomains",
                },
              ]
            : []),
        ],
      },
    ]
  },
}
export default config
