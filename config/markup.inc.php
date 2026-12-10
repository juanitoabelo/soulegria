<?php

// **Not Really Any Need to Edit/Modify This File During Install/Development.** This Structured Data Markup is modified in structureddata.inc.php.. for the client's Google Knowledge Graph. //

$company = Yunk::getModel('CompanyData');

$companyDetails = $company->getInfoAll(1);

$orgType = $companyDetails['TypeCompany'];

if (strlen($companyDetails['TypeCompanyLevel2']) > 0) {
	$orgType = $companyDetails['TypeCompanyLevel2'];
}

if (strlen($companyDetails['TypeCompanyLevel3']) > 0) {
	$orgType = $companyDetails['TypeCompanyLevel3'];
}

//////////////////// MARKUP SCRIPTS \\\\\\\\\\\\\\\\\\\\


// Schema Structured Data Markup script for Company/Business
$homeSchema = '
	<script type="application/ld+json">
	{
		"@context":"https://schema.org",
		"@type":"'.$orgType.'",
		"@id":"'.THEFULLURL.'#organization",
		"name":"'.RFC_CO_NAME.'",
		"url":"'.THEFULLURL.'",
		"slogan":"'.RFC_CO_SLOGAN.'",
		"description": "'.RFC_CO_DESCRIP.'",
		"telephone":"'.RFC_CO_PHONE_LINK.'",
		"areaServed":"'.RFC_CO_CITY.', '.RFC_CO_STATE.'",
		"contactPoint": [
			';
			if (strlen($companyDetails['Phone']) != '') {
				$homeSchema .= '
				{"@type":"ContactPoint",
					"telephone":"+1'.$companyDetails['Phone'].'",
					"contactType":"general inquiries",
					';
					if ($companyDetails['TypeCompany'] == 'Organization') {
						$homeSchema .= '"hoursAvailable": [';
							if ($companyDetails['SundayOpen'] != '') {
								$homeSchema .= '
								{"@type":"OpeningHoursSpecification","dayOfWeek":"Sunday",';
									if ($companyDetails['SundayOpen'] == 0) {
										$homeSchema .= '"opens":"24 hours"';
									} else {
										$homeSchema .= '"opens":"'.$companyDetails['SundayOpen'].'","closes":"'.$companyDetails['SundayClose'].'"';
									}
									$homeSchema .= '
								}';
							}
							if ($companyDetails['MondayOpen'] != '') {
								if ($companyDetails['SundayOpen'] != '') {$homeSchema .= ',';}
								$homeSchema .= '
								{"@type":"OpeningHoursSpecification","dayOfWeek":"Monday",';
									if ($companyDetails['MondayOpen'] == 0) {
										$homeSchema .= '"opens":"24 hours"';
									} else {
										$homeSchema .= '"opens":"'.$companyDetails['MondayOpen'].'","closes":"'.$companyDetails['MondayClose'].'"';
									}
									$homeSchema .= '
								}';
							}
							if ($companyDetails['TuesdayOpen'] != '') {
								if ( ($companyDetails['SundayOpen'] != '') || ($companyDetails['MondayOpen'] != '') ) {$homeSchema .= ',';}
								$homeSchema .= '
								{"@type":"OpeningHoursSpecification","dayOfWeek":"Tuesday",';
									if ($companyDetails['TuesdayOpen'] == 0) {
										$homeSchema .= '"opens":"24 hours"';
									} else {
										$homeSchema .= '"opens":"'.$companyDetails['TuesdayOpen'].'","closes":"'.$companyDetails['TuesdayClose'].'"';
									}
									$homeSchema .= '
								}';
							}
							if ($companyDetails['WednesdayOpen'] != '') {
								if ( ($companyDetails['SundayOpen'] != '') || ($companyDetails['MondayOpen'] != '') || ($companyDetails['TuesdayOpen'] != '') ) {$homeSchema .= ',';}
								$homeSchema .= '
								{"@type":"OpeningHoursSpecification","dayOfWeek":"Wednesday",';
									if ($companyDetails['WednesdayOpen'] == 0) {
										$homeSchema .= '"opens":"24 hours"';
									} else {
										$homeSchema .= '"opens":"'.$companyDetails['WednesdayOpen'].'","closes":"'.$companyDetails['WednesdayClose'].'"';
									}
									$homeSchema .= '
								}';
							}
							if ($companyDetails['ThursdayOpen'] != '') {
								if ( ($companyDetails['SundayOpen'] != '') || ($companyDetails['MondayOpen'] != '') || ($companyDetails['TuesdayOpen'] != '') || ($companyDetails['WednesdayOpen'] != '') ) {$homeSchema .= ',';}
								$homeSchema .= '
								{"@type":"OpeningHoursSpecification","dayOfWeek":"Thursday",';
									if ($companyDetails['ThursdayOpen'] == 0) {
										$homeSchema .= '"opens":"24 hours"';
									} else {
										$homeSchema .= '"opens":"'.$companyDetails['ThursdayOpen'].'","closes":"'.$companyDetails['ThursdayClose'].'"';
									}
									$homeSchema .= '
								}';
							}
							if ($companyDetails['FridayOpen'] != '') {
								if ( ($companyDetails['SundayOpen'] != '') || ($companyDetails['MondayOpen'] != '') || ($companyDetails['TuesdayOpen'] != '') || ($companyDetails['WednesdayOpen'] != '') || ($companyDetails['ThursdayOpen'] != '') ) {$homeSchema .= ',';}
								$homeSchema .= '
								{"@type":"OpeningHoursSpecification","dayOfWeek":"Friday",';
									if ($companyDetails['FridayOpen'] == 0) {
										$homeSchema .= '"opens":"24 hours"';
									} else {
										$homeSchema .= '"opens":"'.$companyDetails['FridayOpen'].'","closes":"'.$companyDetails['FridayClose'].'"';
									}
									$homeSchema .= '
								}';
							}
							if ($companyDetails['SaturdayOpen'] != '') {
								if ( ($companyDetails['SundayOpen'] != '') || ($companyDetails['MondayOpen'] != '') || ($companyDetails['TuesdayOpen'] != '') || ($companyDetails['WednesdayOpen'] != '') || ($companyDetails['ThursdayOpen'] != '') || ($companyDetails['FridayOpen'] != '') ) {$homeSchema .= ',';}
								$homeSchema .= '
								{"@type":"OpeningHoursSpecification","dayOfWeek":"Saturday",';
									if ($companyDetails['SaturdayOpen'] == 0) {
										$homeSchema .= '"opens":"24 hours"';
									} else {
										$homeSchema .= '"opens":"'.$companyDetails['SaturdayOpen'].'","closes":"'.$companyDetails['SaturdayClose'].'"';
									}
									$homeSchema .= '
								}';
							}
							$homeSchema .= '
						],
						';
					}
					$homeSchema .= '
					"availableLanguage": [
						"'.$companyDetails['Language1'].'"
						';
						if (strlen($companyDetails['Language2']) > 0) {
							$homeSchema .= ',
							"'.$companyDetails['Language2'].'"
							';
						}
						$homeSchema .= '
					]
				}
				';
			}
			if (strlen($companyDetails['ContactPhone']) != '') {
				if ($companyDetails['Phone'] != '') {$homeSchema .= ',';}
				$homeSchema .= '
				{"@type":"ContactPoint",
					"telephone":"+1-'.$companyDetails['ContactPhone'].'",
					"contactType":"customer service",
					"availableLanguage": [
						"'.$companyDetails['Language1'].'"
						';
						if (strlen($companyDetails['Language2']) > 0) {
							$homeSchema .= ',
							"'.$companyDetails['Language2'].'"
							';
						}
						$homeSchema .= '
					]
				}
				';
			}
			if (strlen($companyDetails['Fax']) != '') {
				if ( ($companyDetails['Phone'] != '') || ($companyDetails['ContactPhone'] != '') ) {$homeSchema .= ',';}
				$homeSchema .= '
				{"@type":"ContactPoint",
					"faxNumber":"'.$companyDetails['Fax'].'",
					"contactType":"fax"
				}
				';
			}
			if (strlen($companyDetails['Email']) != '') {
				if ( ($companyDetails['Phone'] != '') || ($companyDetails['ContactPhone'] != '') || ($companyDetails['Fax'] != '') ) {$homeSchema .= ',';}
				$homeSchema .= '
				{"@type":"ContactPoint",
					"email":"'.$companyDetails['Email'].'",
					"contactType":"general email inquiries",
					"availableLanguage": [
						"'.$companyDetails['Language1'].'"
						';
						if (strlen($companyDetails['Language2']) > 0) {
							$homeSchema .= ',
							"'.$companyDetails['Language2'].'"
							';
						}
						$homeSchema .= '
					]
				}
				';
			}

			$homeSchema .= '
		],
		';

		$homeSchema .= '
		"address": {
			"@type":"PostalAddress",
			"streetAddress":"'.RFC_CO_STREET.'",
			"addressLocality":"'.RFC_CO_CITY.'",
			"addressRegion":"'.RFC_CO_STATE.'",
			"postalCode":"'.RFC_CO_ZIP.'",
			"addressCountry":"'.RFC_CO_COUNTRY.'"
		},
		';

		$homeSchema .= '
		"logo":"'.THEFULLURL_NO_SLASH.''.$companyDetails['LogoOneByOne'].'",
		"image": [
			"'.THEFULLURL_NO_SLASH.''.$companyDetails['LogoOneByOne'].'",
			"'.THEFULLURL_NO_SLASH.''.$companyDetails['LogoFourByThree'].'",
			"'.THEFULLURL_NO_SLASH.''.$companyDetails['LogoSixteenByNine'].'"
		],
		';

		if ($companyDetails['TypeCompany'] == 'LocalBusiness') {
			$homeSchema .= '"openingHoursSpecification": [';

				if ($companyDetails['SundayOpen'] != '') {
					$homeSchema .= '
					{"@type":"OpeningHoursSpecification","dayOfWeek":"Sunday",';
						if ($companyDetails['SundayOpen'] == 0) {
							$homeSchema .= '"opens":"24 hours"';
						} else {
							$homeSchema .= '"opens":"'.$companyDetails['SundayOpen'].'","closes":"'.$companyDetails['SundayClose'].'"';
						}
						$homeSchema .= '
					}';
				}

				if ($companyDetails['MondayOpen'] != '') {
					if ($companyDetails['SundayOpen'] != '') {$homeSchema .= ',';}
					$homeSchema .= '
					{"@type":"OpeningHoursSpecification","dayOfWeek":"Monday",';
						if ($companyDetails['MondayOpen'] == 0) {
							$homeSchema .= '"opens":"24 hours"';
						} else {
							$homeSchema .= '"opens":"'.$companyDetails['MondayOpen'].'","closes":"'.$companyDetails['MondayClose'].'"';
						}
						$homeSchema .= '
					}';
				}

				if ($companyDetails['TuesdayOpen'] != '') {
					if ( ($companyDetails['SundayOpen'] != '') || ($companyDetails['MondayOpen'] != '') ) {$homeSchema .= ',';}
					$homeSchema .= '
					{"@type":"OpeningHoursSpecification","dayOfWeek":"Tuesday",';
						if ($companyDetails['TuesdayOpen'] == 0) {
							$homeSchema .= '"opens":"24 hours"';
						} else {
							$homeSchema .= '"opens":"'.$companyDetails['TuesdayOpen'].'","closes":"'.$companyDetails['TuesdayClose'].'"';
						}
						$homeSchema .= '
					}';
				}

				if ($companyDetails['WednesdayOpen'] != '') {
					if ( ($companyDetails['SundayOpen'] != '') || ($companyDetails['MondayOpen'] != '') || ($companyDetails['TuesdayOpen'] != '') ) {$homeSchema .= ',';}
					$homeSchema .= '
					{"@type":"OpeningHoursSpecification","dayOfWeek":"Wednesday",';
						if ($companyDetails['WednesdayOpen'] == 0) {
							$homeSchema .= '"opens":"24 hours"';
						} else {
							$homeSchema .= '"opens":"'.$companyDetails['WednesdayOpen'].'","closes":"'.$companyDetails['WednesdayClose'].'"';
						}
						$homeSchema .= '
					}';
				}

				if ($companyDetails['ThursdayOpen'] != '') {
					if ( ($companyDetails['SundayOpen'] != '') || ($companyDetails['MondayOpen'] != '') || ($companyDetails['TuesdayOpen'] != '') || ($companyDetails['WednesdayOpen'] != '') ) {$homeSchema .= ',';}
					$homeSchema .= '
					{"@type":"OpeningHoursSpecification","dayOfWeek":"Thursday",';
						if ($companyDetails['ThursdayOpen'] == 0) {
							$homeSchema .= '"opens":"24 hours"';
						} else {
							$homeSchema .= '"opens":"'.$companyDetails['ThursdayOpen'].'","closes":"'.$companyDetails['ThursdayClose'].'"';
						}
						$homeSchema .= '
					}';
				}

				if ($companyDetails['FridayOpen'] != '') {
					if ( ($companyDetails['SundayOpen'] != '') || ($companyDetails['MondayOpen'] != '') || ($companyDetails['TuesdayOpen'] != '') || ($companyDetails['WednesdayOpen'] != '') || ($companyDetails['ThursdayOpen'] != '') ) {$homeSchema .= ',';}
					$homeSchema .= '
					{"@type":"OpeningHoursSpecification","dayOfWeek":"Friday",';
						if ($companyDetails['FridayOpen'] == 0) {
							$homeSchema .= '"opens":"24 hours"';
						} else {
							$homeSchema .= '"opens":"'.$companyDetails['FridayOpen'].'","closes":"'.$companyDetails['FridayClose'].'"';
						}
						$homeSchema .= '
					}';
				}

				if ($companyDetails['SaturdayOpen'] != '') {
					if ( ($companyDetails['SundayOpen'] != '') || ($companyDetails['MondayOpen'] != '') || ($companyDetails['TuesdayOpen'] != '') || ($companyDetails['WednesdayOpen'] != '') || ($companyDetails['ThursdayOpen'] != '') || ($companyDetails['FridayOpen'] != '') ) {$homeSchema .= ',';}
					$homeSchema .= '
					{"@type":"OpeningHoursSpecification","dayOfWeek":"Saturday",';
						if ($companyDetails['SaturdayOpen'] == 0) {
							$homeSchema .= '"opens":"24 hours"';
						} else {
							$homeSchema .= '"opens":"'.$companyDetails['SaturdayOpen'].'","closes":"'.$companyDetails['SaturdayClose'].'"';
						}
						$homeSchema .= '
					}';
				}

				$homeSchema .= '
			],
			"priceRange": "$$",
			';
		}

		if ( (strlen($companyDetails['FacebookURL']) > 0) || (strlen($companyDetails['TwitterURL']) > 0) || (strlen($companyDetails['YoutubeURL']) > 0) || (strlen($companyDetails['InstagramURL']) > 0) || (strlen($companyDetails['LinkedInURL']) > 0) || (strlen($companyDetails['PinterestURL']) > 0) ) {

			$homeSchema .= '"sameAs": [';

				if (strlen($companyDetails['FacebookURL']) > 0) {
					$homeSchema .= '"'.$companyDetails['FacebookURL'].'"';
				}
				if (strlen($companyDetails['TwitterURL']) > 0) {
					if (strlen($companyDetails['FacebookURL']) > 0) {$homeSchema .= ',';}$homeSchema .= '"'.$companyDetails['TwitterURL'].'"';
				}
				if (strlen($companyDetails['YoutubeURL']) > 0) {
					if ( (strlen($companyDetails['FacebookURL']) > 0) || (strlen($companyDetails['TwitterURL']) > 0) ) {$homeSchema .= ',';}$homeSchema .= '"'.$companyDetails['YoutubeURL'].'"';
				}
				if (strlen($companyDetails['InstagramURL']) > 0) {
					if ( (strlen($companyDetails['FacebookURL']) > 0) || (strlen($companyDetails['TwitterURL']) > 0) || (strlen($companyDetails['YoutubeURL']) > 0) ) {$homeSchema .= ',';}$homeSchema .= '"'.$companyDetails['InstagramURL'].'"';
				}
				if (strlen($companyDetails['LinkedInURL']) > 0) {
					if ( (strlen($companyDetails['FacebookURL']) > 0) || (strlen($companyDetails['TwitterURL']) > 0) || (strlen($companyDetails['YoutubeURL']) > 0) || (strlen($companyDetails['InstagramURL']) > 0) ) {$homeSchema .= ',';}$homeSchema .= '"'.$companyDetails['LinkedInURL'].'"';
				}
				if (strlen($companyDetails['PinterestURL']) > 0) {
					if ( (strlen($companyDetails['FacebookURL']) > 0) || (strlen($companyDetails['TwitterURL']) > 0) || (strlen($companyDetails['YoutubeURL']) > 0) || (strlen($companyDetails['InstagramURL']) > 0) || (strlen($companyDetails['LinkedInURL']) > 0) ) {$homeSchema .= ',';}$homeSchema .= '"'.$companyDetails['PinterestURL'].'"';
				}
				$homeSchema .= '
			],
			';
		}

		$homeSchema .= '
		"naics": ['.NAICS.']
	}
	</script>
