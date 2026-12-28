"use client";

import { useState } from "react";
import {
  FiChevronDown,
  FiMail,
  FiUser,
  FiMessageSquare,
  FiSend,
} from "react-icons/fi";

const faqs = [
  {
    id: 1,
    question: "What is ApnaPHP?",
    answer:
      "ApnaPHP is a modern PHP framework inspired by Next.js file-based routing. It provides a clean, elegant way to build web applications with features like auto-migration ORM, powerful validation, middleware system, and built-in CLI tools.",
  },
  {
    id: 2,
    question: "How does file-based routing work?",
    answer:
      "Simply create a file in your app directory, and ApnaPHP automatically creates a route for it. For example, app/about/page.apna.php becomes /about route. API routes work similarly with route.apna.php files containing handler classes with GET, POST, PUT, DELETE methods.",
  },
  {
    id: 3,
    question: "Which databases are supported?",
    answer:
      "ApnaPHP supports MySQL, PostgreSQL, SQLite, and MongoDB out of the box. You can easily switch between databases by updating your .env file. The unified ORM API works seamlessly across all supported databases.",
  },
  {
    id: 4,
    question: "Is ApnaPHP suitable for production?",
    answer:
      "Absolutely! ApnaPHP is production-ready with built-in security features, error handling, validation, and comprehensive middleware system. Many developers are already using it for real-world applications and APIs.",
  },
  {
    id: 5,
    question: "How do I get started?",
    answer:
      "Getting started is simple! Just run 'composer create-project alsocoder/apnaphp my-app' to create a new project. Then 'cd my-app' and 'php apna serve' to start the development server. Your app will be running at http://localhost:3000",
  },
  {
    id: 6,
    question: "What PHP version is required?",
    answer:
      "ApnaPHP requires PHP 8.1 or higher. We recommend using the latest stable PHP version for the best performance and security. The framework takes advantage of modern PHP features like attributes, enums, and typed properties.",
  },
  {
    id: 7,
    question: "Is there migration support?",
    answer:
      "Yes! ApnaPHP features automatic database migrations. Define your models with properties and attributes, and the framework automatically creates and updates database tables. No manual SQL needed!",
  },
  {
    id: 8,
    question: "Can I use it with existing PHP projects?",
    answer:
      "While ApnaPHP works best as a standalone framework, you can integrate specific components like the Router, Validation, or ORM into existing projects by installing via Composer and following the integration guide in our documentation.",
  },
];

const FAQItem = ({ faq, isOpen, onClick, isLast }) => {
  return (
    <div
      className={`${
        !isLast ? "border-b border-gray-200 dark:border-gray-700" : ""
      }`}
    >
      <button
        onClick={onClick}
        className="w-full text-left py-3 xs:py-4 sm:py-5 flex items-center justify-between gap-3 xs:gap-4 hover:text-[#E44F6A] transition-colors group"
      >
        <span className="text-sm xs:text-sm sm:text-base font-semibold text-gray-900 dark:text-white">
          {faq.question}
        </span>
        <FiChevronDown
          className={`w-4 h-4 xs:w-4.5 xs:h-4.5 sm:w-5 sm:h-5 text-gray-500 transition-transform duration-300 flex-shrink-0 group-hover:text-[#E44F6A] dark:text-gray-400 ${
            isOpen ? "rotate-180" : ""
          }`}
        />
      </button>
      <div
        className={`overflow-hidden transition-all duration-300 ${
          isOpen ? "max-h-96 pb-3 xs:pb-4 sm:pb-5" : "max-h-0"
        }`}
      >
        <p className="text-xs xs:text-xs sm:text-sm text-gray-600 leading-relaxed dark:text-gray-400">
          {faq.answer}
        </p>
      </div>
    </div>
  );
};

