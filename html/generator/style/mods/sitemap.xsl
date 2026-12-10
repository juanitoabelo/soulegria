<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet
  version="1.0"
  xmlns:sm="http://www.sitemaps.org/schemas/sitemap/0.9"
  xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
  xmlns:mobile="http://www.google.com/schemas/sitemap-mobile/1.0"
  xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"
  xmlns:video="http://www.google.com/schemas/sitemap-video/1.1"
  xmlns:news="http://www.google.com/schemas/sitemap-news/0.9"
  xmlns:fo="http://www.w3.org/1999/XSL/Format"
  xmlns="http://www.w3.org/1999/xhtml">

	<xsl:output method="html" indent="yes" encoding="UTF-8"/>

	<xsl:template match="/">
		<html>
			<head>
				<title>
					<xsl:if test="sm:urlset/sm:url/mobile:mobile">Mobile </xsl:if>
					<xsl:if test="sm:urlset/sm:url/image:image">Images </xsl:if>
					<xsl:if test="sm:urlset/sm:url/news:news">News </xsl:if>
					<xsl:if test="sm:urlset/sm:url/video:video">Video </xsl:if>
					XML Sitemap
					<xsl:if test="sm:sitemapindex"> Index</xsl:if>
				</title>
				<style type="text/css">
					body{font:normal 80% tahoma,verdana;background-color:#fff}h1{font-size:20px}h2{color:#930;font-size:18px;border-bottom:#930 1px dashed}h3{margin-top:5px;margin-bottom:5px;padding:4px;color:#000;padding-left:10px;background-color:#c0c0f0}h4,h4 a{margin-top:0;color:#000;text-decoration:none}h4 a:hover{text-decoration:underline}h5{color:#930;margin:0}ol{margin:0;padding-left:20px}hr{height:1px}#sidenote{text-align:left;padding:0;border-right:#999 1px solid;width:175px;float:left}#menu{text-align:center;width:740px;padding:5px;padding-top:6px}#nav,#nav ul,#nav li{list-style:none;display:inline;margin:0;font-family:georgia}#nav li a{padding:5px;text-decoration:none;border:#bbb 1px solid;border-bottom:none;background-color:#fff;color:#00c}#nav li a:hover{background-color:#669;color:#fff}#nav li .navact{background-color:#eef;border:#666 1px solid;border-bottom:none}#shifted{padding-left:190px}#outerdiv{text-align:left;background-color:#eef;margin-bottom:10px;padding:10px;width:770px}#glog,#chg,#flog{text-align:left;font-size:11px;line-height:120%;color:#333}pre{text-align:left;font-size:11px;line-height:120%;color:#333}#incont{text-align:left;width:95%}.emp{font-size:12px;background-color:#eef}#stats{text-align:right;padding:3px;border-right:#999 1px solid;width:145px;float:left;background-color:#f0f0f0}#copyright{font:normal 11px tahoma,verdana;color:#000;text-align:center;padding:0;width:720px}input,select,textarea{font:normal 12px georgia;border:2px #ccc solid;background-color:#f6f6f6}.button{border-style:outset;border-width:2px;background-color:#ccc}a:link,a:visited{padding:1px;color:#009;text-decoration:none}a:visited{color:#669}a.aemphasis{color:#009;font-weight:700}a:hover{text-decoration:underline;color:#930}.block1,.block2{background-color:#fff;margin-bottom:2px;padding:4px;margin-bottom:5px;font-size:90%;padding-bottom:15px;border-bottom:#e0e0e0 1px solid}.block1head,.block2head{font-size:90%;background-color:#ccf;padding:7px;margin:0;margin-top:5px}.block2head{font-weight:700;background-color:#f0c0c0}.inptitle{margin-top:10px;margin-bottom:3px;border-bottom:#ccc 1px solid;display:block;background-color:#ddf;padding:4px}
				
					body{background-color:#edf0f2;font:normal 80% "Trebuchet MS",Helvetica,sans-serif;margin:0;text-align:center}
					#cont{margin:auto;width:100%;text-align:left}
					a:link{color:#005777;text-decoration:underline}
					a:hover{color:#333}
					h1{background-color:#fff;padding:20px;color:#00adee;text-align:left;font-size:32px;margin:0}
					h3{font-size:13px;margin:0}
					h3 a{float:right;font-size:15px;font-weight:500;display:block}
					th{text-align:center;background-color:#0079a7;color:#fff;padding:4px;font-weight:400;font-size:12px}
					td{font-size:12px;padding:2px;text-align:left}
					tr{background:#fff}
					tr:nth-child(odd){background:#f0f0f0}
					.url2{text-align:right}
					h3,#footer{background-color:rgb(128 214 247 / 40%);padding:12px}
					@media (min-width:992px) {#cont{max-width:930px;border:5px solid rgb(128 214 247 / 40%);border-top:0}}
				</style>
			</head>
			<body>
				<div id="cont">
					<h1>
						<xsl:if test="sm:urlset/sm:url/mobile:mobile">Mobile </xsl:if>
						<xsl:if test="sm:urlset/sm:url/image:image">Images </xsl:if>
						<xsl:if test="sm:urlset/sm:url/news:news">News </xsl:if>
						<xsl:if test="sm:urlset/sm:url/video:video">Video </xsl:if>
						XML Sitemap<xsl:if test="sm:sitemapindex"> Index</xsl:if>
					</h1>
					<h3>
						<a href="https://www.modernweb.biz" target="_blank">Modern Web</a>
						<xsl:choose>
							<xsl:when  test="sm:sitemapindex">
								Total sitemap files listed in this index: <xsl:value-of select="count(sm:sitemapindex/sm:sitemap)"/>
							</xsl:when>
							<xsl:otherwise>
								Total URLs in this sitemap file: <xsl:value-of select="count(sm:urlset/sm:url)"/>
							</xsl:otherwise>
						</xsl:choose>
					</h3>

					<xsl:apply-templates />

					<div id="footer">
						Created with Canopy Sitemap Generator,
						Copyright (c)2020 <a href="https://www.modernweb.biz" target="_blank">Modern Web</a>
					</div>
				</div>
			</body>
		</html>
	</xsl:template>

	<xsl:template match="sm:sitemapindex">
		<table cellpadding="0" cellspacing="0" width="100%">
			<tr>
			<th></th>
			<th>URL</th>
			<th>Last Modified</th>
			</tr>
			<xsl:for-each select="sm:sitemap">
				<tr>
					<xsl:variable name="loc"><xsl:value-of select="sm:loc"/></xsl:variable>
					<xsl:variable name="pno"><xsl:value-of select="position()"/></xsl:variable>
					<td><xsl:value-of select="$pno"/></td>
					<td><a href="{$loc}"><xsl:value-of select="sm:loc"/></a></td>
					<xsl:apply-templates/>
				</tr>
			</xsl:for-each>
		</table>
	</xsl:template>

	<xsl:template match="sm:urlset">
		<table cellpadding="0" cellspacing="0" width="100%">
			<tr>
				<th></th>
				<th>URL</th>
				<xsl:if test="sm:url/sm:lastmod"><th>Last Modified</th></xsl:if>
				<xsl:if test="sm:url/sm:changefreq"><th>Change Frequency</th></xsl:if>
				<xsl:if test="sm:url/sm:priority"><th>Priority</th></xsl:if>
			</tr>
			<xsl:for-each select="sm:url">
				<tr>
					<xsl:variable name="loc"><xsl:value-of select="sm:loc"/></xsl:variable>
					<xsl:variable name="pno"><xsl:value-of select="position()"/></xsl:variable>
					<td><xsl:value-of select="$pno"/></td>
					<td><a href="{$loc}"><xsl:value-of select="sm:loc"/></a></td>
					<xsl:apply-templates select="sm:*"/>
				</tr>
				<xsl:apply-templates select="image:*"/>
				<xsl:apply-templates select="video:*"/>
			</xsl:for-each>
		</table>
	</xsl:template>

	<xsl:template match="sm:loc|image:loc|image:caption|video:*">
	</xsl:template>

	<xsl:template match="sm:lastmod|sm:changefreq|sm:priority">
		<td>
			<xsl:apply-templates/>
		</td>
	</xsl:template>

	<xsl:template match="image:image">
		<tr>
			<xsl:variable name="loc"><xsl:value-of select="image:loc"/></xsl:variable>
			<td></td>
			<td class="url2"><a href="{$loc}"><xsl:value-of select="image:loc"/></a></td>
			<td colspan="5"><div style="width:400px"><xsl:value-of select="image:caption"/></div></td>
			<xsl:apply-templates/>
		</tr>
	</xsl:template>
	<xsl:template match="video:video">
		<tr>
			<xsl:variable name="loc"><xsl:choose><xsl:when test="video:player_loc != ''"><xsl:value-of select="video:player_loc"/></xsl:when><xsl:otherwise><xsl:value-of select="video:content_loc"/></xsl:otherwise></xsl:choose></xsl:variable>
			<xsl:variable name="thumb"><xsl:value-of select="video:thumbnail_loc"/></xsl:variable>
			<td></td>
			<td class="url2"><a href="{$loc}"><xsl:choose><xsl:when test="video:player_loc != ''"><xsl:value-of select="video:player_loc"/></xsl:when><xsl:otherwise><xsl:value-of select="video:content_loc"/></xsl:otherwise></xsl:choose></a></td>
			<td colspan="5"><div style="width:400px"><xsl:value-of select="video:title"/></div>
			<xsl:if test="video:thumbnail_loc != ''"><img src="{$thumb}" alt="" /></xsl:if></td>
			<xsl:apply-templates/>
		</tr>
	</xsl:template>

</xsl:stylesheet>
