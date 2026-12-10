<?php


/**
 * Base class that represents a query for the 'tblUsers' table.
 *
 * 
 *
 * @method     TblusersQuery orderByUserID($order = Criteria::ASC) Order by the UserID column
 * @method     TblusersQuery orderByEmailAddress($order = Criteria::ASC) Order by the EmailAddress column
 * @method     TblusersQuery orderByMyPassword($order = Criteria::ASC) Order by the MyPassword column
 * @method     TblusersQuery orderByFirstName($order = Criteria::ASC) Order by the FirstName column
 * @method     TblusersQuery orderByLastName($order = Criteria::ASC) Order by the LastName column
 * @method     TblusersQuery orderByDepartment($order = Criteria::ASC) Order by the Department column
 * @method     TblusersQuery orderByUserStatus($order = Criteria::ASC) Order by the UserStatus column
 * @method     TblusersQuery orderByCompanyID($order = Criteria::ASC) Order by the CompanyID column
 * @method     TblusersQuery orderByUserType($order = Criteria::ASC) Order by the UserType column
 * @method     TblusersQuery orderByIsCloser($order = Criteria::ASC) Order by the IsCloser column
 * @method     TblusersQuery orderByIsRep($order = Criteria::ASC) Order by the IsRep column
 * @method     TblusersQuery orderByAuthorURL($order = Criteria::ASC) Order by the AuthorURL column
 * @method     TblusersQuery orderByFacebookURL($order = Criteria::ASC) Order by the FacebookURL column
 * @method     TblusersQuery orderByGPlusURL($order = Criteria::ASC) Order by the GPlusURL column
 * @method     TblusersQuery orderByTwitterURL($order = Criteria::ASC) Order by the TwitterURL column
 * @method     TblusersQuery orderByImageURL($order = Criteria::ASC) Order by the ImageURL column
 * @method     TblusersQuery orderByAuthorBio($order = Criteria::ASC) Order by the AuthorBio column
 * @method     TblusersQuery orderByCRMID($order = Criteria::ASC) Order by the CRMID column
 * @method     TblusersQuery orderByLinkedURL($order = Criteria::ASC) Order by the LinkedURL column
 * @method     TblusersQuery orderByInstaURL($order = Criteria::ASC) Order by the InstaURL column
 * @method     TblusersQuery orderByClientID($order = Criteria::ASC) Order by the ClientID column
 * @method     TblusersQuery orderByStaffPage($order = Criteria::ASC) Order by the StaffPage column
 * @method     TblusersQuery orderByJobTitle($order = Criteria::ASC) Order by the JobTitle column
 * @method     TblusersQuery orderByPhone($order = Criteria::ASC) Order by the Phone column
 * @method     TblusersQuery orderByVideoURL($order = Criteria::ASC) Order by the VideoURL column
 * @method     TblusersQuery orderByAlternateName($order = Criteria::ASC) Order by the AlternateName column
 * @method     TblusersQuery orderByUseAlternateName($order = Criteria::ASC) Order by the UseAlternateName column
 * @method     TblusersQuery orderByEmailAddress2($order = Criteria::ASC) Order by the EmailAddress2 column
 * @method     TblusersQuery orderByDepartment2($order = Criteria::ASC) Order by the Department2 column
 * @method     TblusersQuery orderByProfileImage1($order = Criteria::ASC) Order by the ProfileImage1 column
 * @method     TblusersQuery orderByProfileImage2($order = Criteria::ASC) Order by the ProfileImage2 column
 * @method     TblusersQuery orderByProfileImage3($order = Criteria::ASC) Order by the ProfileImage3 column
 * @method     TblusersQuery orderByPinterestURL($order = Criteria::ASC) Order by the PinterestURL column
 * @method     TblusersQuery orderBySummary($order = Criteria::ASC) Order by the Summary column
 * @method     TblusersQuery orderByUnderGradDegree($order = Criteria::ASC) Order by the UnderGradDegree column
 * @method     TblusersQuery orderByUnderGradInstitute($order = Criteria::ASC) Order by the UnderGradInstitute column
 * @method     TblusersQuery orderByPostGradDegree($order = Criteria::ASC) Order by the PostGradDegree column
 * @method     TblusersQuery orderByPostGradInstitute($order = Criteria::ASC) Order by the PostGradInstitute column
 * @method     TblusersQuery orderByDoctorateDegree($order = Criteria::ASC) Order by the DoctorateDegree column
 * @method     TblusersQuery orderByDoctorateInstitute($order = Criteria::ASC) Order by the DoctorateInstitute column
 * @method     TblusersQuery orderByHonorificPrefix($order = Criteria::ASC) Order by the HonorificPrefix column
 * @method     TblusersQuery orderByHonorificSuffix($order = Criteria::ASC) Order by the HonorificSuffix column
 * @method     TblusersQuery orderByMembership($order = Criteria::ASC) Order by the Membership column
 * @method     TblusersQuery orderBySpecialty($order = Criteria::ASC) Order by the Specialty column
 * @method     TblusersQuery orderByTestimonial($order = Criteria::ASC) Order by the Testimonial column
 * @method     TblusersQuery orderBySort($order = Criteria::ASC) Order by the Sort column
 *
 * @method     TblusersQuery groupByUserID() Group by the UserID column
 * @method     TblusersQuery groupByEmailAddress() Group by the EmailAddress column
 * @method     TblusersQuery groupByMyPassword() Group by the MyPassword column
 * @method     TblusersQuery groupByFirstName() Group by the FirstName column
 * @method     TblusersQuery groupByLastName() Group by the LastName column
 * @method     TblusersQuery groupByDepartment() Group by the Department column
 * @method     TblusersQuery groupByUserStatus() Group by the UserStatus column
 * @method     TblusersQuery groupByCompanyID() Group by the CompanyID column
 * @method     TblusersQuery groupByUserType() Group by the UserType column
 * @method     TblusersQuery groupByIsCloser() Group by the IsCloser column
 * @method     TblusersQuery groupByIsRep() Group by the IsRep column
 * @method     TblusersQuery groupByAuthorURL() Group by the AuthorURL column
 * @method     TblusersQuery groupByFacebookURL() Group by the FacebookURL column
 * @method     TblusersQuery groupByGPlusURL() Group by the GPlusURL column
 * @method     TblusersQuery groupByTwitterURL() Group by the TwitterURL column
 * @method     TblusersQuery groupByImageURL() Group by the ImageURL column
 * @method     TblusersQuery groupByAuthorBio() Group by the AuthorBio column
 * @method     TblusersQuery groupByCRMID() Group by the CRMID column
 * @method     TblusersQuery groupByLinkedURL() Group by the LinkedURL column
 * @method     TblusersQuery groupByInstaURL() Group by the InstaURL column
 * @method     TblusersQuery groupByClientID() Group by the ClientID column
 * @method     TblusersQuery groupByStaffPage() Group by the StaffPage column
 * @method     TblusersQuery groupByJobTitle() Group by the JobTitle column
 * @method     TblusersQuery groupByPhone() Group by the Phone column
 * @method     TblusersQuery groupByVideoURL() Group by the VideoURL column
 * @method     TblusersQuery groupByAlternateName() Group by the AlternateName column
 * @method     TblusersQuery groupByUseAlternateName() Group by the UseAlternateName column
 * @method     TblusersQuery groupByEmailAddress2() Group by the EmailAddress2 column
 * @method     TblusersQuery groupByDepartment2() Group by the Department2 column
 * @method     TblusersQuery groupByProfileImage1() Group by the ProfileImage1 column
 * @method     TblusersQuery groupByProfileImage2() Group by the ProfileImage2 column
 * @method     TblusersQuery groupByProfileImage3() Group by the ProfileImage3 column
 * @method     TblusersQuery groupByPinterestURL() Group by the PinterestURL column
 * @method     TblusersQuery groupBySummary() Group by the Summary column
 * @method     TblusersQuery groupByUnderGradDegree() Group by the UnderGradDegree column
 * @method     TblusersQuery groupByUnderGradInstitute() Group by the UnderGradInstitute column
 * @method     TblusersQuery groupByPostGradDegree() Group by the PostGradDegree column
 * @method     TblusersQuery groupByPostGradInstitute() Group by the PostGradInstitute column
 * @method     TblusersQuery groupByDoctorateDegree() Group by the DoctorateDegree column
 * @method     TblusersQuery groupByDoctorateInstitute() Group by the DoctorateInstitute column
 * @method     TblusersQuery groupByHonorificPrefix() Group by the HonorificPrefix column
 * @method     TblusersQuery groupByHonorificSuffix() Group by the HonorificSuffix column
 * @method     TblusersQuery groupByMembership() Group by the Membership column
 * @method     TblusersQuery groupBySpecialty() Group by the Specialty column
 * @method     TblusersQuery groupByTestimonial() Group by the Testimonial column
 * @method     TblusersQuery groupBySort() Group by the Sort column
 *
 * @method     TblusersQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblusersQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblusersQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblusers findOne(PropelPDO $con = null) Return the first Tblusers matching the query
 * @method     Tblusers findOneOrCreate(PropelPDO $con = null) Return the first Tblusers matching the query, or a new Tblusers object populated from the query conditions when no match is found
 *
 * @method     Tblusers findOneByUserID(int $UserID) Return the first Tblusers filtered by the UserID column
 * @method     Tblusers findOneByEmailAddress(string $EmailAddress) Return the first Tblusers filtered by the EmailAddress column
 * @method     Tblusers findOneByMyPassword(string $MyPassword) Return the first Tblusers filtered by the MyPassword column
 * @method     Tblusers findOneByFirstName(string $FirstName) Return the first Tblusers filtered by the FirstName column
 * @method     Tblusers findOneByLastName(string $LastName) Return the first Tblusers filtered by the LastName column
 * @method     Tblusers findOneByDepartment(int $Department) Return the first Tblusers filtered by the Department column
 * @method     Tblusers findOneByUserStatus(string $UserStatus) Return the first Tblusers filtered by the UserStatus column
 * @method     Tblusers findOneByCompanyID(int $CompanyID) Return the first Tblusers filtered by the CompanyID column
 * @method     Tblusers findOneByUserType(int $UserType) Return the first Tblusers filtered by the UserType column
 * @method     Tblusers findOneByIsCloser(int $IsCloser) Return the first Tblusers filtered by the IsCloser column
 * @method     Tblusers findOneByIsRep(int $IsRep) Return the first Tblusers filtered by the IsRep column
 * @method     Tblusers findOneByAuthorURL(string $AuthorURL) Return the first Tblusers filtered by the AuthorURL column
 * @method     Tblusers findOneByFacebookURL(string $FacebookURL) Return the first Tblusers filtered by the FacebookURL column
 * @method     Tblusers findOneByGPlusURL(string $GPlusURL) Return the first Tblusers filtered by the GPlusURL column
 * @method     Tblusers findOneByTwitterURL(string $TwitterURL) Return the first Tblusers filtered by the TwitterURL column
 * @method     Tblusers findOneByImageURL(string $ImageURL) Return the first Tblusers filtered by the ImageURL column
 * @method     Tblusers findOneByAuthorBio(string $AuthorBio) Return the first Tblusers filtered by the AuthorBio column
 * @method     Tblusers findOneByCRMID(int $CRMID) Return the first Tblusers filtered by the CRMID column
 * @method     Tblusers findOneByLinkedURL(string $LinkedURL) Return the first Tblusers filtered by the LinkedURL column
 * @method     Tblusers findOneByInstaURL(string $InstaURL) Return the first Tblusers filtered by the InstaURL column
 * @method     Tblusers findOneByClientID(int $ClientID) Return the first Tblusers filtered by the ClientID column
 * @method     Tblusers findOneByStaffPage(int $StaffPage) Return the first Tblusers filtered by the StaffPage column
 * @method     Tblusers findOneByJobTitle(string $JobTitle) Return the first Tblusers filtered by the JobTitle column
 * @method     Tblusers findOneByPhone(string $Phone) Return the first Tblusers filtered by the Phone column
 * @method     Tblusers findOneByVideoURL(string $VideoURL) Return the first Tblusers filtered by the VideoURL column
 * @method     Tblusers findOneByAlternateName(string $AlternateName) Return the first Tblusers filtered by the AlternateName column
 * @method     Tblusers findOneByUseAlternateName(int $UseAlternateName) Return the first Tblusers filtered by the UseAlternateName column
 * @method     Tblusers findOneByEmailAddress2(string $EmailAddress2) Return the first Tblusers filtered by the EmailAddress2 column
 * @method     Tblusers findOneByDepartment2(int $Department2) Return the first Tblusers filtered by the Department2 column
 * @method     Tblusers findOneByProfileImage1(string $ProfileImage1) Return the first Tblusers filtered by the ProfileImage1 column
 * @method     Tblusers findOneByProfileImage2(string $ProfileImage2) Return the first Tblusers filtered by the ProfileImage2 column
 * @method     Tblusers findOneByProfileImage3(string $ProfileImage3) Return the first Tblusers filtered by the ProfileImage3 column
 * @method     Tblusers findOneByPinterestURL(string $PinterestURL) Return the first Tblusers filtered by the PinterestURL column
 * @method     Tblusers findOneBySummary(string $Summary) Return the first Tblusers filtered by the Summary column
 * @method     Tblusers findOneByUnderGradDegree(string $UnderGradDegree) Return the first Tblusers filtered by the UnderGradDegree column
 * @method     Tblusers findOneByUnderGradInstitute(string $UnderGradInstitute) Return the first Tblusers filtered by the UnderGradInstitute column
 * @method     Tblusers findOneByPostGradDegree(string $PostGradDegree) Return the first Tblusers filtered by the PostGradDegree column
 * @method     Tblusers findOneByPostGradInstitute(string $PostGradInstitute) Return the first Tblusers filtered by the PostGradInstitute column
 * @method     Tblusers findOneByDoctorateDegree(string $DoctorateDegree) Return the first Tblusers filtered by the DoctorateDegree column
 * @method     Tblusers findOneByDoctorateInstitute(string $DoctorateInstitute) Return the first Tblusers filtered by the DoctorateInstitute column
 * @method     Tblusers findOneByHonorificPrefix(string $HonorificPrefix) Return the first Tblusers filtered by the HonorificPrefix column
 * @method     Tblusers findOneByHonorificSuffix(string $HonorificSuffix) Return the first Tblusers filtered by the HonorificSuffix column
 * @method     Tblusers findOneByMembership(string $Membership) Return the first Tblusers filtered by the Membership column
 * @method     Tblusers findOneBySpecialty(string $Specialty) Return the first Tblusers filtered by the Specialty column
 * @method     Tblusers findOneByTestimonial(string $Testimonial) Return the first Tblusers filtered by the Testimonial column
 * @method     Tblusers findOneBySort(int $Sort) Return the first Tblusers filtered by the Sort column
 *
 * @method     array findByUserID(int $UserID) Return Tblusers objects filtered by the UserID column
 * @method     array findByEmailAddress(string $EmailAddress) Return Tblusers objects filtered by the EmailAddress column
 * @method     array findByMyPassword(string $MyPassword) Return Tblusers objects filtered by the MyPassword column
 * @method     array findByFirstName(string $FirstName) Return Tblusers objects filtered by the FirstName column
 * @method     array findByLastName(string $LastName) Return Tblusers objects filtered by the LastName column
 * @method     array findByDepartment(int $Department) Return Tblusers objects filtered by the Department column
 * @method     array findByUserStatus(string $UserStatus) Return Tblusers objects filtered by the UserStatus column
 * @method     array findByCompanyID(int $CompanyID) Return Tblusers objects filtered by the CompanyID column
 * @method     array findByUserType(int $UserType) Return Tblusers objects filtered by the UserType column
 * @method     array findByIsCloser(int $IsCloser) Return Tblusers objects filtered by the IsCloser column
 * @method     array findByIsRep(int $IsRep) Return Tblusers objects filtered by the IsRep column
 * @method     array findByAuthorURL(string $AuthorURL) Return Tblusers objects filtered by the AuthorURL column
 * @method     array findByFacebookURL(string $FacebookURL) Return Tblusers objects filtered by the FacebookURL column
 * @method     array findByGPlusURL(string $GPlusURL) Return Tblusers objects filtered by the GPlusURL column
 * @method     array findByTwitterURL(string $TwitterURL) Return Tblusers objects filtered by the TwitterURL column
 * @method     array findByImageURL(string $ImageURL) Return Tblusers objects filtered by the ImageURL column
 * @method     array findByAuthorBio(string $AuthorBio) Return Tblusers objects filtered by the AuthorBio column
 * @method     array findByCRMID(int $CRMID) Return Tblusers objects filtered by the CRMID column
 * @method     array findByLinkedURL(string $LinkedURL) Return Tblusers objects filtered by the LinkedURL column
 * @method     array findByInstaURL(string $InstaURL) Return Tblusers objects filtered by the InstaURL column
 * @method     array findByClientID(int $ClientID) Return Tblusers objects filtered by the ClientID column
 * @method     array findByStaffPage(int $StaffPage) Return Tblusers objects filtered by the StaffPage column
 * @method     array findByJobTitle(string $JobTitle) Return Tblusers objects filtered by the JobTitle column
 * @method     array findByPhone(string $Phone) Return Tblusers objects filtered by the Phone column
 * @method     array findByVideoURL(string $VideoURL) Return Tblusers objects filtered by the VideoURL column
 * @method     array findByAlternateName(string $AlternateName) Return Tblusers objects filtered by the AlternateName column
 * @method     array findByUseAlternateName(int $UseAlternateName) Return Tblusers objects filtered by the UseAlternateName column
 * @method     array findByEmailAddress2(string $EmailAddress2) Return Tblusers objects filtered by the EmailAddress2 column
 * @method     array findByDepartment2(int $Department2) Return Tblusers objects filtered by the Department2 column
 * @method     array findByProfileImage1(string $ProfileImage1) Return Tblusers objects filtered by the ProfileImage1 column
 * @method     array findByProfileImage2(string $ProfileImage2) Return Tblusers objects filtered by the ProfileImage2 column
 * @method     array findByProfileImage3(string $ProfileImage3) Return Tblusers objects filtered by the ProfileImage3 column
 * @method     array findByPinterestURL(string $PinterestURL) Return Tblusers objects filtered by the PinterestURL column
 * @method     array findBySummary(string $Summary) Return Tblusers objects filtered by the Summary column
 * @method     array findByUnderGradDegree(string $UnderGradDegree) Return Tblusers objects filtered by the UnderGradDegree column
 * @method     array findByUnderGradInstitute(string $UnderGradInstitute) Return Tblusers objects filtered by the UnderGradInstitute column
 * @method     array findByPostGradDegree(string $PostGradDegree) Return Tblusers objects filtered by the PostGradDegree column
 * @method     array findByPostGradInstitute(string $PostGradInstitute) Return Tblusers objects filtered by the PostGradInstitute column
 * @method     array findByDoctorateDegree(string $DoctorateDegree) Return Tblusers objects filtered by the DoctorateDegree column
 * @method     array findByDoctorateInstitute(string $DoctorateInstitute) Return Tblusers objects filtered by the DoctorateInstitute column
 * @method     array findByHonorificPrefix(string $HonorificPrefix) Return Tblusers objects filtered by the HonorificPrefix column
 * @method     array findByHonorificSuffix(string $HonorificSuffix) Return Tblusers objects filtered by the HonorificSuffix column
 * @method     array findByMembership(string $Membership) Return Tblusers objects filtered by the Membership column
 * @method     array findBySpecialty(string $Specialty) Return Tblusers objects filtered by the Specialty column
 * @method     array findByTestimonial(string $Testimonial) Return Tblusers objects filtered by the Testimonial column
 * @method     array findBySort(int $Sort) Return Tblusers objects filtered by the Sort column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblusersQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblusersQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblusers', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblusersQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblusersQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblusersQuery) {
			return $criteria;
		}
		$query = new TblusersQuery();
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
	 * @return    Tblusers|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblusersPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblusersPeer::USERID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblusersPeer::USERID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the UserID column
	 * 
	 * @param     int|array $userID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByUserID($userID = null, $comparison = null)
	{
		if (is_array($userID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblusersPeer::USERID, $userID, $comparison);
	}

	/**
	 * Filter the query on the EmailAddress column
	 * 
	 * @param     string $emailAddress The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByEmailAddress($emailAddress = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($emailAddress)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $emailAddress)) {
				$emailAddress = str_replace('*', '%', $emailAddress);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusersPeer::EMAILADDRESS, $emailAddress, $comparison);
	}

	/**
	 * Filter the query on the MyPassword column
	 * 
	 * @param     string $myPassword The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByMyPassword($myPassword = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($myPassword)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $myPassword)) {
				$myPassword = str_replace('*', '%', $myPassword);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusersPeer::MYPASSWORD, $myPassword, $comparison);
	}

	/**
	 * Filter the query on the FirstName column
	 * 
	 * @param     string $firstName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblusersPeer::FIRSTNAME, $firstName, $comparison);
	}

	/**
	 * Filter the query on the LastName column
	 * 
	 * @param     string $lastName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblusersPeer::LASTNAME, $lastName, $comparison);
	}

	/**
	 * Filter the query on the Department column
	 * 
	 * @param     int|array $department The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByDepartment($department = null, $comparison = null)
	{
		if (is_array($department)) {
			$useMinMax = false;
			if (isset($department['min'])) {
				$this->addUsingAlias(TblusersPeer::DEPARTMENT, $department['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($department['max'])) {
				$this->addUsingAlias(TblusersPeer::DEPARTMENT, $department['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblusersPeer::DEPARTMENT, $department, $comparison);
	}

	/**
	 * Filter the query on the UserStatus column
	 * 
	 * @param     string $userStatus The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByUserStatus($userStatus = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($userStatus)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $userStatus)) {
				$userStatus = str_replace('*', '%', $userStatus);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusersPeer::USERSTATUS, $userStatus, $comparison);
	}

	/**
	 * Filter the query on the CompanyID column
	 * 
	 * @param     int|array $companyID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByCompanyID($companyID = null, $comparison = null)
	{
		if (is_array($companyID)) {
			$useMinMax = false;
			if (isset($companyID['min'])) {
				$this->addUsingAlias(TblusersPeer::COMPANYID, $companyID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($companyID['max'])) {
				$this->addUsingAlias(TblusersPeer::COMPANYID, $companyID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblusersPeer::COMPANYID, $companyID, $comparison);
	}

	/**
	 * Filter the query on the UserType column
	 * 
	 * @param     int|array $userType The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByUserType($userType = null, $comparison = null)
	{
		if (is_array($userType)) {
			$useMinMax = false;
			if (isset($userType['min'])) {
				$this->addUsingAlias(TblusersPeer::USERTYPE, $userType['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($userType['max'])) {
				$this->addUsingAlias(TblusersPeer::USERTYPE, $userType['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblusersPeer::USERTYPE, $userType, $comparison);
	}

	/**
	 * Filter the query on the IsCloser column
	 * 
	 * @param     int|array $isCloser The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByIsCloser($isCloser = null, $comparison = null)
	{
		if (is_array($isCloser)) {
			$useMinMax = false;
			if (isset($isCloser['min'])) {
				$this->addUsingAlias(TblusersPeer::ISCLOSER, $isCloser['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isCloser['max'])) {
				$this->addUsingAlias(TblusersPeer::ISCLOSER, $isCloser['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblusersPeer::ISCLOSER, $isCloser, $comparison);
	}

	/**
	 * Filter the query on the IsRep column
	 * 
	 * @param     int|array $isRep The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByIsRep($isRep = null, $comparison = null)
	{
		if (is_array($isRep)) {
			$useMinMax = false;
			if (isset($isRep['min'])) {
				$this->addUsingAlias(TblusersPeer::ISREP, $isRep['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isRep['max'])) {
				$this->addUsingAlias(TblusersPeer::ISREP, $isRep['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblusersPeer::ISREP, $isRep, $comparison);
	}

	/**
	 * Filter the query on the AuthorURL column
	 * 
	 * @param     string $authorURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByAuthorURL($authorURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($authorURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $authorURL)) {
				$authorURL = str_replace('*', '%', $authorURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusersPeer::AUTHORURL, $authorURL, $comparison);
	}

	/**
	 * Filter the query on the FacebookURL column
	 * 
	 * @param     string $facebookURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblusersPeer::FACEBOOKURL, $facebookURL, $comparison);
	}

	/**
	 * Filter the query on the GPlusURL column
	 * 
	 * @param     string $gPlusURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByGPlusURL($gPlusURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($gPlusURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $gPlusURL)) {
				$gPlusURL = str_replace('*', '%', $gPlusURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusersPeer::GPLUSURL, $gPlusURL, $comparison);
	}

	/**
	 * Filter the query on the TwitterURL column
	 * 
	 * @param     string $twitterURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblusersPeer::TWITTERURL, $twitterURL, $comparison);
	}

	/**
	 * Filter the query on the ImageURL column
	 * 
	 * @param     string $imageURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByImageURL($imageURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($imageURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $imageURL)) {
				$imageURL = str_replace('*', '%', $imageURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusersPeer::IMAGEURL, $imageURL, $comparison);
	}

	/**
	 * Filter the query on the AuthorBio column
	 * 
	 * @param     string $authorBio The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByAuthorBio($authorBio = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($authorBio)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $authorBio)) {
				$authorBio = str_replace('*', '%', $authorBio);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusersPeer::AUTHORBIO, $authorBio, $comparison);
	}

	/**
	 * Filter the query on the CRMID column
	 * 
	 * @param     int|array $cRMID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByCRMID($cRMID = null, $comparison = null)
	{
		if (is_array($cRMID)) {
			$useMinMax = false;
			if (isset($cRMID['min'])) {
				$this->addUsingAlias(TblusersPeer::CRMID, $cRMID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($cRMID['max'])) {
				$this->addUsingAlias(TblusersPeer::CRMID, $cRMID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblusersPeer::CRMID, $cRMID, $comparison);
	}

	/**
	 * Filter the query on the LinkedURL column
	 * 
	 * @param     string $linkedURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByLinkedURL($linkedURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($linkedURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $linkedURL)) {
				$linkedURL = str_replace('*', '%', $linkedURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusersPeer::LINKEDURL, $linkedURL, $comparison);
	}

	/**
	 * Filter the query on the InstaURL column
	 * 
	 * @param     string $instaURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByInstaURL($instaURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($instaURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $instaURL)) {
				$instaURL = str_replace('*', '%', $instaURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusersPeer::INSTAURL, $instaURL, $comparison);
	}

	/**
	 * Filter the query on the ClientID column
	 * 
	 * @param     int|array $clientID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByClientID($clientID = null, $comparison = null)
	{
		if (is_array($clientID)) {
			$useMinMax = false;
			if (isset($clientID['min'])) {
				$this->addUsingAlias(TblusersPeer::CLIENTID, $clientID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($clientID['max'])) {
				$this->addUsingAlias(TblusersPeer::CLIENTID, $clientID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblusersPeer::CLIENTID, $clientID, $comparison);
	}

	/**
	 * Filter the query on the StaffPage column
	 * 
	 * @param     int|array $staffPage The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByStaffPage($staffPage = null, $comparison = null)
	{
		if (is_array($staffPage)) {
			$useMinMax = false;
			if (isset($staffPage['min'])) {
				$this->addUsingAlias(TblusersPeer::STAFFPAGE, $staffPage['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($staffPage['max'])) {
				$this->addUsingAlias(TblusersPeer::STAFFPAGE, $staffPage['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblusersPeer::STAFFPAGE, $staffPage, $comparison);
	}

	/**
	 * Filter the query on the JobTitle column
	 * 
	 * @param     string $jobTitle The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByJobTitle($jobTitle = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($jobTitle)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $jobTitle)) {
				$jobTitle = str_replace('*', '%', $jobTitle);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusersPeer::JOBTITLE, $jobTitle, $comparison);
	}

	/**
	 * Filter the query on the Phone column
	 * 
	 * @param     string $phone The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblusersPeer::PHONE, $phone, $comparison);
	}

	/**
	 * Filter the query on the VideoURL column
	 * 
	 * @param     string $videoURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblusersPeer::VIDEOURL, $videoURL, $comparison);
	}

	/**
	 * Filter the query on the AlternateName column
	 * 
	 * @param     string $alternateName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByAlternateName($alternateName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($alternateName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $alternateName)) {
				$alternateName = str_replace('*', '%', $alternateName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusersPeer::ALTERNATENAME, $alternateName, $comparison);
	}

	/**
	 * Filter the query on the UseAlternateName column
	 * 
	 * @param     int|array $useAlternateName The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByUseAlternateName($useAlternateName = null, $comparison = null)
	{
		if (is_array($useAlternateName)) {
			$useMinMax = false;
			if (isset($useAlternateName['min'])) {
				$this->addUsingAlias(TblusersPeer::USEALTERNATENAME, $useAlternateName['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($useAlternateName['max'])) {
				$this->addUsingAlias(TblusersPeer::USEALTERNATENAME, $useAlternateName['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblusersPeer::USEALTERNATENAME, $useAlternateName, $comparison);
	}

	/**
	 * Filter the query on the EmailAddress2 column
	 * 
	 * @param     string $emailAddress2 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByEmailAddress2($emailAddress2 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($emailAddress2)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $emailAddress2)) {
				$emailAddress2 = str_replace('*', '%', $emailAddress2);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusersPeer::EMAILADDRESS2, $emailAddress2, $comparison);
	}

	/**
	 * Filter the query on the Department2 column
	 * 
	 * @param     int|array $department2 The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByDepartment2($department2 = null, $comparison = null)
	{
		if (is_array($department2)) {
			$useMinMax = false;
			if (isset($department2['min'])) {
				$this->addUsingAlias(TblusersPeer::DEPARTMENT2, $department2['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($department2['max'])) {
				$this->addUsingAlias(TblusersPeer::DEPARTMENT2, $department2['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblusersPeer::DEPARTMENT2, $department2, $comparison);
	}

	/**
	 * Filter the query on the ProfileImage1 column
	 * 
	 * @param     string $profileImage1 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByProfileImage1($profileImage1 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($profileImage1)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $profileImage1)) {
				$profileImage1 = str_replace('*', '%', $profileImage1);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusersPeer::PROFILEIMAGE1, $profileImage1, $comparison);
	}

	/**
	 * Filter the query on the ProfileImage2 column
	 * 
	 * @param     string $profileImage2 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByProfileImage2($profileImage2 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($profileImage2)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $profileImage2)) {
				$profileImage2 = str_replace('*', '%', $profileImage2);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusersPeer::PROFILEIMAGE2, $profileImage2, $comparison);
	}

	/**
	 * Filter the query on the ProfileImage3 column
	 * 
	 * @param     string $profileImage3 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByProfileImage3($profileImage3 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($profileImage3)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $profileImage3)) {
				$profileImage3 = str_replace('*', '%', $profileImage3);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusersPeer::PROFILEIMAGE3, $profileImage3, $comparison);
	}

	/**
	 * Filter the query on the PinterestURL column
	 * 
	 * @param     string $pinterestURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblusersPeer::PINTERESTURL, $pinterestURL, $comparison);
	}

	/**
	 * Filter the query on the Summary column
	 * 
	 * @param     string $summary The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblusersPeer::SUMMARY, $summary, $comparison);
	}

	/**
	 * Filter the query on the UnderGradDegree column
	 * 
	 * @param     string $underGradDegree The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByUnderGradDegree($underGradDegree = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($underGradDegree)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $underGradDegree)) {
				$underGradDegree = str_replace('*', '%', $underGradDegree);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusersPeer::UNDERGRADDEGREE, $underGradDegree, $comparison);
	}

	/**
	 * Filter the query on the UnderGradInstitute column
	 * 
	 * @param     string $underGradInstitute The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByUnderGradInstitute($underGradInstitute = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($underGradInstitute)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $underGradInstitute)) {
				$underGradInstitute = str_replace('*', '%', $underGradInstitute);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusersPeer::UNDERGRADINSTITUTE, $underGradInstitute, $comparison);
	}

	/**
	 * Filter the query on the PostGradDegree column
	 * 
	 * @param     string $postGradDegree The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByPostGradDegree($postGradDegree = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($postGradDegree)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $postGradDegree)) {
				$postGradDegree = str_replace('*', '%', $postGradDegree);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusersPeer::POSTGRADDEGREE, $postGradDegree, $comparison);
	}

	/**
	 * Filter the query on the PostGradInstitute column
	 * 
	 * @param     string $postGradInstitute The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByPostGradInstitute($postGradInstitute = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($postGradInstitute)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $postGradInstitute)) {
				$postGradInstitute = str_replace('*', '%', $postGradInstitute);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusersPeer::POSTGRADINSTITUTE, $postGradInstitute, $comparison);
	}

	/**
	 * Filter the query on the DoctorateDegree column
	 * 
	 * @param     string $doctorateDegree The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByDoctorateDegree($doctorateDegree = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($doctorateDegree)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $doctorateDegree)) {
				$doctorateDegree = str_replace('*', '%', $doctorateDegree);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusersPeer::DOCTORATEDEGREE, $doctorateDegree, $comparison);
	}

	/**
	 * Filter the query on the DoctorateInstitute column
	 * 
	 * @param     string $doctorateInstitute The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByDoctorateInstitute($doctorateInstitute = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($doctorateInstitute)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $doctorateInstitute)) {
				$doctorateInstitute = str_replace('*', '%', $doctorateInstitute);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusersPeer::DOCTORATEINSTITUTE, $doctorateInstitute, $comparison);
	}

	/**
	 * Filter the query on the HonorificPrefix column
	 * 
	 * @param     string $honorificPrefix The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByHonorificPrefix($honorificPrefix = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($honorificPrefix)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $honorificPrefix)) {
				$honorificPrefix = str_replace('*', '%', $honorificPrefix);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusersPeer::HONORIFICPREFIX, $honorificPrefix, $comparison);
	}

	/**
	 * Filter the query on the HonorificSuffix column
	 * 
	 * @param     string $honorificSuffix The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByHonorificSuffix($honorificSuffix = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($honorificSuffix)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $honorificSuffix)) {
				$honorificSuffix = str_replace('*', '%', $honorificSuffix);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusersPeer::HONORIFICSUFFIX, $honorificSuffix, $comparison);
	}

	/**
	 * Filter the query on the Membership column
	 * 
	 * @param     string $membership The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByMembership($membership = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($membership)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $membership)) {
				$membership = str_replace('*', '%', $membership);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusersPeer::MEMBERSHIP, $membership, $comparison);
	}

	/**
	 * Filter the query on the Specialty column
	 * 
	 * @param     string $specialty The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterBySpecialty($specialty = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($specialty)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $specialty)) {
				$specialty = str_replace('*', '%', $specialty);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusersPeer::SPECIALTY, $specialty, $comparison);
	}

	/**
	 * Filter the query on the Testimonial column
	 * 
	 * @param     string $testimonial The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterByTestimonial($testimonial = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($testimonial)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $testimonial)) {
				$testimonial = str_replace('*', '%', $testimonial);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusersPeer::TESTIMONIAL, $testimonial, $comparison);
	}

	/**
	 * Filter the query on the Sort column
	 * 
	 * @param     int|array $sort The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function filterBySort($sort = null, $comparison = null)
	{
		if (is_array($sort)) {
			$useMinMax = false;
			if (isset($sort['min'])) {
				$this->addUsingAlias(TblusersPeer::SORT, $sort['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($sort['max'])) {
				$this->addUsingAlias(TblusersPeer::SORT, $sort['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblusersPeer::SORT, $sort, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblusers $tblusers Object to remove from the list of results
	 *
	 * @return    TblusersQuery The current query, for fluid interface
	 */
	public function prune($tblusers = null)
	{
		if ($tblusers) {
			$this->addUsingAlias(TblusersPeer::USERID, $tblusers->getUserID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblusersQuery
