<?php

$html = '<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <style>
        @page {
            margin: 100px 25px;
        }

body
{ 
	font-family: "DejaVu Sans", sans-serif; 
	color: #000000; 
	font-size: 11px;
}

        header {
            position: fixed;
            top: -60px;
            left: 0px;
            right: 0px;
            height: 50px;
            text-align: center;
            border-bottom: 1px solid #ddd;
			font-family: "DejaVu Sans", sans-serif; 
        }

        footer {
            position: fixed; 
            bottom: -60px; 
            left: 0px; 
            right: 0px;
            height: 50px;
            font-family: "DejaVu Sans", sans-serif; 
            font-size: 12px;
        }
		
		/* 4. Use CSS counters to automatically handle dynamic page numbers */
        .page-number:before {
            content: counter(page);
        }
    </style>
</head>
<body>
    <header>
        <h3>My Document Header</h3>
    </header>

    <!-- FOOTER WITH INLINE PHP FOR PAGE COUTING -->
    <footer>
        <script type="text/php">
            if (isset($pdf)) {
                $x = 250; // Horizontal coordinate
                $y = 750; // Vertical coordinate (adjust based on your page size/margin)
                $text = "Page {PAGE_NUM} of {PAGE_COUNT}";
                $font = $fontMetrics->get_font("sans-serif", "normal");
                $size = 10;
                $color = array(0,0,0);
                $word_space = 0.0;
                $char_space = 0.0;
                $angle = 0.0;

                $pdf->page_text($x, $y, $text, $font, $size, $color, $word_space, $char_space, $angle);
            }
        </script>
		<hr />
		Sayfanın sonu ...<br />
		<p>Page <span class="page-number"></span></p>
    </footer>

    <main>
		Your content goes here...
		      <p>Your main content starts here...</p>
        <p style="page-break-before: always;">This is content on page 2.</p>
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla  birlikte başarıyla çalışıyor.
		Debian üz erinde Dompdf 3.1.6 sürümü tü m bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dom pdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıkla rıyla  birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürüm ü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlik te başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf  .1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü t üm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıy la birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürü mü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 s <br /> <br />ürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6  sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sü rümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sür ümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü  tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü  tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6  sür ümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompd f 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf  3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde <br />Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çal ışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde  Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarı yla çal ışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklar ıyla birlikte başarıyla çalışıyor.
		De bian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarı yla çalışıyor.
		Debian üzerinde Dompdf 3. 1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte baş arıyla çalışıyor.
		Debian  üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla bi rlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başa rıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzer<br />inde Dompdf 3.1.6 sürümü t üm bağımlılıkla rıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikt e başarıyla çalışıyor.
		Debian  üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		De bian üzerinde Dompdf 3.1.6 sürümü tüm bağı mlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikt  e başarıyla çalışıyor.
		Debian ü zerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla  birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm  bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla bdf irlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla dfbir ikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyl sa birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1. 6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıysdf la birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6  sürümü tüm bağımlılıklarıylfa birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklars dıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sü rümü tüm bağımlılıklarsf ıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklasd rıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sü rümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sü rümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıkls dfarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılısd fklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1. 6 sürümü tüm bağımlılıklarıyla birlikte başad frıyla çalışıyor.
		Debian üzerinde Dompdf 3.1. 6 sürümü tüm bağımlılıklarıyla birlikte başsarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başa dfrıyla çalışıyor.
		Debian üzerinde Dompdf 3.1. 6 sürümü tüm bağımlılıklarıyla birlikte başabrıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başaprıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başıarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte bauşarıyl		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla  birlikte başarıyla çalışıyor.
		Debian üz erinde Dompdf 3.1.6 sürümü tü m bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dom pdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıkla rıyla  birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürüm ü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlik te başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf  .1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü t üm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıy la birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürü mü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 s <br /> <br />ürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6  sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sü rümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sür ümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü  tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü  tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6  sür ümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompd f 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf  3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde <br />Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çal ışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde  Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarı yla çal ışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklar ıyla birlikte başarıyla çalışıyor.
		De bian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarı yla çalışıyor.
		Debian üzerinde Dompdf 3. 1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte baş arıyla çalışıyor.
		Debian  üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla bi rlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başa rıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzer<br />inde Dompdf 3.1.6 sürümü t üm bağımlılıkla rıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikt e başarıyla çalışıyor.
		Debian  üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		De bian üzerinde Dompdf 3.1.6 sürümü tüm bağı mlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikt  e başarıyla çalışıyor.
		Debian ü zerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla  birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm  bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla bdf irlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla dfbir ikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyl sa birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1. 6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıysdf la birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6  sürümü tüm bağımlılıklarıylfa birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklars dıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sü rümü tüm bağımlılıklarsf ıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklasd rıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sü rümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sü rümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıkls dfarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılısd fklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1. 6 sürümü tüm bağımlılıklarıyla birlikte başad frıyla çalışıyor.
		Debian üzerinde Dompdf 3.1. 6 sürümü tüm bağımlılıklarıyla birlikte başsarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başa dfrıyla çalışıyor.
		Debian üzerinde Dompdf 3.1. 6 sürümü tüm bağımlılıklarıyla birlikte başabrıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başaprıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başıarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte bauşarıyl		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla  birlikte başarıyla çalışıyor.
		Debian üz erinde Dompdf 3.1.6 sürümü tü m bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dom pdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıkla rıyla  birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürüm ü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlik te başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf  .1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü t üm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıy la birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürü mü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 s <br /> <br />ürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6  sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sü rümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sür ümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü  tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü  tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6  sür ümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompd f 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf  3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde <br />Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çal ışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde  Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarı yla çal ışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklar ıyla birlikte başarıyla çalışıyor.
		De bian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarı yla çalışıyor.
		Debian üzerinde Dompdf 3. 1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte baş arıyla çalışıyor.
		Debian  üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla bi rlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başa rıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzer<br />inde Dompdf 3.1.6 sürümü t üm bağımlılıkla rıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikt e başarıyla çalışıyor.
		Debian  üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		De bian üzerinde Dompdf 3.1.6 sürümü tüm bağı mlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikt  e başarıyla çalışıyor.
		Debian ü zerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla  birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm  bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla bdf irlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla dfbir ikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyl sa birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1. 6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıysdf la birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6  sürümü tüm bağımlılıklarıylfa birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklars dıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sü rümü tüm bağımlılıklarsf ıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklasd rıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sü rümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sü rümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıkls dfarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılısd fklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1. 6 sürümü tüm bağımlılıklarıyla birlikte başad frıyla çalışıyor.
		Debian üzerinde Dompdf 3.1. 6 sürümü tüm bağımlılıklarıyla birlikte başsarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başa dfrıyla çalışıyor.
		Debian üzerinde Dompdf 3.1. 6 sürümü tüm bağımlılıklarıyla birlikte başabrıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başaprıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başıarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte bauşarıyl		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla  birlikte başarıyla çalışıyor.
		Debian üz erinde Dompdf 3.1.6 sürümü tü m bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dom pdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıkla rıyla  birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürüm ü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlik te başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf  .1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü t üm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıy la birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürü mü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 s <br /> <br />ürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6  sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sü rümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sür ümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü  tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü  tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6  sür ümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompd f 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf  3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde <br />Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çal ışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde  Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarı yla çal ışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklar ıyla birlikte başarıyla çalışıyor.
		De bian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarı yla çalışıyor.
		Debian üzerinde Dompdf 3. 1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte baş arıyla çalışıyor.
		Debian  üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla bi rlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başa rıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzer<br />inde Dompdf 3.1.6 sürümü t üm bağımlılıkla rıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikt e başarıyla çalışıyor.
		Debian  üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		De bian üzerinde Dompdf 3.1.6 sürümü tüm bağı mlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikt  e başarıyla çalışıyor.
		Debian ü zerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla  birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm  bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla bdf irlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla dfbir ikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyl sa birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1. 6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıysdf la birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6  sürümü tüm bağımlılıklarıylfa birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklars dıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sü rümü tüm bağımlılıklarsf ıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklasd rıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sü rümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sü rümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıkls dfarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılısd fklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1. 6 sürümü tüm bağımlılıklarıyla birlikte başad frıyla çalışıyor.
		Debian üzerinde Dompdf 3.1. 6 sürümü tüm bağımlılıklarıyla birlikte başsarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başa dfrıyla çalışıyor.
		Debian üzerinde Dompdf 3.1. 6 sürümü tüm bağımlılıklarıyla birlikte başabrıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başaprıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başıarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte bauşarıyl		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla  birlikte başarıyla çalışıyor.
		Debian üz erinde Dompdf 3.1.6 sürümü tü m bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dom pdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıkla rıyla  birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürüm ü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlik te başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf  .1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü t üm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıy la birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürü mü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 s <br /> <br />ürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6  sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sü rümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sür ümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü  tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü  tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6  sür ümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompd f 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf  3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde <br />Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çal ışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde  Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarı yla çal ışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklar ıyla birlikte başarıyla çalışıyor.
		De bian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarı yla çalışıyor.
		Debian üzerinde Dompdf 3. 1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte baş arıyla çalışıyor.
		Debian  üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla bi rlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başa rıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzer<br />inde Dompdf 3.1.6 sürümü t üm bağımlılıkla rıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikt e başarıyla çalışıyor.
		Debian  üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		De bian üzerinde Dompdf 3.1.6 sürümü tüm bağı mlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikt  e başarıyla çalışıyor.
		Debian ü zerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla  birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm  bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla bdf irlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla dfbir ikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyl sa birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1. 6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıysdf la birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6  sürümü tüm bağımlılıklarıylfa birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklars dıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sü rümü tüm bağımlılıklarsf ıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklasd rıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sü rümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sü rümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıkls dfarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılısd fklarıyla birlikte başarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1. 6 sürümü tüm bağımlılıklarıyla birlikte başad frıyla çalışıyor.
		Debian üzerinde Dompdf 3.1. 6 sürümü tüm bağımlılıklarıyla birlikte başsarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başa dfrıyla çalışıyor.
		Debian üzerinde Dompdf 3.1. 6 sürümü tüm bağımlılıklarıyla birlikte başabrıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başaprıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başıarıyla çalışıyor.		
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte bauşarıyla çalışıyor.
		Debian üzerinde Dompd f 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		<br /><br />
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
		Debian üzerinde Dompdf 3.1.6 sürümü tüm bağımlılıklarıyla birlikte başarıyla çalışıyor.
    </main>
</body>
</html>
';
/*
use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('isPhpEnabled', true); // CRITICAL: This allows {PAGE_COUNT} to work

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("document.pdf");
*/

		$basePath = '/home/ferditekin/public_html/';
		$autoloadPath = $basePath . 'include/dompdf/autoload.inc.php';

		if (!file_exists($autoloadPath))
		{
			die("Hata: Hazır paket autoloader dosyası bulunamadı! Yol: " . $autoloadPath);
		}

		require_once ($autoloadPath);

		$options = new \Dompdf\Options();
		$options->set('isRemoteEnabled', true); 
		$options->set('chroot', $basePath);

		$dompdf = new \Dompdf\Dompdf($options);

		//echo $outputhtml;
		//exit();

		//$filenametemp = mb_convert_case($page['Title'], MB_CASE_LOWER, 'UTF-8');
		//$filenametemp = str_replace('polimore | ', 'polimore.', $filenametemp);
		//$filenametemp = str_replace(' ', '.', 'file.pdf').'.pdf';

		$dompdf->loadHtml($html);
		$dompdf->setPaper('A4', 'portrait');
		$dompdf->render();

		$dompdf->stream('file.pdf', array("Attachment" => false));
?>