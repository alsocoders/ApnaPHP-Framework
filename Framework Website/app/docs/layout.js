"use client";

import { useState, useEffect } from "react";
import Link from "next/link";
import { usePathname } from "next/navigation";
import { FiChevronRight, FiChevronDown, FiMenu, FiX } from "react-icons/fi";

const docsNavigation = [
  {
    title: "GETTING STARTED",
    items: [
      {
        title: "Installation",
        href: "/docs/getting-started/installation",
        items: [],
      },
      {
        title: "Configuration",
        href: "/docs/getting-started/configuration",
        items: [],
      },
      {
        title: "Project Structure",
        href: "/docs/getting-started/project-structure",
        items: [],
      },
      {
        title: "Your First API",
        href: "/docs/getting-started/first-api",
        items: [],
      },
    ],
  },
  {
    title: "CORE CONCEPTS",
    items: [
      {
        title: "Routing",
        href: "/docs/core-concepts/routing",
        items: [],
      },
      {
        title: "Database",
        href: "/docs/core-concepts/database",
        items: [],
      },
      {
        title: "Models",
        href: "/docs/core-concepts/models",
        items: [],
      },
      {
        title: "Middleware",
        href: "/docs/core-concepts/middleware",
        items: [],
      },
      {
        title: "Validation",
        href: "/docs/core-concepts/validation",
        items: [],
      },
      {
        title: "File Uploads",
        href: "/docs/core-concepts/file-uploads",
        items: [],
      },
      {
        title: "Authentication",
        href: "/docs/core-concepts/authentication",
        items: [],
      },
    ],
  },
  {
    title: "ADVANCED TOPICS",
    items: [
      {
        title: "CLI Commands",
        href: "/docs/advanced/cli-commands",
        items: [],
      },
      {
        title: "Performance",
        href: "/docs/advanced/performance",
        items: [],
      },
      {
        title: "Deployment",
        href: "/docs/advanced/deployment",
        items: [],
      },
    ],
  },
  {
    title: "API REFERENCE",
    items: [
      {
        title: "Global Helpers",
        href: "/docs/api/global-helpers",
        items: [],
      },
      {
        title: "Request Object",
        href: "/docs/api/request-object",
        items: [],
      },
      {
        title: "Response Object",
        href: "/docs/api/response-object",
        items: [],
      },
      {
        title: "Query Builder",
        href: "/docs/api/query-builder",
        items: [],
      },
    ],
  },
];

function NavigationItem({ item, level = 0 }) {
  const pathname = usePathname();
  const isActive = pathname === item.href;
  const [isExpanded, setIsExpanded] = useState(false);

  useEffect(() => {
    // Auto-expand if current page is in this section
    if (
      isActive ||
      (item.items && item.items.some((subItem) => pathname === subItem.href))
    ) {
      setIsExpanded(true);
    }
  }, [isActive, item.items, pathname]);

  const hasChildren = item.items && item.items.length > 0;

  return (
    <div>
      <Link
        href={item.href}
        className={`flex items-center gap-1 px-2 py-1 text-xs transition-colors duration-200 ${
          isActive
            ? "text-[#E44F6A] font-medium"
            : "text-gray-600 hover:text-[#E44F6A] dark:text-gray-400 dark:hover:text-white"
        }`}
      >
        {item.title}
      </Link>

      {hasChildren && isExpanded && (
        <div className="relative ml-4 mt-0.5 space-y-0">
          {item.items.map((subItem, index) => (
            <div key={index} className="relative">
              <div className="absolute left-0 top-0 w-px h-full bg-gray-300 dark:bg-gray-600"></div>
              <div className="absolute left-0 top-2 w-2 h-px bg-gray-300 dark:bg-gray-600"></div>
              <div className="pl-3">
                <NavigationItem item={subItem} level={level + 1} />
              </div>
            </div>
          ))}
        </div>
      )}
    </div>
  );
}

