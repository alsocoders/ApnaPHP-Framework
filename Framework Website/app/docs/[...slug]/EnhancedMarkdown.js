"use client";

import { useState, useEffect, useRef } from "react";
import { FiCopy } from "react-icons/fi";

export default function EnhancedMarkdownContent({ content }) {
  const processedRef = useRef(new Set());

  useEffect(() => {
    // Reset processed set when content changes
    processedRef.current.clear();

    // Use a small delay to ensure DOM is fully rendered
    const timer = setTimeout(() => {
      enhanceCodeBlocks();
    }, 100);

    return () => clearTimeout(timer);
  }, [content]);

  const enhanceCodeBlocks = () => {
    // Find all code blocks that haven't been processed
    const codeBlocks = document.querySelectorAll("pre code");

    codeBlocks.forEach((block, index) => {
      // Create unique identifier for this code block
      const blockId = `${block.textContent.slice(0, 50)}-${index}`;

      // Skip if already processed
      if (processedRef.current.has(blockId)) {
        return;
      }

      // Check if already enhanced
      if (block.closest(".code-block-wrapper")) {
        processedRef.current.add(blockId);
        return;
      }

      // Mark as processed
      processedRef.current.add(blockId);

      // Get language from class or auto-detect
      let language = "text";
      const classList = block.className;
      const match = classList.match(/language-(\w+)/);

      if (match) {
        language = match[1];
      } else {
        // Auto-detect language based on content
        const content = block.textContent.trim();
        if (content.startsWith("<?php") || content.includes("<?php")) {
          language = "php";
        } else if (
          content.startsWith("<!DOCTYPE") ||
          content.includes("<html")
        ) {
          language = "html";
        } else if (content.startsWith("{") && content.includes('"')) {
          language = "json";
        } else if (
          content.includes("npm") ||
          content.includes("yarn") ||
          content.includes("composer")
        ) {
          language = "bash";
        } else if (content.includes("function") && content.includes("=>")) {
          language = "javascript";
        } else if (content.includes("def ") || content.includes("import ")) {
          language = "python";
        } else if (content.includes("SELECT") || content.includes("INSERT")) {
          language = "sql";
        } else if (content.includes("env") || content.includes("=")) {
          language = "env";
        }
      }

      // Create the enhanced code block
      createEnhancedCodeBlock(block, language);
    });
  };

  const createEnhancedCodeBlock = (block, language) => {
    // Get the parent pre element
    const preElement = block.parentElement;

    // Create wrapper
    const wrapper = document.createElement("div");
    wrapper.className =
      "code-block-wrapper relative bg-gray-900 rounded-lg overflow-hidden border border-gray-700 mb-6";

    // Create header
    const header = document.createElement("div");
    header.className =
      "code-block-header flex items-center justify-between px-4 py-2 bg-gray-800 border-b border-gray-700";

    // macOS style dots (left side)
    const dotsContainer = document.createElement("div");
    dotsContainer.className = "flex items-center gap-1";

    const dot1 = document.createElement("div");
    dot1.className = "w-2 h-2 rounded-full bg-red-500";

    const dot2 = document.createElement("div");
    dot2.className = "w-2 h-2 rounded-full bg-yellow-500";

    const dot3 = document.createElement("div");
    dot3.className = "w-2 h-2 rounded-full bg-green-500";

    dotsContainer.appendChild(dot1);
    dotsContainer.appendChild(dot2);
    dotsContainer.appendChild(dot3);

    // Language label (left side, after dots)
    const languageLabel = document.createElement("div");
    languageLabel.className =
      "language-label text-xs font-medium text-gray-300 uppercase tracking-wider";
    languageLabel.textContent = language;

    // Copy button (right side)
    const copyButton = document.createElement("button");
    copyButton.className =
      "copy-button bg-gray-700 hover:bg-gray-600 text-gray-300 hover:text-white px-3 py-1 rounded text-xs transition-colors duration-200 flex items-center gap-1 ml-auto";
    copyButton.innerHTML =
      '<svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>Copy';

    // Create left side container (dots + language)
    const leftContainer = document.createElement("div");
    leftContainer.className = "flex items-center gap-3";
    leftContainer.appendChild(dotsContainer);
    leftContainer.appendChild(languageLabel);

    // Add elements to header in order: left container (dots + language), copy
    header.appendChild(leftContainer);
    header.appendChild(copyButton);

    // Modify pre element styles
    preElement.className = "code-block-content m-0 p-0 bg-transparent border-0";
    preElement.style.margin = "0";
    preElement.style.padding = "0";
    preElement.style.borderRadius = "0";
    preElement.style.border = "none";

    // Insert wrapper before pre element
    preElement.parentElement.insertBefore(wrapper, preElement);

    // Move pre element into wrapper
    wrapper.appendChild(header);
    wrapper.appendChild(preElement);

    // Add copy functionality
    copyButton.addEventListener("click", () => {
      navigator.clipboard.writeText(block.textContent);
      copyButton.innerHTML =
        '<svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>Copied!';
      setTimeout(() => {
        copyButton.innerHTML =
          '<svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>Copy';
      }, 2000);
    });
  };

  return (
    <div
      className="markdown-content"
      dangerouslySetInnerHTML={{ __html: content }}
    />
  );
}
