import { notFound } from "next/navigation";
import matter from "gray-matter";
import { marked } from "marked";
import hljs from "highlight.js";
import Link from "next/link";
import { FiChevronLeft, FiChevronRight } from "react-icons/fi";
import EnhancedMarkdownContent from "./EnhancedMarkdown";

// Configure marked with syntax highlighting
marked.setOptions({
  highlight: function (code, lang) {
    if (lang && hljs.getLanguage(lang)) {
      try {
        return hljs.highlight(code, { language: lang }).value;
      } catch (err) {
        console.error("Highlighting error:", err);
      }
    }

    // Auto-detect language if not specified
    const detected = hljs.highlightAuto(code);
    return detected.value;
  },
  breaks: true,
  gfm: true,
  pedantic: false,
  sanitize: false,
  smartLists: true,
  smartypants: false,
});

// Documentation navigation structure
const docsNavigation = [
  {
    title: "GETTING STARTED",
    items: [
      {
        title: "Installation",
        href: "/docs/getting-started/installation",
        file: "getting-started/installation.md",
      },
      {
        title: "Configuration",
        href: "/docs/getting-started/configuration",
        file: "getting-started/configuration.md",
      },
      {
        title: "Project Structure",
        href: "/docs/getting-started/project-structure",
        file: "getting-started/project-structure.md",
      },
      {
        title: "Your First API",
        href: "/docs/getting-started/first-api",
        file: "getting-started/first-api.md",
      },
    ],
  },
  {
    title: "CORE CONCEPTS",
    items: [
      {
        title: "Routing",
        href: "/docs/core-concepts/routing",
        file: "core-concepts/routing.md",
      },
      {
        title: "Database",
        href: "/docs/core-concepts/database",
        file: "core-concepts/database.md",
      },
      {
        title: "Models",
        href: "/docs/core-concepts/models",
        file: "core-concepts/models.md",
      },
      {
        title: "Middleware",
        href: "/docs/core-concepts/middleware",
        file: "core-concepts/middleware.md",
      },
      {
        title: "Validation",
        href: "/docs/core-concepts/validation",
        file: "core-concepts/validation.md",
      },
      {
        title: "File Uploads",
        href: "/docs/core-concepts/file-uploads",
        file: "core-concepts/file-uploads.md",
      },
      {
        title: "Authentication",
        href: "/docs/core-concepts/authentication",
        file: "core-concepts/authentication.md",
      },
    ],
  },
  {
    title: "ADVANCED TOPICS",
    items: [
      {
        title: "CLI Commands",
        href: "/docs/advanced/cli-commands",
        file: "advanced/cli-commands.md",
      },
      {
        title: "Performance",
        href: "/docs/advanced/performance",
        file: "advanced/performance.md",
      },
      {
        title: "Deployment",
        href: "/docs/advanced/deployment",
        file: "advanced/deployment.md",
      },
    ],
  },
  {
    title: "API REFERENCE",
    items: [
      {
        title: "Global Helpers",
        href: "/docs/api/global-helpers",
        file: "api/global-helpers.md",
      },
      {
        title: "Request Object",
        href: "/docs/api/request-object",
        file: "api/request-object.md",
      },
      {
        title: "Response Object",
        href: "/docs/api/response-object",
        file: "api/response-object.md",
      },
      {
        title: "Query Builder",
        href: "/docs/api/query-builder",
        file: "api/query-builder.md",
      },
    ],
  },
];

// Flatten navigation for easy lookup
const allDocs = docsNavigation.flatMap((section) => section.items);

function findDocByPath(path) {
  return allDocs.find((doc) => doc.href === path);
}

function findPrevNextDocs(currentPath) {
  const currentIndex = allDocs.findIndex((doc) => doc.href === currentPath);

  return {
    prev: currentIndex > 0 ? allDocs[currentIndex - 1] : null,
    next: currentIndex < allDocs.length - 1 ? allDocs[currentIndex + 1] : null,
  };
}

export async function generateStaticParams() {
  return allDocs.map((doc) => ({
    slug: doc.href.replace("/docs/", "").split("/"),
  }));
}

