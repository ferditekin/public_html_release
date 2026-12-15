<?php
$xmlstring = "<rss>
<title>My Web Site News</title>
<link>https://example.com</link>
<description>Latest updates and articles</description>
<item>
<title>Example Article Title</title>
<link>https://example.com</link>
<description>This is a short summary of the article.</description>
<pubDate>12.12.2026</pubDate>
<guid>https://example.com</guid>
</item>
</rss>
";
$xml = simplexml_load_string($xmlstring);

$dom = new DOMDocument('1.0', 'UTF-8');
$dom->formatOutput = true;
$dom->loadXML($xml->asXML());

$dom->save('update.book.xml');

?>