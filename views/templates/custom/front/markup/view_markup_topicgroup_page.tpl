{*!-- TopicGroup Page - Schema Structured Data Markup --!*}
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
				"@id":"{/literal}{$THEFULLURL}SearchTopicGroup/{$domainKey}{literal}/#article",
				"url":"{/literal}{$THEFULLURL}SearchTopicGroup/{$domainKey}{literal}/",
				"mainEntityOfPage":"{/literal}{$THEFULLURL}SearchTopicGroup/{$domainKey}{literal}/",
				"name":"{/literal}{$pageTitle}{literal}",
				"headline":"{/literal}{$pageTitle}{literal}",
				"inLanguage":"en-US",
				"description":"{/literal}{$pageDescription}{literal}",
				"datePublished":"{/literal}{$postDateMarkup}{literal}",
				"dateModified":"{/literal}{$modifiedDateMarkup}{literal}",
				"wordCount":"{/literal}{$wordCount}{literal}",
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
				{/literal}{if $catDetails.CategoryName neq ''}{literal}
				"mentions":{
					"@type":"CreativeWork",
					"url":"{/literal}{$THEFULLURL}g/{$catDetails.DomainKey}{literal}/",
					"name":"{/literal}{$catDetails.CategoryName}{literal}"
				},
				{/literal}{/if}{literal}
				"publisher":{
					"@id":"{/literal}{$THEFULLURL}{literal}#organization"
				},
				"isPartOf":{
					"@id":"{/literal}{$THEFULLURL}{literal}#website"
				},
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
							"@id":"{/literal}{$THEFULLURL}SearchTopicGroup/{$domainKey}{literal}/",
							"name":"{/literal}{$pageTitle}{literal}"
						}
					}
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
<meta property="og:title" content="{$pageTitle}"/>
<meta property="og:url" content="{$THEFULLURL}SearchTopicGroup/{$domainKey}/"/>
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
<meta property="article:publisher" content="{$SocMedFacebookFull}"/>
{*!-- Facebook App ID can be edited in /config/configs/structureddata.inc.php --!*}
<meta property="fb:app_id" content="{$FacebookAppID}" />

{*!-- Twitter Card Structured Data Markup --!*}
<meta name="twitter:card" content="summary_large_image"/>
<meta name="twitter:site" content="{$SocMedTwitterFull|replace:'https://twitter.com/':'@'}"/>
<meta name="twitter:creator" content="{$authorDetails.TwitterURL|default:{$SocMedTwitterFull}|replace:'https://twitter.com/':'@'}"/>
<meta name="twitter:title" content="{$pageTitle}"/>
<meta name="twitter:description" content="{$pageDescription}"/>
<meta name="twitter:image" content="{$FullUrlNoSlash}{$featuredImage}"/>
<meta name="twitter:image:alt" content="{$pageTitle}"/>