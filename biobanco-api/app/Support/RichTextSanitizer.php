<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use HTMLPurifier;
use HTMLPurifier_Config;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class RichTextSanitizer
{
    private static ?HTMLPurifier $purifier = null;

    public function sanitize(?string $html): string
    {
        $value = trim((string) $html);

        if ($value === '') {
            return '';
        }

        $value = $this->normalizeEditorHtml($value);

        return $this->purifier()->purify($value);
    }

    public function excerpt(?string $html, int $limit = 180): string
    {
        $plain = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $html)));
        $plain = html_entity_decode($plain, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return Str::limit($plain, $limit, '…');
    }

    public function readingTime(?string $html, int $wordsPerMinute = 180): int
    {
        $plain = trim(strip_tags((string) $html));

        if ($plain === '') {
            return 0;
        }

        $count = str_word_count($plain);

        return max(1, (int) ceil($count / max(1, $wordsPerMinute)));
    }

    private function purifier(): HTMLPurifier
    {
        if (self::$purifier instanceof HTMLPurifier) {
            return self::$purifier;
        }

        $cachePath = storage_path('app/purifier');
        File::ensureDirectoryExists($cachePath);

        $config = HTMLPurifier_Config::createDefault();
        $config->set('Core.Encoding', 'UTF-8');
        $config->set('HTML.Doctype', 'HTML 4.01 Transitional');
        $config->set('Cache.SerializerPath', $cachePath);
        $config->set(
            'HTML.Allowed',
            'p,br,strong,b,em,i,u,ul,ol,li,blockquote,h2,h3,h4,a[href|target|rel],code,pre'
        );
        $config->set('Attr.AllowedFrameTargets', ['_blank']);
        $config->set('URI.AllowedSchemes', [
            'http' => true,
            'https' => true,
            'mailto' => true,
        ]);
        $config->set('AutoFormat.RemoveEmpty', true);
        $config->set('HTML.Nofollow', true);
        $config->set('Attr.EnableID', false);

        self::$purifier = new HTMLPurifier($config);

        return self::$purifier;
    }

    private function normalizeEditorHtml(string $html): string
    {
        if ($html === '' || !class_exists(DOMDocument::class)) {
            return $html;
        }

        $previous = libxml_use_internal_errors(true);
        $dom = new DOMDocument('1.0', 'UTF-8');
        $loaded = $dom->loadHTML(
            '<?xml encoding="utf-8" ?><div>' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );

        if (!$loaded) {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
            return $html;
        }

        $root = $dom->documentElement;

        if (!$root instanceof DOMElement) {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
            return $html;
        }

        $lists = [];
        foreach ($root->getElementsByTagName('ol') as $list) {
            $lists[] = $list;
        }

        foreach ($lists as $list) {
            if (!$list instanceof DOMElement || !$list->parentNode) {
                continue;
            }

            $replacementLists = [];
            $currentList = null;
            $currentTag = null;

            foreach ($list->childNodes as $child) {
                if (!$child instanceof DOMElement || strtolower($child->tagName) !== 'li') {
                    continue;
                }

                $listMode = strtolower($child->getAttribute('data-list'));
                $targetTag = $listMode === 'bullet' ? 'ul' : 'ol';

                if (!$currentList instanceof DOMElement || $currentTag !== $targetTag) {
                    $currentList = $dom->createElement($targetTag);
                    $replacementLists[] = $currentList;
                    $currentTag = $targetTag;
                }

                $item = $dom->createElement('li');
                while ($child->firstChild) {
                    $item->appendChild($child->firstChild);
                }

                $currentList->appendChild($item);
            }

            if (!$replacementLists) {
                continue;
            }

            foreach ($replacementLists as $replacementList) {
                $list->parentNode->insertBefore($replacementList, $list);
            }

            $list->parentNode->removeChild($list);
        }

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return $output;
    }
}
