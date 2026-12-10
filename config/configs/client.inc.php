<?php

// **Edit/Modify This File During Install/Development.** Here's your basic name, address, phone, email info for the client. //

$system = Yunk::getModel('SystemData');
$company = Yunk::getModel('CompanyData');

$companyDetails = $company->getInfoAll(1);
$gMap = html_entity_decode($companyDetails['CompanyMap']);

define('RFC_CO_NAME',$companyDetails['CompanyName']); // {$CompanyName}
define('RFC_CO_NAME_SHORT','Soulegria'); // {$CompanyNameShort}
define('RFC_CO_SLOGAN',$companyDetails['Slogan']); // {$CompanySlogan}
define('RFC_CO_DESCRIP',$companyDetails['CompanyDescription']); // {$CompanyDescription}
define('RFC_CO_STREET',$companyDetails['Address']); // {$CompanyStreet}
define('RFC_CO_CITY',$companyDetails['City']); // {$CompanyCity}
define('RFC_CO_STATE',$companyDetails['State']); // {$CompanyState}
define('RFC_CO_ZIP',$companyDetails['Zip']); // {$CompanyZip}
define('RFC_CO_COUNTRY',$companyDetails['Country']); // {$CompanyCountry}
define('RFC_CO_PHONE',$companyDetails['Phone']); // {$CompanyPhone}
define('RFC_CO_PHONE_LINK',$companyDetails['PhoneLink']); // {$CompanyPhoneLink}
define('RFC_CO_EMAIL',$companyDetails['Email']); // {$CompanyEmail}
define('RFC_CO_MON_OPEN',$companyDetails['MondayOpen']); // {$monOpens}
define('RFC_CO_MON_CLOSE',$companyDetails['MondayClose']); // {$monCloses}
define('RFC_CO_TUE_OPEN',$companyDetails['TuesdayOpen']); // {$tueOpens}
define('RFC_CO_TUE_CLOSE',$companyDetails['TuesdayClose']); // {$tueCloses}
define('RFC_CO_WED_OPEN',$companyDetails['WednesdayOpen']); // {$wedOpens}
define('RFC_CO_WED_CLOSE',$companyDetails['WednesdayClose']); // {$wedCloses}
define('RFC_CO_THU_OPEN',$companyDetails['ThursdayOpen']); // {$thuOpens}
define('RFC_CO_THU_CLOSE',$companyDetails['ThursdayClose']); // {$thuCloses}
define('RFC_CO_FRI_OPEN',$companyDetails['FridayOpen']); // {$friOpens}
define('RFC_CO_FRI_CLOSE',$companyDetails['FridayClose']); // {$friCloses}
define('RFC_CO_SAT_OPEN',$companyDetails['SaturdayOpen']); // {$satOpens}
define('RFC_CO_SAT_CLOSE',$companyDetails['SaturdayClose']); // {$satCloses}
define('RFC_CO_SUN_OPEN',$companyDetails['SundayOpen']); // {$sunOpens}
define('RFC_CO_SUN_CLOSE',$companyDetails['SundayClose']); // {$sunCloses}
define('RFC_CO_MAP_EMBED_URL',$gMap); // {$CompanyMap}
define('RFC_CO_MAP_LINK_URL',$companyDetails['CompanyMapLink']); // {$CompanyMapLink}
define('RFC_CO_EMAIL_FROM',RFC_CO_NAME); // {$CompanyEmailFrom}
define('RFC_SITEMAP',THEFULLWEBURL.'sitemap.xml'); // {$SitemapURL}
?>
