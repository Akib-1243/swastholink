import { Geist_Mono, Inter, Source_Sans_3 } from "next/font/google"
import NextTopLoader from "nextjs-toploader"
import { cn } from "@swastholink/ui/lib/utils"
import { MotionProvider } from "@swastholink/ui/lib/motion"
import { ThemeProvider } from "@swastholink/ui/components/theme-provider"
import { appConfig } from "@/config/app"
import "./globals.css"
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
        {/*
          A thin bar across the top while a route is loading. The colour is the
          theme's primary token, so it follows light and dark without a second
          value here. The spinner is off: it sat in the corner over the header.
        */}
        <NextTopLoader
          color="var(--primary)"
          height={3}
          showSpinner={false}
          shadow="0 0 10px var(--primary), 0 0 5px var(--primary)"
          zIndex={1600}
        />
        <ThemeProvider>
          <MotionProvider>{children}</MotionProvider>
        </ThemeProvider>
      </body>
    </html>
  )
}