function NavigationSection({ section }) {
  const pathname = usePathname();
  const [isExpanded, setIsExpanded] = useState(false);

  useEffect(() => {
    // Auto-expand if current page is in this section
    const hasActiveItem = section.items.some(
      (item) =>
        pathname === item.href ||
        (item.items && item.items.some((subItem) => pathname === subItem.href))
    );
    if (hasActiveItem) {
      setIsExpanded(true);
    }
  }, [section.items, pathname]);

  return (
    <div className="mb-1">
      <button
        onClick={() => setIsExpanded(!isExpanded)}
        className="flex items-center justify-between w-full px-2 py-1.5 text-xs font-semibold text-gray-500 uppercase tracking-wider hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition-colors duration-200"
      >
        {section.title}
        {isExpanded ? (
          <FiChevronDown className="w-3 h-3" />
        ) : (
          <FiChevronRight className="w-3 h-3" />
        )}
      </button>

      {isExpanded && (
        <div className="mt-0.5 space-y-0">
          {section.items.map((item, index) => (
            <div key={index} className="relative">
              <div className="absolute left-0 top-0 w-px h-full bg-gray-300 dark:bg-gray-600"></div>
              <div className="absolute left-0 top-2 w-2 h-px bg-gray-300 dark:bg-gray-600"></div>
              <div className="pl-3">
                <NavigationItem item={item} />
              </div>
            </div>
          ))}
        </div>
      )}
    </div>
  );
}

function TableOfContents({ sections, tocOpen, setTocOpen }) {
  const [activeId, setActiveId] = useState("");

  useEffect(() => {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            setActiveId(entry.target.id);
          }
        });
      },
      { rootMargin: "-100px 0px -80% 0px" }
    );

    // Observe all headings
    const headings = document.querySelectorAll("h2[id], h3[id]");
    headings.forEach((heading) => observer.observe(heading));

    return () => {
      headings.forEach((heading) => observer.unobserve(heading));
    };
  }, [sections]);

  if (!sections || sections.length === 0) return null;

  const handleClick = (e, id) => {
    e.preventDefault();
    const element = document.getElementById(id);
    if (element) {
      const offset = 80;
      const elementPosition = element.getBoundingClientRect().top;
      const offsetPosition = elementPosition + window.pageYOffset - offset;

      window.scrollTo({
        top: offsetPosition,
        behavior: "smooth",
      });
    }
  };

  return (
    <>
      {/* Desktop TOC */}
      <div className="hidden lg:block w-56 bg-white dark:bg-gray-800 border-l border-gray-200 dark:border-gray-700 h-full">
        <div className="sticky top-16 p-3 h-[calc(100vh-64px)] overflow-y-auto">
          <h3 className="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">
            On This Page
          </h3>
          <nav className="space-y-1">
            {sections.map((section, index) => (
              <a
                key={`${section.id}-${index}`}
                href={`#${section.id}`}
                onClick={(e) => handleClick(e, section.id)}
                className={`block text-xs py-1 transition-colors duration-200 ${
                  activeId === section.id
                    ? "text-[#E44F6A] font-medium border-l-2 border-[#E44F6A] pl-2 -ml-1"
                    : "text-gray-600 hover:text-[#E44F6A] dark:text-gray-400 dark:hover:text-white"
                } ${section.level === 3 ? "pl-3 text-xs" : ""}`}
              >
                {section.title}
              </a>
            ))}
          </nav>
        </div>
      </div>

      {/* Mobile/Tablet TOC */}
      <div
        className={`xl:hidden fixed inset-y-0 right-0 z-50 w-64 bg-white dark:bg-gray-800 shadow-lg transform transition-transform duration-300 ease-in-out ${
          tocOpen ? "translate-x-0" : "translate-x-full"
        }`}
      >
        <div className="flex items-center justify-between p-4 border-b border-gray-200 dark:border-gray-700">
          <h3 className="text-lg font-semibold text-gray-900 dark:text-white">
            On This Page
          </h3>
          <button
            onClick={() => setTocOpen(false)}
            className="p-2 rounded-md hover:bg-gray-100 dark:hover:bg-gray-700"
          >
            <FiX className="w-5 h-5" />
          </button>
        </div>
        <div className="p-3 overflow-y-auto h-full">
          <nav className="space-y-1">
            {sections.map((section, index) => (
              <a
                key={`${section.id}-${index}`}
                href={`#${section.id}`}
                onClick={(e) => {
                  handleClick(e, section.id);
                  setTocOpen(false);
                }}
                className={`block text-sm py-2 transition-colors duration-200 ${
                  activeId === section.id
                    ? "text-[#E44F6A] font-medium"
                    : "text-gray-600 hover:text-[#E44F6A] dark:text-gray-400 dark:hover:text-white"
                } ${section.level === 3 ? "pl-4" : ""}`}
              >
                {section.title}
              </a>
            ))}
          </nav>
        </div>
      </div>
    </>
  );
}

