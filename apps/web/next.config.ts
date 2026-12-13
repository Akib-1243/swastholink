import type { NextConfig } from "next"

const config: NextConfig = {
  poweredByHeader: false,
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
        ],
      },
    ]
  },
}

export default config
