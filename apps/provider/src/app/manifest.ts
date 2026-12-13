import type { MetadataRoute } from "next"

/**
 * The web app manifest for this application.
 *
 * Next.js serves this at `/manifest.webmanifest`. The icon set points at
 * the PNGs in `public/icons/`; the maskable variant carries the safe-area
 * padding Android expects when the app is installed.
 */
export default function manifest(): MetadataRoute.Manifest {
  return {
    name: "SwasthoLink Provider Workspace",
    short_name: "SwasthoLink",
    description: "Clinical workspaces for healthcare professionals.",
    start_url: "/",
    scope: "/",
    display: "standalone",
    background_color: "#FAFAFA",
    theme_color: "#18181B",
    icons: [
      {
        src: "/icons/swastholink-192.png",
        sizes: "192x192",
        type: "image/png",
        purpose: "any",
      },
      {
        src: "/icons/swastholink-512.png",
        sizes: "512x512",
        type: "image/png",
        purpose: "any",
      },
      {
        src: "/icons/swastholink-maskable-512.png",
        sizes: "512x512",
        type: "image/png",
        purpose: "maskable",
      },
    ],
  }
}
