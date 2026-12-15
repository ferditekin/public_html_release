<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">

    <!-- Match the root of the XML document -->
    <xsl:template match="/">
        <html>
        <head>
            <title>Book Catalog</title>
        </head>
        <body>
            <h2>My Book Collection</h2>
            <table border="1">
                <tr bgcolor="#9acd32">
                    <th>Title</th>
                    <th>Author</th>
                    <th>Price</th>
                </tr>
                <!-- Loop through each book element -->
                <xsl:for-each select="catalog/book">
                    <tr>
                        <td><xsl:value-of select="title"/></td>
                        <td><xsl:value-of select="author"/></td>
                        <td>$<xsl:value-of select="price"/></td>
                    </tr>
                </xsl:for-each>
            </table>
        </body>
        </html>
    </xsl:template>

</xsl:stylesheet>