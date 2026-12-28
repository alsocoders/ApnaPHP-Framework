"use client";

const testimonials = [
  {
    id: 1,
    name: "Alex Kumar",
    designation: "Full Stack Developer",
    company: "Tech Innovations Inc",
    testimonial:
      "ApnaPHP has completely transformed how I build PHP applications. The file-based routing is intuitive, and the Laravel-like ORM makes database operations a breeze. Highly recommended!",
    avatar: "AK",
  },
  {
    id: 2,
    name: "Sarah Williams",
    designation: "Backend Engineer",
    company: "StartupHub",
    testimonial:
      "The Next.js-inspired routing in ApnaPHP is brilliant! I can now build PHP APIs faster than ever. The automatic migrations and validation system are game-changers for rapid development.",
    avatar: "SW",
  },
  {
    id: 3,
    name: "Michael Chen",
    designation: "Lead Developer",
    company: "Digital Solutions Ltd",
    testimonial:
      "ApnaPHP's middleware system and error handling are top-notch. The framework is lightweight yet powerful, perfect for both small projects and enterprise applications.",
    avatar: "MC",
  },
  {
    id: 4,
    name: "Priya Sharma",
    designation: "Software Architect",
    company: "CloudTech Systems",
    testimonial:
      "The zero-configuration approach and built-in CLI tools make ApnaPHP incredibly developer-friendly. I've migrated three projects already, and the results are amazing!",
    avatar: "PS",
  },
  {
    id: 5,
    name: "David Martinez",
    designation: "PHP Developer",
    company: "WebCraft Agency",
    testimonial:
      "ApnaPHP brings modern development practices to PHP. The file upload system, validation, and beautiful error pages save hours of development time. Best PHP framework I've used!",
    avatar: "DM",
  },
  {
    id: 6,
    name: "Emily Johnson",
    designation: "Technical Lead",
    company: "E-commerce Solutions",
    testimonial:
      "The multi-database support and clean syntax make ApnaPHP perfect for complex applications. Our team productivity has increased significantly since switching to ApnaPHP.",
    avatar: "EJ",
  },
];

const TestimonialCard = ({ testimonial }) => (
  <div className="min-w-[280px] xs:min-w-[300px] sm:min-w-80 md:min-w-96 max-w-sm bg-white rounded-lg sm:rounded-xl p-4 xs:p-5 sm:p-6 border border-gray-200 dark:bg-gray-800 dark:border-gray-700">
    <div className="flex items-center justify-between">
      <div className="flex items-center gap-2 xs:gap-3 sm:gap-4">
        <div className="w-10 h-10 xs:w-11 xs:h-11 sm:w-12 sm:h-12 rounded-full bg-[#E44F6A] flex items-center justify-center text-white text-sm xs:text-base sm:text-lg font-medium flex-shrink-0">
          {testimonial.avatar}
        </div>
        <div className="min-w-0">
          <p className="text-sm xs:text-base sm:text-lg font-semibold text-gray-900 dark:text-white truncate">
            {testimonial.name}
          </p>
          <p className="text-xs xs:text-xs sm:text-sm text-gray-500 dark:text-gray-400 truncate">
            {testimonial.designation}
          </p>
          <p className="text-[10px] xs:text-[11px] sm:text-xs text-gray-600 dark:text-gray-500 truncate">
            {testimonial.company}
          </p>
        </div>
      </div>
      <a
        href="https://github.com/alsocoders/ApnaPHP"
        target="_blank"
        rel="noopener noreferrer"
        className="text-gray-400 hover:text-[#E44F6A] transition-colors flex-shrink-0"
      >
        <svg
          className="w-4 h-4 xs:w-4.5 xs:h-4.5 sm:w-5 sm:h-5"
          fill="currentColor"
          viewBox="0 0 24 24"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z" />
        </svg>
      </a>
    </div>
    <p className="mt-3 xs:mt-4 sm:mt-5 text-gray-700 text-xs xs:text-xs sm:text-sm leading-relaxed dark:text-gray-300">
      {testimonial.testimonial}
    </p>
  </div>
);

const Testimonials = () => {
  return (
    <section
      id="testimonials"
      className="py-8 xs:py-10 sm:py-12 pt-0 bg-gray-50 dark:bg-gray-900"
    >
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="text-center mb-6 xs:mb-7 sm:mb-8">
          <div className="inline-block bg-gray-100 border border-gray-200 rounded-xl sm:rounded-2xl px-2 xs:px-2.5 sm:px-3 py-0.5 xs:py-0.5 sm:py-1 text-[10px] xs:text-[11px] sm:text-xs text-gray-600 font-semibold uppercase tracking-wider mb-2 xs:mb-2.5 sm:mb-3 dark:bg-gray-800 dark:border-gray-700 dark:text-white">
            Testimonials
          </div>
          <h2 className="text-xl xs:text-2xl sm:text-3xl font-extrabold text-black mb-2 xs:mb-2.5 sm:mb-3 leading-tight tracking-tight dark:text-white">
            What Developers Say
          </h2>
          <p className="text-xs xs:text-xs sm:text-sm text-gray-600 max-w-lg mx-auto px-4 dark:text-gray-400">
            Real stories from developers who have built amazing applications
            with ApnaPHP
          </p>
        </div>

        <div className="relative">
          {/* Gradient Overlays */}
          <div className="z-10 absolute left-0 inset-y-0 w-[15%] bg-gradient-to-r from-gray-50 to-transparent dark:from-gray-900 pointer-events-none" />
          <div className="z-10 absolute right-0 inset-y-0 w-[15%] bg-gradient-to-l from-gray-50 to-transparent dark:from-gray-900 pointer-events-none" />

          {/* First Marquee Row - Left to Right */}
          <div className="overflow-hidden [--duration:10s] marquee-container">
            <div className="flex animate-marquee [--gap:1rem] gap-[var(--gap)]">
              {[...Array(3)].map((_, i) => (
                <div key={i} className="flex shrink-0 gap-[var(--gap)]">
                  {testimonials.map((testimonial) => (
                    <TestimonialCard
                      key={`row1-${i}-${testimonial.id}`}
                      testimonial={testimonial}
                    />
                  ))}
                </div>
              ))}
            </div>
          </div>

          {/* Second Marquee Row - Right to Left */}
          <div className="overflow-hidden mt-4 [--duration:10s] marquee-container">
            <div className="flex animate-marquee-reverse [--gap:1rem] gap-[var(--gap)]">
              {[...Array(3)].map((_, i) => (
                <div key={i} className="flex shrink-0 gap-[var(--gap)]">
                  {testimonials.map((testimonial) => (
                    <TestimonialCard
                      key={`row2-${i}-${testimonial.id}`}
                      testimonial={testimonial}
                    />
                  ))}
                </div>
              ))}
            </div>
          </div>
        </div>
      </div>

      <style jsx>{`
        @keyframes marquee {
          0% {
            transform: translateX(0%);
          }
          100% {
            transform: translateX(-50%);
          }
        }
        @keyframes marquee-reverse {
          0% {
            transform: translateX(-50%);
          }
          100% {
            transform: translateX(0%);
          }
        }
        .animate-marquee {
          animation: marquee var(--duration) linear infinite;
        }
        .animate-marquee-reverse {
          animation: marquee-reverse var(--duration) linear infinite;
        }
        .marquee-container:hover .animate-marquee,
        .marquee-container:hover .animate-marquee-reverse {
          animation-play-state: paused;
        }
      `}</style>
    </section>
  );
};

export default Testimonials;
