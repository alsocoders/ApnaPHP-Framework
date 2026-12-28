import React from "react";
import {
  FiAlertCircle,
  FiCheckCircle,
  FiDatabase,
  FiEdit3,
  FiEye,
  FiFileText,
  FiFolder,
  FiGlobe,
  FiLayers,
  FiLock,
  FiPackage,
  FiPlay,
  FiRefreshCw,
  FiShield,
  FiTarget,
  FiTool,
  FiUpload,
  FiUsers,
  FiZap,
} from "react-icons/fi";

function Features() {
  const features = [
    {
      icon: FiFolder,
      title: "File-based Routing",
      desc: "Next.js inspired routing. Create routes by adding files - no configuration needed. Support for pages and API routes.",
    },
    {
      icon: FiDatabase,
      title: "ORM with Auto-Migration",
      desc: "Laravel-like Eloquent ORM with automatic database migrations. Support for MySQL, PostgreSQL, SQLite, and MongoDB.",
    },
    {
      icon: FiShield,
      title: "Middleware System",
      desc: "Hierarchical middleware for authentication, CORS, security, and custom logic. Easy to implement and manage.",
    },
    {
      icon: FiZap,
      title: "Powerful CLI",
      desc: "Generate routes, models, migrations, and middleware with simple commands. Built-in development server.",
    },
    {
      icon: FiCheckCircle,
      title: "Advanced Validation",
      desc: "Comprehensive validation system with 30+ rules including file uploads, conditional validation, and custom rules.",
    },
    {
      icon: FiUpload,
      title: "File Upload System",
      desc: "Secure file uploads with validation, public/private storage, and automatic path handling.",
    },
    {
      icon: FiAlertCircle,
      title: "Error Handling",
      desc: "Beautiful error pages with stack traces, code preview, and helpful debugging information.",
    },
    {
      icon: FiEdit3,
      title: "Console Logging",
      desc: "Built-in console logging system for debugging with console_info(), console_error(), and console_debug().",
    },
    {
      icon: FiEye,
      title: "SEO & Metadata",
      desc: "Built-in metadata system with Open Graph and Twitter Card support for better SEO.",
    },
    {
      icon: FiLayers,
      title: "Layout System",
      desc: "Hierarchical layout system with automatic content wrapping and metadata merging.",
    },
    {
      icon: FiRefreshCw,
      title: "Development Server",
      desc: "Built-in development server with hot reload for instant feedback during development.",
    },
    {
      icon: FiGlobe,
      title: "Multi Database Support",
      desc: "Unified API for MySQL, PostgreSQL, SQLite, and MongoDB with easy database switching.",
    },
    {
      icon: FiTarget,
      title: "Dynamic Routes",
      desc: "Support for [id], [slug] parameters with automatic route matching and parameter extraction.",
    },
    {
      icon: FiPlay,
      title: "Zero Configuration",
      desc: "Works immediately with sensible defaults. No complex setup or configuration required.",
    },
    {
      icon: FiPackage,
      title: "DI Container",
      desc: "Dependency injection with service container for clean architecture",
    },
    {
      icon: FiTool,
      title: "Template Directives",
      desc: "Optional Blade-like syntax support for @if, @foreach, @include directives (use plain PHP if preferred)",
    },
    {
      icon: FiDatabase,
      title: "Database Layer",
      desc: "Query builder with support for MySQL, PostgreSQL, and MongoDB",
    },
    {
      icon: FiLock,
      title: "Security Features",
      desc: "CSRF protection, XSS prevention, secure headers, and input sanitization",
    },
    {
      icon: FiFileText,
      title: "Form Handling",
      desc: "Easy form creation, validation, and processing with helper functions",
    },
    {
      icon: FiUsers,
      title: "Model System",
      desc: "Eloquent-inspired models with relationships and query scopes",
    },
  ];
  return (
    <section className="mb-16" id="features">
      <div className="text-center mb-8">
        <div className="inline-block bg-gray-100 border border-gray-200 rounded-2xl px-3 py-1 text-xs text-gray-600 font-semibold uppercase tracking-wider mb-2 dark:bg-gray-800 dark:border-gray-700 dark:text-white">
          Features
        </div>
        <h2 className="text-2xl sm:text-3xl font-extrabold text-black mb-2 leading-tight tracking-tight dark:text-white">
          Everything You Need
        </h2>
        <p className="text-sm text-gray-600 max-w-xl mx-auto dark:text-gray-400">
          Packed with features to help you build modern web applications faster
        </p>
      </div>

      <div className="grid grid-cols-1 xs:grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4 md:gap-5">
        {features.map((feature, index) => {
          const IconComponent = feature.icon;
          return (
            <div
              key={index}
              className="bg-white border border-gray-200 rounded-lg sm:rounded-xl p-3 sm:p-4 hover:border-[#E44F6A] hover:-translate-y-1 transition-all duration-300 hover:shadow-lg group dark:bg-gray-800 dark:border-gray-700"
            >
              <div className="w-9 h-9 sm:w-10 sm:h-10 bg-[#FDF2F4] rounded-lg flex items-center justify-center mb-2 sm:mb-3 group-hover:bg-[#F8A5B7] transition-colors duration-300 dark:bg-gray-700">
                <IconComponent className="w-4 h-4 sm:w-5 sm:h-5 text-[#E44F6A] group-hover:text-[#C73E58] transition-colors duration-300" />
              </div>
              <h3 className="text-sm sm:text-base font-semibold text-black mb-1 sm:mb-2 dark:text-white">
                {feature.title}
              </h3>
              <p className="text-[11px] sm:text-xs text-gray-600 leading-relaxed dark:text-gray-400">
                {feature.desc}
              </p>
            </div>
          );
        })}
      </div>
    </section>
  );
}

export default Features;
