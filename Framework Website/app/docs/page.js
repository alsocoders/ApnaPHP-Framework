import Link from "next/link";
import {
  FiArrowRight,
  FiBook,
  FiCode,
  FiZap,
  FiShield,
  FiGlobe,
} from "react-icons/fi";

export default function DocsHomePage() {
  const quickLinks = [
    {
      title: "About ApnaPHP",
      description:
        "Learn what makes ApnaPHP special and why developers love it",
      href: "/#about",
      icon: FiBook,
      color: "bg-blue-500",
      badge: "Overview",
    },
    {
      title: "Key Features",
      description:
        "Discover the powerful features that make development faster",
      href: "/#features",
      icon: FiZap,
      color: "bg-green-500",
      badge: "Features",
    },
    {
      title: "Getting Started",
      description: "Start building with ApnaPHP in minutes",
      href: "/docs/getting-started/installation",
      icon: FiCode,
      color: "bg-purple-500",
      badge: "Start Here",
    },
    {
      title: "File-based Routing",
      description: "Next.js inspired routing system for PHP",
      href: "/docs/core-concepts/routing",
      icon: FiGlobe,
      color: "bg-indigo-500",
      badge: "Core",
    },
    {
      title: "Database & Models",
      description: "Eloquent-style ORM with auto-migrations",
      href: "/docs/core-concepts/database",
      icon: FiShield,
      color: "bg-emerald-500",
      badge: "Database",
    },
    {
      title: "CLI Commands",
      description: "Powerful command-line tools for development",
      href: "/docs/advanced/cli-commands",
      icon: FiCode,
      color: "bg-orange-500",
      badge: "Tools",
    },
  ];

  return (
    <div className="max-w-none">
      {/* Hero Section */}
      <div className="text-center mb-8">
        <h1
          id="overview"
          className="text-3xl font-bold text-gray-900 dark:text-white mb-3"
        >
          ApnaPHP Documentation
        </h1>
        <p className="text-base text-gray-600 dark:text-gray-300 max-w-2xl mx-auto mb-4">
          Everything you need to build modern PHP applications with ApnaPHP.
        </p>

        {/* Quick Stats */}
        <div className="flex justify-center items-center gap-4 text-xs">
          <div className="flex items-center gap-1 text-gray-600 dark:text-gray-400">
            <div className="w-1.5 h-1.5 bg-green-500 rounded-full"></div>
            <span>Zero Setup</span>
          </div>
          <div className="flex items-center gap-1 text-gray-600 dark:text-gray-400">
            <div className="w-1.5 h-1.5 bg-blue-500 rounded-full"></div>
            <span>Next.js Style</span>
          </div>
          <div className="flex items-center gap-1 text-gray-600 dark:text-gray-400">
            <div className="w-1.5 h-1.5 bg-purple-500 rounded-full"></div>
            <span>Laravel Inspired</span>
          </div>
        </div>
      </div>

      {/* Quick Links Grid */}
      <h2
        id="quick-links"
        className="text-lg font-bold text-gray-900 dark:text-white mb-3"
      >
        Quick Links
      </h2>
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 mb-6">
        {quickLinks.map((link, index) => (
          <Link
            key={index}
            href={link.href}
            className="group relative p-3 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 hover:border-[#E44F6A] transition-all duration-200"
          >
            {/* Badge */}
            <div className="absolute top-2 right-2">
              <span className="px-1.5 py-0.5 text-[10px] font-medium bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-full">
                {link.badge}
              </span>
            </div>

            <div className="flex items-start gap-2">
              <div
                className={`${link.color} p-2 rounded-lg text-white transition-transform duration-200`}
              >
                <link.icon className="w-4 h-4" />
              </div>
              <div className="flex-1 pr-6">
                <h3 className="text-sm font-semibold text-gray-900 dark:text-white mb-1 group-hover:text-[#E44F6A] transition-colors duration-200">
                  {link.title}
                </h3>
                <p className="text-xs text-gray-600 dark:text-gray-400 leading-snug">
                  {link.description}
                </p>
              </div>
            </div>

            {/* Arrow */}
            <div className="absolute bottom-2 right-2">
              <FiArrowRight className="w-3 h-3 text-gray-400 group-hover:text-[#E44F6A] group-hover:translate-x-0.5 transition-all duration-200" />
            </div>
          </Link>
        ))}
      </div>

      {/* Popular Sections */}
      <div className="mb-6">
        <h2
          id="popular-topics"
          className="text-lg font-bold text-gray-900 dark:text-white mb-3"
        >
          Popular Topics
        </h2>

        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2">
          <Link
            href="/docs/getting-started/installation"
            className="group flex items-center justify-between p-2.5 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 hover:border-[#E44F6A] transition-all duration-200"
          >
            <div className="flex items-center gap-2">
              <FiCode className="w-3.5 h-3.5 text-gray-400 group-hover:text-[#E44F6A] transition-colors duration-200" />
              <span className="text-sm font-medium text-gray-900 dark:text-white group-hover:text-[#E44F6A] transition-colors duration-200">
                Installation
              </span>
            </div>
            <FiArrowRight className="w-3 h-3 text-gray-400 group-hover:text-[#E44F6A] transition-all duration-200" />
          </Link>

          <Link
            href="/docs/getting-started/configuration"
            className="group flex items-center justify-between p-2.5 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 hover:border-[#E44F6A] transition-all duration-200"
          >
            <div className="flex items-center gap-2">
              <FiCode className="w-3.5 h-3.5 text-gray-400 group-hover:text-[#E44F6A] transition-colors duration-200" />
              <span className="text-sm font-medium text-gray-900 dark:text-white group-hover:text-[#E44F6A] transition-colors duration-200">
                Configuration
              </span>
            </div>
            <FiArrowRight className="w-3 h-3 text-gray-400 group-hover:text-[#E44F6A] transition-all duration-200" />
          </Link>

          <Link
            href="/docs/getting-started/first-api"
            className="group flex items-center justify-between p-2.5 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 hover:border-[#E44F6A] transition-all duration-200"
          >
            <div className="flex items-center gap-2">
              <FiZap className="w-3.5 h-3.5 text-gray-400 group-hover:text-[#E44F6A] transition-colors duration-200" />
              <span className="text-sm font-medium text-gray-900 dark:text-white group-hover:text-[#E44F6A] transition-colors duration-200">
                Your First API
              </span>
            </div>
            <FiArrowRight className="w-3 h-3 text-gray-400 group-hover:text-[#E44F6A] transition-all duration-200" />
          </Link>

          <Link
            href="/docs/core-concepts/routing"
            className="group flex items-center justify-between p-2.5 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 hover:border-[#E44F6A] transition-all duration-200"
          >
            <div className="flex items-center gap-2">
              <FiGlobe className="w-3.5 h-3.5 text-gray-400 group-hover:text-[#E44F6A] transition-colors duration-200" />
              <span className="text-sm font-medium text-gray-900 dark:text-white group-hover:text-[#E44F6A] transition-colors duration-200">
                Routing
              </span>
            </div>
            <FiArrowRight className="w-3 h-3 text-gray-400 group-hover:text-[#E44F6A] transition-all duration-200" />
          </Link>

          <Link
            href="/docs/core-concepts/database"
            className="group flex items-center justify-between p-2.5 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 hover:border-[#E44F6A] transition-all duration-200"
          >
            <div className="flex items-center gap-2">
              <FiShield className="w-3.5 h-3.5 text-gray-400 group-hover:text-[#E44F6A] transition-colors duration-200" />
              <span className="text-sm font-medium text-gray-900 dark:text-white group-hover:text-[#E44F6A] transition-colors duration-200">
                Database
              </span>
            </div>
            <FiArrowRight className="w-3 h-3 text-gray-400 group-hover:text-[#E44F6A] transition-all duration-200" />
          </Link>

          <Link
            href="/docs/advanced/middleware"
            className="group flex items-center justify-between p-2.5 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 hover:border-[#E44F6A] transition-all duration-200"
          >
            <div className="flex items-center gap-2">
              <FiShield className="w-3.5 h-3.5 text-gray-400 group-hover:text-[#E44F6A] transition-colors duration-200" />
              <span className="text-sm font-medium text-gray-900 dark:text-white group-hover:text-[#E44F6A] transition-colors duration-200">
                Middleware
              </span>
            </div>
            <FiArrowRight className="w-3 h-3 text-gray-400 group-hover:text-[#E44F6A] transition-all duration-200" />
          </Link>

          <Link
            href="/docs/advanced/cli-commands"
            className="group flex items-center justify-between p-2.5 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 hover:border-[#E44F6A] transition-all duration-200"
          >
            <div className="flex items-center gap-2">
              <FiZap className="w-3.5 h-3.5 text-gray-400 group-hover:text-[#E44F6A] transition-colors duration-200" />
              <span className="text-sm font-medium text-gray-900 dark:text-white group-hover:text-[#E44F6A] transition-colors duration-200">
                CLI Commands
              </span>
            </div>
            <FiArrowRight className="w-3 h-3 text-gray-400 group-hover:text-[#E44F6A] transition-all duration-200" />
          </Link>

          <Link
            href="/docs/core-concepts/validation"
            className="group flex items-center justify-between p-2.5 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 hover:border-[#E44F6A] transition-all duration-200"
          >
            <div className="flex items-center gap-2">
              <FiShield className="w-3.5 h-3.5 text-gray-400 group-hover:text-[#E44F6A] transition-colors duration-200" />
              <span className="text-sm font-medium text-gray-900 dark:text-white group-hover:text-[#E44F6A] transition-colors duration-200">
                Validation
              </span>
            </div>
            <FiArrowRight className="w-3 h-3 text-gray-400 group-hover:text-[#E44F6A] transition-all duration-200" />
          </Link>

          <Link
            href="/docs/core-concepts/file-uploads"
            className="group flex items-center justify-between p-2.5 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 hover:border-[#E44F6A] transition-all duration-200"
          >
            <div className="flex items-center gap-2">
              <FiCode className="w-3.5 h-3.5 text-gray-400 group-hover:text-[#E44F6A] transition-colors duration-200" />
              <span className="text-sm font-medium text-gray-900 dark:text-white group-hover:text-[#E44F6A] transition-colors duration-200">
                File Uploads
              </span>
            </div>
            <FiArrowRight className="w-3 h-3 text-gray-400 group-hover:text-[#E44F6A] transition-all duration-200" />
          </Link>

          <Link
            href="/docs/core-concepts/authentication"
            className="group flex items-center justify-between p-2.5 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 hover:border-[#E44F6A] transition-all duration-200"
          >
            <div className="flex items-center gap-2">
              <FiShield className="w-3.5 h-3.5 text-gray-400 group-hover:text-[#E44F6A] transition-colors duration-200" />
              <span className="text-sm font-medium text-gray-900 dark:text-white group-hover:text-[#E44F6A] transition-colors duration-200">
                Authentication
              </span>
            </div>
            <FiArrowRight className="w-3 h-3 text-gray-400 group-hover:text-[#E44F6A] transition-all duration-200" />
          </Link>
        </div>
      </div>

      {/* Search Section */}
      <div className="mb-6">
        <div className="text-center mb-4">
          <h2
            id="search"
            className="text-xl font-bold text-gray-900 dark:text-white mb-2"
          >
            Can&apos;t Find What You&apos;re Looking For?
          </h2>
          <p className="text-xs text-gray-600 dark:text-gray-300">
            Search through our comprehensive documentation
          </p>
        </div>

        <div className="max-w-2xl mx-auto">
          <div className="relative">
            <input
              type="text"
              placeholder="Search documentation..."
              className="w-full px-4 py-2 text-sm border border-gray-200 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#E44F6A] focus:border-transparent transition-all duration-200"
            />
            <div className="absolute right-3 top-1/2 transform -translate-y-1/2">
              <svg
                className="w-4 h-4 text-gray-400"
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
            </div>
          </div>

          <div className="flex flex-wrap justify-center gap-2 mt-3">
            <span className="px-2 py-0.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-full text-[10px]">
              routing
            </span>
            <span className="px-2 py-0.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-full text-[10px]">
              models
            </span>
            <span className="px-2 py-0.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-full text-[10px]">
              middleware
            </span>
            <span className="px-2 py-0.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-full text-[10px]">
              cli
            </span>
            <span className="px-2 py-0.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-full text-[10px]">
              validation
            </span>
          </div>
        </div>
      </div>

      {/* Getting Started CTA */}
      <div className="relative overflow-hidden rounded-lg">
        <div className="absolute inset-0 bg-gradient-to-r from-[#E44F6A] to-[#C73E58] opacity-90"></div>
        <div className="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmZmZmYiIGZpbGwtb3BhY2l0eT0iMC4wNSI+PGNpcmNsZSBjeD0iMzAiIGN5PSIzMCIgcj0iMiIvPjwvZz48L2c+PC9zdmc+')] opacity-20"></div>

        <div className="relative text-center p-6 text-white">
          <div className="max-w-3xl mx-auto">
            <h2 id="get-started" className="text-2xl font-bold mb-3">
              Ready to Get Started?
            </h2>
            <p className="text-sm mb-4 opacity-90">
              Join thousands of developers building modern PHP applications with
              ApnaPHP.
            </p>

            <div className="flex flex-col sm:flex-row gap-3 justify-center items-center">
              <Link
                href="/docs/getting-started/installation"
                className="inline-flex items-center gap-2 bg-white text-[#E44F6A] px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gray-100 transition-all duration-200"
              >
                <FiCode className="w-4 h-4" />
                Start Building Now
                <FiArrowRight className="w-4 h-4" />
              </Link>

              <Link
                href="/#features"
                className="inline-flex items-center gap-2 text-white border border-white/30 px-4 py-2 rounded-lg text-sm font-medium hover:border-white hover:bg-white/10 transition-all duration-200"
              >
                <FiZap className="w-3 h-3" />
                View Features
              </Link>
            </div>

            <div className="mt-4 flex justify-center items-center gap-4 text-[10px] opacity-75">
              <div className="flex items-center gap-1">
                <div className="w-1.5 h-1.5 bg-green-400 rounded-full"></div>
                <span>Zero Setup</span>
              </div>
              <div className="flex items-center gap-1">
                <div className="w-1.5 h-1.5 bg-blue-400 rounded-full"></div>
                <span>Next.js Inspired</span>
              </div>
              <div className="flex items-center gap-1">
                <div className="w-1.5 h-1.5 bg-purple-400 rounded-full"></div>
                <span>Laravel Style</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
