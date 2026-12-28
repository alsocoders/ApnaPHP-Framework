import { Inter } from "next/font/google";
import "./globals.css";
import Header from "./components/Header";
import Footer from "./components/Footer";

const inter = Inter({ subsets: ["latin"] });

export const metadata = {
  title: "ApnaPHP - Modern PHP Framework",
  description:
    "Next.js inspired file-based routing framework for PHP. Build modern web applications with beautiful code.",
  keywords:
    "ApnaPHP, PHP Framework, File-based Routing, Next.js PHP, Modern PHP",
  authors: [{ name: "Dinesh Gupta" }],
  robots: "index, follow",
  openGraph: {
    title: "ApnaPHP",
    description: "A modern PHP framework built with love",
    type: "website",
    url: "https://apnaphp.com",
    images: [
      {
        width: 1200,
        height: 630,
        alt: "ApnaPHP Framework",
      },
    ],
    siteName: "ApnaPHP",
    locale: "en_US",
  },
  twitter: {
    card: "summary_large_image",
    title: "ApnaPHP",
    description: "A modern PHP framework built with love",
  },
  icons: {
    icon: "/favicon.ico",
  },
};

export const viewport = {
  width: "device-width",
  initialScale: 1,
  themeColor: "#E44F6A",
};

export default function RootLayout({ children }) {
  return (
    <html lang="en" className="dark">
      <body className={inter.className}>
        <div
          className={`min-h-screen transition-colors duration-300 bg-white dark:bg-gray-900`}
        >
          <Header />
          {children}
          <Footer />
        </div>
      </body>
    </html>
  );
}
