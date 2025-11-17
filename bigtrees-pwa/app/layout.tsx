import type { Metadata, Viewport } from "next";
import { Geist, Geist_Mono } from "next/font/google";
import "./globals.css";
import Link from "next/link";
import { TreePine } from "lucide-react";

const geistSans = Geist({
  variable: "--font-geist-sans",
  subsets: ["latin"],
});

const geistMono = Geist_Mono({
  variable: "--font-geist-mono",
  subsets: ["latin"],
});

export const metadata: Metadata = {
  title: "Calaveras Big Trees Trail Guide",
  description: "Interactive guide to the North Grove Trail at Calaveras Big Trees State Park",
  manifest: "/manifest.json",
  appleWebApp: {
    capable: true,
    statusBarStyle: "default",
    title: "Big Trees Guide",
  },
};

export const viewport: Viewport = {
  width: "device-width",
  initialScale: 1,
  maximumScale: 1,
  themeColor: "#166534",
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="en">
      <body
        className={`${geistSans.variable} ${geistMono.variable} antialiased`}
      >
        <nav className="sticky top-0 z-50 w-full border-b bg-background/95 backdrop-blur supports-[backdrop-filter]:bg-background/60">
          <div className="container flex h-16 items-center px-4">
            <Link href="/" className="flex items-center space-x-2">
              <TreePine className="h-6 w-6 text-green-700" />
              <span className="font-bold text-lg">Big Trees Guide</span>
            </Link>
            <div className="flex flex-1 items-center justify-end space-x-4">
              <Link
                href="/trails"
                className="text-sm font-medium transition-colors hover:text-primary"
              >
                Trails
              </Link>
              <Link
                href="/facilities"
                className="text-sm font-medium transition-colors hover:text-primary"
              >
                Facilities
              </Link>
              <Link
                href="/map"
                className="text-sm font-medium transition-colors hover:text-primary"
              >
                Map
              </Link>
            </div>
          </div>
        </nav>
        <main className="min-h-screen">{children}</main>
      </body>
    </html>
  );
}