';


define('SCRIPT_SCHEMA_GKG',$homeSchema);
define('SCRIPT_ORG_TYPE',$orgType);

define('SCRIPT_SPATIAL_COV_REGION','
	"spatialCoverage": {
		"@type": "Place",
		"name":"~region~"
	}
');

define('SCRIPT_AUDIENCE','
	"audience": {
		"@type":"'.TYPE_SCHEMA_CONTENT_AUD.'",
		"audienceType": [
			"'.PROP_AUDIENCE_CONTENT_TYPE1.'",
			"'.PROP_AUDIENCE_CONTENT_TYPE2.'",
			"'.PROP_AUDIENCE_CONTENT_TYPE3.'"
		]
	}
'); // {$AudienceScript}

define('SCRIPT_AUDIENCE_WITHREGION','
	"audience": {
		"@type":"'.TYPE_SCHEMA_CONTENT_AUD.'",
		"audienceType": [
			"'.PROP_AUDIENCE_CONTENT_TYPE1.'",
			"'.PROP_AUDIENCE_CONTENT_TYPE2.'",
			"'.PROP_AUDIENCE_CONTENT_TYPE3.'"
		],
		"geographicArea": {
			"@type":"AdministrativeArea",
			"name":"~region~"
		}
	}
'); // {$AudienceScriptRegion}

// The three variables below are primarily used for structured data markup //
define('LOGO_1X1',THEFULLURL_NO_SLASH.$companyDetails['LogoOneByOne']); // {$Logo1x1}
define('LOGO_4X3',THEFULLURL_NO_SLASH.$companyDetails['LogoFourByThree']); // {$Logo4x3}
define('LOGO_16X9',THEFULLURL_NO_SLASH.$companyDetails['LogoSixteenByNine']); // {$Logo16x9}

// Three constants below are currently unused
define('SCRIPT_SCHEMA_HOME','');
define('SCRIPT_OG_HOME','');
define('SCRIPT_TWCARD_HOME','');

?>