const FAQ = () => {
  const [openId, setOpenId] = useState(1);
  const [formData, setFormData] = useState({
    name: "",
    email: "",
    message: "",
  });
  const [formStatus, setFormStatus] = useState("idle"); // idle, loading, success, error

  const toggleFAQ = (id) => {
    setOpenId(openId === id ? null : id);
  };

  const handleInputChange = (e) => {
    setFormData({
      ...formData,
      [e.target.name]: e.target.value,
    });
  };

  const handleSubmit = (e) => {
    e.preventDefault();
    setFormStatus("loading");

    // Simulate API call
    setTimeout(() => {
      setFormStatus("success");
      setFormData({ name: "", email: "", message: "" });
      setTimeout(() => setFormStatus("idle"), 3000);
    }, 1000);
  };

  return (
    <section
      id="faq"
      className="py-8 xs:py-10 sm:py-12 md:py-16 pb-0 bg-white dark:bg-gray-900"
    >
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="text-center mb-6 xs:mb-8 sm:mb-10 md:mb-12">
          <div className="inline-block bg-gray-100 border border-gray-200 rounded-xl sm:rounded-2xl px-2 xs:px-2.5 sm:px-3 py-0.5 xs:py-0.5 sm:py-1 text-[10px] xs:text-[11px] sm:text-xs text-gray-600 font-semibold uppercase tracking-wider mb-2 xs:mb-2.5 sm:mb-3 dark:bg-gray-800 dark:border-gray-700 dark:text-white">
            FAQ & Contact
          </div>
          <h2 className="text-xl xs:text-2xl sm:text-3xl font-extrabold text-black mb-2 xs:mb-2.5 sm:mb-3 leading-tight tracking-tight dark:text-white">
            Have Questions? We&apos;re Here to Help
          </h2>
          <p className="text-xs xs:text-xs sm:text-sm text-gray-600 max-w-2xl mx-auto px-4 dark:text-gray-400">
            Find answers to common questions or reach out to us directly
          </p>
        </div>

        <div className="grid lg:grid-cols-2 gap-6 xs:gap-7 sm:gap-8">
          {/* Left: FAQ */}
          <div>
            <h3 className="text-lg xs:text-xl font-bold text-black mb-4 xs:mb-5 sm:mb-6 dark:text-white">
              Frequently Asked Questions
            </h3>
            <div className="bg-white border border-gray-200 rounded-lg xs:rounded-xl p-4 xs:p-5 sm:p-6 dark:bg-gray-800 dark:border-gray-700">
              {faqs.map((faq, index) => (
                <FAQItem
                  key={faq.id}
                  faq={faq}
                  isOpen={openId === faq.id}
                  onClick={() => toggleFAQ(faq.id)}
                  isLast={index === faqs.length - 1}
                />
              ))}
            </div>
            <div className="mt-4 xs:mt-5 sm:mt-6 text-center lg:text-left">
              <a
                href="https://github.com/alsocoders/ApnaPHP/discussions"
                target="_blank"
                rel="noopener noreferrer"
                className="inline-flex items-center gap-1.5 xs:gap-2 px-4 xs:px-5 py-1.5 xs:py-2 bg-[#E44F6A] text-white rounded-lg text-xs xs:text-xs sm:text-sm font-semibold hover:bg-[#C73E58] transition-all duration-300 shadow-md hover:shadow-lg"
              >
                View All Discussions →
              </a>
            </div>
          </div>

          {/* Right: Contact Form */}
          <div className="lg:sticky lg:top-20 lg:self-start">
            <h3 className="text-lg xs:text-xl font-bold text-black mb-4 xs:mb-5 sm:mb-6 dark:text-white">
              Get in Touch
            </h3>
            <div className="bg-gradient-to-br from-[#E44F6A] to-[#C73E58] rounded-lg xs:rounded-xl p-5 xs:p-6 sm:p-8 dark:from-gray-800 dark:to-gray-900">
              <form
                onSubmit={handleSubmit}
                className="space-y-3.5 xs:space-y-4 sm:space-y-5"
              >
                {/* Name Input */}
                <div>
                  <label className="block text-xs xs:text-xs sm:text-sm font-semibold text-white mb-1.5 xs:mb-2">
                    Your Name
                  </label>
                  <div className="relative">
                    <FiUser className="absolute left-2.5 xs:left-3 top-1/2 -translate-y-1/2 w-4 h-4 xs:w-4.5 xs:h-4.5 sm:w-5 sm:h-5 text-white/50 z-10 pointer-events-none" />
                    <input
                      type="text"
                      name="name"
                      value={formData.name}
                      onChange={handleInputChange}
                      placeholder="Enter your name"
                      required
                      disabled={
                        formStatus === "loading" || formStatus === "success"
                      }
                      className="w-full pl-9 xs:pl-10 sm:pl-11 pr-3 xs:pr-4 py-2 xs:py-2 sm:py-2.5 bg-white/10 backdrop-blur-sm border border-white/20 rounded-lg text-white placeholder:text-white/50 focus:outline-none focus:ring-2 focus:ring-white/50 focus:border-transparent transition-all text-xs xs:text-xs sm:text-sm disabled:opacity-50 disabled:cursor-not-allowed"
                    />
                  </div>
                </div>

                {/* Email Input */}
                <div>
                  <label className="block text-xs xs:text-xs sm:text-sm font-semibold text-white mb-1.5 xs:mb-2">
                    Email Address
                  </label>
                  <div className="relative">
                    <FiMail className="absolute left-2.5 xs:left-3 top-1/2 -translate-y-1/2 w-4 h-4 xs:w-4.5 xs:h-4.5 sm:w-5 sm:h-5 text-white/50 z-10 pointer-events-none" />
                    <input
                      type="email"
                      name="email"
                      value={formData.email}
                      onChange={handleInputChange}
                      placeholder="your@email.com"
                      required
                      disabled={
                        formStatus === "loading" || formStatus === "success"
                      }
                      className="w-full pl-9 xs:pl-10 sm:pl-11 pr-3 xs:pr-4 py-2 xs:py-2 sm:py-2.5 bg-white/10 backdrop-blur-sm border border-white/20 rounded-lg text-white placeholder:text-white/50 focus:outline-none focus:ring-2 focus:ring-white/50 focus:border-transparent transition-all text-xs xs:text-xs sm:text-sm disabled:opacity-50 disabled:cursor-not-allowed"
                    />
                  </div>
                </div>

                {/* Message Input */}
                <div>
                  <label className="block text-xs xs:text-xs sm:text-sm font-semibold text-white mb-1.5 xs:mb-2">
                    Your Message
                  </label>
                  <div className="relative">
                    <FiMessageSquare className="absolute left-2.5 xs:left-3 top-2.5 xs:top-3 w-4 h-4 xs:w-4.5 xs:h-4.5 sm:w-5 sm:h-5 text-white/50 z-10 pointer-events-none" />
                    <textarea
                      name="message"
                      value={formData.message}
                      onChange={handleInputChange}
                      placeholder="Tell us about your question or project..."
                      required
                      rows={4}
                      disabled={
                        formStatus === "loading" || formStatus === "success"
                      }
                      className="w-full pl-9 xs:pl-10 sm:pl-11 pr-3 xs:pr-4 py-2 xs:py-2 sm:py-2.5 bg-white/10 backdrop-blur-sm border border-white/20 rounded-lg text-white placeholder:text-white/50 focus:outline-none focus:ring-2 focus:ring-white/50 focus:border-transparent transition-all text-xs xs:text-xs sm:text-sm resize-none disabled:opacity-50 disabled:cursor-not-allowed"
                    ></textarea>
                  </div>
                </div>

                {/* Submit Button */}
                <button
                  type="submit"
                  disabled={
                    formStatus === "loading" || formStatus === "success"
                  }
                  className="w-full inline-flex items-center justify-center gap-1.5 xs:gap-2 px-4 xs:px-5 sm:px-6 py-2 xs:py-2 sm:py-2.5 bg-white text-[#E44F6A] rounded-lg text-xs xs:text-xs sm:text-sm font-semibold hover:bg-gray-100 transition-all duration-300 shadow-lg disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  {formStatus === "loading" ? (
                    <>
                      <div className="w-3.5 h-3.5 xs:w-4 xs:h-4 border-2 border-[#E44F6A]/30 border-t-[#E44F6A] rounded-full animate-spin" />
                      Sending...
                    </>
                  ) : formStatus === "success" ? (
                    <>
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
                          d="M5 13l4 4L19 7"
                        />
                      </svg>
                      Message Sent!
                    </>
                  ) : (
                    <>
                      <FiSend className="w-3.5 h-3.5 xs:w-4 xs:h-4" />
                      Send Message
                    </>
                  )}
                </button>

                {formStatus === "success" && (
                  <p className="text-xs xs:text-xs sm:text-sm text-white text-center">
                    ✓ Thank you! We&apos;ll get back to you soon.
                  </p>
                )}
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
};

export default FAQ;
