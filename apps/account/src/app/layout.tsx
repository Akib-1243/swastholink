import { Geist_Mono, Inter, Source_Sans_3 } from "next/font/google"
import { cn } from "@swastholink/ui/lib/utils"
import { MotionProvider } from "@swastholink/ui/lib/motion"
import { ThemeProvider } from "@swastholink/ui/components/theme-provider"
import { RouteProgress } from "@/components/layout/route-progress"
import "./globals.css"
import { appConfig } from "@/config/app"
import { QueryProvider } from "@/providers/query-provider"
import type { Metadata, Viewport } from "next"
import type { ReactNode } from "react"

export const metadata: Metadata = {
  title: {
    default: appConfig.productName,
    template: `%s | ${appConfig.name}`,
  },
  description: appConfig.description,
  robots: { index: appConfig.indexable, follow: appConfig.indexable },
}

export const viewport: Viewport = {
  themeColor: "#18181B",
}

const inter = Inter({ subsets: ["latin"], variable: "--font-sans" })
const sourceSans3 = Source_Sans_3({
  subsets: ["latin"],
  variable: "--font-source-sans-3",
})
const geistMono = Geist_Mono({
  subsets: ["latin"],
  variable: "--font-geist-mono",
})

export default async function RootLayout({
  children,
}: {
  children: ReactNode
}) {
  return (
    <html
      lang="en"
      suppressHydrationWarning
      className={cn(
        "antialiased",
        "font-sans",
        inter.variable,
        sourceSans3.variable,
        geistMono.variable
      )}
    >
      <body className="min-h-svh overflow-x-hidden bg-background text-foreground">
        <RouteProgress />
        <ThemeProvider>
          <QueryProvider>
            <MotionProvider>{children}</MotionProvider>
          </QueryProvider>
        </ThemeProvider>
      </body>
    </html>
  )
}
