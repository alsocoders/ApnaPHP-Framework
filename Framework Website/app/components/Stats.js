"use client";

import {
  FiGithub,
  FiPackage,
  FiUsers,
  FiStar,
  FiCode,
  FiDownload,
} from "react-icons/fi";

const stats = [
  {
    id: 1,
    icon: FiStar,
    number: "v1.0",
    label: "Stable Version",
    description: "Production Ready",
  },
  {
    id: 2,
    icon: FiPackage,
    number: "4",
    label: "Database Drivers",
    description: "Multi-DB Support",
  },
  {
    id: 3,
    icon: FiCode,
    number: "30+",
    label: "Validation Rules",
    description: "Built-in Validators",
  },
  {
    id: 4,
    icon: FiUsers,
    number: "100+",
    label: "CLI Commands",
    description: "Developer Tools",
  },
  {
    id: 5,
    icon: FiGithub,
    number: "100%",
    label: "Open Source",
    description: "MIT Licensed",
  },
  {
    id: 6,
    icon: FiDownload,
    number: "Zero",
    label: "Configuration",
    description: "Just Works",
  },
];

const Stats = () => {
  return (
    <section className="py-8 xs:py-10 sm:py-12 md:py-16 bg-gradient-to-br from-[#E44F6A] to-[#C73E58] relative overflow-hidden dark:from-gray-800 dark:to-gray-900">
      {/* Background Pattern */}
      <div className="absolute inset-0 opacity-5">
        <div
          className="absolute inset-0"
          style={{
            backgroundImage: `url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E")`,
          }}
        ></div>
      </div>

      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div className="text-center mb-6 xs:mb-7 sm:mb-8 md:mb-10">
          <div className="inline-block bg-white/20 backdrop-blur-sm text-white rounded-full px-2 xs:px-2.5 sm:px-3 py-0.5 xs:py-0.5 sm:py-1 text-[10px] xs:text-[11px] sm:text-xs font-bold uppercase tracking-wider mb-2 xs:mb-2.5 sm:mb-3 border border-white/30">
            By The Numbers
          </div>
          <h2 className="text-xl xs:text-2xl sm:text-3xl font-extrabold text-white mb-2 xs:mb-2.5 sm:mb-3 leading-tight tracking-tight">
            Trusted by Developers Worldwide
          </h2>
          <p className="text-xs xs:text-xs sm:text-sm text-white/90 max-w-2xl mx-auto px-4">
            Join the growing community of developers building amazing PHP
            applications
          </p>
        </div>

        <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-2 xs:gap-3 sm:gap-4 md:gap-6">
          {stats.map((stat) => {
            const IconComponent = stat.icon;
            return (
              <div
                key={stat.id}
                className="group bg-white/0 backdrop-blur-sm border border-white/10 rounded-lg xs:rounded-xl p-2.5 xs:p-3 sm:p-4 text-center hover:bg-white/5 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:border-white/40"
              >
                <div className="w-9 h-9 xs:w-10 xs:h-10 sm:w-12 sm:h-12 bg-[#FDF2F4] rounded-lg xs:rounded-xl flex items-center justify-center mx-auto mb-2 xs:mb-2.5 sm:mb-3 group-hover:scale-110 group-hover:bg-white transition-all duration-300">
                  <IconComponent className="w-4.5 h-4.5 xs:w-5 xs:h-5 sm:w-6 sm:h-6 text-[#E44F6A]" />
                </div>
                <div className="text-lg xs:text-xl sm:text-2xl md:text-3xl font-bold text-white mb-0.5 xs:mb-0.5 sm:mb-1">
                  {stat.number}
                </div>
                <div className="text-[10px] xs:text-[11px] sm:text-xs md:text-sm font-semibold text-white mb-0.5">
                  {stat.label}
                </div>
                <div className="text-[9px] xs:text-[10px] sm:text-[10px] md:text-xs text-white/70">
                  {stat.description}
                </div>
              </div>
            );
          })}
        </div>

        <div className="mt-6 xs:mt-7 sm:mt-8 md:mt-10 flex flex-col sm:flex-row items-center justify-center gap-2 xs:gap-2.5 sm:gap-3">
          <a
            href="https://github.com/alsocoders/ApnaPHP"
            target="_blank"
            rel="noopener noreferrer"
            className="inline-flex items-center gap-1.5 xs:gap-2 px-4 xs:px-5 sm:px-6 py-1.5 xs:py-2 bg-white text-[#E44F6A] rounded-lg text-xs xs:text-xs sm:text-sm font-semibold hover:bg-gray-100 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105 w-full sm:w-auto justify-center"
          >
            <FiGithub className="w-3.5 h-3.5 xs:w-4 xs:h-4" />
            Star on GitHub
          </a>
          <a
            href="https://packagist.org/packages/alsocoder/apnaphp"
            target="_blank"
            rel="noopener noreferrer"
            className="inline-flex items-center gap-1.5 xs:gap-2 px-4 xs:px-5 sm:px-6 py-1.5 xs:py-2 bg-white/10 backdrop-blur-sm text-white border border-white/30 rounded-lg text-xs xs:text-xs sm:text-sm font-semibold hover:bg-white/20 transition-all duration-300 w-full sm:w-auto justify-center"
          >
            <FiPackage className="w-3.5 h-3.5 xs:w-4 xs:h-4" />
            View on Packagist
          </a>
        </div>
      </div>
    </section>
  );
};

export default Stats;
