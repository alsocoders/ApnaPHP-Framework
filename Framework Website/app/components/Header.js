"use client";
import { useState } from "react";
import Link from "next/link";

function Header() {
  const [isMenuOpen, setIsMenuOpen] = useState(false);
  const toggleMenu = () => {
    setIsMenuOpen(!isMenuOpen);
  };

  const closeMenu = () => {
    setIsMenuOpen(false);
  };
  return (
    <>
      {isMenuOpen && (
        <div
          className="fixed inset-0 w-screen h-screen bg-black/20 dark:bg-gray-900/20 z-50 transition-opacity duration-300"
          onClick={closeMenu}
        />
      )}

      {/* Header */}
      <header
        className={`backdrop-blur-lg border-b sticky top-0 z-99 transition-colors duration-300 bg-white/80 border-gray-200 dark:bg-gray-900/80 dark:border-gray-800`}
      >
        <div className="max-w-7xl mx-auto px-4">
          <div className="flex items-center justify-between h-14">
            <div className="flex items-center gap-2">
              <Link href="/">
                {/* eslint-disable-next-line @next/next/no-img-element */}
                <img
                  src="/apnaphp.png"
                  alt="ApnaPHP"
                  className={`h-6 w-auto transition-all duration-300 dark:invert`}
                />
              </Link>
            </div>

            <div className="flex items-center gap-2">
              {/* Search Button - Mobile Only (before hamburger) */}
              <button
                className="md:hidden flex items-center gap-1.5 px-2 py-1 bg-gray-50 hover:bg-gray-100 rounded-md transition-colors duration-200 dark:bg-gray-800 dark:hover:bg-gray-700"
                aria-label="Search"
              >
                <svg
                  className="w-3.5 h-3.5 text-gray-400 dark:text-gray-500"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    strokeLinecap="round"
                    strokeLinejoin="round"
                    strokeWidth={2}
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                  />
                </svg>
                <span className="text-xs text-gray-400 dark:text-gray-500">
                  <span className="hidden xs:inline">Ctrl K</span>
                  <span className="xs:hidden">Search</span>
                </span>
              </button>

              {/* GitHub Icon - Mobile Only (before hamburger) */}
              <a
                href="https://github.com/alsocoders/ApnaPHP"
                className="md:hidden flex items-center justify-center text-gray-600 hover:text-gray-900 transition-all duration-200 dark:text-gray-300 dark:hover:text-white"
                aria-label="GitHub"
              >
                <svg
                  className="w-5 h-5"
                  fill="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z" />
                </svg>
              </a>

              {/* Hamburger Button - Mobile Only */}
              <button
                className="md:hidden p-1.5 z-50 relative"
                onClick={toggleMenu}
                aria-label="Menu"
              >
                <div className="w-5 h-6 flex flex-col justify-center items-center relative">
                  <span
                    className={`w-5 h-0.5 transition-all duration-300 absolute bg-black dark:bg-white ${
                      isMenuOpen ? "rotate-45" : "-translate-y-1.5"
                    }`}
                  ></span>
                  <span
                    className={`w-5 h-0.5 transition-all duration-300 bg-black dark:bg-white ${
                      isMenuOpen ? "opacity-0" : "opacity-100"
                    }`}
                  ></span>
                  <span
                    className={`w-5 h-0.5 transition-all duration-300 absolute bg-black dark:bg-white ${
                      isMenuOpen ? "-rotate-45" : "translate-y-1.5"
                    }`}
                  ></span>
                </div>
              </button>
            </div>

            <nav
              className={`fixed md:static top-0 left-0 md:left-auto w-64 md:w-auto h-screen md:h-auto shadow-lg md:shadow-none z-99 transition-all duration-300 ease-in-out md:transform-none md:bg-transparent bg-white dark:bg-gray-800 dark:md:bg-transparent
             ${
               isMenuOpen
                 ? "translate-x-0"
                 : "-translate-x-full md:translate-x-0"
             }`}
            >
              <div className="flex flex-col md:flex-row items-start md:items-center gap-0 md:gap-6 p-4 md:p-0 h-full md:h-auto">
                <div className="flex items-center justify-between w-full pb-3 mb-4 border-b border-gray-200 dark:border-gray-700 md:hidden">
                  {/* eslint-disable-next-line @next/next/no-img-element */}
                  <img
                    src="/apnaphp.png"
                    alt="ApnaPHP"
                    className={`w-26 h-auto transition-all duration-300 dark:invert`}
                  />
                </div>

                <div className="flex flex-col md:flex-row w-full md:w-auto gap-0 md:gap-6">
                  {/* Search Button - Desktop Only */}
                  <button
                    className="hidden md:flex items-center gap-1.5 px-2.5 py-1 bg-gray-50 hover:bg-gray-100 rounded-md transition-colors duration-200 dark:bg-gray-800 dark:hover:bg-gray-700 focus:outline-none focus:ring-0 focus-visible:ring-0"
                    aria-label="Search"
                  >
                    <svg
                      className="w-3.5 h-3.5 text-gray-400 dark:text-gray-500"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        strokeLinecap="round"
                        strokeLinejoin="round"
                        strokeWidth={2}
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                      />
                    </svg>
                    <span className="text-xs text-gray-400 dark:text-gray-500">
                      Ctrl K
                    </span>
                  </button>

                  <Link
                    href="#features"
                    className="text-gray-600 hover:text-gray-900 text-sm md:text-sm font-medium py-2 md:py-1 pr-2.5 md:px-0 w-full md:w-auto rounded-md md:rounded-none hover:bg-gray-50 md:hover:bg-transparent transition-all duration-200 dark:text-gray-300 dark:hover:text-white dark:hover:bg-gray-700 md:dark:hover:bg-transparent focus:outline-none focus:ring-0 focus-visible:ring-0 flex md:inline-flex items-center gap-2 md:gap-0"
                    onClick={closeMenu}
                  >
                    <svg
                      className="w-4 h-4 md:hidden"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        strokeLinecap="round"
                        strokeLinejoin="round"
                        strokeWidth={2}
                        d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"
                      />
                    </svg>
                    Features
                  </Link>
                  <Link
                    href="/docs"
                    className="text-gray-600 hover:text-gray-900 text-sm md:text-sm font-medium py-2 md:py-1 pr-2.5 md:px-0 w-full md:w-auto rounded-md md:rounded-none hover:bg-gray-50 md:hover:bg-transparent transition-all duration-200 dark:text-gray-300 dark:hover:text-white dark:hover:bg-gray-700 md:dark:hover:bg-transparent focus:outline-none focus:ring-0 focus-visible:ring-0 flex md:inline-flex items-center gap-2 md:gap-0"
                    onClick={closeMenu}
                  >
                    <svg
                      className="w-4 h-4 md:hidden"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        strokeLinecap="round"
                        strokeLinejoin="round"
                        strokeWidth={2}
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
                      />
                    </svg>
                    Documentation
                  </Link>
                  <Link
                    href="#getting-started"
                    className="text-gray-600 hover:text-gray-900 text-sm md:text-sm font-medium py-2 md:py-1 pr-2.5 md:px-0 w-full md:w-auto rounded-md md:rounded-none hover:bg-gray-50 md:hover:bg-transparent transition-all duration-200 dark:text-gray-300 dark:hover:text-white dark:hover:bg-gray-700 md:dark:hover:bg-transparent focus:outline-none focus:ring-0 focus-visible:ring-0 flex md:inline-flex items-center gap-2 md:gap-0"
                    onClick={closeMenu}
                  >
                    <svg
                      className="w-4 h-4 md:hidden"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        strokeLinecap="round"
                        strokeLinejoin="round"
                        strokeWidth={2}
                        d="M13 10V3L4 14h7v7l9-11h-7z"
                      />
                    </svg>
                    Get Started
                  </Link>
                  <Link
                    href="#why-apnaphp"
                    className="text-gray-600 hover:text-gray-900 text-sm md:text-sm font-medium py-2 md:py-1 pr-2.5 md:px-0 w-full md:w-auto rounded-md md:rounded-none hover:bg-gray-50 md:hover:bg-transparent transition-all duration-200 dark:text-gray-300 dark:hover:text-white dark:hover:bg-gray-700 md:dark:hover:bg-transparent focus:outline-none focus:ring-0 focus-visible:ring-0 flex md:inline-flex items-center gap-2 md:gap-0"
                    onClick={closeMenu}
                  >
                    <svg
                      className="w-4 h-4 md:hidden"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        strokeLinecap="round"
                        strokeLinejoin="round"
                        strokeWidth={2}
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                      />
                    </svg>
                    Why ApnaPHP
                  </Link>
                  {/* Desktop GitHub Link - Icon only */}
                  <a
                    href="https://github.com/alsocoders/ApnaPHP"
                    className="hidden md:flex text-gray-600 hover:text-gray-900 text-sm font-medium py-1 w-full md:w-auto md:hover:bg-transparent transition-all duration-200 dark:text-gray-300 dark:hover:text-white items-center gap-2 focus:outline-none focus:ring-0 focus-visible:ring-0"
                    onClick={closeMenu}
                  >
                    <svg
                      className="w-4 h-4"
                      fill="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z" />
                    </svg>
                  </a>
                </div>

                <div className="flex flex-col gap-2 w-full mt-auto pt-4 border-t border-gray-200 dark:border-gray-700 md:hidden">
                  {/* Mobile Buttons Row - Half Width Each */}
                  <div className="flex w-full gap-2">
                    <Link
                      href="#getting-started"
                      className="flex-1 text-center py-1.5 px-3 bg-[#E44F6A] text-white text-xs font-medium rounded-md hover:bg-[#C73E58] transition-all duration-200"
                      onClick={closeMenu}
                    >
                      Get Started
                    </Link>
                    <Link
                      href="/docs"
                      className="flex-1 text-center py-1.5 px-3 bg-gray-100 text-black text-xs font-medium rounded-md hover:bg-gray-200 transition-all duration-200 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                      onClick={closeMenu}
                    >
                      Documentation
                    </Link>
                  </div>

                  <div className="text-center pt-4 text-xs text-gray-400">
                    Built with ❤️ using ApnaPHP
                  </div>
                </div>
              </div>
            </nav>
          </div>
        </div>
      </header>
    </>
  );
}

export default Header;
