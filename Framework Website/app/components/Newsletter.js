"use client";

import { useState } from "react";
import {
  FiMail,
  FiSend,
  FiCheck,
  FiGithub,
  FiTwitter,
  FiMessageCircle,
  FiInstagram,
} from "react-icons/fi";

const Newsletter = () => {
  const [email, setEmail] = useState("");
  const [status, setStatus] = useState("idle"); // idle, loading, success, error

  const handleSubmit = (e) => {
    e.preventDefault();
    setStatus("loading");

    // Simulate API call
    setTimeout(() => {
      setStatus("success");
      setEmail("");
      setTimeout(() => setStatus("idle"), 3000);
    }, 1000);
  };

  return (
    <section className="py-8 xs:py-10 sm:py-12 bg-white dark:bg-gray-900">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="grid lg:grid-cols-2 gap-6 xs:gap-7 sm:gap-8">
          {/* Left: Newsletter */}
          <div className="lg:sticky lg:top-20 lg:self-start">
            <div className="bg-gradient-to-br from-gray-50 to-gray-100 border border-gray-200 rounded-lg xs:rounded-xl p-4 xs:p-5 sm:p-6 md:p-8 text-center dark:from-gray-800 dark:to-gray-900 dark:border-gray-700">
              <div className="inline-flex items-center justify-center w-10 h-10 xs:w-11 xs:h-11 sm:w-12 sm:h-12 bg-[#E44F6A] rounded-lg xs:rounded-xl mb-3 xs:mb-3.5 sm:mb-4">
                <FiMail className="w-5 h-5 xs:w-5.5 xs:h-5.5 sm:w-6 sm:h-6 text-white" />
              </div>

              <h2 className="text-xl xs:text-2xl sm:text-3xl font-extrabold text-black mb-1.5 xs:mb-2 dark:text-white">
                Stay Updated
              </h2>
              <p className="text-xs xs:text-xs sm:text-sm text-gray-600 mb-4 xs:mb-5 sm:mb-6 max-w-xl mx-auto dark:text-gray-400">
                Get the latest updates, tutorials, and news about ApnaPHP
              </p>

              <form onSubmit={handleSubmit} className="max-w-md mx-auto">
                <div className="flex flex-col sm:flex-row gap-1.5 xs:gap-2">
                  <div className="flex-1 relative">
                    <FiMail className="absolute left-2.5 xs:left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 xs:w-4 xs:h-4 text-gray-400 z-10 pointer-events-none" />
                    <input
                      type="email"
                      value={email}
                      onChange={(e) => setEmail(e.target.value)}
                      placeholder="Enter your email"
                      required
                      disabled={status === "loading" || status === "success"}
                      className="w-full pl-9 xs:pl-10 pr-2.5 xs:pr-3 py-1.5 xs:py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#E44F6A] focus:border-transparent transition-all text-xs xs:text-xs sm:text-sm dark:bg-gray-800 dark:border-gray-600 dark:text-white disabled:opacity-50 disabled:cursor-not-allowed"
                    />
                  </div>
                  <button
                    type="submit"
                    disabled={status === "loading" || status === "success"}
                    className="inline-flex items-center justify-center gap-1.5 xs:gap-2 px-4 xs:px-5 py-1.5 xs:py-2 bg-[#E44F6A] text-white rounded-lg text-xs xs:text-xs sm:text-sm font-semibold hover:bg-[#C73E58] transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed whitespace-nowrap"
                  >
                    {status === "loading" ? (
                      <>
                        <div className="w-3.5 h-3.5 xs:w-4 xs:h-4 border-2 border-white/30 border-t-white rounded-full animate-spin" />
                        Subscribing...
                      </>
                    ) : status === "success" ? (
                      <>
                        <FiCheck className="w-3.5 h-3.5 xs:w-4 xs:h-4" />
                        Subscribed!
                      </>
                    ) : (
                      <>
                        <FiSend className="w-3.5 h-3.5 xs:w-4 xs:h-4" />
                        Subscribe
                      </>
                    )}
                  </button>
                </div>
                {status === "success" && (
                  <p className="mt-2 xs:mt-2.5 sm:mt-3 text-[10px] xs:text-[11px] sm:text-xs text-green-600 dark:text-green-400">
                    ✓ Thank you for subscribing! Check your email.
                  </p>
                )}
              </form>

              <div className="mt-4 xs:mt-5 sm:mt-6 flex flex-wrap items-center justify-center gap-2.5 xs:gap-3 sm:gap-4 text-[10px] xs:text-[11px] sm:text-xs text-gray-500 dark:text-gray-400">
                <div className="flex items-center gap-1 xs:gap-1.5">
                  <FiCheck className="w-3 h-3 xs:w-3.5 xs:h-3.5 text-green-500" />
                  <span>Weekly updates</span>
                </div>
                <div className="flex items-center gap-1 xs:gap-1.5">
                  <FiCheck className="w-3 h-3 xs:w-3.5 xs:h-3.5 text-green-500" />
                  <span>No spam</span>
                </div>
                <div className="flex items-center gap-1 xs:gap-1.5">
                  <FiCheck className="w-3 h-3 xs:w-3.5 xs:h-3.5 text-green-500" />
                  <span>Unsubscribe anytime</span>
                </div>
              </div>
            </div>
          </div>

          {/* Right: Social Links */}
          <div className="text-center lg:text-left">
            <h2 className="text-xl xs:text-2xl sm:text-3xl font-extrabold text-black mb-2 xs:mb-2.5 sm:mb-3 dark:text-white">
              Join Our Community
            </h2>
            <p className="text-xs xs:text-xs sm:text-sm text-gray-600 mb-5 xs:mb-6 sm:mb-8 dark:text-gray-400">
              Connect with us on social media and be part of the ApnaPHP
              community
            </p>

            <div className="space-y-2.5 xs:space-y-3 sm:space-y-4">
              {/* GitHub */}
              <a
                href="https://github.com/alsocoders/ApnaPHP"
                target="_blank"
                rel="noopener noreferrer"
                className="group flex items-center gap-2.5 xs:gap-3 sm:gap-4 p-3 xs:p-3.5 sm:p-4 bg-gray-50 border border-gray-200 rounded-lg xs:rounded-xl hover:border-[#E44F6A] hover:bg-[#FDF2F4] transition-all duration-300 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700"
              >
                <div className="w-10 h-10 xs:w-11 xs:h-11 sm:w-12 sm:h-12 bg-gray-900 rounded-lg xs:rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300 dark:bg-white flex-shrink-0">
                  <FiGithub className="w-5 h-5 xs:w-5.5 xs:h-5.5 sm:w-6 sm:h-6 text-white dark:text-gray-900" />
                </div>
                <div className="text-left flex-1 min-w-0">
                  <h3 className="text-sm xs:text-sm sm:text-base font-bold text-gray-900 mb-0.5 dark:text-white">
                    GitHub
                  </h3>
                  <p className="text-[10px] xs:text-[11px] sm:text-xs text-gray-600 dark:text-gray-400">
                    Star the repository, contribute, report issues
                  </p>
                </div>
                <div className="text-gray-400 group-hover:text-[#E44F6A] transition-colors flex-shrink-0">
                  <svg
                    className="w-4 h-4 xs:w-4.5 xs:h-4.5 sm:w-5 sm:h-5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      strokeLinecap="round"
                      strokeLinejoin="round"
                      strokeWidth={2}
                      d="M9 5l7 7-7 7"
                    />
                  </svg>
                </div>
              </a>

              {/* Twitter */}
              <a
                href="#"
                target="_blank"
                rel="noopener noreferrer"
                className="group flex items-center gap-2.5 xs:gap-3 sm:gap-4 p-3 xs:p-3.5 sm:p-4 bg-gray-50 border border-gray-200 rounded-lg xs:rounded-xl hover:border-[#1DA1F2] hover:bg-blue-50 transition-all duration-300 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700"
              >
                <div className="w-10 h-10 xs:w-11 xs:h-11 sm:w-12 sm:h-12 bg-[#1DA1F2] rounded-lg xs:rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300 flex-shrink-0">
                  <FiTwitter className="w-5 h-5 xs:w-5.5 xs:h-5.5 sm:w-6 sm:h-6 text-white" />
                </div>
                <div className="text-left flex-1 min-w-0">
                  <h3 className="text-sm xs:text-sm sm:text-base font-bold text-gray-900 mb-0.5 dark:text-white">
                    Twitter
                  </h3>
                  <p className="text-[10px] xs:text-[11px] sm:text-xs text-gray-600 dark:text-gray-400">
                    Follow for updates, tips, and announcements
                  </p>
                </div>
                <div className="text-gray-400 group-hover:text-[#1DA1F2] transition-colors flex-shrink-0">
                  <svg
                    className="w-4 h-4 xs:w-4.5 xs:h-4.5 sm:w-5 sm:h-5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      strokeLinecap="round"
                      strokeLinejoin="round"
                      strokeWidth={2}
                      d="M9 5l7 7-7 7"
                    />
                  </svg>
                </div>
              </a>

              {/* Discord */}
              <a
                href="#"
                target="_blank"
                rel="noopener noreferrer"
                className="group flex items-center gap-2.5 xs:gap-3 sm:gap-4 p-3 xs:p-3.5 sm:p-4 bg-gray-50 border border-gray-200 rounded-lg xs:rounded-xl hover:border-[#5865F2] hover:bg-indigo-50 transition-all duration-300 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700"
              >
                <div className="w-10 h-10 xs:w-11 xs:h-11 sm:w-12 sm:h-12 bg-[#5865F2] rounded-lg xs:rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300 flex-shrink-0">
                  <FiMessageCircle className="w-5 h-5 xs:w-5.5 xs:h-5.5 sm:w-6 sm:h-6 text-white" />
                </div>
                <div className="text-left flex-1 min-w-0">
                  <h3 className="text-sm xs:text-sm sm:text-base font-bold text-gray-900 mb-0.5 dark:text-white">
                    Discord
                  </h3>
                  <p className="text-[10px] xs:text-[11px] sm:text-xs text-gray-600 dark:text-gray-400">
                    Join our community for help and discussions
                  </p>
                </div>
                <div className="text-gray-400 group-hover:text-[#5865F2] transition-colors flex-shrink-0">
                  <svg
                    className="w-4 h-4 xs:w-4.5 xs:h-4.5 sm:w-5 sm:h-5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      strokeLinecap="round"
                      strokeLinejoin="round"
                      strokeWidth={2}
                      d="M9 5l7 7-7 7"
                    />
                  </svg>
                </div>
              </a>

              {/* Discussions */}
              <a
                href="https://github.com/alsocoders/ApnaPHP/discussions"
                target="_blank"
                rel="noopener noreferrer"
                className="group flex items-center gap-2.5 xs:gap-3 sm:gap-4 p-3 xs:p-3.5 sm:p-4 bg-gray-50 border border-gray-200 rounded-lg xs:rounded-xl hover:border-[#E44F6A] hover:bg-[#FDF2F4] transition-all duration-300 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700"
              >
                <div className="w-10 h-10 xs:w-11 xs:h-11 sm:w-12 sm:h-12 bg-[#E44F6A] rounded-lg xs:rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300 flex-shrink-0">
                  <FiMessageCircle className="w-5 h-5 xs:w-5.5 xs:h-5.5 sm:w-6 sm:h-6 text-white" />
                </div>
                <div className="text-left flex-1 min-w-0">
                  <h3 className="text-sm xs:text-sm sm:text-base font-bold text-gray-900 mb-0.5 dark:text-white">
                    Discussions
                  </h3>
                  <p className="text-[10px] xs:text-[11px] sm:text-xs text-gray-600 dark:text-gray-400">
                    Ask questions, share ideas, get help
                  </p>
                </div>
                <div className="text-gray-400 group-hover:text-[#E44F6A] transition-colors flex-shrink-0">
                  <svg
                    className="w-4 h-4 xs:w-4.5 xs:h-4.5 sm:w-5 sm:h-5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      strokeLinecap="round"
                      strokeLinejoin="round"
                      strokeWidth={2}
                      d="M9 5l7 7-7 7"
                    />
                  </svg>
                </div>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
};

export default Newsletter;
