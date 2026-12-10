{*!-- GeoCategory Page - Schema Structured Data Markup --!*}
{if $parentPage}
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
				"@type":"WebPage",
				"@id":"{/literal}{$THEFULLURL}g/{$domainKey}{literal}/#webpage",
				"url":"{/literal}{$THEFULLURL}g/{$domainKey}{literal}/",
				"name":"{/literal}{$pageTitle}{literal}",
				"inLanguage":"en-US",
				"specialty":[
					"{/literal}{$CompanySpecialty1}{literal}",
					"{/literal}{$CompanySpecialty2}{literal}",
					"{/literal}{$CompanySpecialty3}{literal}"
				],
				"description":"{/literal}{$pageDescription}{literal}",
				{/literal}{$AudienceScript}{literal},
				"primaryImageOfPage":{
					"@type":"ImageObject",
					"url":"{/literal}{$FullUrlNoSlash}{$seoImageUrl}{literal}",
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
					"@id":"{/literal}{$THEFULLURL}g/{$domainKey}{literal}/#breadcrumblist"
				}
			},
			{
				"@type":"BreadcrumbList",
				"@id":"{/literal}{$THEFULLURL}g/{$domainKey}{literal}/#breadcrumblist",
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
							"@id":"{/literal}{$THEFULLURL}g/{$domainKey}{literal}/",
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
<meta property="og:type" content="website"/>
<meta property="og:url" content="{$THEFULLURL}g/{$domainKey}/"/>
<meta property="og:title" content="{$pageTitle}"/>
<meta property="og:image" content="{$FullUrlNoSlash}{$seoImageUrl}"/>
<meta property="og:image:secure_url" content="{$FullUrlNoSlash}{$seoImageUrl}"/>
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
<meta name="twitter:image" content="{$FullUrlNoSlash}{$seoImageUrl}"/>
<meta name="twitter:image:alt" content="{$pageTitle}"/>

{else}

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
				"@type":"WebPage",
				"@id":"{/literal}{$THEFULLURL}g/{$domainKey}/{$regionDomainKey}{literal}/#webpage",
				"url":"{/literal}{$THEFULLURL}g/{$domainKey}/{$regionDomainKey}{literal}/",
				"name":"{/literal}{$pageTitle} {$region}{literal}",
				"inLanguage":"en-US",
				"specialty":[
					"{/literal}{$CompanySpecialty1}{literal}",
					"{/literal}{$CompanySpecialty2}{literal}",
					"{/literal}{$CompanySpecialty3}{literal}"
				],
				"description":"{/literal}{$pageDescription}{literal}",
				{/literal}{$AudienceScriptRegion}{literal},
				"primaryImageOfPage":{
					"@type":"ImageObject",
					"url":"{/literal}{$FullUrlNoSlash}{$seoImageUrl}{literal}",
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
					"@id":"{/literal}{$THEFULLURL}g/{$domainKey}/{$regionDomainKey}{literal}/#breadcrumblist"
				}
			},
			{
				"@type":"BreadcrumbList",
				"@id":"{/literal}{$THEFULLURL}g/{$domainKey}/{$regionDomainKey}{literal}/#breadcrumblist",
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
							"@id":"{/literal}{$THEFULLURL}g/{$domainKey}{literal}/",
							"name":"{/literal}{$pageTitle}{literal}"
						}
					},
					{
						"@type":"ListItem",
						"position":3,
						"item":{
							{/literal}{if $cityPage}{literal}
							"@id":"{/literal}{$statelink}{literal}",
							"name":"{/literal}{$pageTitle} {$regionStateAbbrev}{literal} State"
							{/literal}{else}{literal}
							"@id":"{/literal}{$THEFULLURL}g/{$domainKey}/{$regionDomainKey}{literal}/",
							"name":"{/literal}{$pageTitle} {$region}{literal}"
							{/literal}{/if}{literal}
						}
					}{/literal}{if $cityPage}{literal},
					{
						"@type":"ListItem",
						"position":4,
						"item":{
							"@id":"{/literal}{$THEFULLURL}g/{$domainKey}/{$regionDomainKey}{literal}/",
							"name":"{/literal}{$pageTitle} {$region}{literal}"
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
<meta property="og:type" content="website"/>
<meta property="og:url" content="{$THEFULLURL}g/{$domainKey}/{$regionDomainKey}/"/>
<meta property="og:title" content="{$pageTitle} {$region}"/>
<meta property="og:image" content="{$FullUrlNoSlash}{$seoImageUrl}"/>
<meta property="og:image:secure_url" content="{$FullUrlNoSlash}{$seoImageUrl}"/>
<meta property="og:image:width" content="850"/>
<meta property="og:image:height" content="475"/>
<meta property="og:image:type" content="image/jpeg" />
<meta property="og:image:alt" content="{$pageTitle} {$region}"/>
<meta property="og:description" content="{$pageDescription}"/>
{*!-- Facebook App ID can be edited in /config/configs/structureddata.inc.php --!*}
<meta property="fb:app_id" content="{$FacebookAppID}" />

{*!-- Twitter Card Structured Data Markup --!*}
<meta name="twitter:card" content="summary"/>
<meta name="twitter:site" content="{$SocMedTwitterFull|replace:'https://twitter.com/':'@'}"/>
<meta name="twitter:title" content="{$pageTitle} {$region}"/>
<meta name="twitter:description" content="{$pageDescription}"/>
<meta name="twitter:image" content="{$FullUrlNoSlash}{$seoImageUrl}"/>
<meta name="twitter:image:alt" content="{$pageTitle} {$region}"/>
{/if}