export default function DocsLayout({ children }) {
  const [sidebarOpen, setSidebarOpen] = useState(false);
  const [tocOpen, setTocOpen] = useState(false);
  const [tocSections, setTocSections] = useState([]);

  useEffect(() => {
    // Extract headings from the page
    const extractHeadings = () => {
      const headings = document.querySelectorAll("h2, h3");
      const sections = Array.from(headings)
        .map((heading, index) => {
          // Generate ID if missing
          let id = heading.id;
          if (!id) {
            id = heading.textContent
              .toLowerCase()
              .replace(/[^a-z0-9]+/g, "-")
              .replace(/^-|-$/g, "");
            heading.id = id;
          }

          return {
            id: id || `heading-${index}`,
            title: heading.textContent,
            level: parseInt(heading.tagName.substring(1)),
          };
        })
        .filter((section) => {
          // Filter out unwanted sections
          const unwantedTitles = ["documentation", "on this page", "overview"];
          const isUnwanted = unwantedTitles.some((unwanted) =>
            section.title.toLowerCase().includes(unwanted.toLowerCase())
          );
          return section.id && section.title && !isUnwanted;
        });

      setTocSections(sections);
    };

    // Wait for content to render
    setTimeout(extractHeadings, 100);

    // Re-extract on content change
    const observer = new MutationObserver(extractHeadings);
    observer.observe(document.body, { childList: true, subtree: true });

    return () => observer.disconnect();
  }, [children]);

  return (
    <div className="min-h-screen bg-gray-50 dark:bg-gray-900">
      {/* Mobile sidebar overlay */}
      {(sidebarOpen || tocOpen) && (
        <div
          className="fixed inset-0 bg-black/30 dark:bg-black/50 z-40 lg:hidden"
          onClick={() => {
            setSidebarOpen(false);
            setTocOpen(false);
          }}
        />
      )}

      {/* Main container with max-width */}
      <div className="max-w-7xl mx-auto">
        <div className="flex lg:gap-6">
          {/* Left Sidebar */}
          <div
            className={`fixed inset-y-0 left-0 z-50 w-56 bg-white dark:bg-gray-800 shadow-lg transform transition-transform duration-300 ease-in-out lg:translate-x-0 lg:sticky lg:top-14 lg:h-[calc(100vh-56px)] ${
              sidebarOpen ? "translate-x-0" : "-translate-x-full"
            }`}
          >
            <div className="flex items-center justify-between p-4 border-b border-gray-200 dark:border-gray-700 lg:hidden">
              <h2 className="text-lg font-semibold text-gray-900 dark:text-white">
                Documentation
              </h2>
              <button
                onClick={() => setSidebarOpen(false)}
                className="p-2 rounded-md hover:bg-gray-100 dark:hover:bg-gray-700"
              >
                <FiX className="w-5 h-5" />
              </button>
            </div>

            <div className="h-full overflow-y-auto">
              <nav className="p-3 space-y-0">
                {docsNavigation.map((section, index) => (
                  <NavigationSection key={index} section={section} />
                ))}
              </nav>
            </div>
          </div>

          {/* Main content area with right sidebar */}
          <div className="flex flex-1 min-w-0 max-w-full">
            {/* Content */}
            <div className="flex-1 min-w-0 max-w-full">
              {/* Mobile header */}
              <div className="lg:hidden bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-4 py-3 flex items-center justify-between">
                <button
                  onClick={() => setSidebarOpen(true)}
                  className="flex items-center gap-2 text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
                >
                  <FiMenu className="w-5 h-5" />
                  <span className="font-medium">Documentation</span>
                </button>

                {/* TOC Button for mobile/tablet */}
                <button
                  onClick={() => setTocOpen(true)}
                  className="flex items-center gap-2 text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
                >
                  <span className="font-medium text-sm">On This Page</span>
                  <svg
                    className="w-4 h-4"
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
                </button>
              </div>

              {/* Content with proper max-width and overflow handling */}
              <main className="max-w-7xl mx-auto px-3 py-6 xl:max-w-5xl xl:px-4 2xl:max-w-6xl">
                <div className="prose prose-sm sm:prose-base lg:prose-lg prose-gray dark:prose-invert max-w-none">
                  {children}
                </div>
              </main>
            </div>

            {/* Right Sidebar - Table of Contents */}
            <TableOfContents
              sections={tocSections}
              tocOpen={tocOpen}
              setTocOpen={setTocOpen}
            />
          </div>
        </div>
      </div>
    </div>
  );
}
