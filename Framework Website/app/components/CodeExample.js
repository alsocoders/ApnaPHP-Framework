function CodeExample() {
  return (
    <section className="mb-16">
      <div className="bg-gradient-to-br from-[#E44F6A] to-[#C73E58] rounded-xl sm:rounded-2xl p-6 sm:p-8 md:p-10 text-white dark:from-gray-700 dark:to-gray-800">
        <div className="grid md:grid-cols-2 gap-6 sm:gap-8 md:gap-10 items-center">
          <div>
            <div className="inline-block bg-white/20 text-white rounded-full px-2.5 py-1 text-xs font-semibold mb-3 sm:mb-4">
              ✨ Code Example
            </div>
            <h3 className="text-2xl sm:text-3xl md:text-4xl font-bold mb-3 sm:mb-4 dark:text-white">
              Simple. Powerful. Elegant.
            </h3>
            <p className="text-sm sm:text-base opacity-90 leading-relaxed mb-5 sm:mb-6 dark:text-gray-400 dark:opacity-100">
              Create a complete API endpoint in seconds with clean, readable
              code that just works. No configuration needed.
            </p>

            <div className="space-y-2.5 sm:space-y-3 mb-5 sm:mb-6">
              <div className="flex items-start gap-2 sm:gap-3">
                <div className="w-5 h-5 sm:w-6 sm:h-6 bg-white/20 rounded-md sm:rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                  <svg
                    className="w-3 h-3 sm:w-4 sm:h-4 text-white"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      strokeLinecap="round"
                      strokeLinejoin="round"
                      strokeWidth={2}
                      d="M5 13l4 4L19 7"
                    />
                  </svg>
                </div>
                <div>
                  <h4 className="text-white font-semibold text-xs sm:text-sm mb-0.5 sm:mb-1">
                    File-Based Routing
                  </h4>
                  <p className="text-white/80 text-[11px] sm:text-xs leading-relaxed">
                    Create routes by adding files. No configuration required.
                  </p>
                </div>
              </div>

              <div className="flex items-start gap-2 sm:gap-3">
                <div className="w-5 h-5 sm:w-6 sm:h-6 bg-white/20 rounded-md sm:rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                  <svg
                    className="w-3 h-3 sm:w-4 sm:h-4 text-white"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      strokeLinecap="round"
                      strokeLinejoin="round"
                      strokeWidth={2}
                      d="M5 13l4 4L19 7"
                    />
                  </svg>
                </div>
                <div>
                  <h4 className="text-white font-semibold text-xs sm:text-sm mb-0.5 sm:mb-1">
                    Clean Syntax
                  </h4>
                  <p className="text-white/80 text-[11px] sm:text-xs leading-relaxed">
                    Write beautiful, maintainable code with intuitive APIs.
                  </p>
                </div>
              </div>

              <div className="flex items-start gap-2 sm:gap-3">
                <div className="w-5 h-5 sm:w-6 sm:h-6 bg-white/20 rounded-md sm:rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                  <svg
                    className="w-3 h-3 sm:w-4 sm:h-4 text-white"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      strokeLinecap="round"
                      strokeLinejoin="round"
                      strokeWidth={2}
                      d="M5 13l4 4L19 7"
                    />
                  </svg>
                </div>
                <div>
                  <h4 className="text-white font-semibold text-xs sm:text-sm mb-0.5 sm:mb-1">
                    Instant Results
                  </h4>
                  <p className="text-white/80 text-[11px] sm:text-xs leading-relaxed">
                    See your changes instantly with built-in dev server.
                  </p>
                </div>
              </div>
            </div>

            <a
              href="https://docs.apnaphp.com"
              className="inline-flex items-center gap-2 px-5 sm:px-6 py-2 sm:py-2.5 bg-white text-[#E44F6A] rounded-lg text-xs sm:text-sm font-semibold hover:bg-gray-100 transition-all duration-300 shadow-lg"
            >
              View Full Documentation →
            </a>
          </div>
          <div className="bg-gray-900 rounded-lg sm:rounded-xl p-4 sm:p-6 shadow-2xl overflow-hidden">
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
              <span className="text-white">ApnaPHP\Routing\Request</span>;{"\n"}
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
              <span className="text-green-400">
                &apos;success&apos;
              </span> =&gt; <span className="text-orange-400">true</span>,{"\n"}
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
    </section>
  );
}

export default CodeExample;
