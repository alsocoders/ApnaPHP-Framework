import {
  FiCheck,
  FiDatabase,
  FiGlobe,
  FiLayers,
  FiPackage,
  FiShield,
  FiTarget,
  FiUsers,
  FiZap,
} from "react-icons/fi";

function WhyApnaPHP() {
  return (
    <section id="why-apnaphp">
      <div className="text-center mb-8 sm:mb-10">
        <div className="inline-block bg-gray-100 border border-gray-200 rounded-2xl px-3 py-1 text-xs text-gray-600 font-semibold uppercase tracking-wider mb-2 dark:bg-gray-800 dark:border-gray-700 dark:text-white">
          Why ApnaPHP
        </div>
        <h2 className="text-2xl sm:text-3xl font-extrabold text-black mb-2 leading-tight tracking-tight dark:text-white">
          Built for Modern Developers
        </h2>
        <p className="text-sm text-gray-600 max-w-2xl mx-auto dark:text-gray-400">
          Experience the perfect balance of simplicity and power with ApnaPHP
        </p>
      </div>

      <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-5 md:gap-6 mb-8 sm:mb-10">
        <div className="group bg-white border-2 border-gray-200 hover:border-[#E44F6A] rounded-lg sm:rounded-xl p-4 sm:p-5 md:p-6 hover:shadow-xl transition-all duration-300 hover:-translate-y-1 dark:bg-gray-800 dark:border-gray-700">
          <div className="w-12 h-12 sm:w-13 sm:h-13 md:w-14 md:h-14 bg-gradient-to-br from-[#E44F6A] to-[#C73E58] rounded-lg sm:rounded-xl flex items-center justify-center mb-3 sm:mb-4 group-hover:scale-110 transition-transform duration-300 shadow-lg">
            <FiZap className="w-6 h-6 sm:w-6.5 sm:h-6.5 md:w-7 md:h-7 text-white" />
          </div>
          <h3 className="text-base sm:text-lg font-bold text-black mb-2 sm:mb-3 group-hover:text-[#E44F6A] transition-colors dark:text-white">
            Lightning Fast Development
          </h3>
          <p className="text-xs sm:text-sm text-gray-600 leading-relaxed dark:text-gray-400">
            Build complete PHP applications in hours, not days. File-based
            routing, powerful CLI commands, and zero configuration get you
            started immediately.
          </p>
          <div className="mt-3 sm:mt-4 flex items-center gap-2 text-xs text-[#E44F6A] font-semibold opacity-0 group-hover:opacity-100 transition-opacity dark:text-[#E44F6A]">
            <span>Learn more</span>
            <span>→</span>
          </div>
        </div>

        <div className="group bg-white border-2 border-gray-200 hover:border-[#E44F6A] rounded-lg sm:rounded-xl p-4 sm:p-5 md:p-6 hover:shadow-xl transition-all duration-300 hover:-translate-y-1 dark:bg-gray-800 dark:border-gray-700">
          <div className="w-12 h-12 sm:w-13 sm:h-13 md:w-14 md:h-14 bg-gradient-to-br from-[#E44F6A] to-[#C73E58] rounded-lg sm:rounded-xl flex items-center justify-center mb-3 sm:mb-4 group-hover:scale-110 transition-transform duration-300 shadow-lg">
            <FiLayers className="w-6 h-6 sm:w-6.5 sm:h-6.5 md:w-7 md:h-7 text-white" />
          </div>
          <h3 className="text-base sm:text-lg font-bold text-black mb-2 sm:mb-3 group-hover:text-[#E44F6A] transition-colors dark:text-white">
            Modern PHP Architecture
          </h3>
          <p className="text-xs sm:text-sm text-gray-600 leading-relaxed dark:text-gray-400">
            Next.js-inspired file-based routing, Laravel-like ORM, class-based
            API handlers, and hierarchical middleware system for clean,
            maintainable PHP code.
          </p>
          <div className="mt-3 sm:mt-4 flex items-center gap-2 text-xs text-[#E44F6A] font-semibold opacity-0 group-hover:opacity-100 transition-opacity dark:text-[#E44F6A]">
            <span>Learn more</span>
            <span>→</span>
          </div>
        </div>

        <div className="group bg-white border-2 border-gray-200 hover:border-[#E44F6A] rounded-lg sm:rounded-xl p-4 sm:p-5 md:p-6 hover:shadow-xl transition-all duration-300 hover:-translate-y-1 dark:bg-gray-800 dark:border-gray-700">
          <div className="w-12 h-12 sm:w-13 sm:h-13 md:w-14 md:h-14 bg-gradient-to-br from-[#E44F6A] to-[#C73E58] rounded-lg sm:rounded-xl flex items-center justify-center mb-3 sm:mb-4 group-hover:scale-110 transition-transform duration-300 shadow-lg">
            <FiShield className="w-6 h-6 sm:w-6.5 sm:h-6.5 md:w-7 md:h-7 text-white" />
          </div>
          <h3 className="text-base sm:text-lg font-bold text-black mb-2 sm:mb-3 group-hover:text-[#E44F6A] transition-colors dark:text-white">
            Production Ready PHP
          </h3>
          <p className="text-xs sm:text-sm text-gray-600 leading-relaxed dark:text-gray-400">
            Built-in security features, advanced validation, error handling,
            multi-database support, and comprehensive CLI tools for
            enterprise-grade PHP applications.
          </p>
          <div className="mt-3 sm:mt-4 flex items-center gap-2 text-xs text-[#E44F6A] font-semibold opacity-0 group-hover:opacity-100 transition-opacity dark:text-[#E44F6A]">
            <span>Learn more</span>
            <span>→</span>
          </div>
        </div>
      </div>

      <div className="bg-gradient-to-br from-white to-[#FDF2F4] border-2 border-[#E44F6A] rounded-lg sm:rounded-xl p-5 sm:p-6 md:p-8 relative overflow-hidden shadow-2xl dark:border-gray-700 dark:from-gray-800 dark:to-gray-900">
        <div className="absolute top-3 right-3 sm:top-4 sm:right-4 bg-gradient-to-r from-[#E44F6A] to-[#C73E58] text-white px-2.5 sm:px-3 md:px-4 py-1 sm:py-1.5 text-[10px] sm:text-xs font-bold rounded-full shadow-lg animate-pulse dark:from-gray-700 dark:to-gray-800">
          ⭐ Best Choice
        </div>
        <div className="grid md:grid-cols-2 gap-5 sm:gap-6 md:gap-8">
          <div>
            <h3 className="text-lg sm:text-xl md:text-2xl font-bold text-black mb-3 sm:mb-4 flex items-center gap-2 dark:text-white">
              <FiCheck className="w-5 h-5 sm:w-6 sm:h-6 text-[#E44F6A]" />
              What You&apos;ll Love
            </h3>
            <ul className="space-y-2 sm:space-y-2.5 md:space-y-3">
              <li className="flex items-start gap-2 sm:gap-2.5 md:gap-3">
                <div className="w-4 h-4 sm:w-4.5 sm:h-4.5 md:w-5 md:h-5 bg-green-100 rounded-full flex items-center justify-center mt-0.5 flex-shrink-0">
                  <FiCheck className="w-2.5 h-2.5 sm:w-3 sm:h-3 text-green-600" />
                </div>
                <div>
                  <span className="text-xs sm:text-sm font-semibold text-black dark:text-white">
                    Zero Configuration
                  </span>
                  <p className="text-[11px] sm:text-xs text-gray-600 dark:text-gray-400">
                    Start coding PHP immediately without complex setup
                  </p>
                </div>
              </li>
              <li className="flex items-start gap-2 sm:gap-2.5 md:gap-3">
                <div className="w-4 h-4 sm:w-4.5 sm:h-4.5 md:w-5 md:h-5 bg-green-100 rounded-full flex items-center justify-center mt-0.5 flex-shrink-0">
                  <FiCheck className="w-2.5 h-2.5 sm:w-3 sm:h-3 text-green-600" />
                </div>
                <div>
                  <span className="text-xs sm:text-sm font-semibold text-black dark:text-white">
                    Laravel-like ORM
                  </span>
                  <p className="text-[11px] sm:text-xs text-gray-600 dark:text-gray-400">
                    Familiar Eloquent-style ORM with auto-migrations
                  </p>
                </div>
              </li>
              <li className="flex items-start gap-2 sm:gap-2.5 md:gap-3">
                <div className="w-4 h-4 sm:w-4.5 sm:h-4.5 md:w-5 md:h-5 bg-green-100 rounded-full flex items-center justify-center mt-0.5 flex-shrink-0">
                  <FiCheck className="w-2.5 h-2.5 sm:w-3 sm:h-3 text-green-600" />
                </div>
                <div>
                  <span className="text-xs sm:text-sm font-semibold text-black dark:text-white">
                    Multi-Database Support
                  </span>
                  <p className="text-[11px] sm:text-xs text-gray-600 dark:text-gray-400">
                    MySQL, PostgreSQL, SQLite, and MongoDB support
                  </p>
                </div>
              </li>
              <li className="flex items-start gap-2 sm:gap-2.5 md:gap-3">
                <div className="w-4 h-4 sm:w-4.5 sm:h-4.5 md:w-5 md:h-5 bg-green-100 rounded-full flex items-center justify-center mt-0.5 flex-shrink-0">
                  <FiCheck className="w-2.5 h-2.5 sm:w-3 sm:h-3 text-green-600" />
                </div>
                <div>
                  <span className="text-xs sm:text-sm font-semibold text-black dark:text-white">
                    Powerful CLI Tools
                  </span>
                  <p className="text-[11px] sm:text-xs text-gray-600 dark:text-gray-400">
                    Generate routes, models, migrations, and middleware
                    instantly
                  </p>
                </div>
              </li>
            </ul>
          </div>
          <div>
            <h3 className="text-lg sm:text-xl md:text-2xl font-bold text-black mb-3 sm:mb-4 flex items-center gap-2 dark:text-white">
              <FiTarget className="w-5 h-5 sm:w-6 sm:h-6 text-[#E44F6A]" />
              Perfect For
            </h3>
            <ul className="space-y-2 sm:space-y-2.5 md:space-y-3">
              <li className="flex items-start gap-2 sm:gap-2.5 md:gap-3">
                <div className="w-4 h-4 sm:w-4.5 sm:h-4.5 md:w-5 md:h-5 bg-[#FDF2F4] rounded-full flex items-center justify-center mt-0.5 flex-shrink-0">
                  <FiUsers className="w-2.5 h-2.5 sm:w-3 sm:h-3 text-[#E44F6A]" />
                </div>
                <div>
                  <span className="text-xs sm:text-sm font-semibold text-black dark:text-white">
                    PHP Startups & MVPs
                  </span>
                  <p className="text-[11px] sm:text-xs text-gray-600 dark:text-gray-400">
                    Launch your PHP product faster with rapid development
                  </p>
                </div>
              </li>
              <li className="flex items-start gap-2 sm:gap-2.5 md:gap-3">
                <div className="w-4 h-4 sm:w-4.5 sm:h-4.5 md:w-5 md:h-5 bg-[#FDF2F4] rounded-full flex items-center justify-center mt-0.5 flex-shrink-0">
                  <FiGlobe className="w-2.5 h-2.5 sm:w-3 sm:h-3 text-[#E44F6A]" />
                </div>
                <div>
                  <span className="text-xs sm:text-sm font-semibold text-black dark:text-white">
                    REST APIs
                  </span>
                  <p className="text-[11px] sm:text-xs text-gray-600 dark:text-gray-400">
                    Build robust PHP APIs with class-based handlers
                  </p>
                </div>
              </li>
              <li className="flex items-start gap-2 sm:gap-2.5 md:gap-3">
                <div className="w-4 h-4 sm:w-4.5 sm:h-4.5 md:w-5 md:h-5 bg-[#FDF2F4] rounded-full flex items-center justify-center mt-0.5 flex-shrink-0">
                  <FiDatabase className="w-2.5 h-2.5 sm:w-3 sm:h-3 text-[#E44F6A]" />
                </div>
                <div>
                  <span className="text-xs sm:text-sm font-semibold text-black dark:text-white">
                    Web Applications
                  </span>
                  <p className="text-[11px] sm:text-xs text-gray-600 dark:text-gray-400">
                    Full-stack PHP apps with file-based routing
                  </p>
                </div>
              </li>
              <li className="flex items-start gap-2 sm:gap-2.5 md:gap-3">
                <div className="w-4 h-4 sm:w-4.5 sm:h-4.5 md:w-5 md:h-5 bg-[#FDF2F4] rounded-full flex items-center justify-center mt-0.5 flex-shrink-0">
                  <FiPackage className="w-2.5 h-2.5 sm:w-3 sm:h-3 text-[#E44F6A]" />
                </div>
                <div>
                  <span className="text-xs sm:text-sm font-semibold text-black dark:text-white">
                    Microservices
                  </span>
                  <p className="text-[11px] sm:text-xs text-gray-600 dark:text-gray-400">
                    Lightweight services with minimal overhead
                  </p>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </section>
  );
}

export default WhyApnaPHP;
