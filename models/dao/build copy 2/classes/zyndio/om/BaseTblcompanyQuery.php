<?php


/**
 * Base class that represents a query for the 'tblCompany' table.
 *
 * 
 *
 * @method     TblcompanyQuery orderByCompanyID($order = Criteria::ASC) Order by the CompanyID column
 * @method     TblcompanyQuery orderByCompanyName($order = Criteria::ASC) Order by the CompanyName column
 * @method     TblcompanyQuery orderByCompanyLogo($order = Criteria::ASC) Order by the CompanyLogo column
 * @method     TblcompanyQuery orderByCompanyType($order = Criteria::ASC) Order by the CompanyType column
 * @method     TblcompanyQuery orderByInfluencerOrAdvocate($order = Criteria::ASC) Order by the InfluencerOrAdvocate column
 * @method     TblcompanyQuery orderByEnteredBy($order = Criteria::ASC) Order by the EnteredBy column
 * @method     TblcompanyQuery orderBySlogan($order = Criteria::ASC) Order by the Slogan column
 * @method     TblcompanyQuery orderByAddress($order = Criteria::ASC) Order by the Address column
 * @method     TblcompanyQuery orderByCity($order = Criteria::ASC) Order by the City column
 * @method     TblcompanyQuery orderByState($order = Criteria::ASC) Order by the State column
 * @method     TblcompanyQuery orderByZip($order = Criteria::ASC) Order by the Zip column
 * @method     TblcompanyQuery orderByCountry($order = Criteria::ASC) Order by the Country column
 * @method     TblcompanyQuery orderByPhone($order = Criteria::ASC) Order by the Phone column
 * @method     TblcompanyQuery orderByPhoneLink($order = Criteria::ASC) Order by the PhoneLink column
 * @method     TblcompanyQuery orderByEmail($order = Criteria::ASC) Order by the Email column
 * @method     TblcompanyQuery orderByFacebookURL($order = Criteria::ASC) Order by the FacebookURL column
 * @method     TblcompanyQuery orderByTwitterURL($order = Criteria::ASC) Order by the TwitterURL column
 * @method     TblcompanyQuery orderByTypeCompany($order = Criteria::ASC) Order by the TypeCompany column
 * @method     TblcompanyQuery orderByTypeCompanyLevel2($order = Criteria::ASC) Order by the TypeCompanyLevel2 column
 * @method     TblcompanyQuery orderByTypeCompanyLevel3($order = Criteria::ASC) Order by the TypeCompanyLevel3 column
 * @method     TblcompanyQuery orderByCompanyDescription($order = Criteria::ASC) Order by the CompanyDescription column
 * @method     TblcompanyQuery orderByLanguage1($order = Criteria::ASC) Order by the Language1 column
 * @method     TblcompanyQuery orderByLanguage2($order = Criteria::ASC) Order by the Language2 column
 * @method     TblcompanyQuery orderByContactPhone($order = Criteria::ASC) Order by the ContactPhone column
 * @method     TblcompanyQuery orderByLat($order = Criteria::ASC) Order by the Lat column
 * @method     TblcompanyQuery orderByLon($order = Criteria::ASC) Order by the Lon column
 * @method     TblcompanyQuery orderByLogoOneByOne($order = Criteria::ASC) Order by the LogoOneByOne column
 * @method     TblcompanyQuery orderByLogoFourByThree($order = Criteria::ASC) Order by the LogoFourByThree column
 * @method     TblcompanyQuery orderByLogoSixteenByNine($order = Criteria::ASC) Order by the LogoSixteenByNine column
 * @method     TblcompanyQuery orderByFax($order = Criteria::ASC) Order by the Fax column
 * @method     TblcompanyQuery orderByFacebookPixel($order = Criteria::ASC) Order by the FacebookPixel column
 * @method     TblcompanyQuery orderByAnalyticsID($order = Criteria::ASC) Order by the AnalyticsID column
 * @method     TblcompanyQuery orderByAnalyticsAPIID($order = Criteria::ASC) Order by the AnalyticsAPIID column
 * @method     TblcompanyQuery orderByGoogleVerification($order = Criteria::ASC) Order by the GoogleVerification column
 * @method     TblcompanyQuery orderByYoutubeURL($order = Criteria::ASC) Order by the YoutubeURL column
 * @method     TblcompanyQuery orderByInstagramURL($order = Criteria::ASC) Order by the InstagramURL column
 * @method     TblcompanyQuery orderByLinkedInURL($order = Criteria::ASC) Order by the LinkedInURL column
 * @method     TblcompanyQuery orderByPinterestURL($order = Criteria::ASC) Order by the PinterestURL column
 * @method     TblcompanyQuery orderByCompanyMap($order = Criteria::ASC) Order by the CompanyMap column
 * @method     TblcompanyQuery orderByNewPatients($order = Criteria::ASC) Order by the NewPatients column
 * @method     TblcompanyQuery orderByMedicalSpecialty($order = Criteria::ASC) Order by the MedicalSpecialty column
 * @method     TblcompanyQuery orderByAvailableService($order = Criteria::ASC) Order by the AvailableService column
 * @method     TblcompanyQuery orderByPriceRange($order = Criteria::ASC) Order by the PriceRange column
 * @method     TblcompanyQuery orderByPaymentAccepted($order = Criteria::ASC) Order by the PaymentAccepted column
 * @method     TblcompanyQuery orderByMondayOpen($order = Criteria::ASC) Order by the MondayOpen column
 * @method     TblcompanyQuery orderByMondayClose($order = Criteria::ASC) Order by the MondayClose column
 * @method     TblcompanyQuery orderByTuesdayOpen($order = Criteria::ASC) Order by the TuesdayOpen column
 * @method     TblcompanyQuery orderByTuesdayClose($order = Criteria::ASC) Order by the TuesdayClose column
 * @method     TblcompanyQuery orderByWednesdayOpen($order = Criteria::ASC) Order by the WednesdayOpen column
 * @method     TblcompanyQuery orderByWednesdayClose($order = Criteria::ASC) Order by the WednesdayClose column
 * @method     TblcompanyQuery orderByThursdayOpen($order = Criteria::ASC) Order by the ThursdayOpen column
 * @method     TblcompanyQuery orderByThursdayClose($order = Criteria::ASC) Order by the ThursdayClose column
 * @method     TblcompanyQuery orderByFridayOpen($order = Criteria::ASC) Order by the FridayOpen column
 * @method     TblcompanyQuery orderByFridayClose($order = Criteria::ASC) Order by the FridayClose column
 * @method     TblcompanyQuery orderBySaturdayOpen($order = Criteria::ASC) Order by the SaturdayOpen column
 * @method     TblcompanyQuery orderBySaturdayClose($order = Criteria::ASC) Order by the SaturdayClose column
 * @method     TblcompanyQuery orderBySundayOpen($order = Criteria::ASC) Order by the SundayOpen column
 * @method     TblcompanyQuery orderBySundayClose($order = Criteria::ASC) Order by the SundayClose column
 * @method     TblcompanyQuery orderByRecaptchaKey($order = Criteria::ASC) Order by the RecaptchaKey column
 * @method     TblcompanyQuery orderByRecaptchaSecret($order = Criteria::ASC) Order by the RecaptchaSecret column
 * @method     TblcompanyQuery orderByContentAudience1($order = Criteria::ASC) Order by the ContentAudience1 column
 * @method     TblcompanyQuery orderByContentAudience2($order = Criteria::ASC) Order by the ContentAudience2 column
 * @method     TblcompanyQuery orderByContentAudience3($order = Criteria::ASC) Order by the ContentAudience3 column
 * @method     TblcompanyQuery orderByCompanyMapLink($order = Criteria::ASC) Order by the CompanyMapLink column
 *
 * @method     TblcompanyQuery groupByCompanyID() Group by the CompanyID column
 * @method     TblcompanyQuery groupByCompanyName() Group by the CompanyName column
 * @method     TblcompanyQuery groupByCompanyLogo() Group by the CompanyLogo column
 * @method     TblcompanyQuery groupByCompanyType() Group by the CompanyType column
 * @method     TblcompanyQuery groupByInfluencerOrAdvocate() Group by the InfluencerOrAdvocate column
 * @method     TblcompanyQuery groupByEnteredBy() Group by the EnteredBy column
 * @method     TblcompanyQuery groupBySlogan() Group by the Slogan column
 * @method     TblcompanyQuery groupByAddress() Group by the Address column
 * @method     TblcompanyQuery groupByCity() Group by the City column
 * @method     TblcompanyQuery groupByState() Group by the State column
 * @method     TblcompanyQuery groupByZip() Group by the Zip column
 * @method     TblcompanyQuery groupByCountry() Group by the Country column
 * @method     TblcompanyQuery groupByPhone() Group by the Phone column
 * @method     TblcompanyQuery groupByPhoneLink() Group by the PhoneLink column
 * @method     TblcompanyQuery groupByEmail() Group by the Email column
 * @method     TblcompanyQuery groupByFacebookURL() Group by the FacebookURL column
 * @method     TblcompanyQuery groupByTwitterURL() Group by the TwitterURL column
 * @method     TblcompanyQuery groupByTypeCompany() Group by the TypeCompany column
 * @method     TblcompanyQuery groupByTypeCompanyLevel2() Group by the TypeCompanyLevel2 column
 * @method     TblcompanyQuery groupByTypeCompanyLevel3() Group by the TypeCompanyLevel3 column
 * @method     TblcompanyQuery groupByCompanyDescription() Group by the CompanyDescription column
 * @method     TblcompanyQuery groupByLanguage1() Group by the Language1 column
 * @method     TblcompanyQuery groupByLanguage2() Group by the Language2 column
 * @method     TblcompanyQuery groupByContactPhone() Group by the ContactPhone column
 * @method     TblcompanyQuery groupByLat() Group by the Lat column
 * @method     TblcompanyQuery groupByLon() Group by the Lon column
 * @method     TblcompanyQuery groupByLogoOneByOne() Group by the LogoOneByOne column
 * @method     TblcompanyQuery groupByLogoFourByThree() Group by the LogoFourByThree column
 * @method     TblcompanyQuery groupByLogoSixteenByNine() Group by the LogoSixteenByNine column
 * @method     TblcompanyQuery groupByFax() Group by the Fax column
 * @method     TblcompanyQuery groupByFacebookPixel() Group by the FacebookPixel column
 * @method     TblcompanyQuery groupByAnalyticsID() Group by the AnalyticsID column
 * @method     TblcompanyQuery groupByAnalyticsAPIID() Group by the AnalyticsAPIID column
 * @method     TblcompanyQuery groupByGoogleVerification() Group by the GoogleVerification column
 * @method     TblcompanyQuery groupByYoutubeURL() Group by the YoutubeURL column
 * @method     TblcompanyQuery groupByInstagramURL() Group by the InstagramURL column
 * @method     TblcompanyQuery groupByLinkedInURL() Group by the LinkedInURL column
 * @method     TblcompanyQuery groupByPinterestURL() Group by the PinterestURL column
 * @method     TblcompanyQuery groupByCompanyMap() Group by the CompanyMap column
 * @method     TblcompanyQuery groupByNewPatients() Group by the NewPatients column
 * @method     TblcompanyQuery groupByMedicalSpecialty() Group by the MedicalSpecialty column
 * @method     TblcompanyQuery groupByAvailableService() Group by the AvailableService column
 * @method     TblcompanyQuery groupByPriceRange() Group by the PriceRange column
 * @method     TblcompanyQuery groupByPaymentAccepted() Group by the PaymentAccepted column
 * @method     TblcompanyQuery groupByMondayOpen() Group by the MondayOpen column
 * @method     TblcompanyQuery groupByMondayClose() Group by the MondayClose column
 * @method     TblcompanyQuery groupByTuesdayOpen() Group by the TuesdayOpen column
 * @method     TblcompanyQuery groupByTuesdayClose() Group by the TuesdayClose column
 * @method     TblcompanyQuery groupByWednesdayOpen() Group by the WednesdayOpen column
 * @method     TblcompanyQuery groupByWednesdayClose() Group by the WednesdayClose column
 * @method     TblcompanyQuery groupByThursdayOpen() Group by the ThursdayOpen column
 * @method     TblcompanyQuery groupByThursdayClose() Group by the ThursdayClose column
 * @method     TblcompanyQuery groupByFridayOpen() Group by the FridayOpen column
 * @method     TblcompanyQuery groupByFridayClose() Group by the FridayClose column
 * @method     TblcompanyQuery groupBySaturdayOpen() Group by the SaturdayOpen column
 * @method     TblcompanyQuery groupBySaturdayClose() Group by the SaturdayClose column
 * @method     TblcompanyQuery groupBySundayOpen() Group by the SundayOpen column
 * @method     TblcompanyQuery groupBySundayClose() Group by the SundayClose column
 * @method     TblcompanyQuery groupByRecaptchaKey() Group by the RecaptchaKey column
 * @method     TblcompanyQuery groupByRecaptchaSecret() Group by the RecaptchaSecret column
 * @method     TblcompanyQuery groupByContentAudience1() Group by the ContentAudience1 column
 * @method     TblcompanyQuery groupByContentAudience2() Group by the ContentAudience2 column
 * @method     TblcompanyQuery groupByContentAudience3() Group by the ContentAudience3 column
 * @method     TblcompanyQuery groupByCompanyMapLink() Group by the CompanyMapLink column
 *
 * @method     TblcompanyQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblcompanyQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblcompanyQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblcompany findOne(PropelPDO $con = null) Return the first Tblcompany matching the query
 * @method     Tblcompany findOneOrCreate(PropelPDO $con = null) Return the first Tblcompany matching the query, or a new Tblcompany object populated from the query conditions when no match is found
 *
 * @method     Tblcompany findOneByCompanyID(int $CompanyID) Return the first Tblcompany filtered by the CompanyID column
 * @method     Tblcompany findOneByCompanyName(string $CompanyName) Return the first Tblcompany filtered by the CompanyName column
 * @method     Tblcompany findOneByCompanyLogo(string $CompanyLogo) Return the first Tblcompany filtered by the CompanyLogo column
 * @method     Tblcompany findOneByCompanyType(int $CompanyType) Return the first Tblcompany filtered by the CompanyType column
 * @method     Tblcompany findOneByInfluencerOrAdvocate(string $InfluencerOrAdvocate) Return the first Tblcompany filtered by the InfluencerOrAdvocate column
 * @method     Tblcompany findOneByEnteredBy(int $EnteredBy) Return the first Tblcompany filtered by the EnteredBy column
 * @method     Tblcompany findOneBySlogan(string $Slogan) Return the first Tblcompany filtered by the Slogan column
 * @method     Tblcompany findOneByAddress(string $Address) Return the first Tblcompany filtered by the Address column
 * @method     Tblcompany findOneByCity(string $City) Return the first Tblcompany filtered by the City column
 * @method     Tblcompany findOneByState(string $State) Return the first Tblcompany filtered by the State column
 * @method     Tblcompany findOneByZip(string $Zip) Return the first Tblcompany filtered by the Zip column
 * @method     Tblcompany findOneByCountry(string $Country) Return the first Tblcompany filtered by the Country column
 * @method     Tblcompany findOneByPhone(string $Phone) Return the first Tblcompany filtered by the Phone column
 * @method     Tblcompany findOneByPhoneLink(string $PhoneLink) Return the first Tblcompany filtered by the PhoneLink column
 * @method     Tblcompany findOneByEmail(string $Email) Return the first Tblcompany filtered by the Email column
 * @method     Tblcompany findOneByFacebookURL(string $FacebookURL) Return the first Tblcompany filtered by the FacebookURL column
 * @method     Tblcompany findOneByTwitterURL(string $TwitterURL) Return the first Tblcompany filtered by the TwitterURL column
 * @method     Tblcompany findOneByTypeCompany(string $TypeCompany) Return the first Tblcompany filtered by the TypeCompany column
 * @method     Tblcompany findOneByTypeCompanyLevel2(string $TypeCompanyLevel2) Return the first Tblcompany filtered by the TypeCompanyLevel2 column
 * @method     Tblcompany findOneByTypeCompanyLevel3(string $TypeCompanyLevel3) Return the first Tblcompany filtered by the TypeCompanyLevel3 column
 * @method     Tblcompany findOneByCompanyDescription(string $CompanyDescription) Return the first Tblcompany filtered by the CompanyDescription column
 * @method     Tblcompany findOneByLanguage1(string $Language1) Return the first Tblcompany filtered by the Language1 column
 * @method     Tblcompany findOneByLanguage2(string $Language2) Return the first Tblcompany filtered by the Language2 column
 * @method     Tblcompany findOneByContactPhone(string $ContactPhone) Return the first Tblcompany filtered by the ContactPhone column
 * @method     Tblcompany findOneByLat(string $Lat) Return the first Tblcompany filtered by the Lat column
 * @method     Tblcompany findOneByLon(string $Lon) Return the first Tblcompany filtered by the Lon column
 * @method     Tblcompany findOneByLogoOneByOne(string $LogoOneByOne) Return the first Tblcompany filtered by the LogoOneByOne column
 * @method     Tblcompany findOneByLogoFourByThree(string $LogoFourByThree) Return the first Tblcompany filtered by the LogoFourByThree column
 * @method     Tblcompany findOneByLogoSixteenByNine(string $LogoSixteenByNine) Return the first Tblcompany filtered by the LogoSixteenByNine column
 * @method     Tblcompany findOneByFax(string $Fax) Return the first Tblcompany filtered by the Fax column
 * @method     Tblcompany findOneByFacebookPixel(string $FacebookPixel) Return the first Tblcompany filtered by the FacebookPixel column
 * @method     Tblcompany findOneByAnalyticsID(string $AnalyticsID) Return the first Tblcompany filtered by the AnalyticsID column
 * @method     Tblcompany findOneByAnalyticsAPIID(string $AnalyticsAPIID) Return the first Tblcompany filtered by the AnalyticsAPIID column
 * @method     Tblcompany findOneByGoogleVerification(string $GoogleVerification) Return the first Tblcompany filtered by the GoogleVerification column
 * @method     Tblcompany findOneByYoutubeURL(string $YoutubeURL) Return the first Tblcompany filtered by the YoutubeURL column
 * @method     Tblcompany findOneByInstagramURL(string $InstagramURL) Return the first Tblcompany filtered by the InstagramURL column
 * @method     Tblcompany findOneByLinkedInURL(string $LinkedInURL) Return the first Tblcompany filtered by the LinkedInURL column
 * @method     Tblcompany findOneByPinterestURL(string $PinterestURL) Return the first Tblcompany filtered by the PinterestURL column
 * @method     Tblcompany findOneByCompanyMap(string $CompanyMap) Return the first Tblcompany filtered by the CompanyMap column
 * @method     Tblcompany findOneByNewPatients(string $NewPatients) Return the first Tblcompany filtered by the NewPatients column
 * @method     Tblcompany findOneByMedicalSpecialty(string $MedicalSpecialty) Return the first Tblcompany filtered by the MedicalSpecialty column
 * @method     Tblcompany findOneByAvailableService(string $AvailableService) Return the first Tblcompany filtered by the AvailableService column
 * @method     Tblcompany findOneByPriceRange(string $PriceRange) Return the first Tblcompany filtered by the PriceRange column
 * @method     Tblcompany findOneByPaymentAccepted(string $PaymentAccepted) Return the first Tblcompany filtered by the PaymentAccepted column
 * @method     Tblcompany findOneByMondayOpen(string $MondayOpen) Return the first Tblcompany filtered by the MondayOpen column
 * @method     Tblcompany findOneByMondayClose(string $MondayClose) Return the first Tblcompany filtered by the MondayClose column
 * @method     Tblcompany findOneByTuesdayOpen(string $TuesdayOpen) Return the first Tblcompany filtered by the TuesdayOpen column
 * @method     Tblcompany findOneByTuesdayClose(string $TuesdayClose) Return the first Tblcompany filtered by the TuesdayClose column
 * @method     Tblcompany findOneByWednesdayOpen(string $WednesdayOpen) Return the first Tblcompany filtered by the WednesdayOpen column
 * @method     Tblcompany findOneByWednesdayClose(string $WednesdayClose) Return the first Tblcompany filtered by the WednesdayClose column
 * @method     Tblcompany findOneByThursdayOpen(string $ThursdayOpen) Return the first Tblcompany filtered by the ThursdayOpen column
 * @method     Tblcompany findOneByThursdayClose(string $ThursdayClose) Return the first Tblcompany filtered by the ThursdayClose column
 * @method     Tblcompany findOneByFridayOpen(string $FridayOpen) Return the first Tblcompany filtered by the FridayOpen column
 * @method     Tblcompany findOneByFridayClose(string $FridayClose) Return the first Tblcompany filtered by the FridayClose column
 * @method     Tblcompany findOneBySaturdayOpen(string $SaturdayOpen) Return the first Tblcompany filtered by the SaturdayOpen column
 * @method     Tblcompany findOneBySaturdayClose(string $SaturdayClose) Return the first Tblcompany filtered by the SaturdayClose column
 * @method     Tblcompany findOneBySundayOpen(string $SundayOpen) Return the first Tblcompany filtered by the SundayOpen column
 * @method     Tblcompany findOneBySundayClose(string $SundayClose) Return the first Tblcompany filtered by the SundayClose column
 * @method     Tblcompany findOneByRecaptchaKey(string $RecaptchaKey) Return the first Tblcompany filtered by the RecaptchaKey column
 * @method     Tblcompany findOneByRecaptchaSecret(string $RecaptchaSecret) Return the first Tblcompany filtered by the RecaptchaSecret column
 * @method     Tblcompany findOneByContentAudience1(string $ContentAudience1) Return the first Tblcompany filtered by the ContentAudience1 column
 * @method     Tblcompany findOneByContentAudience2(string $ContentAudience2) Return the first Tblcompany filtered by the ContentAudience2 column
 * @method     Tblcompany findOneByContentAudience3(string $ContentAudience3) Return the first Tblcompany filtered by the ContentAudience3 column
 * @method     Tblcompany findOneByCompanyMapLink(string $CompanyMapLink) Return the first Tblcompany filtered by the CompanyMapLink column
 *
 * @method     array findByCompanyID(int $CompanyID) Return Tblcompany objects filtered by the CompanyID column
 * @method     array findByCompanyName(string $CompanyName) Return Tblcompany objects filtered by the CompanyName column
 * @method     array findByCompanyLogo(string $CompanyLogo) Return Tblcompany objects filtered by the CompanyLogo column
 * @method     array findByCompanyType(int $CompanyType) Return Tblcompany objects filtered by the CompanyType column
 * @method     array findByInfluencerOrAdvocate(string $InfluencerOrAdvocate) Return Tblcompany objects filtered by the InfluencerOrAdvocate column
 * @method     array findByEnteredBy(int $EnteredBy) Return Tblcompany objects filtered by the EnteredBy column
 * @method     array findBySlogan(string $Slogan) Return Tblcompany objects filtered by the Slogan column
 * @method     array findByAddress(string $Address) Return Tblcompany objects filtered by the Address column
 * @method     array findByCity(string $City) Return Tblcompany objects filtered by the City column
 * @method     array findByState(string $State) Return Tblcompany objects filtered by the State column
 * @method     array findByZip(string $Zip) Return Tblcompany objects filtered by the Zip column
 * @method     array findByCountry(string $Country) Return Tblcompany objects filtered by the Country column
 * @method     array findByPhone(string $Phone) Return Tblcompany objects filtered by the Phone column
 * @method     array findByPhoneLink(string $PhoneLink) Return Tblcompany objects filtered by the PhoneLink column
 * @method     array findByEmail(string $Email) Return Tblcompany objects filtered by the Email column
 * @method     array findByFacebookURL(string $FacebookURL) Return Tblcompany objects filtered by the FacebookURL column
 * @method     array findByTwitterURL(string $TwitterURL) Return Tblcompany objects filtered by the TwitterURL column
 * @method     array findByTypeCompany(string $TypeCompany) Return Tblcompany objects filtered by the TypeCompany column
 * @method     array findByTypeCompanyLevel2(string $TypeCompanyLevel2) Return Tblcompany objects filtered by the TypeCompanyLevel2 column
 * @method     array findByTypeCompanyLevel3(string $TypeCompanyLevel3) Return Tblcompany objects filtered by the TypeCompanyLevel3 column
 * @method     array findByCompanyDescription(string $CompanyDescription) Return Tblcompany objects filtered by the CompanyDescription column
 * @method     array findByLanguage1(string $Language1) Return Tblcompany objects filtered by the Language1 column
 * @method     array findByLanguage2(string $Language2) Return Tblcompany objects filtered by the Language2 column
 * @method     array findByContactPhone(string $ContactPhone) Return Tblcompany objects filtered by the ContactPhone column
 * @method     array findByLat(string $Lat) Return Tblcompany objects filtered by the Lat column
 * @method     array findByLon(string $Lon) Return Tblcompany objects filtered by the Lon column
 * @method     array findByLogoOneByOne(string $LogoOneByOne) Return Tblcompany objects filtered by the LogoOneByOne column
 * @method     array findByLogoFourByThree(string $LogoFourByThree) Return Tblcompany objects filtered by the LogoFourByThree column
 * @method     array findByLogoSixteenByNine(string $LogoSixteenByNine) Return Tblcompany objects filtered by the LogoSixteenByNine column
 * @method     array findByFax(string $Fax) Return Tblcompany objects filtered by the Fax column
 * @method     array findByFacebookPixel(string $FacebookPixel) Return Tblcompany objects filtered by the FacebookPixel column
 * @method     array findByAnalyticsID(string $AnalyticsID) Return Tblcompany objects filtered by the AnalyticsID column
 * @method     array findByAnalyticsAPIID(string $AnalyticsAPIID) Return Tblcompany objects filtered by the AnalyticsAPIID column
 * @method     array findByGoogleVerification(string $GoogleVerification) Return Tblcompany objects filtered by the GoogleVerification column
 * @method     array findByYoutubeURL(string $YoutubeURL) Return Tblcompany objects filtered by the YoutubeURL column
 * @method     array findByInstagramURL(string $InstagramURL) Return Tblcompany objects filtered by the InstagramURL column
 * @method     array findByLinkedInURL(string $LinkedInURL) Return Tblcompany objects filtered by the LinkedInURL column
 * @method     array findByPinterestURL(string $PinterestURL) Return Tblcompany objects filtered by the PinterestURL column
 * @method     array findByCompanyMap(string $CompanyMap) Return Tblcompany objects filtered by the CompanyMap column
 * @method     array findByNewPatients(string $NewPatients) Return Tblcompany objects filtered by the NewPatients column
 * @method     array findByMedicalSpecialty(string $MedicalSpecialty) Return Tblcompany objects filtered by the MedicalSpecialty column
 * @method     array findByAvailableService(string $AvailableService) Return Tblcompany objects filtered by the AvailableService column
 * @method     array findByPriceRange(string $PriceRange) Return Tblcompany objects filtered by the PriceRange column
 * @method     array findByPaymentAccepted(string $PaymentAccepted) Return Tblcompany objects filtered by the PaymentAccepted column
 * @method     array findByMondayOpen(string $MondayOpen) Return Tblcompany objects filtered by the MondayOpen column
 * @method     array findByMondayClose(string $MondayClose) Return Tblcompany objects filtered by the MondayClose column
 * @method     array findByTuesdayOpen(string $TuesdayOpen) Return Tblcompany objects filtered by the TuesdayOpen column
 * @method     array findByTuesdayClose(string $TuesdayClose) Return Tblcompany objects filtered by the TuesdayClose column
 * @method     array findByWednesdayOpen(string $WednesdayOpen) Return Tblcompany objects filtered by the WednesdayOpen column
 * @method     array findByWednesdayClose(string $WednesdayClose) Return Tblcompany objects filtered by the WednesdayClose column
 * @method     array findByThursdayOpen(string $ThursdayOpen) Return Tblcompany objects filtered by the ThursdayOpen column
 * @method     array findByThursdayClose(string $ThursdayClose) Return Tblcompany objects filtered by the ThursdayClose column
 * @method     array findByFridayOpen(string $FridayOpen) Return Tblcompany objects filtered by the FridayOpen column
 * @method     array findByFridayClose(string $FridayClose) Return Tblcompany objects filtered by the FridayClose column
 * @method     array findBySaturdayOpen(string $SaturdayOpen) Return Tblcompany objects filtered by the SaturdayOpen column
 * @method     array findBySaturdayClose(string $SaturdayClose) Return Tblcompany objects filtered by the SaturdayClose column
 * @method     array findBySundayOpen(string $SundayOpen) Return Tblcompany objects filtered by the SundayOpen column
 * @method     array findBySundayClose(string $SundayClose) Return Tblcompany objects filtered by the SundayClose column
 * @method     array findByRecaptchaKey(string $RecaptchaKey) Return Tblcompany objects filtered by the RecaptchaKey column
 * @method     array findByRecaptchaSecret(string $RecaptchaSecret) Return Tblcompany objects filtered by the RecaptchaSecret column
 * @method     array findByContentAudience1(string $ContentAudience1) Return Tblcompany objects filtered by the ContentAudience1 column
 * @method     array findByContentAudience2(string $ContentAudience2) Return Tblcompany objects filtered by the ContentAudience2 column
 * @method     array findByContentAudience3(string $ContentAudience3) Return Tblcompany objects filtered by the ContentAudience3 column
 * @method     array findByCompanyMapLink(string $CompanyMapLink) Return Tblcompany objects filtered by the CompanyMapLink column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblcompanyQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblcompanyQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblcompany', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblcompanyQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblcompanyQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblcompanyQuery) {
			return $criteria;
		}
		$query = new TblcompanyQuery();
		if (null !== $modelAlias) {
			$query->setModelAlias($modelAlias);
		}
		if ($criteria instanceof Criteria) {
			$query->mergeWith($criteria);
		}
		return $query;
	}

	/**
	 * Find object by primary key
	 * Use instance pooling to avoid a database query if the object exists
	 * <code>
	 * $obj  = $c->findPk(12, $con);
	 * </code>
	 * @param     mixed $key Primary key to use for the query
	 * @param     PropelPDO $con an optional connection object
	 *
	 * @return    Tblcompany|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblcompanyPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
			// the object is alredy in the instance pool
			return $obj;
		} else {
			// the object has not been requested yet, or the formatter is not an object formatter
			$criteria = $this->isKeepQuery() ? clone $this : $this;
			$stmt = $criteria
				->filterByPrimaryKey($key)
				->getSelectStatement($con);
			return $criteria->getFormatter()->init($criteria)->formatOne($stmt);
		}
	}

	/**
	 * Find objects by primary key
	 * <code>
	 * $objs = $c->findPks(array(12, 56, 832), $con);
	 * </code>
	 * @param     array $keys Primary keys to use for the query
	 * @param     PropelPDO $con an optional connection object
	 *
	 * @return    PropelObjectCollection|array|mixed the list of results, formatted by the current formatter
	 */
	public function findPks($keys, $con = null)
	{	
		$criteria = $this->isKeepQuery() ? clone $this : $this;
		return $this
			->filterByPrimaryKeys($keys)
			->find($con);
	}

	/**
	 * Filter the query by primary key
	 *
	 * @param     mixed $key Primary key to use for the query
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblcompanyPeer::COMPANYID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblcompanyPeer::COMPANYID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the CompanyID column
	 * 
	 * @param     int|array $companyID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByCompanyID($companyID = null, $comparison = null)
	{
		if (is_array($companyID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblcompanyPeer::COMPANYID, $companyID, $comparison);
	}

	/**
	 * Filter the query on the CompanyName column
	 * 
	 * @param     string $companyName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByCompanyName($companyName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($companyName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $companyName)) {
				$companyName = str_replace('*', '%', $companyName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::COMPANYNAME, $companyName, $comparison);
	}

	/**
	 * Filter the query on the CompanyLogo column
	 * 
	 * @param     string $companyLogo The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByCompanyLogo($companyLogo = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($companyLogo)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $companyLogo)) {
				$companyLogo = str_replace('*', '%', $companyLogo);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::COMPANYLOGO, $companyLogo, $comparison);
	}

	/**
	 * Filter the query on the CompanyType column
	 * 
	 * @param     int|array $companyType The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByCompanyType($companyType = null, $comparison = null)
	{
		if (is_array($companyType)) {
			$useMinMax = false;
			if (isset($companyType['min'])) {
				$this->addUsingAlias(TblcompanyPeer::COMPANYTYPE, $companyType['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($companyType['max'])) {
				$this->addUsingAlias(TblcompanyPeer::COMPANYTYPE, $companyType['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::COMPANYTYPE, $companyType, $comparison);
	}

	/**
	 * Filter the query on the InfluencerOrAdvocate column
	 * 
	 * @param     string $influencerOrAdvocate The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByInfluencerOrAdvocate($influencerOrAdvocate = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($influencerOrAdvocate)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $influencerOrAdvocate)) {
				$influencerOrAdvocate = str_replace('*', '%', $influencerOrAdvocate);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::INFLUENCERORADVOCATE, $influencerOrAdvocate, $comparison);
	}

	/**
	 * Filter the query on the EnteredBy column
	 * 
	 * @param     int|array $enteredBy The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByEnteredBy($enteredBy = null, $comparison = null)
	{
		if (is_array($enteredBy)) {
			$useMinMax = false;
			if (isset($enteredBy['min'])) {
				$this->addUsingAlias(TblcompanyPeer::ENTEREDBY, $enteredBy['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($enteredBy['max'])) {
				$this->addUsingAlias(TblcompanyPeer::ENTEREDBY, $enteredBy['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::ENTEREDBY, $enteredBy, $comparison);
	}

	/**
	 * Filter the query on the Slogan column
	 * 
	 * @param     string $slogan The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterBySlogan($slogan = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($slogan)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $slogan)) {
				$slogan = str_replace('*', '%', $slogan);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::SLOGAN, $slogan, $comparison);
	}

	/**
	 * Filter the query on the Address column
	 * 
	 * @param     string $address The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByAddress($address = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($address)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $address)) {
				$address = str_replace('*', '%', $address);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::ADDRESS, $address, $comparison);
	}

	/**
	 * Filter the query on the City column
	 * 
	 * @param     string $city The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByCity($city = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($city)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $city)) {
				$city = str_replace('*', '%', $city);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::CITY, $city, $comparison);
	}

	/**
	 * Filter the query on the State column
	 * 
	 * @param     string $state The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByState($state = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($state)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $state)) {
				$state = str_replace('*', '%', $state);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::STATE, $state, $comparison);
	}

	/**
	 * Filter the query on the Zip column
	 * 
	 * @param     string $zip The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByZip($zip = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($zip)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $zip)) {
				$zip = str_replace('*', '%', $zip);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::ZIP, $zip, $comparison);
	}

	/**
	 * Filter the query on the Country column
	 * 
	 * @param     string $country The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByCountry($country = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($country)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $country)) {
				$country = str_replace('*', '%', $country);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::COUNTRY, $country, $comparison);
	}

	/**
	 * Filter the query on the Phone column
	 * 
	 * @param     string $phone The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByPhone($phone = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($phone)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $phone)) {
				$phone = str_replace('*', '%', $phone);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::PHONE, $phone, $comparison);
	}

	/**
	 * Filter the query on the PhoneLink column
	 * 
	 * @param     string $phoneLink The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByPhoneLink($phoneLink = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($phoneLink)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $phoneLink)) {
				$phoneLink = str_replace('*', '%', $phoneLink);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::PHONELINK, $phoneLink, $comparison);
	}

	/**
	 * Filter the query on the Email column
	 * 
	 * @param     string $email The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByEmail($email = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($email)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $email)) {
				$email = str_replace('*', '%', $email);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::EMAIL, $email, $comparison);
	}

	/**
	 * Filter the query on the FacebookURL column
	 * 
	 * @param     string $facebookURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByFacebookURL($facebookURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($facebookURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $facebookURL)) {
				$facebookURL = str_replace('*', '%', $facebookURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::FACEBOOKURL, $facebookURL, $comparison);
	}

	/**
	 * Filter the query on the TwitterURL column
	 * 
	 * @param     string $twitterURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByTwitterURL($twitterURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($twitterURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $twitterURL)) {
				$twitterURL = str_replace('*', '%', $twitterURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::TWITTERURL, $twitterURL, $comparison);
	}

	/**
	 * Filter the query on the TypeCompany column
	 * 
	 * @param     string $typeCompany The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByTypeCompany($typeCompany = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($typeCompany)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $typeCompany)) {
				$typeCompany = str_replace('*', '%', $typeCompany);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::TYPECOMPANY, $typeCompany, $comparison);
	}

	/**
	 * Filter the query on the TypeCompanyLevel2 column
	 * 
	 * @param     string $typeCompanyLevel2 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByTypeCompanyLevel2($typeCompanyLevel2 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($typeCompanyLevel2)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $typeCompanyLevel2)) {
				$typeCompanyLevel2 = str_replace('*', '%', $typeCompanyLevel2);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::TYPECOMPANYLEVEL2, $typeCompanyLevel2, $comparison);
	}

	/**
	 * Filter the query on the TypeCompanyLevel3 column
	 * 
	 * @param     string $typeCompanyLevel3 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByTypeCompanyLevel3($typeCompanyLevel3 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($typeCompanyLevel3)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $typeCompanyLevel3)) {
				$typeCompanyLevel3 = str_replace('*', '%', $typeCompanyLevel3);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::TYPECOMPANYLEVEL3, $typeCompanyLevel3, $comparison);
	}

	/**
	 * Filter the query on the CompanyDescription column
	 * 
	 * @param     string $companyDescription The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByCompanyDescription($companyDescription = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($companyDescription)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $companyDescription)) {
				$companyDescription = str_replace('*', '%', $companyDescription);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::COMPANYDESCRIPTION, $companyDescription, $comparison);
	}

	/**
	 * Filter the query on the Language1 column
	 * 
	 * @param     string $language1 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByLanguage1($language1 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($language1)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $language1)) {
				$language1 = str_replace('*', '%', $language1);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::LANGUAGE1, $language1, $comparison);
	}

	/**
	 * Filter the query on the Language2 column
	 * 
	 * @param     string $language2 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByLanguage2($language2 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($language2)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $language2)) {
				$language2 = str_replace('*', '%', $language2);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::LANGUAGE2, $language2, $comparison);
	}

	/**
	 * Filter the query on the ContactPhone column
	 * 
	 * @param     string $contactPhone The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByContactPhone($contactPhone = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($contactPhone)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $contactPhone)) {
				$contactPhone = str_replace('*', '%', $contactPhone);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::CONTACTPHONE, $contactPhone, $comparison);
	}

	/**
	 * Filter the query on the Lat column
	 * 
	 * @param     string $lat The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByLat($lat = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($lat)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $lat)) {
				$lat = str_replace('*', '%', $lat);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::LAT, $lat, $comparison);
	}

	/**
	 * Filter the query on the Lon column
	 * 
	 * @param     string $lon The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByLon($lon = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($lon)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $lon)) {
				$lon = str_replace('*', '%', $lon);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::LON, $lon, $comparison);
	}

	/**
	 * Filter the query on the LogoOneByOne column
	 * 
	 * @param     string $logoOneByOne The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByLogoOneByOne($logoOneByOne = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($logoOneByOne)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $logoOneByOne)) {
				$logoOneByOne = str_replace('*', '%', $logoOneByOne);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::LOGOONEBYONE, $logoOneByOne, $comparison);
	}

	/**
	 * Filter the query on the LogoFourByThree column
	 * 
	 * @param     string $logoFourByThree The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByLogoFourByThree($logoFourByThree = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($logoFourByThree)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $logoFourByThree)) {
				$logoFourByThree = str_replace('*', '%', $logoFourByThree);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::LOGOFOURBYTHREE, $logoFourByThree, $comparison);
	}

	/**
	 * Filter the query on the LogoSixteenByNine column
	 * 
	 * @param     string $logoSixteenByNine The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByLogoSixteenByNine($logoSixteenByNine = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($logoSixteenByNine)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $logoSixteenByNine)) {
				$logoSixteenByNine = str_replace('*', '%', $logoSixteenByNine);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::LOGOSIXTEENBYNINE, $logoSixteenByNine, $comparison);
	}

	/**
	 * Filter the query on the Fax column
	 * 
	 * @param     string $fax The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByFax($fax = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($fax)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $fax)) {
				$fax = str_replace('*', '%', $fax);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::FAX, $fax, $comparison);
	}

	/**
	 * Filter the query on the FacebookPixel column
	 * 
	 * @param     string $facebookPixel The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByFacebookPixel($facebookPixel = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($facebookPixel)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $facebookPixel)) {
				$facebookPixel = str_replace('*', '%', $facebookPixel);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::FACEBOOKPIXEL, $facebookPixel, $comparison);
	}

	/**
	 * Filter the query on the AnalyticsID column
	 * 
	 * @param     string $analyticsID The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByAnalyticsID($analyticsID = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($analyticsID)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $analyticsID)) {
				$analyticsID = str_replace('*', '%', $analyticsID);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::ANALYTICSID, $analyticsID, $comparison);
	}

	/**
	 * Filter the query on the AnalyticsAPIID column
	 * 
	 * @param     string $analyticsAPIID The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByAnalyticsAPIID($analyticsAPIID = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($analyticsAPIID)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $analyticsAPIID)) {
				$analyticsAPIID = str_replace('*', '%', $analyticsAPIID);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::ANALYTICSAPIID, $analyticsAPIID, $comparison);
	}

	/**
	 * Filter the query on the GoogleVerification column
	 * 
	 * @param     string $googleVerification The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByGoogleVerification($googleVerification = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($googleVerification)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $googleVerification)) {
				$googleVerification = str_replace('*', '%', $googleVerification);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::GOOGLEVERIFICATION, $googleVerification, $comparison);
	}

	/**
	 * Filter the query on the YoutubeURL column
	 * 
	 * @param     string $youtubeURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByYoutubeURL($youtubeURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($youtubeURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $youtubeURL)) {
				$youtubeURL = str_replace('*', '%', $youtubeURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::YOUTUBEURL, $youtubeURL, $comparison);
	}

	/**
	 * Filter the query on the InstagramURL column
	 * 
	 * @param     string $instagramURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByInstagramURL($instagramURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($instagramURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $instagramURL)) {
				$instagramURL = str_replace('*', '%', $instagramURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::INSTAGRAMURL, $instagramURL, $comparison);
	}

	/**
	 * Filter the query on the LinkedInURL column
	 * 
	 * @param     string $linkedInURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByLinkedInURL($linkedInURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($linkedInURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $linkedInURL)) {
				$linkedInURL = str_replace('*', '%', $linkedInURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::LINKEDINURL, $linkedInURL, $comparison);
	}

	/**
	 * Filter the query on the PinterestURL column
	 * 
	 * @param     string $pinterestURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByPinterestURL($pinterestURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($pinterestURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $pinterestURL)) {
				$pinterestURL = str_replace('*', '%', $pinterestURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::PINTERESTURL, $pinterestURL, $comparison);
	}

	/**
	 * Filter the query on the CompanyMap column
	 * 
	 * @param     string $companyMap The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByCompanyMap($companyMap = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($companyMap)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $companyMap)) {
				$companyMap = str_replace('*', '%', $companyMap);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::COMPANYMAP, $companyMap, $comparison);
	}

	/**
	 * Filter the query on the NewPatients column
	 * 
	 * @param     string $newPatients The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByNewPatients($newPatients = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($newPatients)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $newPatients)) {
				$newPatients = str_replace('*', '%', $newPatients);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::NEWPATIENTS, $newPatients, $comparison);
	}

	/**
	 * Filter the query on the MedicalSpecialty column
	 * 
	 * @param     string $medicalSpecialty The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByMedicalSpecialty($medicalSpecialty = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($medicalSpecialty)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $medicalSpecialty)) {
				$medicalSpecialty = str_replace('*', '%', $medicalSpecialty);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::MEDICALSPECIALTY, $medicalSpecialty, $comparison);
	}

	/**
	 * Filter the query on the AvailableService column
	 * 
	 * @param     string $availableService The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByAvailableService($availableService = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($availableService)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $availableService)) {
				$availableService = str_replace('*', '%', $availableService);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::AVAILABLESERVICE, $availableService, $comparison);
	}

	/**
	 * Filter the query on the PriceRange column
	 * 
	 * @param     string $priceRange The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByPriceRange($priceRange = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($priceRange)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $priceRange)) {
				$priceRange = str_replace('*', '%', $priceRange);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::PRICERANGE, $priceRange, $comparison);
	}

	/**
	 * Filter the query on the PaymentAccepted column
	 * 
	 * @param     string $paymentAccepted The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByPaymentAccepted($paymentAccepted = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($paymentAccepted)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $paymentAccepted)) {
				$paymentAccepted = str_replace('*', '%', $paymentAccepted);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::PAYMENTACCEPTED, $paymentAccepted, $comparison);
	}

	/**
	 * Filter the query on the MondayOpen column
	 * 
	 * @param     string $mondayOpen The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByMondayOpen($mondayOpen = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($mondayOpen)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $mondayOpen)) {
				$mondayOpen = str_replace('*', '%', $mondayOpen);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::MONDAYOPEN, $mondayOpen, $comparison);
	}

	/**
	 * Filter the query on the MondayClose column
	 * 
	 * @param     string $mondayClose The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByMondayClose($mondayClose = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($mondayClose)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $mondayClose)) {
				$mondayClose = str_replace('*', '%', $mondayClose);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::MONDAYCLOSE, $mondayClose, $comparison);
	}

	/**
	 * Filter the query on the TuesdayOpen column
	 * 
	 * @param     string $tuesdayOpen The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByTuesdayOpen($tuesdayOpen = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($tuesdayOpen)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $tuesdayOpen)) {
				$tuesdayOpen = str_replace('*', '%', $tuesdayOpen);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::TUESDAYOPEN, $tuesdayOpen, $comparison);
	}

	/**
	 * Filter the query on the TuesdayClose column
	 * 
	 * @param     string $tuesdayClose The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByTuesdayClose($tuesdayClose = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($tuesdayClose)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $tuesdayClose)) {
				$tuesdayClose = str_replace('*', '%', $tuesdayClose);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::TUESDAYCLOSE, $tuesdayClose, $comparison);
	}

	/**
	 * Filter the query on the WednesdayOpen column
	 * 
	 * @param     string $wednesdayOpen The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByWednesdayOpen($wednesdayOpen = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($wednesdayOpen)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $wednesdayOpen)) {
				$wednesdayOpen = str_replace('*', '%', $wednesdayOpen);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::WEDNESDAYOPEN, $wednesdayOpen, $comparison);
	}

	/**
	 * Filter the query on the WednesdayClose column
	 * 
	 * @param     string $wednesdayClose The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByWednesdayClose($wednesdayClose = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($wednesdayClose)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $wednesdayClose)) {
				$wednesdayClose = str_replace('*', '%', $wednesdayClose);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::WEDNESDAYCLOSE, $wednesdayClose, $comparison);
	}

	/**
	 * Filter the query on the ThursdayOpen column
	 * 
	 * @param     string $thursdayOpen The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByThursdayOpen($thursdayOpen = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($thursdayOpen)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $thursdayOpen)) {
				$thursdayOpen = str_replace('*', '%', $thursdayOpen);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::THURSDAYOPEN, $thursdayOpen, $comparison);
	}

	/**
	 * Filter the query on the ThursdayClose column
	 * 
	 * @param     string $thursdayClose The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByThursdayClose($thursdayClose = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($thursdayClose)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $thursdayClose)) {
				$thursdayClose = str_replace('*', '%', $thursdayClose);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::THURSDAYCLOSE, $thursdayClose, $comparison);
	}

	/**
	 * Filter the query on the FridayOpen column
	 * 
	 * @param     string $fridayOpen The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByFridayOpen($fridayOpen = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($fridayOpen)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $fridayOpen)) {
				$fridayOpen = str_replace('*', '%', $fridayOpen);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::FRIDAYOPEN, $fridayOpen, $comparison);
	}

	/**
	 * Filter the query on the FridayClose column
	 * 
	 * @param     string $fridayClose The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByFridayClose($fridayClose = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($fridayClose)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $fridayClose)) {
				$fridayClose = str_replace('*', '%', $fridayClose);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::FRIDAYCLOSE, $fridayClose, $comparison);
	}

	/**
	 * Filter the query on the SaturdayOpen column
	 * 
	 * @param     string $saturdayOpen The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterBySaturdayOpen($saturdayOpen = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($saturdayOpen)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $saturdayOpen)) {
				$saturdayOpen = str_replace('*', '%', $saturdayOpen);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::SATURDAYOPEN, $saturdayOpen, $comparison);
	}

	/**
	 * Filter the query on the SaturdayClose column
	 * 
	 * @param     string $saturdayClose The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterBySaturdayClose($saturdayClose = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($saturdayClose)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $saturdayClose)) {
				$saturdayClose = str_replace('*', '%', $saturdayClose);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::SATURDAYCLOSE, $saturdayClose, $comparison);
	}

	/**
	 * Filter the query on the SundayOpen column
	 * 
	 * @param     string $sundayOpen The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterBySundayOpen($sundayOpen = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($sundayOpen)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $sundayOpen)) {
				$sundayOpen = str_replace('*', '%', $sundayOpen);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::SUNDAYOPEN, $sundayOpen, $comparison);
	}

	/**
	 * Filter the query on the SundayClose column
	 * 
	 * @param     string $sundayClose The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterBySundayClose($sundayClose = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($sundayClose)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $sundayClose)) {
				$sundayClose = str_replace('*', '%', $sundayClose);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::SUNDAYCLOSE, $sundayClose, $comparison);
	}

	/**
	 * Filter the query on the RecaptchaKey column
	 * 
	 * @param     string $recaptchaKey The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByRecaptchaKey($recaptchaKey = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($recaptchaKey)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $recaptchaKey)) {
				$recaptchaKey = str_replace('*', '%', $recaptchaKey);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::RECAPTCHAKEY, $recaptchaKey, $comparison);
	}

	/**
	 * Filter the query on the RecaptchaSecret column
	 * 
	 * @param     string $recaptchaSecret The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByRecaptchaSecret($recaptchaSecret = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($recaptchaSecret)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $recaptchaSecret)) {
				$recaptchaSecret = str_replace('*', '%', $recaptchaSecret);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::RECAPTCHASECRET, $recaptchaSecret, $comparison);
	}

	/**
	 * Filter the query on the ContentAudience1 column
	 * 
	 * @param     string $contentAudience1 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByContentAudience1($contentAudience1 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($contentAudience1)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $contentAudience1)) {
				$contentAudience1 = str_replace('*', '%', $contentAudience1);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::CONTENTAUDIENCE1, $contentAudience1, $comparison);
	}

	/**
	 * Filter the query on the ContentAudience2 column
	 * 
	 * @param     string $contentAudience2 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByContentAudience2($contentAudience2 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($contentAudience2)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $contentAudience2)) {
				$contentAudience2 = str_replace('*', '%', $contentAudience2);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::CONTENTAUDIENCE2, $contentAudience2, $comparison);
	}

	/**
	 * Filter the query on the ContentAudience3 column
	 * 
	 * @param     string $contentAudience3 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByContentAudience3($contentAudience3 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($contentAudience3)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $contentAudience3)) {
				$contentAudience3 = str_replace('*', '%', $contentAudience3);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::CONTENTAUDIENCE3, $contentAudience3, $comparison);
	}

	/**
	 * Filter the query on the CompanyMapLink column
	 * 
	 * @param     string $companyMapLink The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function filterByCompanyMapLink($companyMapLink = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($companyMapLink)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $companyMapLink)) {
				$companyMapLink = str_replace('*', '%', $companyMapLink);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcompanyPeer::COMPANYMAPLINK, $companyMapLink, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblcompany $tblcompany Object to remove from the list of results
	 *
	 * @return    TblcompanyQuery The current query, for fluid interface
	 */
	public function prune($tblcompany = null)
	{
		if ($tblcompany) {
			$this->addUsingAlias(TblcompanyPeer::COMPANYID, $tblcompany->getCompanyID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblcompanyQuery
