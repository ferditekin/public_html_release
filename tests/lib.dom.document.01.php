<?php


$doc = new DOMDocument();
$doc->loadHTML('<xml encoding="UTF-8"><html><body>Test<br></body></html></xml>' . $html);

// dirty fix
foreach ($doc->childNodes as $item)
    if ($item->nodeType == XML_PI_NODE)
        $doc->removeChild($item); // remove hack
$doc->encoding = 'UTF-8'; // insert proper

?>