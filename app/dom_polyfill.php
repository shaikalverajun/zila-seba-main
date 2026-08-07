<?php

namespace Dom;

if (!class_exists('Dom\HTMLDocument')) {
    // Alias DOMNode to Dom\Node so that return types of ?\Dom\Node in Symfony's NativeParser pass type checks.
    if (!class_exists('Dom\Node')) {
        try {
            class_alias(\DOMNode::class, 'Dom\Node');
        } catch (\ValueError $e) {
            // PHP < 8.3 does not support class_alias on internal classes like DOMNode.
            // We define a fallback class that extends DOMNode.
            class Node extends \DOMNode {}
        }
    }

    class HTMLDocument extends \DOMDocument {
        public static function createFromString(string $source, ?int $options = null): self
        {
            $dom = new self();
            // Suppress errors for invalid HTML structure during parsing
            @$dom->loadHTML($source, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
            return $dom;
        }
    }
}

