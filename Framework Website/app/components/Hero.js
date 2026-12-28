"use client";
import { useEffect, useState } from "react";

function Hero() {
  const [isDarkMode, setIsDarkMode] = useState(true);

  useEffect(() => {
    document.documentElement.classList.toggle("dark", isDarkMode);
  }, [isDarkMode]);
  return (
    <section
      className={`py-12 md:py-16 transition-colors duration-300 bg-gradient-to-b from-gray-50 to-white dark:from-gray-900 dark:to-gray-950`}
    >
      <div className="max-w-7xl mx-auto px-4 sm:px-6">
        <div className="grid lg:grid-cols-2 gap-8 lg:gap-12 items-center">
          {/* Left Content */}
          <div className="text-left lg:order-1 order-1">
            <div
              onClick={() => setIsDarkMode(!isDarkMode)}
              className="inline-block bg-gray-100 text-black rounded-full px-2.5 py-1 text-xs font-semibold mb-3 cursor-pointer hover:bg-gray-200 transition-colors dark:bg-gray-800 dark:text-white dark:hover:bg-gray-700"
            >
              🚀 Version 1.0.0 Now Available
            </div>

            {/* eslint-disable-next-line @next/next/no-img-element */}
            <img
              src="/apnaphp.png"
              alt="ApnaPHP"
              className={`w-32 sm:w-40 md:w-45 h-auto mb-3 transition-all duration-300 dark:invert`}
            />

            <h1
              className={`text-3xl sm:text-4xl md:text-5xl lg:text-5xl xl:text-6xl font-semibold mb-4 leading-tight tracking-tight transition-colors duration-300 text-black dark:text-white`}
            >
              The Modern PHP
              <br />
              <span className="bg-gradient-to-r from-[#E44F6A] to-[#C73E58] bg-clip-text text-transparent">
                Framework
              </span>
            </h1>

            <p
              className={`text-base sm:text-lg mb-6 sm:mb-8 leading-relaxed transition-colors duration-300 text-gray-600 dark:text-gray-400`}
            >
              Build blazing fast web applications with Next.js inspired
              file-based routing, powerful validation, and Laravel-like elegance
              - all in pure PHP
            </p>

            <div className="flex flex-col sm:flex-row gap-3 mb-6 sm:mb-10">
              <a
                href="#getting-started"
                className="inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-[#E44F6A] text-white rounded-lg text-sm font-semibold hover:bg-[#C73E58] transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lg"
              >
                Get Started →
              </a>
              <a
                href="https://docs.apnaphp.com"
                className="inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-transparent text-black border border-gray-300 rounded-lg text-sm font-semibold hover:border-black hover:bg-gray-50 transition-all duration-300 dark:text-white dark:border-gray-700 dark:hover:border-white dark:hover:bg-gray-800"
              >
                View Documentation
              </a>
            </div>
          </div>

          {/* Right Content - Code Preview */}
          <div className="lg:order-2 order-2">
            <div className="bg-gray-900 rounded-md sm:rounded-lg md:rounded-xl p-2 xs:p-3 sm:p-4 md:p-6 shadow-2xl overflow-hidden">
              <div className="flex items-center gap-1 xs:gap-1.5 sm:gap-2 mb-2 xs:mb-3 sm:mb-4">
                <div className="flex gap-1 xs:gap-1.5 sm:gap-2">
                  <div className="w-2 h-2 xs:w-2.5 xs:h-2.5 sm:w-3 sm:h-3 bg-red-500 rounded-full"></div>
                  <div className="w-2 h-2 xs:w-2.5 xs:h-2.5 sm:w-3 sm:h-3 bg-yellow-500 rounded-full"></div>
                  <div className="w-2 h-2 xs:w-2.5 xs:h-2.5 sm:w-3 sm:h-3 bg-green-500 rounded-full"></div>
                </div>
                <span className="text-gray-400 text-[10px] xs:text-xs sm:text-sm truncate">
                  route.apna.php
                </span>
              </div>
              <pre className="text-[10px] xs:text-xs sm:text-sm text-gray-300 font-mono leading-tight xs:leading-relaxed sm:leading-loose overflow-x-auto">
                <span className="text-gray-500">&lt;?php</span>
                {"\n"}
                <span className="text-blue-400">namespace</span>{" "}
                <span className="text-white">App\Api\Users</span>;{"\n"}
                {"\n"}
                <span className="text-blue-400">use</span>{" "}
                <span className="text-white">ApnaPHP\Routing\Request</span>;
                {"\n"}
                <span className="text-blue-400">use</span>{" "}
                <span className="text-white">ApnaPHP\Routing\Response</span>;
                {"\n"}
                <span className="text-blue-400">use</span>{" "}
                <span className="text-white">App\Models\User</span>;{"\n"}
                {"\n"}
                <span className="text-yellow-400">class</span>{" "}
                <span className="text-white">UsersHandler</span> {"{"}
                {"\n"}
                {"    "}
                <span className="text-yellow-400">public function</span>{" "}
                <span className="text-white">GET</span>(
                <span className="text-blue-400">Request</span>{" "}
                <span className="text-purple-400">$request</span>) {"{"}
                {"\n"}
                {"        "}
                <span className="text-yellow-400">return</span>{" "}
                <span className="text-white">Response</span>::
                <span className="text-white">json</span>([{"\n"}
                {"            "}
                <span className="text-green-400">&apos;success&apos;</span>{" "}
                =&gt; <span className="text-orange-400">true</span>,{"\n"}
                {"            "}
                <span className="text-green-400">
                  &apos;users&apos;
                </span> =&gt; <span className="text-white">User</span>::
                <span className="text-white">all</span>(){"\n"}
                {"        "}]);{"\n"}
                {"    "}
                {"}"}
                {"\n"}
                {"}"}
              </pre>
            </div>
          </div>
        </div>

        <div className="flex flex-row gap-3 xs:gap-4 sm:gap-6 md:gap-8 lg:gap-12 justify-center pt-6 sm:pt-8 mt-6 sm:mt-8 border-t border-gray-200 max-w-xl mx-auto dark:border-gray-700">
          <div className="text-center flex-1">
            <div className="text-xl xs:text-2xl sm:text-3xl md:text-3xl font-bold text-black mb-0.5 xs:mb-1 dark:text-white">
              30+
            </div>
            <div className="text-[9px] xs:text-[10px] sm:text-xs text-gray-600 font-medium dark:text-gray-400">
              Validation Rules
            </div>
          </div>
          <div className="text-center flex-1">
            <div className="text-xl xs:text-2xl sm:text-3xl md:text-3xl font-bold text-black mb-0.5 xs:mb-1 dark:text-white">
              Zero
            </div>
            <div className="text-[9px] xs:text-[10px] sm:text-xs text-gray-600 font-medium dark:text-gray-400">
              Config Required
            </div>
          </div>
          <div className="text-center flex-1">
            <div className="text-xl xs:text-2xl sm:text-3xl md:text-3xl font-bold text-black mb-0.5 xs:mb-1 dark:text-white">
              100%
            </div>
            <div className="text-[9px] xs:text-[10px] sm:text-xs text-gray-600 font-medium dark:text-gray-400">
              PHP Native
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}

export default Hero;
