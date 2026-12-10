{*!-- Article Page - Schema Structured Data Markup --!*}
{literal}
<script type="application/ld+json">
	{
		"@context":"https://schema.org",
		"@graph": [
			{
				"@type":"WebSite",
				"@id":"{/literal}{$THEFULLURL}{literal}#website",
				"url":"{/literal}{$THEFULLURL}{literal}",
				"name":"{/literal}{$CompanyName}{literal}"
			},
			{
				"@type":"Article",
				"@id":"{/literal}{$THEFULLURL}FeedItem/{$domainKey}/{if $pageNum eq 2}page/2/{/if}{literal}#article",
				"url":"{/literal}{$THEFULLURL}FeedItem/{$domainKey}/{if $pageNum eq 2}page/2/{/if}{literal}",
				"mainEntityOfPage":"{/literal}{$THEFULLURL}FeedItem/{$domainKey}{literal}/",
				"name":"{/literal}{$pageTitle}{if $pageNum eq 2} - Page 2{/if}{literal}",
				"headline":"{/literal}{$pageTitle}{if $pageNum eq 2} - Page 2{/if}{literal}",
				"inLanguage":"en-US",
				"description":"{/literal}{$pageDescription}{literal}",
				"datePublished":"{/literal}{$postDateMarkup}{literal}",
				"dateModified":"{/literal}{$modifiedDateMarkup}{literal}",
				{/literal}{$AudienceScript}{literal},
				"image":{
					"@type":"ImageObject",
					"url":"{/literal}{$FullUrlNoSlash}{$featuredImage}{literal}",
					"width": 850,
					"height": 475
				},
				"author":{
				"@type":"Person",
				"name":"{/literal}{$authorName}{literal}",
				"url":"{/literal}{$FullUrlNoSlash}{$authorURL}{literal}",
				"image":"{/literal}{$FullUrlNoSlash}{$authorImage}{literal}"
				},
				"articleSection":"{/literal}{$articleSection}{literal}",
				"wordCount":"{/literal}{$pageContent|count_words}{literal}",
				"publisher":{
					"@id":"{/literal}{$THEFULLURL}{literal}#organization"
				},
				"isPartOf":{
					{/literal}{if $pageNum eq 2}{literal}
					"@type":"CreativeWork",
					"url":"{/literal}{$THEFULLURL}FeedItem/{$domainKey}{literal}/",
					"name":"{/literal}{$pageTitle}{literal}"
					{/literal}{else}{literal}
					"@id":"{/literal}{$THEFULLURL}{literal}#website"
					{/literal}{/if}{literal}
				},
				{/literal}{if ($isPaged eq 1) and $pageNum eq 1}{literal}
				"hasPart":{
					"@type":"CreativeWork",
					"url":"{/literal}{$THEFULLURL}FeedItem/{$domainKey}{literal}/page/2/",
					"name":"{/literal}{$pageTitle}{literal} - Page 2"
				},{/literal}{/if}{literal}
				"copyrightHolder":{
					"@id":"{/literal}{$THEFULLURL}{literal}#website"
				}
			},
			{
				"@type":"BreadcrumbList",
				"itemListElement":[
					{
						"@type":"ListItem",
						"position":1,
						"item":{
							"@type":"Organization",
							"@id":"{/literal}{$THEFULLURL}{literal}#organization",
							"url":"{/literal}{$THEFULLURL}{literal}",
							"name":"{/literal}{$CompanyName}{literal}",
							"logo":{
								"@type":"ImageObject",
								"url":"{/literal}{$THEFULLURL}{literal}img/logos/wordmark-logo.png",
								"width": 600,
								"height": 60
							}
						}
					},
					{
						"@type":"ListItem",
						"position":2,
						"item":{
							"@id":"{/literal}{$THEFULLURL}FeedItem/{$domainKey}{literal}/",
							"name":"{/literal}{$pageTitle}{literal}"
						}
					}{/literal}{if $pageNum eq 2}{literal},
					{
						"@type":"ListItem",
						"position":3,
						"item":{
							"@id":"{/literal}{$THEFULLURL}FeedItem/{$domainKey}{literal}/page/2/",
							"name":"{/literal}{$pageTitle}{literal} - Page 2"
						}
					}{/literal}{/if}{literal}
				]
			}
		]
	}
</script>
{/literal}

{*!-- OG/Facebook Structured Data Markup --!*}
<meta property="og:site_name" content="{$CompanyName}"/>
<meta property="og:locale" content="en_US"/>
<meta property="og:type" content="article"/>
<meta property="og:title" content="{$pageTitle}{if $pageNum eq 2} - Page 2{/if}"/>
<meta property="og:url" content="{$THEFULLURL}FeedItem/{$domainKey}/{if $pageNum eq 2}page/2/{/if}"/>
<meta property="og:image" content="{$FullUrlNoSlash}{$featuredImage}"/>
<meta property="og:image:secure_url" content="{$FullUrlNoSlash}{$featuredImage}"/>
<meta property="og:image:width" content="850"/>
<meta property="og:image:height" content="475"/>
<meta property="og:image:type" content="image/jpeg" />
<meta property="og:image:alt" content="{$pageTitle}"/>
<meta property="og:description" content="{$pageDescription}"/>
<meta property="article:published_time" content="{$postDateMarkup}"/>
<meta property="article:modified_time" content="{$modifiedDateMarkup}"/>
<meta property="article:author" content="{$FullUrlNoSlash}{$authorURL}"/>
<meta property="article:section" content="{$articleSection}"/>
<meta property="article:publisher" content="{$SocMedFacebookFull}"/>
{*!-- Facebook App ID can be edited in /config/configs/structureddata.inc.php --!*}
<meta property="fb:app_id" content="{$FacebookAppID}" />

{*!-- Twitter Card Structured Data Markup --!*}
<meta name="twitter:card" content="summary_large_image"/>
<meta name="twitter:site" content="{$SocMedTwitterFull|replace:'https://twitter.com/':'@'}"/>
<meta name="twitter:creator" content="{$authorDetails.TwitterURL|default:{$SocMedTwitterFull}|replace:'https://twitter.com/':'@'}"/>
<meta name="twitter:title" content="{$pageTitle}{if $pageNum eq 2} - Page 2{/if}"/>
<meta name="twitter:description" content="{$pageDescription}"/>
<meta name="twitter:image" content="{$FullUrlNoSlash}{$featuredImage}"/>
<meta name="twitter:image:alt" content="{$pageTitle}"/>