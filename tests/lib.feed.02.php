<?php
declare(strict_types=1);
header("Content-Type: application/xml; charset=UTF-8");

$dom = new DOMDocument('1.0', 'UTF-8');
$dom->formatOutput = true;

// Create root RSS element
$rss = $dom->createElement('rss');
$rss->setAttribute('version', '2.0');
$dom->appendChild($rss);

// Create channel element
$channel = $dom->createElement('channel');
$rss->appendChild($channel);

// Channel metadata
$channel->appendChild($dom->createElement('title', 'My Web Site News'));
$channel->appendChild($dom->createElement('link', 'https://example.com'));
$channel->appendChild($dom->createElement('description', 'Latest updates and articles'));
$channel->appendChild($dom->createElement('language', 'en-US'));

// Sample item (repeat or loop through your database results here)
$item = $dom->createElement('item');
$item->appendChild($dom->createElement('title', 'Example Article Title'));
$item->appendChild($dom->createElement('link', 'https://example.com'));
$item->appendChild($dom->createElement('description', 'This is a short summary of the article.'));
$item->appendChild($dom->createElement('pubDate', date(DATE_RSS)));
$item->appendChild($dom->createElement('guid', 'https://example.com'));

$channel->appendChild($item);

echo $dom->saveXML();
?>