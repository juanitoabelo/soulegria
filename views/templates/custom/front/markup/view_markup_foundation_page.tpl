{*!-- Foundation Page - Schema Structured Data Markup --!*}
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
				"@type":"AboutPage",
				"@id":"{/literal}{$THEFULLURL}f/{$domainKey}{literal}/#aboutpage",
				"url":"{/literal}{$THEFULLURL}f/{$domainKey}{literal}/",
				"name":"{/literal}{$pageTitle}{literal}",
				{/literal}{if $pageSubtitle neq ''}{literal}
				"alternativeHeadline":"{/literal}{$pageSubtitle}{literal}",
				{/literal}{/if}{literal}
				"inLanguage":"en-US",
				"specialty":[
					"{/literal}{$CompanySpecialty1}{literal}",
					"{/literal}{$CompanySpecialty2}{literal}",
					"{/literal}{$CompanySpecialty3}{literal}"
				],
				"description":"{/literal}{$pageDescription}{literal}",
				"datePublished":"{/literal}{$postDateMarkup}{literal}",
				"dateModified":"{/literal}{$modifiedDateMarkup}{literal}",
				"lastReviewed":"{/literal}{$modifiedDateMarkup}{literal}",
				{/literal}{$AudienceScript}{literal},
				"primaryImageOfPage":{
					"@type":"ImageObject",
					"url":"{/literal}{$FullUrlNoSlash}{$featuredImage}{literal}",
					"width": 850,
					"height": 475
				},
				"publisher":{
					"@id":"{/literal}{$THEFULLURL}{literal}#organization"
				},
				"isPartOf":{
					"@id":"{/literal}{$THEFULLURL}{literal}#website"
				},
				"copyrightHolder":{
					"@id":"{/literal}{$THEFULLURL}{literal}#website"
				},
				"breadcrumb":{
					"@id":"{/literal}{$THEFULLURL}f/{$domainKey}{literal}/#breadcrumblist"
				}
			},
			{
				"@type":"BreadcrumbList",
				"@id":"{/literal}{$THEFULLURL}f/{$domainKey}{literal}/#breadcrumblist",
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
								"url":[
									"{/literal}{$Logo1x1}{literal}",
									"{/literal}{$Logo4x3}{literal}",
									"{/literal}{$Logo16x9}{literal}"
								]
							}
						}
					},
					{
						"@type":"ListItem",
						"position":2,
						"item":{
							"@id":"{/literal}{$THEFULLURL}f/{$domainKey}{literal}/",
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
<meta property="og:url" content="{$THEFULLURL}f/{$domainKey}/"/>
<meta property="og:title" content="{$pageTitle}"/>
<meta property="og:image" content="{$FullUrlNoSlash}{$featuredImage}"/>
<meta property="og:image:secure_url" content="{$FullUrlNoSlash}{$featuredImage}"/>
<meta property="og:image:width" content="850"/>
<meta property="og:image:height" content="475"/>
<meta property="og:image:type" content="image/jpeg" />
<meta property="og:image:alt" content="{$pageTitle}"/>
<meta property="og:description" content="{$pageDescription}"/>
{*!-- Facebook App ID can be edited in /config/configs/structureddata.inc.php --!*}
<meta property="fb:app_id" content="{$FacebookAppID}" />

{*!-- Twitter Card Structured Data Markup --!*}
<meta name="twitter:card" content="summary"/>
<meta name="twitter:site" content="{$SocMedTwitterFull|replace:'https://twitter.com/':'@'}"/>
<meta name="twitter:title" content="{$pageTitle}"/>
<meta name="twitter:description" content="{$pageDescription}"/>
<meta name="twitter:image" content="{$FullUrlNoSlash}{$featuredImage}"/>
<meta name="twitter:image:alt" content="{$pageTitle}"/>