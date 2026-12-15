<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" 
    xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
    xmlns="http://www.w3.org/1999/xhtml">
    
    <xsl:output method="xml" 
                doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN"
                doctype-system="http://w3.org"
                omit-xml-declaration="yes" 
                encoding="UTF-8" 
                indent="yes"/>

    <xsl:template match="/report">
        <html>
            <head>
                <title><xsl:value-of select="title"/></title>
                <style>
                    body { font-family: sans-serif; color: #333; margin: 40px; }
                    h1 { color: #0284c7; border-bottom: 2px solid #e2e8f0; padding-bottom: 8px; }
                    .meta { font-size: 0.85em; color: #64748b; margin-bottom: 30px; }
                    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                    th, td { text-align: left; padding: 12px; border-bottom: 1px solid #e2e8f0; }
                    th { background-color: #f8fafc; font-weight: bold; }
                </style>
            </head>
            <body>
                <h1><xsl:value-of select="title"/></h1>
                <div class="meta">
                    <p><strong>Published:</strong> <xsl:value-of select="metadata/date"/></p>
                    <p><strong>Prepared By:</strong> <xsl:value-of select="metadata/author"/></p>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Performance Metric</th>
                            <th>Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        <xsl:for-each select="content/row">
                            <tr>
                               <td><xsl:value-of select="metric"/></td>
                               <td><xsl:value-of select="value"/></td>
                            </tr>
                        </xsl:for-each>
                    </tbody>
                </table>
            </body>
        </html>
    </xsl:template>
</xsl:stylesheet>