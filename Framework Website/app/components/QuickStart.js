import { FiCheckCircle } from "react-icons/fi";

function QuickStart() {
  const steps = [
    {
      number: "1",
      title: "Install Dependencies",
      desc: "Install the framework using Composer",
      code: "composer install",
    },
    {
      number: "2",
      title: "Create Your First Route",
      desc: "Generate a new page or API endpoint",
      code: "php apna make:route about",
    },
    {
      number: "3",
      title: "Start Development Server",
      desc: "Run the built-in ApnaPHP server",
      code: "php apna serve",
    },
  ];
  return (
    <section className="mb-16 max-w-7xl mx-auto" id="getting-started">
      <div className="text-center mb-6 sm:mb-8">
        <div className="inline-block bg-gray-100 border border-gray-200 rounded-2xl px-3 py-1 text-xs text-gray-600 font-semibold uppercase tracking-wider mb-2 dark:bg-gray-800 dark:border-gray-700 dark:text-white">
          Quick Start
        </div>
        <h2 className="text-2xl sm:text-3xl font-extrabold text-black mb-2 leading-tight tracking-tight dark:text-white">
          Get Started in Minutes
        </h2>
        <p className="text-sm text-gray-600 max-w-xl mx-auto dark:text-gray-400">
          Three simple steps to launch your application
        </p>
      </div>

      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5 md:gap-6">
        {steps.map((step, index) => (
          <div
            key={index}
            className="relative bg-white border border-gray-200 rounded-lg sm:rounded-xl p-4 sm:p-5 md:p-6 hover:border-[#E44F6A] hover:shadow-lg transition-all duration-300 dark:bg-gray-800 dark:border-gray-700"
          >
            {/* Step Number */}
            <div className="inline-flex items-center justify-center w-8 h-8 sm:w-9 sm:h-9 md:w-10 md:h-10 bg-[#E44F6A] text-white rounded-lg font-bold text-sm sm:text-base mb-3 sm:mb-4">
              {step.number}
            </div>

            <h3 className="text-base sm:text-lg font-bold text-black mb-1.5 sm:mb-2 dark:text-white">
              {step.title}
            </h3>
            <p className="text-xs sm:text-sm text-gray-600 leading-relaxed mb-3 sm:mb-4 dark:text-gray-400">
              {step.desc}
            </p>
            <div className="bg-gray-900 rounded-md sm:rounded-lg p-3 sm:p-4 font-mono text-xs sm:text-sm text-green-400 overflow-x-auto">
              $ {step.code}
            </div>
          </div>
        ))}
      </div>

      {/* Success Message */}
      <div className="mt-6 sm:mt-8">
        <div className="bg-gradient-to-r from-[#E44F6A] to-[#C73E58] rounded-lg sm:rounded-xl p-6 sm:p-8 text-center">
          <div className="flex items-center justify-center gap-2 sm:gap-3 mb-2 sm:mb-3">
            <FiCheckCircle className="w-5 h-5 sm:w-6 sm:h-6 text-white" />
            <h3 className="text-lg sm:text-xl font-bold text-white">
              Ready to build amazing things!
            </h3>
          </div>
          <p className="text-sm sm:text-base text-white/90 mb-4 sm:mb-5">
            Your application is running at{" "}
            <code className="bg-white/20 px-2 sm:px-3 py-0.5 sm:py-1 rounded text-xs sm:text-sm">
              http://localhost:3000
            </code>
          </p>
          <a
            href="https://docs.apnaphp.com"
            className="inline-flex items-center gap-2 px-5 sm:px-6 py-2 sm:py-2.5 bg-white text-[#E44F6A] rounded-lg text-sm sm:text-base font-semibold hover:bg-gray-100 transition-all duration-300 shadow-lg"
          >
            View Documentation →
          </a>
        </div>
      </div>
    </section>
  );
}

export default QuickStart;
