"use client";

import { FiGithub, FiMessageCircle, FiTwitter } from "react-icons/fi";
import { usePathname } from "next/navigation";

function Footer() {
  const pathname = usePathname();
  const isDocsPage = pathname && pathname.startsWith("/docs");

  return (
    <footer
      className={`relative text-black overflow-hidden bg-gray-300 dark:bg-gray-800${
        isDocsPage ? "" : " mt-5"
      }`}
    >
      {/* Clipped Top Design */}
      <div className="h-12 sm:h-16 absolute top-0 left-0 w-full bg-gray-100 dark:bg-gray-600"></div>
      <div
        className="absolute top-0 left-0 w-[200%] sm:w-[180%] md:w-[150%] lg:w-[100%] h-16 sm:h-20 z-10 bg-gray-300 dark:bg-gray-800"
        style={{
          clipPath:
            "polygon(0 0, 10% 20%, 20% 5%, 30% 25%, 40% 8%, 50% 30%, 60% 12%, 70% 28%, 80% 6%, 90% 22%, 100% 0, 100% 100%, 0 100%)",
        }}
      ></div>
      <div className="max-w-7xl mx-auto px-4 sm:px-6 pt-16 sm:pt-20 pb-8 sm:pb-12">
        {/* Main Footer Content */}
        <div className="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6 sm:gap-8 mb-8 sm:mb-10">
          {/* Brand Section */}
          <div className="col-span-2 sm:col-span-2 md:col-span-3 lg:col-span-2">
            {/* eslint-disable-next-line @next/next/no-img-element */}
            <img
              src="/apnaphp.png"
              alt="ApnaPHP"
              className="h-10 sm:h-12 w-auto mb-3 sm:mb-4 dark:invert"
            />
            <p className="text-xs sm:text-sm leading-relaxed mb-3 sm:mb-4 text-gray-600 dark:text-gray-400">
              A modern PHP framework with Next.js style file-based routing.
              Build beautiful applications with clean, elegant code.
            </p>
            <div className="flex gap-2 sm:gap-3">
              <a
                href="https://github.com/alsocoders/ApnaPHP"
                className="w-8 h-8 sm:w-9 sm:h-9 rounded-lg flex items-center justify-center transition-all duration-300 group bg-gray-200 hover:bg-[#E44F6A] dark:bg-gray-600 dark:hover:bg-gray-500"
                aria-label="GitHub"
              >
                <FiGithub className="w-3.5 h-3.5 sm:w-4 sm:h-4 transition-colors text-gray-600 group-hover:text-white dark:text-gray-300" />
              </a>
              <a
                href="#"
                className="w-8 h-8 sm:w-9 sm:h-9 rounded-lg flex items-center justify-center transition-all duration-300 group bg-gray-200 hover:bg-[#E44F6A] dark:bg-gray-600 dark:hover:bg-gray-500"
                aria-label="Twitter"
              >
                <FiTwitter className="w-3.5 h-3.5 sm:w-4 sm:h-4 transition-colors text-gray-600 group-hover:text-white dark:text-gray-300" />
              </a>
              <a
                href="#"
                className="w-8 h-8 sm:w-9 sm:h-9 rounded-lg flex items-center justify-center transition-all duration-300 group bg-gray-200 hover:bg-[#E44F6A] dark:bg-gray-600 dark:hover:bg-gray-500"
                aria-label="Discord"
              >
                <FiMessageCircle className="w-3.5 h-3.5 sm:w-4 sm:h-4 transition-colors text-gray-600 group-hover:text-white dark:text-gray-300" />
              </a>
            </div>
          </div>

          {/* Framework Links */}
          <div>
            <h4 className="text-xs sm:text-sm font-bold mb-3 sm:mb-4 text-gray-800 dark:text-gray-400">
              Framework
            </h4>
            <ul className="space-y-2 sm:space-y-2.5">
              <li>
                <a
                  href="https://docs.apnaphp.com"
                  className="text-xs sm:text-sm hover:text-[#E44F6A] transition-colors inline-flex items-center gap-1.5 sm:gap-2 group text-gray-600 dark:text-gray-400"
                >
                  <span className="w-1 h-1 rounded-full group-hover:bg-[#E44F6A] transition-colors bg-gray-400 dark:bg-gray-600"></span>
                  Documentation
                </a>
              </li>
              <li>
                <a
                  href="#features"
                  className="text-xs sm:text-sm hover:text-[#E44F6A] transition-colors inline-flex items-center gap-1.5 sm:gap-2 group text-gray-600 dark:text-gray-400"
                >
                  <span className="w-1 h-1 rounded-full group-hover:bg-[#E44F6A] transition-colors bg-gray-400 dark:bg-gray-600"></span>
                  Features
                </a>
              </li>
              <li>
                <a
                  href="#getting-started"
                  className="text-xs sm:text-sm hover:text-[#E44F6A] transition-colors inline-flex items-center gap-1.5 sm:gap-2 group text-gray-600 dark:text-gray-400"
                >
                  <span className="w-1 h-1 rounded-full group-hover:bg-[#E44F6A] transition-colors bg-gray-400 dark:bg-gray-600"></span>
                  Get Started
                </a>
              </li>
              <li>
                <a
                  href="#why-apnaphp"
                  className="text-xs sm:text-sm hover:text-[#E44F6A] transition-colors inline-flex items-center gap-1.5 sm:gap-2 group text-gray-600 dark:text-gray-400"
                >
                  <span className="w-1 h-1 rounded-full group-hover:bg-[#E44F6A] transition-colors bg-gray-400 dark:bg-gray-600"></span>
                  Why ApnaPHP
                </a>
              </li>
            </ul>
          </div>

          {/* Resources Links */}
          <div>
            <h4 className="text-xs sm:text-sm font-bold mb-3 sm:mb-4 text-gray-800 dark:text-gray-400">
              Resources
            </h4>
            <ul className="space-y-2 sm:space-y-2.5">
              <li>
                <a
                  href="https://apnaphp.com/examples"
                  className="text-xs sm:text-sm hover:text-[#E44F6A] transition-colors inline-flex items-center gap-1.5 sm:gap-2 group text-gray-600 dark:text-gray-400"
                >
                  <span className="w-1 h-1 rounded-full group-hover:bg-[#E44F6A] transition-colors bg-gray-400 dark:bg-gray-600"></span>
                  Examples
                </a>
              </li>
              <li>
                <a
                  href="https://learn.apnaphp.com"
                  className="text-xs sm:text-sm hover:text-[#E44F6A] transition-colors inline-flex items-center gap-1.5 sm:gap-2 group text-gray-600 dark:text-gray-400"
                >
                  <span className="w-1 h-1 rounded-full group-hover:bg-[#E44F6A] transition-colors bg-gray-400 dark:bg-gray-600"></span>
                  Tutorials
                </a>
              </li>
              <li>
                <a
                  href="https://github.com/alsocoders/ApnaPHP"
                  className="text-xs sm:text-sm hover:text-[#E44F6A] transition-colors inline-flex items-center gap-1.5 sm:gap-2 group text-gray-600 dark:text-gray-400"
                >
                  <span className="w-1 h-1 rounded-full group-hover:bg-[#E44F6A] transition-colors bg-gray-400 dark:bg-gray-600"></span>
                  GitHub
                </a>
              </li>
              <li>
                <a
                  href="https://apnaphp.com/deploy"
                  className="text-xs sm:text-sm hover:text-[#E44F6A] transition-colors inline-flex items-center gap-1.5 sm:gap-2 group text-gray-600 dark:text-gray-400"
                >
                  <span className="w-1 h-1 rounded-full group-hover:bg-[#E44F6A] transition-colors bg-gray-400 dark:bg-gray-600"></span>
                  Deploy
                </a>
              </li>
            </ul>
          </div>

          {/* Community Links */}
          <div>
            <h4 className="text-xs sm:text-sm font-bold mb-3 sm:mb-4 text-gray-800 dark:text-gray-400">
              Community
            </h4>
            <ul className="space-y-2 sm:space-y-2.5">
              <li>
                <a
                  href="https://github.com/alsocoders/ApnaPHP/discussions"
                  className="text-xs sm:text-sm hover:text-[#E44F6A] transition-colors inline-flex items-center gap-1.5 sm:gap-2 group text-gray-600 dark:text-gray-400"
                >
                  <span className="w-1 h-1 rounded-full group-hover:bg-[#E44F6A] transition-colors bg-gray-400 dark:bg-gray-600"></span>
                  Discussions
                </a>
              </li>
              <li>
                <a
                  href="https://github.com/alsocoders/ApnaPHP/issues"
                  className="text-xs sm:text-sm hover:text-[#E44F6A] transition-colors inline-flex items-center gap-1.5 sm:gap-2 group text-gray-600 dark:text-gray-400"
                >
                  <span className="w-1 h-1 rounded-full group-hover:bg-[#E44F6A] transition-colors bg-gray-400 dark:bg-gray-600"></span>
                  Issues
                </a>
              </li>
              <li>
                <a
                  href="https://github.com/alsocoders/ApnaPHP/blob/main/CONTRIBUTING.md"
                  className="text-xs sm:text-sm hover:text-[#E44F6A] transition-colors inline-flex items-center gap-1.5 sm:gap-2 group text-gray-600 dark:text-gray-400"
                >
                  <span className="w-1 h-1 rounded-full group-hover:bg-[#E44F6A] transition-colors bg-gray-400 dark:bg-gray-600"></span>
                  Contributing
                </a>
              </li>
              <li>
                <a
                  href="https://github.com/alsocoders/ApnaPHP/blob/main/CHANGELOG.md"
                  className="text-xs sm:text-sm hover:text-[#E44F6A] transition-colors inline-flex items-center gap-1.5 sm:gap-2 group text-gray-600 dark:text-gray-400"
                >
                  <span className="w-1 h-1 rounded-full group-hover:bg-[#E44F6A] transition-colors bg-gray-400 dark:bg-gray-600"></span>
                  Changelog
                </a>
              </li>
            </ul>
          </div>
        </div>

        {/* Bottom Footer */}
        <div className="pt-6 sm:pt-8 border-t transition-colors duration-300 border-gray-400 dark:border-gray-700">
          <div className="flex flex-col md:flex-row justify-between items-center gap-3 sm:gap-4">
            <div className="text-center md:text-left">
              <p className="text-[10px] sm:text-xs transition-colors duration-300 text-gray-500 dark:text-gray-400">
                © 2025{" "}
                <span className="text-[#E44F6A] font-semibold">ApnaPHP</span>.
                All rights reserved. Built with ❤️ by{" "}
                <a
                  href="https://alsocoder.com"
                  className="hover:text-[#E44F6A] transition-colors font-medium text-gray-600 dark:text-gray-400"
                >
                  Also Coder
                </a>
              </p>
            </div>
            <div className="flex flex-wrap items-center justify-center gap-2 sm:gap-4 text-[10px] sm:text-xs">
              <a
                href="https://github.com/alsocoders/ApnaPHP/blob/main/LICENSE"
                className="text-gray-500 hover:text-[#E44F6A] transition-colors dark:text-gray-400"
              >
                MIT License
              </a>
              <span className="text-gray-700 dark:text-gray-400">•</span>
              <a
                href="https://github.com/alsocoders/ApnaPHP/blob/main/CODE_OF_CONDUCT.md"
                className="text-gray-500 hover:text-[#E44F6A] transition-colors dark:text-gray-400"
              >
                Code of Conduct
              </a>
              <span className="text-gray-700 dark:text-gray-400 hidden sm:inline">
                •
              </span>
              <a
                href="https://docs.apnaphp.com/security"
                className="text-gray-500 hover:text-[#E44F6A] transition-colors dark:text-gray-400"
              >
                Security
              </a>
            </div>
          </div>
        </div>
      </div>
    </footer>
  );
}

export default Footer;
