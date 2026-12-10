<?php


/**
 * Base class that represents a query for the 'tblSearchListing' table.
 *
 * 
 *
 * @method     TblsearchlistingQuery orderBySearchListingID($order = Criteria::ASC) Order by the SearchListingID column
 * @method     TblsearchlistingQuery orderByListingTitle($order = Criteria::ASC) Order by the ListingTitle column
 * @method     TblsearchlistingQuery orderByListingContent($order = Criteria::ASC) Order by the ListingContent column
 * @method     TblsearchlistingQuery orderByListingKeywords($order = Criteria::ASC) Order by the ListingKeywords column
 * @method     TblsearchlistingQuery orderByListingDate($order = Criteria::ASC) Order by the ListingDate column
 * @method     TblsearchlistingQuery orderByListingURL($order = Criteria::ASC) Order by the ListingURL column
 * @method     TblsearchlistingQuery orderByCompanyID($order = Criteria::ASC) Order by the CompanyID column
 * @method     TblsearchlistingQuery orderByLandingPageID($order = Criteria::ASC) Order by the LandingPageID column
 * @method     TblsearchlistingQuery orderByListingDesc($order = Criteria::ASC) Order by the ListingDesc column
 * @method     TblsearchlistingQuery orderByIsLandingPage($order = Criteria::ASC) Order by the IsLandingPage column
 * @method     TblsearchlistingQuery orderByCompanyAddress($order = Criteria::ASC) Order by the CompanyAddress column
 * @method     TblsearchlistingQuery orderByCompanyCity($order = Criteria::ASC) Order by the CompanyCity column
 * @method     TblsearchlistingQuery orderByCompanyState($order = Criteria::ASC) Order by the CompanyState column
 * @method     TblsearchlistingQuery orderByCompanyZip($order = Criteria::ASC) Order by the CompanyZip column
 * @method     TblsearchlistingQuery orderByCompanyURL($order = Criteria::ASC) Order by the CompanyURL column
 * @method     TblsearchlistingQuery orderByIsArticlePage($order = Criteria::ASC) Order by the IsArticlePage column
 * @method     TblsearchlistingQuery orderByArticleTemplate($order = Criteria::ASC) Order by the ArticleTemplate column
 * @method     TblsearchlistingQuery orderByRegionCode($order = Criteria::ASC) Order by the RegionCode column
 * @method     TblsearchlistingQuery orderByIsPremium($order = Criteria::ASC) Order by the IsPremium column
 * @method     TblsearchlistingQuery orderByIgnoreContent($order = Criteria::ASC) Order by the IgnoreContent column
 * @method     TblsearchlistingQuery orderByDomainKey($order = Criteria::ASC) Order by the DomainKey column
 * @method     TblsearchlistingQuery orderByStaff($order = Criteria::ASC) Order by the Staff column
 * @method     TblsearchlistingQuery orderByClientFocus($order = Criteria::ASC) Order by the ClientFocus column
 * @method     TblsearchlistingQuery orderByCompanyImage($order = Criteria::ASC) Order by the CompanyImage column
 * @method     TblsearchlistingQuery orderByCompanyPhone($order = Criteria::ASC) Order by the CompanyPhone column
 * @method     TblsearchlistingQuery orderBySubTitle($order = Criteria::ASC) Order by the SubTitle column
 * @method     TblsearchlistingQuery orderByAvatarImage($order = Criteria::ASC) Order by the AvatarImage column
 * @method     TblsearchlistingQuery orderByFBURL($order = Criteria::ASC) Order by the FBURL column
 * @method     TblsearchlistingQuery orderByTWURL($order = Criteria::ASC) Order by the TWURL column
 * @method     TblsearchlistingQuery orderByYTURL($order = Criteria::ASC) Order by the YTURL column
 * @method     TblsearchlistingQuery orderByLIURL($order = Criteria::ASC) Order by the LIURL column
 * @method     TblsearchlistingQuery orderByUserID($order = Criteria::ASC) Order by the UserID column
 * @method     TblsearchlistingQuery orderByCompanyName($order = Criteria::ASC) Order by the CompanyName column
 * @method     TblsearchlistingQuery orderByFirstName($order = Criteria::ASC) Order by the FirstName column
 * @method     TblsearchlistingQuery orderByMiddleName($order = Criteria::ASC) Order by the MiddleName column
 * @method     TblsearchlistingQuery orderByLastName($order = Criteria::ASC) Order by the LastName column
 * @method     TblsearchlistingQuery orderByNameTitle($order = Criteria::ASC) Order by the NameTitle column
 * @method     TblsearchlistingQuery orderByCredentials($order = Criteria::ASC) Order by the Credentials column
 * @method     TblsearchlistingQuery orderByGender($order = Criteria::ASC) Order by the Gender column
 * @method     TblsearchlistingQuery orderByUseCompanyName($order = Criteria::ASC) Order by the UseCompanyName column
 * @method     TblsearchlistingQuery orderBySkypeName($order = Criteria::ASC) Order by the SkypeName column
 * @method     TblsearchlistingQuery orderByHideStreet($order = Criteria::ASC) Order by the HideStreet column
 * @method     TblsearchlistingQuery orderByAgeChildren($order = Criteria::ASC) Order by the AgeChildren column
 * @method     TblsearchlistingQuery orderByAgePreteen($order = Criteria::ASC) Order by the AgePreteen column
 * @method     TblsearchlistingQuery orderByAgeTeen($order = Criteria::ASC) Order by the AgeTeen column
 * @method     TblsearchlistingQuery orderByAgeAdult($order = Criteria::ASC) Order by the AgeAdult column
 * @method     TblsearchlistingQuery orderByAgeElderly($order = Criteria::ASC) Order by the AgeElderly column
 * @method     TblsearchlistingQuery orderByAgeToddler($order = Criteria::ASC) Order by the AgeToddler column
 * @method     TblsearchlistingQuery orderByClientGender($order = Criteria::ASC) Order by the ClientGender column
 * @method     TblsearchlistingQuery orderByReligion($order = Criteria::ASC) Order by the Religion column
 * @method     TblsearchlistingQuery orderByClientEthnicity1($order = Criteria::ASC) Order by the ClientEthnicity1 column
 * @method     TblsearchlistingQuery orderByClientEthnicity2($order = Criteria::ASC) Order by the ClientEthnicity2 column
 * @method     TblsearchlistingQuery orderByLanguage1($order = Criteria::ASC) Order by the Language1 column
 * @method     TblsearchlistingQuery orderByLanguage2($order = Criteria::ASC) Order by the Language2 column
 * @method     TblsearchlistingQuery orderByGPURL($order = Criteria::ASC) Order by the GPURL column
 * @method     TblsearchlistingQuery orderByIsSlidingScale($order = Criteria::ASC) Order by the IsSlidingScale column
 * @method     TblsearchlistingQuery orderByFreeInitial($order = Criteria::ASC) Order by the FreeInitial column
 * @method     TblsearchlistingQuery orderByFreePhone($order = Criteria::ASC) Order by the FreePhone column
 * @method     TblsearchlistingQuery orderByAcceptACH($order = Criteria::ASC) Order by the AcceptACH column
 * @method     TblsearchlistingQuery orderByAcceptAmex($order = Criteria::ASC) Order by the AcceptAmex column
 * @method     TblsearchlistingQuery orderByAcceptCash($order = Criteria::ASC) Order by the AcceptCash column
 * @method     TblsearchlistingQuery orderByAcceptCheck($order = Criteria::ASC) Order by the AcceptCheck column
 * @method     TblsearchlistingQuery orderByAcceptDiscover($order = Criteria::ASC) Order by the AcceptDiscover column
 * @method     TblsearchlistingQuery orderByAcceptMastercard($order = Criteria::ASC) Order by the AcceptMastercard column
 * @method     TblsearchlistingQuery orderByAcceptVisa($order = Criteria::ASC) Order by the AcceptVisa column
 * @method     TblsearchlistingQuery orderByAcceptPaypal($order = Criteria::ASC) Order by the AcceptPaypal column
 * @method     TblsearchlistingQuery orderByAcceptWire($order = Criteria::ASC) Order by the AcceptWire column
 * @method     TblsearchlistingQuery orderByAcceptInsurance($order = Criteria::ASC) Order by the AcceptInsurance column
 * @method     TblsearchlistingQuery orderByAcceptOON($order = Criteria::ASC) Order by the AcceptOON column
 * @method     TblsearchlistingQuery orderByHasMalpractice($order = Criteria::ASC) Order by the HasMalpractice column
 * @method     TblsearchlistingQuery orderByFeedImage($order = Criteria::ASC) Order by the FeedImage column
 * @method     TblsearchlistingQuery orderByPinterestURL($order = Criteria::ASC) Order by the PinterestURL column
 * @method     TblsearchlistingQuery orderByQuoraURL($order = Criteria::ASC) Order by the QuoraURL column
 * @method     TblsearchlistingQuery orderByCompanyPhone2($order = Criteria::ASC) Order by the CompanyPhone2 column
 * @method     TblsearchlistingQuery orderByCompanyPhone3($order = Criteria::ASC) Order by the CompanyPhone3 column
 * @method     TblsearchlistingQuery orderByCompanyEmail($order = Criteria::ASC) Order by the CompanyEmail column
 * @method     TblsearchlistingQuery orderByCompanyAddress2($order = Criteria::ASC) Order by the CompanyAddress2 column
 * @method     TblsearchlistingQuery orderByCompanyCity2($order = Criteria::ASC) Order by the CompanyCity2 column
 * @method     TblsearchlistingQuery orderByCompanyState2($order = Criteria::ASC) Order by the CompanyState2 column
 * @method     TblsearchlistingQuery orderByCompanyZip2($order = Criteria::ASC) Order by the CompanyZip2 column
 * @method     TblsearchlistingQuery orderByIGURL($order = Criteria::ASC) Order by the IGURL column
 * @method     TblsearchlistingQuery orderBySummary($order = Criteria::ASC) Order by the Summary column
 * @method     TblsearchlistingQuery orderByVideoURL($order = Criteria::ASC) Order by the VideoURL column
 * @method     TblsearchlistingQuery orderByPrice1($order = Criteria::ASC) Order by the Price1 column
 * @method     TblsearchlistingQuery orderByPrice2($order = Criteria::ASC) Order by the Price2 column
 * @method     TblsearchlistingQuery orderByDuration1($order = Criteria::ASC) Order by the Duration1 column
 * @method     TblsearchlistingQuery orderByDuration2($order = Criteria::ASC) Order by the Duration2 column
 * @method     TblsearchlistingQuery orderByDateBegin($order = Criteria::ASC) Order by the DateBegin column
 * @method     TblsearchlistingQuery orderByDateEnd($order = Criteria::ASC) Order by the DateEnd column
 * @method     TblsearchlistingQuery orderByMisc1($order = Criteria::ASC) Order by the Misc1 column
 * @method     TblsearchlistingQuery orderByMisc2($order = Criteria::ASC) Order by the Misc2 column
 *
 * @method     TblsearchlistingQuery groupBySearchListingID() Group by the SearchListingID column
 * @method     TblsearchlistingQuery groupByListingTitle() Group by the ListingTitle column
 * @method     TblsearchlistingQuery groupByListingContent() Group by the ListingContent column
 * @method     TblsearchlistingQuery groupByListingKeywords() Group by the ListingKeywords column
 * @method     TblsearchlistingQuery groupByListingDate() Group by the ListingDate column
 * @method     TblsearchlistingQuery groupByListingURL() Group by the ListingURL column
 * @method     TblsearchlistingQuery groupByCompanyID() Group by the CompanyID column
 * @method     TblsearchlistingQuery groupByLandingPageID() Group by the LandingPageID column
 * @method     TblsearchlistingQuery groupByListingDesc() Group by the ListingDesc column
 * @method     TblsearchlistingQuery groupByIsLandingPage() Group by the IsLandingPage column
 * @method     TblsearchlistingQuery groupByCompanyAddress() Group by the CompanyAddress column
 * @method     TblsearchlistingQuery groupByCompanyCity() Group by the CompanyCity column
 * @method     TblsearchlistingQuery groupByCompanyState() Group by the CompanyState column
 * @method     TblsearchlistingQuery groupByCompanyZip() Group by the CompanyZip column
 * @method     TblsearchlistingQuery groupByCompanyURL() Group by the CompanyURL column
 * @method     TblsearchlistingQuery groupByIsArticlePage() Group by the IsArticlePage column
 * @method     TblsearchlistingQuery groupByArticleTemplate() Group by the ArticleTemplate column
 * @method     TblsearchlistingQuery groupByRegionCode() Group by the RegionCode column
 * @method     TblsearchlistingQuery groupByIsPremium() Group by the IsPremium column
 * @method     TblsearchlistingQuery groupByIgnoreContent() Group by the IgnoreContent column
 * @method     TblsearchlistingQuery groupByDomainKey() Group by the DomainKey column
 * @method     TblsearchlistingQuery groupByStaff() Group by the Staff column
 * @method     TblsearchlistingQuery groupByClientFocus() Group by the ClientFocus column
 * @method     TblsearchlistingQuery groupByCompanyImage() Group by the CompanyImage column
 * @method     TblsearchlistingQuery groupByCompanyPhone() Group by the CompanyPhone column
 * @method     TblsearchlistingQuery groupBySubTitle() Group by the SubTitle column
 * @method     TblsearchlistingQuery groupByAvatarImage() Group by the AvatarImage column
 * @method     TblsearchlistingQuery groupByFBURL() Group by the FBURL column
 * @method     TblsearchlistingQuery groupByTWURL() Group by the TWURL column
 * @method     TblsearchlistingQuery groupByYTURL() Group by the YTURL column
 * @method     TblsearchlistingQuery groupByLIURL() Group by the LIURL column
 * @method     TblsearchlistingQuery groupByUserID() Group by the UserID column
 * @method     TblsearchlistingQuery groupByCompanyName() Group by the CompanyName column
 * @method     TblsearchlistingQuery groupByFirstName() Group by the FirstName column
 * @method     TblsearchlistingQuery groupByMiddleName() Group by the MiddleName column
 * @method     TblsearchlistingQuery groupByLastName() Group by the LastName column
 * @method     TblsearchlistingQuery groupByNameTitle() Group by the NameTitle column
 * @method     TblsearchlistingQuery groupByCredentials() Group by the Credentials column
 * @method     TblsearchlistingQuery groupByGender() Group by the Gender column
 * @method     TblsearchlistingQuery groupByUseCompanyName() Group by the UseCompanyName column
 * @method     TblsearchlistingQuery groupBySkypeName() Group by the SkypeName column
 * @method     TblsearchlistingQuery groupByHideStreet() Group by the HideStreet column
 * @method     TblsearchlistingQuery groupByAgeChildren() Group by the AgeChildren column
 * @method     TblsearchlistingQuery groupByAgePreteen() Group by the AgePreteen column
 * @method     TblsearchlistingQuery groupByAgeTeen() Group by the AgeTeen column
 * @method     TblsearchlistingQuery groupByAgeAdult() Group by the AgeAdult column
 * @method     TblsearchlistingQuery groupByAgeElderly() Group by the AgeElderly column
 * @method     TblsearchlistingQuery groupByAgeToddler() Group by the AgeToddler column
 * @method     TblsearchlistingQuery groupByClientGender() Group by the ClientGender column
 * @method     TblsearchlistingQuery groupByReligion() Group by the Religion column
 * @method     TblsearchlistingQuery groupByClientEthnicity1() Group by the ClientEthnicity1 column
 * @method     TblsearchlistingQuery groupByClientEthnicity2() Group by the ClientEthnicity2 column
 * @method     TblsearchlistingQuery groupByLanguage1() Group by the Language1 column
 * @method     TblsearchlistingQuery groupByLanguage2() Group by the Language2 column
 * @method     TblsearchlistingQuery groupByGPURL() Group by the GPURL column
 * @method     TblsearchlistingQuery groupByIsSlidingScale() Group by the IsSlidingScale column
 * @method     TblsearchlistingQuery groupByFreeInitial() Group by the FreeInitial column
 * @method     TblsearchlistingQuery groupByFreePhone() Group by the FreePhone column
 * @method     TblsearchlistingQuery groupByAcceptACH() Group by the AcceptACH column
 * @method     TblsearchlistingQuery groupByAcceptAmex() Group by the AcceptAmex column
 * @method     TblsearchlistingQuery groupByAcceptCash() Group by the AcceptCash column
 * @method     TblsearchlistingQuery groupByAcceptCheck() Group by the AcceptCheck column
 * @method     TblsearchlistingQuery groupByAcceptDiscover() Group by the AcceptDiscover column
 * @method     TblsearchlistingQuery groupByAcceptMastercard() Group by the AcceptMastercard column
 * @method     TblsearchlistingQuery groupByAcceptVisa() Group by the AcceptVisa column
 * @method     TblsearchlistingQuery groupByAcceptPaypal() Group by the AcceptPaypal column
 * @method     TblsearchlistingQuery groupByAcceptWire() Group by the AcceptWire column
 * @method     TblsearchlistingQuery groupByAcceptInsurance() Group by the AcceptInsurance column
 * @method     TblsearchlistingQuery groupByAcceptOON() Group by the AcceptOON column
 * @method     TblsearchlistingQuery groupByHasMalpractice() Group by the HasMalpractice column
 * @method     TblsearchlistingQuery groupByFeedImage() Group by the FeedImage column
 * @method     TblsearchlistingQuery groupByPinterestURL() Group by the PinterestURL column
 * @method     TblsearchlistingQuery groupByQuoraURL() Group by the QuoraURL column
 * @method     TblsearchlistingQuery groupByCompanyPhone2() Group by the CompanyPhone2 column
 * @method     TblsearchlistingQuery groupByCompanyPhone3() Group by the CompanyPhone3 column
 * @method     TblsearchlistingQuery groupByCompanyEmail() Group by the CompanyEmail column
 * @method     TblsearchlistingQuery groupByCompanyAddress2() Group by the CompanyAddress2 column
 * @method     TblsearchlistingQuery groupByCompanyCity2() Group by the CompanyCity2 column
 * @method     TblsearchlistingQuery groupByCompanyState2() Group by the CompanyState2 column
 * @method     TblsearchlistingQuery groupByCompanyZip2() Group by the CompanyZip2 column
 * @method     TblsearchlistingQuery groupByIGURL() Group by the IGURL column
 * @method     TblsearchlistingQuery groupBySummary() Group by the Summary column
 * @method     TblsearchlistingQuery groupByVideoURL() Group by the VideoURL column
 * @method     TblsearchlistingQuery groupByPrice1() Group by the Price1 column
 * @method     TblsearchlistingQuery groupByPrice2() Group by the Price2 column
 * @method     TblsearchlistingQuery groupByDuration1() Group by the Duration1 column
 * @method     TblsearchlistingQuery groupByDuration2() Group by the Duration2 column
 * @method     TblsearchlistingQuery groupByDateBegin() Group by the DateBegin column
 * @method     TblsearchlistingQuery groupByDateEnd() Group by the DateEnd column
 * @method     TblsearchlistingQuery groupByMisc1() Group by the Misc1 column
 * @method     TblsearchlistingQuery groupByMisc2() Group by the Misc2 column
 *
 * @method     TblsearchlistingQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblsearchlistingQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblsearchlistingQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblsearchlisting findOne(PropelPDO $con = null) Return the first Tblsearchlisting matching the query
 * @method     Tblsearchlisting findOneOrCreate(PropelPDO $con = null) Return the first Tblsearchlisting matching the query, or a new Tblsearchlisting object populated from the query conditions when no match is found
 *
 * @method     Tblsearchlisting findOneBySearchListingID(int $SearchListingID) Return the first Tblsearchlisting filtered by the SearchListingID column
 * @method     Tblsearchlisting findOneByListingTitle(string $ListingTitle) Return the first Tblsearchlisting filtered by the ListingTitle column
 * @method     Tblsearchlisting findOneByListingContent(string $ListingContent) Return the first Tblsearchlisting filtered by the ListingContent column
 * @method     Tblsearchlisting findOneByListingKeywords(string $ListingKeywords) Return the first Tblsearchlisting filtered by the ListingKeywords column
 * @method     Tblsearchlisting findOneByListingDate(string $ListingDate) Return the first Tblsearchlisting filtered by the ListingDate column
 * @method     Tblsearchlisting findOneByListingURL(string $ListingURL) Return the first Tblsearchlisting filtered by the ListingURL column
 * @method     Tblsearchlisting findOneByCompanyID(int $CompanyID) Return the first Tblsearchlisting filtered by the CompanyID column
 * @method     Tblsearchlisting findOneByLandingPageID(int $LandingPageID) Return the first Tblsearchlisting filtered by the LandingPageID column
 * @method     Tblsearchlisting findOneByListingDesc(string $ListingDesc) Return the first Tblsearchlisting filtered by the ListingDesc column
 * @method     Tblsearchlisting findOneByIsLandingPage(int $IsLandingPage) Return the first Tblsearchlisting filtered by the IsLandingPage column
 * @method     Tblsearchlisting findOneByCompanyAddress(string $CompanyAddress) Return the first Tblsearchlisting filtered by the CompanyAddress column
 * @method     Tblsearchlisting findOneByCompanyCity(string $CompanyCity) Return the first Tblsearchlisting filtered by the CompanyCity column
 * @method     Tblsearchlisting findOneByCompanyState(string $CompanyState) Return the first Tblsearchlisting filtered by the CompanyState column
 * @method     Tblsearchlisting findOneByCompanyZip(string $CompanyZip) Return the first Tblsearchlisting filtered by the CompanyZip column
 * @method     Tblsearchlisting findOneByCompanyURL(string $CompanyURL) Return the first Tblsearchlisting filtered by the CompanyURL column
 * @method     Tblsearchlisting findOneByIsArticlePage(int $IsArticlePage) Return the first Tblsearchlisting filtered by the IsArticlePage column
 * @method     Tblsearchlisting findOneByArticleTemplate(int $ArticleTemplate) Return the first Tblsearchlisting filtered by the ArticleTemplate column
 * @method     Tblsearchlisting findOneByRegionCode(string $RegionCode) Return the first Tblsearchlisting filtered by the RegionCode column
 * @method     Tblsearchlisting findOneByIsPremium(int $IsPremium) Return the first Tblsearchlisting filtered by the IsPremium column
 * @method     Tblsearchlisting findOneByIgnoreContent(int $IgnoreContent) Return the first Tblsearchlisting filtered by the IgnoreContent column
 * @method     Tblsearchlisting findOneByDomainKey(string $DomainKey) Return the first Tblsearchlisting filtered by the DomainKey column
 * @method     Tblsearchlisting findOneByStaff(string $Staff) Return the first Tblsearchlisting filtered by the Staff column
 * @method     Tblsearchlisting findOneByClientFocus(string $ClientFocus) Return the first Tblsearchlisting filtered by the ClientFocus column
 * @method     Tblsearchlisting findOneByCompanyImage(string $CompanyImage) Return the first Tblsearchlisting filtered by the CompanyImage column
 * @method     Tblsearchlisting findOneByCompanyPhone(string $CompanyPhone) Return the first Tblsearchlisting filtered by the CompanyPhone column
 * @method     Tblsearchlisting findOneBySubTitle(string $SubTitle) Return the first Tblsearchlisting filtered by the SubTitle column
 * @method     Tblsearchlisting findOneByAvatarImage(string $AvatarImage) Return the first Tblsearchlisting filtered by the AvatarImage column
 * @method     Tblsearchlisting findOneByFBURL(string $FBURL) Return the first Tblsearchlisting filtered by the FBURL column
 * @method     Tblsearchlisting findOneByTWURL(string $TWURL) Return the first Tblsearchlisting filtered by the TWURL column
 * @method     Tblsearchlisting findOneByYTURL(string $YTURL) Return the first Tblsearchlisting filtered by the YTURL column
 * @method     Tblsearchlisting findOneByLIURL(string $LIURL) Return the first Tblsearchlisting filtered by the LIURL column
 * @method     Tblsearchlisting findOneByUserID(int $UserID) Return the first Tblsearchlisting filtered by the UserID column
 * @method     Tblsearchlisting findOneByCompanyName(string $CompanyName) Return the first Tblsearchlisting filtered by the CompanyName column
 * @method     Tblsearchlisting findOneByFirstName(string $FirstName) Return the first Tblsearchlisting filtered by the FirstName column
 * @method     Tblsearchlisting findOneByMiddleName(string $MiddleName) Return the first Tblsearchlisting filtered by the MiddleName column
 * @method     Tblsearchlisting findOneByLastName(string $LastName) Return the first Tblsearchlisting filtered by the LastName column
 * @method     Tblsearchlisting findOneByNameTitle(string $NameTitle) Return the first Tblsearchlisting filtered by the NameTitle column
 * @method     Tblsearchlisting findOneByCredentials(string $Credentials) Return the first Tblsearchlisting filtered by the Credentials column
 * @method     Tblsearchlisting findOneByGender(string $Gender) Return the first Tblsearchlisting filtered by the Gender column
 * @method     Tblsearchlisting findOneByUseCompanyName(int $UseCompanyName) Return the first Tblsearchlisting filtered by the UseCompanyName column
 * @method     Tblsearchlisting findOneBySkypeName(string $SkypeName) Return the first Tblsearchlisting filtered by the SkypeName column
 * @method     Tblsearchlisting findOneByHideStreet(int $HideStreet) Return the first Tblsearchlisting filtered by the HideStreet column
 * @method     Tblsearchlisting findOneByAgeChildren(int $AgeChildren) Return the first Tblsearchlisting filtered by the AgeChildren column
 * @method     Tblsearchlisting findOneByAgePreteen(int $AgePreteen) Return the first Tblsearchlisting filtered by the AgePreteen column
 * @method     Tblsearchlisting findOneByAgeTeen(int $AgeTeen) Return the first Tblsearchlisting filtered by the AgeTeen column
 * @method     Tblsearchlisting findOneByAgeAdult(int $AgeAdult) Return the first Tblsearchlisting filtered by the AgeAdult column
 * @method     Tblsearchlisting findOneByAgeElderly(int $AgeElderly) Return the first Tblsearchlisting filtered by the AgeElderly column
 * @method     Tblsearchlisting findOneByAgeToddler(int $AgeToddler) Return the first Tblsearchlisting filtered by the AgeToddler column
 * @method     Tblsearchlisting findOneByClientGender(string $ClientGender) Return the first Tblsearchlisting filtered by the ClientGender column
 * @method     Tblsearchlisting findOneByReligion(string $Religion) Return the first Tblsearchlisting filtered by the Religion column
 * @method     Tblsearchlisting findOneByClientEthnicity1(string $ClientEthnicity1) Return the first Tblsearchlisting filtered by the ClientEthnicity1 column
 * @method     Tblsearchlisting findOneByClientEthnicity2(string $ClientEthnicity2) Return the first Tblsearchlisting filtered by the ClientEthnicity2 column
 * @method     Tblsearchlisting findOneByLanguage1(string $Language1) Return the first Tblsearchlisting filtered by the Language1 column
 * @method     Tblsearchlisting findOneByLanguage2(string $Language2) Return the first Tblsearchlisting filtered by the Language2 column
 * @method     Tblsearchlisting findOneByGPURL(string $GPURL) Return the first Tblsearchlisting filtered by the GPURL column
 * @method     Tblsearchlisting findOneByIsSlidingScale(int $IsSlidingScale) Return the first Tblsearchlisting filtered by the IsSlidingScale column
 * @method     Tblsearchlisting findOneByFreeInitial(int $FreeInitial) Return the first Tblsearchlisting filtered by the FreeInitial column
 * @method     Tblsearchlisting findOneByFreePhone(int $FreePhone) Return the first Tblsearchlisting filtered by the FreePhone column
 * @method     Tblsearchlisting findOneByAcceptACH(int $AcceptACH) Return the first Tblsearchlisting filtered by the AcceptACH column
 * @method     Tblsearchlisting findOneByAcceptAmex(int $AcceptAmex) Return the first Tblsearchlisting filtered by the AcceptAmex column
 * @method     Tblsearchlisting findOneByAcceptCash(int $AcceptCash) Return the first Tblsearchlisting filtered by the AcceptCash column
 * @method     Tblsearchlisting findOneByAcceptCheck(int $AcceptCheck) Return the first Tblsearchlisting filtered by the AcceptCheck column
 * @method     Tblsearchlisting findOneByAcceptDiscover(int $AcceptDiscover) Return the first Tblsearchlisting filtered by the AcceptDiscover column
 * @method     Tblsearchlisting findOneByAcceptMastercard(int $AcceptMastercard) Return the first Tblsearchlisting filtered by the AcceptMastercard column
 * @method     Tblsearchlisting findOneByAcceptVisa(int $AcceptVisa) Return the first Tblsearchlisting filtered by the AcceptVisa column
 * @method     Tblsearchlisting findOneByAcceptPaypal(int $AcceptPaypal) Return the first Tblsearchlisting filtered by the AcceptPaypal column
 * @method     Tblsearchlisting findOneByAcceptWire(int $AcceptWire) Return the first Tblsearchlisting filtered by the AcceptWire column
 * @method     Tblsearchlisting findOneByAcceptInsurance(int $AcceptInsurance) Return the first Tblsearchlisting filtered by the AcceptInsurance column
 * @method     Tblsearchlisting findOneByAcceptOON(int $AcceptOON) Return the first Tblsearchlisting filtered by the AcceptOON column
 * @method     Tblsearchlisting findOneByHasMalpractice(int $HasMalpractice) Return the first Tblsearchlisting filtered by the HasMalpractice column
 * @method     Tblsearchlisting findOneByFeedImage(string $FeedImage) Return the first Tblsearchlisting filtered by the FeedImage column
 * @method     Tblsearchlisting findOneByPinterestURL(string $PinterestURL) Return the first Tblsearchlisting filtered by the PinterestURL column
 * @method     Tblsearchlisting findOneByQuoraURL(string $QuoraURL) Return the first Tblsearchlisting filtered by the QuoraURL column
 * @method     Tblsearchlisting findOneByCompanyPhone2(string $CompanyPhone2) Return the first Tblsearchlisting filtered by the CompanyPhone2 column
 * @method     Tblsearchlisting findOneByCompanyPhone3(string $CompanyPhone3) Return the first Tblsearchlisting filtered by the CompanyPhone3 column
 * @method     Tblsearchlisting findOneByCompanyEmail(string $CompanyEmail) Return the first Tblsearchlisting filtered by the CompanyEmail column
 * @method     Tblsearchlisting findOneByCompanyAddress2(string $CompanyAddress2) Return the first Tblsearchlisting filtered by the CompanyAddress2 column
 * @method     Tblsearchlisting findOneByCompanyCity2(string $CompanyCity2) Return the first Tblsearchlisting filtered by the CompanyCity2 column
 * @method     Tblsearchlisting findOneByCompanyState2(string $CompanyState2) Return the first Tblsearchlisting filtered by the CompanyState2 column
 * @method     Tblsearchlisting findOneByCompanyZip2(string $CompanyZip2) Return the first Tblsearchlisting filtered by the CompanyZip2 column
 * @method     Tblsearchlisting findOneByIGURL(string $IGURL) Return the first Tblsearchlisting filtered by the IGURL column
 * @method     Tblsearchlisting findOneBySummary(string $Summary) Return the first Tblsearchlisting filtered by the Summary column
 * @method     Tblsearchlisting findOneByVideoURL(string $VideoURL) Return the first Tblsearchlisting filtered by the VideoURL column
 * @method     Tblsearchlisting findOneByPrice1(string $Price1) Return the first Tblsearchlisting filtered by the Price1 column
 * @method     Tblsearchlisting findOneByPrice2(string $Price2) Return the first Tblsearchlisting filtered by the Price2 column
 * @method     Tblsearchlisting findOneByDuration1(string $Duration1) Return the first Tblsearchlisting filtered by the Duration1 column
 * @method     Tblsearchlisting findOneByDuration2(string $Duration2) Return the first Tblsearchlisting filtered by the Duration2 column
 * @method     Tblsearchlisting findOneByDateBegin(string $DateBegin) Return the first Tblsearchlisting filtered by the DateBegin column
 * @method     Tblsearchlisting findOneByDateEnd(string $DateEnd) Return the first Tblsearchlisting filtered by the DateEnd column
 * @method     Tblsearchlisting findOneByMisc1(string $Misc1) Return the first Tblsearchlisting filtered by the Misc1 column
 * @method     Tblsearchlisting findOneByMisc2(string $Misc2) Return the first Tblsearchlisting filtered by the Misc2 column
 *
 * @method     array findBySearchListingID(int $SearchListingID) Return Tblsearchlisting objects filtered by the SearchListingID column
 * @method     array findByListingTitle(string $ListingTitle) Return Tblsearchlisting objects filtered by the ListingTitle column
 * @method     array findByListingContent(string $ListingContent) Return Tblsearchlisting objects filtered by the ListingContent column
 * @method     array findByListingKeywords(string $ListingKeywords) Return Tblsearchlisting objects filtered by the ListingKeywords column
 * @method     array findByListingDate(string $ListingDate) Return Tblsearchlisting objects filtered by the ListingDate column
 * @method     array findByListingURL(string $ListingURL) Return Tblsearchlisting objects filtered by the ListingURL column
 * @method     array findByCompanyID(int $CompanyID) Return Tblsearchlisting objects filtered by the CompanyID column
 * @method     array findByLandingPageID(int $LandingPageID) Return Tblsearchlisting objects filtered by the LandingPageID column
 * @method     array findByListingDesc(string $ListingDesc) Return Tblsearchlisting objects filtered by the ListingDesc column
 * @method     array findByIsLandingPage(int $IsLandingPage) Return Tblsearchlisting objects filtered by the IsLandingPage column
 * @method     array findByCompanyAddress(string $CompanyAddress) Return Tblsearchlisting objects filtered by the CompanyAddress column
 * @method     array findByCompanyCity(string $CompanyCity) Return Tblsearchlisting objects filtered by the CompanyCity column
 * @method     array findByCompanyState(string $CompanyState) Return Tblsearchlisting objects filtered by the CompanyState column
 * @method     array findByCompanyZip(string $CompanyZip) Return Tblsearchlisting objects filtered by the CompanyZip column
 * @method     array findByCompanyURL(string $CompanyURL) Return Tblsearchlisting objects filtered by the CompanyURL column
 * @method     array findByIsArticlePage(int $IsArticlePage) Return Tblsearchlisting objects filtered by the IsArticlePage column
 * @method     array findByArticleTemplate(int $ArticleTemplate) Return Tblsearchlisting objects filtered by the ArticleTemplate column
 * @method     array findByRegionCode(string $RegionCode) Return Tblsearchlisting objects filtered by the RegionCode column
 * @method     array findByIsPremium(int $IsPremium) Return Tblsearchlisting objects filtered by the IsPremium column
 * @method     array findByIgnoreContent(int $IgnoreContent) Return Tblsearchlisting objects filtered by the IgnoreContent column
 * @method     array findByDomainKey(string $DomainKey) Return Tblsearchlisting objects filtered by the DomainKey column
 * @method     array findByStaff(string $Staff) Return Tblsearchlisting objects filtered by the Staff column
 * @method     array findByClientFocus(string $ClientFocus) Return Tblsearchlisting objects filtered by the ClientFocus column
 * @method     array findByCompanyImage(string $CompanyImage) Return Tblsearchlisting objects filtered by the CompanyImage column
 * @method     array findByCompanyPhone(string $CompanyPhone) Return Tblsearchlisting objects filtered by the CompanyPhone column
 * @method     array findBySubTitle(string $SubTitle) Return Tblsearchlisting objects filtered by the SubTitle column
 * @method     array findByAvatarImage(string $AvatarImage) Return Tblsearchlisting objects filtered by the AvatarImage column
 * @method     array findByFBURL(string $FBURL) Return Tblsearchlisting objects filtered by the FBURL column
 * @method     array findByTWURL(string $TWURL) Return Tblsearchlisting objects filtered by the TWURL column
 * @method     array findByYTURL(string $YTURL) Return Tblsearchlisting objects filtered by the YTURL column
 * @method     array findByLIURL(string $LIURL) Return Tblsearchlisting objects filtered by the LIURL column
 * @method     array findByUserID(int $UserID) Return Tblsearchlisting objects filtered by the UserID column
 * @method     array findByCompanyName(string $CompanyName) Return Tblsearchlisting objects filtered by the CompanyName column
 * @method     array findByFirstName(string $FirstName) Return Tblsearchlisting objects filtered by the FirstName column
 * @method     array findByMiddleName(string $MiddleName) Return Tblsearchlisting objects filtered by the MiddleName column
 * @method     array findByLastName(string $LastName) Return Tblsearchlisting objects filtered by the LastName column
 * @method     array findByNameTitle(string $NameTitle) Return Tblsearchlisting objects filtered by the NameTitle column
 * @method     array findByCredentials(string $Credentials) Return Tblsearchlisting objects filtered by the Credentials column
 * @method     array findByGender(string $Gender) Return Tblsearchlisting objects filtered by the Gender column
 * @method     array findByUseCompanyName(int $UseCompanyName) Return Tblsearchlisting objects filtered by the UseCompanyName column
 * @method     array findBySkypeName(string $SkypeName) Return Tblsearchlisting objects filtered by the SkypeName column
 * @method     array findByHideStreet(int $HideStreet) Return Tblsearchlisting objects filtered by the HideStreet column
 * @method     array findByAgeChildren(int $AgeChildren) Return Tblsearchlisting objects filtered by the AgeChildren column
 * @method     array findByAgePreteen(int $AgePreteen) Return Tblsearchlisting objects filtered by the AgePreteen column
 * @method     array findByAgeTeen(int $AgeTeen) Return Tblsearchlisting objects filtered by the AgeTeen column
 * @method     array findByAgeAdult(int $AgeAdult) Return Tblsearchlisting objects filtered by the AgeAdult column
 * @method     array findByAgeElderly(int $AgeElderly) Return Tblsearchlisting objects filtered by the AgeElderly column
 * @method     array findByAgeToddler(int $AgeToddler) Return Tblsearchlisting objects filtered by the AgeToddler column
 * @method     array findByClientGender(string $ClientGender) Return Tblsearchlisting objects filtered by the ClientGender column
 * @method     array findByReligion(string $Religion) Return Tblsearchlisting objects filtered by the Religion column
 * @method     array findByClientEthnicity1(string $ClientEthnicity1) Return Tblsearchlisting objects filtered by the ClientEthnicity1 column
 * @method     array findByClientEthnicity2(string $ClientEthnicity2) Return Tblsearchlisting objects filtered by the ClientEthnicity2 column
 * @method     array findByLanguage1(string $Language1) Return Tblsearchlisting objects filtered by the Language1 column
 * @method     array findByLanguage2(string $Language2) Return Tblsearchlisting objects filtered by the Language2 column
 * @method     array findByGPURL(string $GPURL) Return Tblsearchlisting objects filtered by the GPURL column
 * @method     array findByIsSlidingScale(int $IsSlidingScale) Return Tblsearchlisting objects filtered by the IsSlidingScale column
 * @method     array findByFreeInitial(int $FreeInitial) Return Tblsearchlisting objects filtered by the FreeInitial column
 * @method     array findByFreePhone(int $FreePhone) Return Tblsearchlisting objects filtered by the FreePhone column
 * @method     array findByAcceptACH(int $AcceptACH) Return Tblsearchlisting objects filtered by the AcceptACH column
 * @method     array findByAcceptAmex(int $AcceptAmex) Return Tblsearchlisting objects filtered by the AcceptAmex column
 * @method     array findByAcceptCash(int $AcceptCash) Return Tblsearchlisting objects filtered by the AcceptCash column
 * @method     array findByAcceptCheck(int $AcceptCheck) Return Tblsearchlisting objects filtered by the AcceptCheck column
 * @method     array findByAcceptDiscover(int $AcceptDiscover) Return Tblsearchlisting objects filtered by the AcceptDiscover column
 * @method     array findByAcceptMastercard(int $AcceptMastercard) Return Tblsearchlisting objects filtered by the AcceptMastercard column
 * @method     array findByAcceptVisa(int $AcceptVisa) Return Tblsearchlisting objects filtered by the AcceptVisa column
 * @method     array findByAcceptPaypal(int $AcceptPaypal) Return Tblsearchlisting objects filtered by the AcceptPaypal column
 * @method     array findByAcceptWire(int $AcceptWire) Return Tblsearchlisting objects filtered by the AcceptWire column
 * @method     array findByAcceptInsurance(int $AcceptInsurance) Return Tblsearchlisting objects filtered by the AcceptInsurance column
 * @method     array findByAcceptOON(int $AcceptOON) Return Tblsearchlisting objects filtered by the AcceptOON column
 * @method     array findByHasMalpractice(int $HasMalpractice) Return Tblsearchlisting objects filtered by the HasMalpractice column
 * @method     array findByFeedImage(string $FeedImage) Return Tblsearchlisting objects filtered by the FeedImage column
 * @method     array findByPinterestURL(string $PinterestURL) Return Tblsearchlisting objects filtered by the PinterestURL column
 * @method     array findByQuoraURL(string $QuoraURL) Return Tblsearchlisting objects filtered by the QuoraURL column
 * @method     array findByCompanyPhone2(string $CompanyPhone2) Return Tblsearchlisting objects filtered by the CompanyPhone2 column
 * @method     array findByCompanyPhone3(string $CompanyPhone3) Return Tblsearchlisting objects filtered by the CompanyPhone3 column
 * @method     array findByCompanyEmail(string $CompanyEmail) Return Tblsearchlisting objects filtered by the CompanyEmail column
 * @method     array findByCompanyAddress2(string $CompanyAddress2) Return Tblsearchlisting objects filtered by the CompanyAddress2 column
 * @method     array findByCompanyCity2(string $CompanyCity2) Return Tblsearchlisting objects filtered by the CompanyCity2 column
 * @method     array findByCompanyState2(string $CompanyState2) Return Tblsearchlisting objects filtered by the CompanyState2 column
 * @method     array findByCompanyZip2(string $CompanyZip2) Return Tblsearchlisting objects filtered by the CompanyZip2 column
 * @method     array findByIGURL(string $IGURL) Return Tblsearchlisting objects filtered by the IGURL column
 * @method     array findBySummary(string $Summary) Return Tblsearchlisting objects filtered by the Summary column
 * @method     array findByVideoURL(string $VideoURL) Return Tblsearchlisting objects filtered by the VideoURL column
 * @method     array findByPrice1(string $Price1) Return Tblsearchlisting objects filtered by the Price1 column
 * @method     array findByPrice2(string $Price2) Return Tblsearchlisting objects filtered by the Price2 column
 * @method     array findByDuration1(string $Duration1) Return Tblsearchlisting objects filtered by the Duration1 column
 * @method     array findByDuration2(string $Duration2) Return Tblsearchlisting objects filtered by the Duration2 column
 * @method     array findByDateBegin(string $DateBegin) Return Tblsearchlisting objects filtered by the DateBegin column
 * @method     array findByDateEnd(string $DateEnd) Return Tblsearchlisting objects filtered by the DateEnd column
 * @method     array findByMisc1(string $Misc1) Return Tblsearchlisting objects filtered by the Misc1 column
 * @method     array findByMisc2(string $Misc2) Return Tblsearchlisting objects filtered by the Misc2 column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsearchlistingQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblsearchlistingQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblsearchlisting', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblsearchlistingQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblsearchlistingQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblsearchlistingQuery) {
			return $criteria;
		}
		$query = new TblsearchlistingQuery();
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
	 * @return    Tblsearchlisting|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblsearchlistingPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblsearchlistingPeer::SEARCHLISTINGID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblsearchlistingPeer::SEARCHLISTINGID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the SearchListingID column
	 * 
	 * @param     int|array $searchListingID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterBySearchListingID($searchListingID = null, $comparison = null)
	{
		if (is_array($searchListingID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblsearchlistingPeer::SEARCHLISTINGID, $searchListingID, $comparison);
	}

	/**
	 * Filter the query on the ListingTitle column
	 * 
	 * @param     string $listingTitle The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByListingTitle($listingTitle = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($listingTitle)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $listingTitle)) {
				$listingTitle = str_replace('*', '%', $listingTitle);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::LISTINGTITLE, $listingTitle, $comparison);
	}

	/**
	 * Filter the query on the ListingContent column
	 * 
	 * @param     string $listingContent The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByListingContent($listingContent = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($listingContent)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $listingContent)) {
				$listingContent = str_replace('*', '%', $listingContent);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::LISTINGCONTENT, $listingContent, $comparison);
	}

	/**
	 * Filter the query on the ListingKeywords column
	 * 
	 * @param     string $listingKeywords The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByListingKeywords($listingKeywords = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($listingKeywords)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $listingKeywords)) {
				$listingKeywords = str_replace('*', '%', $listingKeywords);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::LISTINGKEYWORDS, $listingKeywords, $comparison);
	}

	/**
	 * Filter the query on the ListingDate column
	 * 
	 * @param     string|array $listingDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByListingDate($listingDate = null, $comparison = null)
	{
		if (is_array($listingDate)) {
			$useMinMax = false;
			if (isset($listingDate['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::LISTINGDATE, $listingDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($listingDate['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::LISTINGDATE, $listingDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::LISTINGDATE, $listingDate, $comparison);
	}

	/**
	 * Filter the query on the ListingURL column
	 * 
	 * @param     string $listingURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByListingURL($listingURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($listingURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $listingURL)) {
				$listingURL = str_replace('*', '%', $listingURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::LISTINGURL, $listingURL, $comparison);
	}

	/**
	 * Filter the query on the CompanyID column
	 * 
	 * @param     int|array $companyID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByCompanyID($companyID = null, $comparison = null)
	{
		if (is_array($companyID)) {
			$useMinMax = false;
			if (isset($companyID['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::COMPANYID, $companyID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($companyID['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::COMPANYID, $companyID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::COMPANYID, $companyID, $comparison);
	}

	/**
	 * Filter the query on the LandingPageID column
	 * 
	 * @param     int|array $landingPageID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByLandingPageID($landingPageID = null, $comparison = null)
	{
		if (is_array($landingPageID)) {
			$useMinMax = false;
			if (isset($landingPageID['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::LANDINGPAGEID, $landingPageID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($landingPageID['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::LANDINGPAGEID, $landingPageID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::LANDINGPAGEID, $landingPageID, $comparison);
	}

	/**
	 * Filter the query on the ListingDesc column
	 * 
	 * @param     string $listingDesc The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByListingDesc($listingDesc = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($listingDesc)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $listingDesc)) {
				$listingDesc = str_replace('*', '%', $listingDesc);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::LISTINGDESC, $listingDesc, $comparison);
	}

	/**
	 * Filter the query on the IsLandingPage column
	 * 
	 * @param     int|array $isLandingPage The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByIsLandingPage($isLandingPage = null, $comparison = null)
	{
		if (is_array($isLandingPage)) {
			$useMinMax = false;
			if (isset($isLandingPage['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ISLANDINGPAGE, $isLandingPage['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isLandingPage['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ISLANDINGPAGE, $isLandingPage['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::ISLANDINGPAGE, $isLandingPage, $comparison);
	}

	/**
	 * Filter the query on the CompanyAddress column
	 * 
	 * @param     string $companyAddress The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByCompanyAddress($companyAddress = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($companyAddress)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $companyAddress)) {
				$companyAddress = str_replace('*', '%', $companyAddress);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::COMPANYADDRESS, $companyAddress, $comparison);
	}

	/**
	 * Filter the query on the CompanyCity column
	 * 
	 * @param     string $companyCity The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByCompanyCity($companyCity = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($companyCity)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $companyCity)) {
				$companyCity = str_replace('*', '%', $companyCity);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::COMPANYCITY, $companyCity, $comparison);
	}

	/**
	 * Filter the query on the CompanyState column
	 * 
	 * @param     string $companyState The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByCompanyState($companyState = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($companyState)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $companyState)) {
				$companyState = str_replace('*', '%', $companyState);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::COMPANYSTATE, $companyState, $comparison);
	}

	/**
	 * Filter the query on the CompanyZip column
	 * 
	 * @param     string $companyZip The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByCompanyZip($companyZip = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($companyZip)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $companyZip)) {
				$companyZip = str_replace('*', '%', $companyZip);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::COMPANYZIP, $companyZip, $comparison);
	}

	/**
	 * Filter the query on the CompanyURL column
	 * 
	 * @param     string $companyURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByCompanyURL($companyURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($companyURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $companyURL)) {
				$companyURL = str_replace('*', '%', $companyURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::COMPANYURL, $companyURL, $comparison);
	}

	/**
	 * Filter the query on the IsArticlePage column
	 * 
	 * @param     int|array $isArticlePage The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByIsArticlePage($isArticlePage = null, $comparison = null)
	{
		if (is_array($isArticlePage)) {
			$useMinMax = false;
			if (isset($isArticlePage['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ISARTICLEPAGE, $isArticlePage['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isArticlePage['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ISARTICLEPAGE, $isArticlePage['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::ISARTICLEPAGE, $isArticlePage, $comparison);
	}

	/**
	 * Filter the query on the ArticleTemplate column
	 * 
	 * @param     int|array $articleTemplate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByArticleTemplate($articleTemplate = null, $comparison = null)
	{
		if (is_array($articleTemplate)) {
			$useMinMax = false;
			if (isset($articleTemplate['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ARTICLETEMPLATE, $articleTemplate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($articleTemplate['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ARTICLETEMPLATE, $articleTemplate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::ARTICLETEMPLATE, $articleTemplate, $comparison);
	}

	/**
	 * Filter the query on the RegionCode column
	 * 
	 * @param     string $regionCode The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByRegionCode($regionCode = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($regionCode)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $regionCode)) {
				$regionCode = str_replace('*', '%', $regionCode);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::REGIONCODE, $regionCode, $comparison);
	}

	/**
	 * Filter the query on the IsPremium column
	 * 
	 * @param     int|array $isPremium The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByIsPremium($isPremium = null, $comparison = null)
	{
		if (is_array($isPremium)) {
			$useMinMax = false;
			if (isset($isPremium['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ISPREMIUM, $isPremium['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isPremium['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ISPREMIUM, $isPremium['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::ISPREMIUM, $isPremium, $comparison);
	}

	/**
	 * Filter the query on the IgnoreContent column
	 * 
	 * @param     int|array $ignoreContent The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByIgnoreContent($ignoreContent = null, $comparison = null)
	{
		if (is_array($ignoreContent)) {
			$useMinMax = false;
			if (isset($ignoreContent['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::IGNORECONTENT, $ignoreContent['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($ignoreContent['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::IGNORECONTENT, $ignoreContent['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::IGNORECONTENT, $ignoreContent, $comparison);
	}

	/**
	 * Filter the query on the DomainKey column
	 * 
	 * @param     string $domainKey The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByDomainKey($domainKey = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($domainKey)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $domainKey)) {
				$domainKey = str_replace('*', '%', $domainKey);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::DOMAINKEY, $domainKey, $comparison);
	}

	/**
	 * Filter the query on the Staff column
	 * 
	 * @param     string $staff The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByStaff($staff = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($staff)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $staff)) {
				$staff = str_replace('*', '%', $staff);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::STAFF, $staff, $comparison);
	}

	/**
	 * Filter the query on the ClientFocus column
	 * 
	 * @param     string $clientFocus The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByClientFocus($clientFocus = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($clientFocus)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $clientFocus)) {
				$clientFocus = str_replace('*', '%', $clientFocus);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::CLIENTFOCUS, $clientFocus, $comparison);
	}

	/**
	 * Filter the query on the CompanyImage column
	 * 
	 * @param     string $companyImage The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByCompanyImage($companyImage = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($companyImage)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $companyImage)) {
				$companyImage = str_replace('*', '%', $companyImage);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::COMPANYIMAGE, $companyImage, $comparison);
	}

	/**
	 * Filter the query on the CompanyPhone column
	 * 
	 * @param     string $companyPhone The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByCompanyPhone($companyPhone = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($companyPhone)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $companyPhone)) {
				$companyPhone = str_replace('*', '%', $companyPhone);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::COMPANYPHONE, $companyPhone, $comparison);
	}

	/**
	 * Filter the query on the SubTitle column
	 * 
	 * @param     string $subTitle The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterBySubTitle($subTitle = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($subTitle)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $subTitle)) {
				$subTitle = str_replace('*', '%', $subTitle);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::SUBTITLE, $subTitle, $comparison);
	}

	/**
	 * Filter the query on the AvatarImage column
	 * 
	 * @param     string $avatarImage The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByAvatarImage($avatarImage = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($avatarImage)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $avatarImage)) {
				$avatarImage = str_replace('*', '%', $avatarImage);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::AVATARIMAGE, $avatarImage, $comparison);
	}

	/**
	 * Filter the query on the FBURL column
	 * 
	 * @param     string $fBURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByFBURL($fBURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($fBURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $fBURL)) {
				$fBURL = str_replace('*', '%', $fBURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::FBURL, $fBURL, $comparison);
	}

	/**
	 * Filter the query on the TWURL column
	 * 
	 * @param     string $tWURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByTWURL($tWURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($tWURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $tWURL)) {
				$tWURL = str_replace('*', '%', $tWURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::TWURL, $tWURL, $comparison);
	}

	/**
	 * Filter the query on the YTURL column
	 * 
	 * @param     string $yTURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByYTURL($yTURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($yTURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $yTURL)) {
				$yTURL = str_replace('*', '%', $yTURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::YTURL, $yTURL, $comparison);
	}

	/**
	 * Filter the query on the LIURL column
	 * 
	 * @param     string $lIURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByLIURL($lIURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($lIURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $lIURL)) {
				$lIURL = str_replace('*', '%', $lIURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::LIURL, $lIURL, $comparison);
	}

	/**
	 * Filter the query on the UserID column
	 * 
	 * @param     int|array $userID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByUserID($userID = null, $comparison = null)
	{
		if (is_array($userID)) {
			$useMinMax = false;
			if (isset($userID['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::USERID, $userID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($userID['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::USERID, $userID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::USERID, $userID, $comparison);
	}

	/**
	 * Filter the query on the CompanyName column
	 * 
	 * @param     string $companyName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblsearchlistingPeer::COMPANYNAME, $companyName, $comparison);
	}

	/**
	 * Filter the query on the FirstName column
	 * 
	 * @param     string $firstName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByFirstName($firstName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($firstName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $firstName)) {
				$firstName = str_replace('*', '%', $firstName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::FIRSTNAME, $firstName, $comparison);
	}

	/**
	 * Filter the query on the MiddleName column
	 * 
	 * @param     string $middleName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByMiddleName($middleName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($middleName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $middleName)) {
				$middleName = str_replace('*', '%', $middleName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::MIDDLENAME, $middleName, $comparison);
	}

	/**
	 * Filter the query on the LastName column
	 * 
	 * @param     string $lastName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByLastName($lastName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($lastName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $lastName)) {
				$lastName = str_replace('*', '%', $lastName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::LASTNAME, $lastName, $comparison);
	}

	/**
	 * Filter the query on the NameTitle column
	 * 
	 * @param     string $nameTitle The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByNameTitle($nameTitle = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($nameTitle)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $nameTitle)) {
				$nameTitle = str_replace('*', '%', $nameTitle);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::NAMETITLE, $nameTitle, $comparison);
	}

	/**
	 * Filter the query on the Credentials column
	 * 
	 * @param     string $credentials The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByCredentials($credentials = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($credentials)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $credentials)) {
				$credentials = str_replace('*', '%', $credentials);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::CREDENTIALS, $credentials, $comparison);
	}

	/**
	 * Filter the query on the Gender column
	 * 
	 * @param     string $gender The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByGender($gender = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($gender)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $gender)) {
				$gender = str_replace('*', '%', $gender);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::GENDER, $gender, $comparison);
	}

	/**
	 * Filter the query on the UseCompanyName column
	 * 
	 * @param     int|array $useCompanyName The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByUseCompanyName($useCompanyName = null, $comparison = null)
	{
		if (is_array($useCompanyName)) {
			$useMinMax = false;
			if (isset($useCompanyName['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::USECOMPANYNAME, $useCompanyName['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($useCompanyName['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::USECOMPANYNAME, $useCompanyName['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::USECOMPANYNAME, $useCompanyName, $comparison);
	}

	/**
	 * Filter the query on the SkypeName column
	 * 
	 * @param     string $skypeName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterBySkypeName($skypeName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($skypeName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $skypeName)) {
				$skypeName = str_replace('*', '%', $skypeName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::SKYPENAME, $skypeName, $comparison);
	}

	/**
	 * Filter the query on the HideStreet column
	 * 
	 * @param     int|array $hideStreet The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByHideStreet($hideStreet = null, $comparison = null)
	{
		if (is_array($hideStreet)) {
			$useMinMax = false;
			if (isset($hideStreet['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::HIDESTREET, $hideStreet['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($hideStreet['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::HIDESTREET, $hideStreet['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::HIDESTREET, $hideStreet, $comparison);
	}

	/**
	 * Filter the query on the AgeChildren column
	 * 
	 * @param     int|array $ageChildren The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByAgeChildren($ageChildren = null, $comparison = null)
	{
		if (is_array($ageChildren)) {
			$useMinMax = false;
			if (isset($ageChildren['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::AGECHILDREN, $ageChildren['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($ageChildren['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::AGECHILDREN, $ageChildren['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::AGECHILDREN, $ageChildren, $comparison);
	}

	/**
	 * Filter the query on the AgePreteen column
	 * 
	 * @param     int|array $agePreteen The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByAgePreteen($agePreteen = null, $comparison = null)
	{
		if (is_array($agePreteen)) {
			$useMinMax = false;
			if (isset($agePreteen['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::AGEPRETEEN, $agePreteen['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($agePreteen['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::AGEPRETEEN, $agePreteen['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::AGEPRETEEN, $agePreteen, $comparison);
	}

	/**
	 * Filter the query on the AgeTeen column
	 * 
	 * @param     int|array $ageTeen The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByAgeTeen($ageTeen = null, $comparison = null)
	{
		if (is_array($ageTeen)) {
			$useMinMax = false;
			if (isset($ageTeen['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::AGETEEN, $ageTeen['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($ageTeen['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::AGETEEN, $ageTeen['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::AGETEEN, $ageTeen, $comparison);
	}

	/**
	 * Filter the query on the AgeAdult column
	 * 
	 * @param     int|array $ageAdult The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByAgeAdult($ageAdult = null, $comparison = null)
	{
		if (is_array($ageAdult)) {
			$useMinMax = false;
			if (isset($ageAdult['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::AGEADULT, $ageAdult['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($ageAdult['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::AGEADULT, $ageAdult['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::AGEADULT, $ageAdult, $comparison);
	}

	/**
	 * Filter the query on the AgeElderly column
	 * 
	 * @param     int|array $ageElderly The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByAgeElderly($ageElderly = null, $comparison = null)
	{
		if (is_array($ageElderly)) {
			$useMinMax = false;
			if (isset($ageElderly['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::AGEELDERLY, $ageElderly['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($ageElderly['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::AGEELDERLY, $ageElderly['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::AGEELDERLY, $ageElderly, $comparison);
	}

	/**
	 * Filter the query on the AgeToddler column
	 * 
	 * @param     int|array $ageToddler The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByAgeToddler($ageToddler = null, $comparison = null)
	{
		if (is_array($ageToddler)) {
			$useMinMax = false;
			if (isset($ageToddler['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::AGETODDLER, $ageToddler['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($ageToddler['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::AGETODDLER, $ageToddler['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::AGETODDLER, $ageToddler, $comparison);
	}

	/**
	 * Filter the query on the ClientGender column
	 * 
	 * @param     string $clientGender The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByClientGender($clientGender = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($clientGender)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $clientGender)) {
				$clientGender = str_replace('*', '%', $clientGender);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::CLIENTGENDER, $clientGender, $comparison);
	}

	/**
	 * Filter the query on the Religion column
	 * 
	 * @param     string $religion The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByReligion($religion = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($religion)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $religion)) {
				$religion = str_replace('*', '%', $religion);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::RELIGION, $religion, $comparison);
	}

	/**
	 * Filter the query on the ClientEthnicity1 column
	 * 
	 * @param     string $clientEthnicity1 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByClientEthnicity1($clientEthnicity1 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($clientEthnicity1)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $clientEthnicity1)) {
				$clientEthnicity1 = str_replace('*', '%', $clientEthnicity1);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::CLIENTETHNICITY1, $clientEthnicity1, $comparison);
	}

	/**
	 * Filter the query on the ClientEthnicity2 column
	 * 
	 * @param     string $clientEthnicity2 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByClientEthnicity2($clientEthnicity2 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($clientEthnicity2)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $clientEthnicity2)) {
				$clientEthnicity2 = str_replace('*', '%', $clientEthnicity2);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::CLIENTETHNICITY2, $clientEthnicity2, $comparison);
	}

	/**
	 * Filter the query on the Language1 column
	 * 
	 * @param     string $language1 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblsearchlistingPeer::LANGUAGE1, $language1, $comparison);
	}

	/**
	 * Filter the query on the Language2 column
	 * 
	 * @param     string $language2 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblsearchlistingPeer::LANGUAGE2, $language2, $comparison);
	}

	/**
	 * Filter the query on the GPURL column
	 * 
	 * @param     string $gPURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByGPURL($gPURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($gPURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $gPURL)) {
				$gPURL = str_replace('*', '%', $gPURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::GPURL, $gPURL, $comparison);
	}

	/**
	 * Filter the query on the IsSlidingScale column
	 * 
	 * @param     int|array $isSlidingScale The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByIsSlidingScale($isSlidingScale = null, $comparison = null)
	{
		if (is_array($isSlidingScale)) {
			$useMinMax = false;
			if (isset($isSlidingScale['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ISSLIDINGSCALE, $isSlidingScale['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isSlidingScale['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ISSLIDINGSCALE, $isSlidingScale['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::ISSLIDINGSCALE, $isSlidingScale, $comparison);
	}

	/**
	 * Filter the query on the FreeInitial column
	 * 
	 * @param     int|array $freeInitial The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByFreeInitial($freeInitial = null, $comparison = null)
	{
		if (is_array($freeInitial)) {
			$useMinMax = false;
			if (isset($freeInitial['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::FREEINITIAL, $freeInitial['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($freeInitial['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::FREEINITIAL, $freeInitial['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::FREEINITIAL, $freeInitial, $comparison);
	}

	/**
	 * Filter the query on the FreePhone column
	 * 
	 * @param     int|array $freePhone The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByFreePhone($freePhone = null, $comparison = null)
	{
		if (is_array($freePhone)) {
			$useMinMax = false;
			if (isset($freePhone['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::FREEPHONE, $freePhone['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($freePhone['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::FREEPHONE, $freePhone['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::FREEPHONE, $freePhone, $comparison);
	}

	/**
	 * Filter the query on the AcceptACH column
	 * 
	 * @param     int|array $acceptACH The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByAcceptACH($acceptACH = null, $comparison = null)
	{
		if (is_array($acceptACH)) {
			$useMinMax = false;
			if (isset($acceptACH['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ACCEPTACH, $acceptACH['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($acceptACH['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ACCEPTACH, $acceptACH['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::ACCEPTACH, $acceptACH, $comparison);
	}

	/**
	 * Filter the query on the AcceptAmex column
	 * 
	 * @param     int|array $acceptAmex The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByAcceptAmex($acceptAmex = null, $comparison = null)
	{
		if (is_array($acceptAmex)) {
			$useMinMax = false;
			if (isset($acceptAmex['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ACCEPTAMEX, $acceptAmex['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($acceptAmex['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ACCEPTAMEX, $acceptAmex['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::ACCEPTAMEX, $acceptAmex, $comparison);
	}

	/**
	 * Filter the query on the AcceptCash column
	 * 
	 * @param     int|array $acceptCash The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByAcceptCash($acceptCash = null, $comparison = null)
	{
		if (is_array($acceptCash)) {
			$useMinMax = false;
			if (isset($acceptCash['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ACCEPTCASH, $acceptCash['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($acceptCash['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ACCEPTCASH, $acceptCash['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::ACCEPTCASH, $acceptCash, $comparison);
	}

	/**
	 * Filter the query on the AcceptCheck column
	 * 
	 * @param     int|array $acceptCheck The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByAcceptCheck($acceptCheck = null, $comparison = null)
	{
		if (is_array($acceptCheck)) {
			$useMinMax = false;
			if (isset($acceptCheck['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ACCEPTCHECK, $acceptCheck['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($acceptCheck['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ACCEPTCHECK, $acceptCheck['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::ACCEPTCHECK, $acceptCheck, $comparison);
	}

	/**
	 * Filter the query on the AcceptDiscover column
	 * 
	 * @param     int|array $acceptDiscover The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByAcceptDiscover($acceptDiscover = null, $comparison = null)
	{
		if (is_array($acceptDiscover)) {
			$useMinMax = false;
			if (isset($acceptDiscover['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ACCEPTDISCOVER, $acceptDiscover['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($acceptDiscover['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ACCEPTDISCOVER, $acceptDiscover['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::ACCEPTDISCOVER, $acceptDiscover, $comparison);
	}

	/**
	 * Filter the query on the AcceptMastercard column
	 * 
	 * @param     int|array $acceptMastercard The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByAcceptMastercard($acceptMastercard = null, $comparison = null)
	{
		if (is_array($acceptMastercard)) {
			$useMinMax = false;
			if (isset($acceptMastercard['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ACCEPTMASTERCARD, $acceptMastercard['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($acceptMastercard['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ACCEPTMASTERCARD, $acceptMastercard['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::ACCEPTMASTERCARD, $acceptMastercard, $comparison);
	}

	/**
	 * Filter the query on the AcceptVisa column
	 * 
	 * @param     int|array $acceptVisa The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByAcceptVisa($acceptVisa = null, $comparison = null)
	{
		if (is_array($acceptVisa)) {
			$useMinMax = false;
			if (isset($acceptVisa['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ACCEPTVISA, $acceptVisa['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($acceptVisa['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ACCEPTVISA, $acceptVisa['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::ACCEPTVISA, $acceptVisa, $comparison);
	}

	/**
	 * Filter the query on the AcceptPaypal column
	 * 
	 * @param     int|array $acceptPaypal The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByAcceptPaypal($acceptPaypal = null, $comparison = null)
	{
		if (is_array($acceptPaypal)) {
			$useMinMax = false;
			if (isset($acceptPaypal['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ACCEPTPAYPAL, $acceptPaypal['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($acceptPaypal['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ACCEPTPAYPAL, $acceptPaypal['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::ACCEPTPAYPAL, $acceptPaypal, $comparison);
	}

	/**
	 * Filter the query on the AcceptWire column
	 * 
	 * @param     int|array $acceptWire The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByAcceptWire($acceptWire = null, $comparison = null)
	{
		if (is_array($acceptWire)) {
			$useMinMax = false;
			if (isset($acceptWire['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ACCEPTWIRE, $acceptWire['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($acceptWire['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ACCEPTWIRE, $acceptWire['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::ACCEPTWIRE, $acceptWire, $comparison);
	}

	/**
	 * Filter the query on the AcceptInsurance column
	 * 
	 * @param     int|array $acceptInsurance The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByAcceptInsurance($acceptInsurance = null, $comparison = null)
	{
		if (is_array($acceptInsurance)) {
			$useMinMax = false;
			if (isset($acceptInsurance['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ACCEPTINSURANCE, $acceptInsurance['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($acceptInsurance['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ACCEPTINSURANCE, $acceptInsurance['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::ACCEPTINSURANCE, $acceptInsurance, $comparison);
	}

	/**
	 * Filter the query on the AcceptOON column
	 * 
	 * @param     int|array $acceptOON The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByAcceptOON($acceptOON = null, $comparison = null)
	{
		if (is_array($acceptOON)) {
			$useMinMax = false;
			if (isset($acceptOON['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ACCEPTOON, $acceptOON['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($acceptOON['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::ACCEPTOON, $acceptOON['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::ACCEPTOON, $acceptOON, $comparison);
	}

	/**
	 * Filter the query on the HasMalpractice column
	 * 
	 * @param     int|array $hasMalpractice The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByHasMalpractice($hasMalpractice = null, $comparison = null)
	{
		if (is_array($hasMalpractice)) {
			$useMinMax = false;
			if (isset($hasMalpractice['min'])) {
				$this->addUsingAlias(TblsearchlistingPeer::HASMALPRACTICE, $hasMalpractice['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($hasMalpractice['max'])) {
				$this->addUsingAlias(TblsearchlistingPeer::HASMALPRACTICE, $hasMalpractice['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::HASMALPRACTICE, $hasMalpractice, $comparison);
	}

	/**
	 * Filter the query on the FeedImage column
	 * 
	 * @param     string $feedImage The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByFeedImage($feedImage = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($feedImage)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $feedImage)) {
				$feedImage = str_replace('*', '%', $feedImage);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::FEEDIMAGE, $feedImage, $comparison);
	}

	/**
	 * Filter the query on the PinterestURL column
	 * 
	 * @param     string $pinterestURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblsearchlistingPeer::PINTERESTURL, $pinterestURL, $comparison);
	}

	/**
	 * Filter the query on the QuoraURL column
	 * 
	 * @param     string $quoraURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByQuoraURL($quoraURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($quoraURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $quoraURL)) {
				$quoraURL = str_replace('*', '%', $quoraURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::QUORAURL, $quoraURL, $comparison);
	}

	/**
	 * Filter the query on the CompanyPhone2 column
	 * 
	 * @param     string $companyPhone2 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByCompanyPhone2($companyPhone2 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($companyPhone2)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $companyPhone2)) {
				$companyPhone2 = str_replace('*', '%', $companyPhone2);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::COMPANYPHONE2, $companyPhone2, $comparison);
	}

	/**
	 * Filter the query on the CompanyPhone3 column
	 * 
	 * @param     string $companyPhone3 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByCompanyPhone3($companyPhone3 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($companyPhone3)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $companyPhone3)) {
				$companyPhone3 = str_replace('*', '%', $companyPhone3);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::COMPANYPHONE3, $companyPhone3, $comparison);
	}

	/**
	 * Filter the query on the CompanyEmail column
	 * 
	 * @param     string $companyEmail The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByCompanyEmail($companyEmail = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($companyEmail)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $companyEmail)) {
				$companyEmail = str_replace('*', '%', $companyEmail);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::COMPANYEMAIL, $companyEmail, $comparison);
	}

	/**
	 * Filter the query on the CompanyAddress2 column
	 * 
	 * @param     string $companyAddress2 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByCompanyAddress2($companyAddress2 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($companyAddress2)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $companyAddress2)) {
				$companyAddress2 = str_replace('*', '%', $companyAddress2);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::COMPANYADDRESS2, $companyAddress2, $comparison);
	}

	/**
	 * Filter the query on the CompanyCity2 column
	 * 
	 * @param     string $companyCity2 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByCompanyCity2($companyCity2 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($companyCity2)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $companyCity2)) {
				$companyCity2 = str_replace('*', '%', $companyCity2);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::COMPANYCITY2, $companyCity2, $comparison);
	}

	/**
	 * Filter the query on the CompanyState2 column
	 * 
	 * @param     string $companyState2 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByCompanyState2($companyState2 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($companyState2)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $companyState2)) {
				$companyState2 = str_replace('*', '%', $companyState2);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::COMPANYSTATE2, $companyState2, $comparison);
	}

	/**
	 * Filter the query on the CompanyZip2 column
	 * 
	 * @param     string $companyZip2 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByCompanyZip2($companyZip2 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($companyZip2)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $companyZip2)) {
				$companyZip2 = str_replace('*', '%', $companyZip2);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::COMPANYZIP2, $companyZip2, $comparison);
	}

	/**
	 * Filter the query on the IGURL column
	 * 
	 * @param     string $iGURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByIGURL($iGURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($iGURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $iGURL)) {
				$iGURL = str_replace('*', '%', $iGURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::IGURL, $iGURL, $comparison);
	}

	/**
	 * Filter the query on the Summary column
	 * 
	 * @param     string $summary The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterBySummary($summary = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($summary)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $summary)) {
				$summary = str_replace('*', '%', $summary);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::SUMMARY, $summary, $comparison);
	}

	/**
	 * Filter the query on the VideoURL column
	 * 
	 * @param     string $videoURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByVideoURL($videoURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($videoURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $videoURL)) {
				$videoURL = str_replace('*', '%', $videoURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::VIDEOURL, $videoURL, $comparison);
	}

	/**
	 * Filter the query on the Price1 column
	 * 
	 * @param     string $price1 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByPrice1($price1 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($price1)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $price1)) {
				$price1 = str_replace('*', '%', $price1);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::PRICE1, $price1, $comparison);
	}

	/**
	 * Filter the query on the Price2 column
	 * 
	 * @param     string $price2 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByPrice2($price2 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($price2)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $price2)) {
				$price2 = str_replace('*', '%', $price2);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::PRICE2, $price2, $comparison);
	}

	/**
	 * Filter the query on the Duration1 column
	 * 
	 * @param     string $duration1 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByDuration1($duration1 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($duration1)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $duration1)) {
				$duration1 = str_replace('*', '%', $duration1);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::DURATION1, $duration1, $comparison);
	}

	/**
	 * Filter the query on the Duration2 column
	 * 
	 * @param     string $duration2 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByDuration2($duration2 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($duration2)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $duration2)) {
				$duration2 = str_replace('*', '%', $duration2);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::DURATION2, $duration2, $comparison);
	}

	/**
	 * Filter the query on the DateBegin column
	 * 
	 * @param     string $dateBegin The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByDateBegin($dateBegin = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($dateBegin)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $dateBegin)) {
				$dateBegin = str_replace('*', '%', $dateBegin);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::DATEBEGIN, $dateBegin, $comparison);
	}

	/**
	 * Filter the query on the DateEnd column
	 * 
	 * @param     string $dateEnd The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByDateEnd($dateEnd = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($dateEnd)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $dateEnd)) {
				$dateEnd = str_replace('*', '%', $dateEnd);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::DATEEND, $dateEnd, $comparison);
	}

	/**
	 * Filter the query on the Misc1 column
	 * 
	 * @param     string $misc1 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByMisc1($misc1 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($misc1)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $misc1)) {
				$misc1 = str_replace('*', '%', $misc1);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::MISC1, $misc1, $comparison);
	}

	/**
	 * Filter the query on the Misc2 column
	 * 
	 * @param     string $misc2 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function filterByMisc2($misc2 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($misc2)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $misc2)) {
				$misc2 = str_replace('*', '%', $misc2);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingPeer::MISC2, $misc2, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblsearchlisting $tblsearchlisting Object to remove from the list of results
	 *
	 * @return    TblsearchlistingQuery The current query, for fluid interface
	 */
	public function prune($tblsearchlisting = null)
	{
		if ($tblsearchlisting) {
			$this->addUsingAlias(TblsearchlistingPeer::SEARCHLISTINGID, $tblsearchlisting->getSearchListingID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblsearchlistingQuery
