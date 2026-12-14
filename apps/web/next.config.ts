import type { NextConfig } from "next"
import { nativeRewrites } from "./native-routing"

const isProduction = process.env.NODE_ENV === "production"
const config: NextConfig = {
  output: "standalone",
  poweredByHeader: false,
  transpilePackages: [
    "@swastholink/ui",
    "@swastholink/contracts",
    "@swastholink/api-client",
    "@swastholink/auth",
    "@swastholink/permissions",
  ],
  async rewrites() {
    return {
      beforeFiles: nativeRewrites(process.env),
      afterFiles: [],
      fallback: [],
    }
  },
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