export async function generateMetadata({ params }) {
  const path = `/docs/${params.slug.join("/")}`;
  const doc = findDocByPath(path);

  if (!doc) {
    return {
      title: "Page Not Found",
      description: "The requested documentation page could not be found.",
    };
  }

  try {
    const fs = require("fs");
    const path2 = require("path");
    const filePath = path2.join(process.cwd(), "docs", doc.file);
    const fileContent = fs.readFileSync(filePath, "utf8");
    const { data: frontmatter } = matter(fileContent);

    return {
      title: frontmatter.title || doc.title,
      description:
        frontmatter.description || `${doc.title} - ApnaPHP Documentation`,
    };
  } catch (error) {
    return {
      title: doc.title,
      description: `${doc.title} - ApnaPHP Documentation`,
    };
  }
}

export default async function DocPage({ params }) {
  const path = `/docs/${params.slug.join("/")}`;
  const doc = findDocByPath(path);

  if (!doc) {
    notFound();
  }

  let content = "";
  let frontmatter = {};

  try {
    const fs = require("fs");
    const path2 = require("path");
    const filePath = path2.join(process.cwd(), "docs", doc.file);
    const fileContent = fs.readFileSync(filePath, "utf8");
    const { data, content: markdownContent } = matter(fileContent);

    frontmatter = data;
    content = marked(markdownContent);
  } catch (error) {
    console.error("Error reading markdown file:", error);
    content = `
      <div class="bg-red-50 border border-red-200 rounded-lg p-4">
        <h2 class="text-red-800 font-semibold mb-2">Documentation Error</h2>
        <p class="text-red-600">Unable to load documentation content. Please try again later.</p>
      </div>
    `;
  }

  const { prev, next } = findPrevNextDocs(path);

  return (
    <div className="max-w-none">
      {/* Breadcrumb */}
      <nav className="mb-8">
        <div className="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
          <Link
            href="/docs"
            className="hover:text-[#E44F6A] transition-colors duration-200"
          >
            Documentation
          </Link>
          <span>/</span>
          <span className="text-gray-900 dark:text-white font-medium">
            {doc.title}
          </span>
        </div>
      </nav>

      {/* Content */}
      <article className="prose prose-sm sm:prose-base lg:prose-lg max-w-none dark:prose-invert">
        <EnhancedMarkdownContent content={content} />
      </article>

      {/* Navigation */}
      <div className="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
        <div className="flex flex-col sm:flex-row justify-between gap-4">
          {prev ? (
            <Link
              href={prev.href}
              className="group flex items-center justify-between p-4 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 hover:border-[#E44F6A] transition-colors duration-200 flex-1"
            >
              <div className="flex items-center justify-center w-8 h-8 bg-gray-100 dark:bg-gray-700 rounded-full group-hover:bg-[#FDF2F4] transition-colors duration-200">
                <FiChevronLeft className="w-4 h-4 text-gray-600 dark:text-gray-400 group-hover:text-[#E44F6A]" />
              </div>
              <div className="text-right">
                <div className="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                  Previous
                </div>
                <div className="font-medium text-gray-900 dark:text-white group-hover:text-[#E44F6A] transition-colors duration-200">
                  {prev.title}
                </div>
              </div>
            </Link>
          ) : (
            <div className="flex-1" />
          )}

          {next ? (
            <Link
              href={next.href}
              className="group flex items-center justify-between p-4 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 hover:border-[#E44F6A] transition-colors duration-200 flex-1"
            >
              <div className="text-left">
                <div className="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                  Next
                </div>
                <div className="font-medium text-gray-900 dark:text-white group-hover:text-[#E44F6A] transition-colors duration-200">
                  {next.title}
                </div>
              </div>
              <div className="flex items-center justify-center w-8 h-8 bg-gray-100 dark:bg-gray-700 rounded-full group-hover:bg-[#FDF2F4] transition-colors duration-200">
                <FiChevronRight className="w-4 h-4 text-gray-600 dark:text-gray-400 group-hover:text-[#E44F6A]" />
              </div>
            </Link>
          ) : (
            <div className="flex-1" />
          )}
        </div>
      </div>
    </div>
  );
}
