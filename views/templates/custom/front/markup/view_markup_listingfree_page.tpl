{*!-- Free Listing Page - Schema Structured Data Markup --!*}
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
				"@type":"ProfilePage",
				"@id":"{/literal}{$FullUrlNoSlash}{$listingURL}{literal}#profilepage",
				"url":"{/literal}{$FullUrlNoSlash}{$listingURL}{literal}",
				"name":"{/literal}{$listingTitle}{literal}",
				"inLanguage":"en-US",
				"about":{
					"@type":"Thing",
					"name":[
						"aviation jobs and careers",
						"flight training",
						"pilot licensure"
					]
				},
				"provider":{
					"@type":"School",
					"name":"{/literal}{$listingTitle}{literal}",
					"logo":{
						"@type":"ImageObject",
						"@id":"{/literal}{$FullUrlNoSlash}{$listingURL}{literal}#logo",
						"url":"{/literal}{$FullUrlNoSlash}{$listingLogo}{literal}",
						"width": 500,
						"height": 500
					},
					"location":{
						"@type":"Place",
						"@id":"{/literal}{$FullUrlNoSlash}{$listingURL}{literal}#place",
						"hasMap":"https://www.google.com/maps/embed/v1/place?key=AIzaSyA43LRXJGfjngm9v9uqZAo9LwnhbI3Hbrk&q={/literal}{$listingAddress}{literal}",
						"address":{
							"@type":"PostalAddress",
							"addressLocality":"{/literal}{$listingCity}{literal}",
							"addressRegion":"{/literal}{$listingState}{literal}",
							"addressCountry":"USA"
						}
					},
					"areaServed":{
						"@type":"AdministrativeArea",
						"name":"{/literal}{$listingState}{literal}"
					}
				},
				"contentLocation":{
					"@id":"{/literal}{$FullUrlNoSlash}{$listingURL}{literal}#place"
				},
				{/literal}{$AudienceScript}{literal},
				"primaryImageOfPage":{
					"@id":"{/literal}{$FullUrlNoSlash}{$listingURL}{literal}#logo"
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
					"@id":"{/literal}{$FullUrlNoSlash}{$listingURL}{literal}#breadcrumblist"
				}
			},
			{
				"@type":"BreadcrumbList",
				"@id":"{/literal}{$FullUrlNoSlash}{$listingURL}{literal}#breadcrumblist",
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
							"@id":"{/literal}{$FullUrlNoSlash}{$listingURL}{literal}",
							"name":"{/literal}{$listingTitle}{literal}"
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
<meta property="og:url" content="{$FullUrlNoSlash}{$listingURL}"/>
<meta property="og:title" content="{$listingTitle}"/>
<meta property="og:image" content="{$FullUrlNoSlash}{$listingLogo}"/>
<meta property="og:image:secure_url" content="{$FullUrlNoSlash}{$listingLogo}"/>
<meta property="og:image:width" content="500"/>
<meta property="og:image:height" content="500"/>
<meta property="og:image:type" content="image/jpeg" />
<meta property="og:image:alt" content="{$listingTitle}"/>
{*!-- Facebook App ID can be edited in /config/configs/structureddata.inc.php --!*}
<meta property="fb:app_id" content="{$FacebookAppID}" />

{*!-- Twitter Card Structured Data Markup --!*}
<meta name="twitter:card" content="summary"/>
<meta name="twitter:site" content="{$SocMedTwitterFull|replace:'https://twitter.com/':'@'}"/>
<meta name="twitter:title" content="{$listingTitle}"/>
<meta name="twitter:image" content="{$FullUrlNoSlash}{$listingLogo}"/>
<meta name="twitter:image:alt" content="{$listingTitle}"/>