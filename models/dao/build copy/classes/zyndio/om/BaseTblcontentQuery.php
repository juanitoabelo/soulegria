<?php


/**
 * Base class that represents a query for the 'tblContent' table.
 *
 * 
 *
 * @method     TblcontentQuery orderByContentID($order = Criteria::ASC) Order by the ContentID column
 * @method     TblcontentQuery orderByEnteredBy($order = Criteria::ASC) Order by the EnteredBy column
 * @method     TblcontentQuery orderByCompanyID($order = Criteria::ASC) Order by the CompanyID column
 * @method     TblcontentQuery orderByAssignedTo($order = Criteria::ASC) Order by the AssignedTo column
 * @method     TblcontentQuery orderByCompletedDate($order = Criteria::ASC) Order by the CompletedDate column
 * @method     TblcontentQuery orderByMatchUserID($order = Criteria::ASC) Order by the MatchUserID column
 * @method     TblcontentQuery orderByIsSubmitted($order = Criteria::ASC) Order by the IsSubmitted column
 * @method     TblcontentQuery orderByContentType($order = Criteria::ASC) Order by the ContentType column
 * @method     TblcontentQuery orderByContentTitle($order = Criteria::ASC) Order by the ContentTitle column
 * @method     TblcontentQuery orderByFrontEndURL($order = Criteria::ASC) Order by the FrontEndURL column
 * @method     TblcontentQuery orderByBackEndURL($order = Criteria::ASC) Order by the BackEndURL column
 * @method     TblcontentQuery orderByStatus($order = Criteria::ASC) Order by the Status column
 * @method     TblcontentQuery orderByEnteredDate($order = Criteria::ASC) Order by the EnteredDate column
 * @method     TblcontentQuery orderByContentManagerNotes($order = Criteria::ASC) Order by the ContentManagerNotes column
 * @method     TblcontentQuery orderByContentWriterNotes($order = Criteria::ASC) Order by the ContentWriterNotes column
 *
 * @method     TblcontentQuery groupByContentID() Group by the ContentID column
 * @method     TblcontentQuery groupByEnteredBy() Group by the EnteredBy column
 * @method     TblcontentQuery groupByCompanyID() Group by the CompanyID column
 * @method     TblcontentQuery groupByAssignedTo() Group by the AssignedTo column
 * @method     TblcontentQuery groupByCompletedDate() Group by the CompletedDate column
 * @method     TblcontentQuery groupByMatchUserID() Group by the MatchUserID column
 * @method     TblcontentQuery groupByIsSubmitted() Group by the IsSubmitted column
 * @method     TblcontentQuery groupByContentType() Group by the ContentType column
 * @method     TblcontentQuery groupByContentTitle() Group by the ContentTitle column
 * @method     TblcontentQuery groupByFrontEndURL() Group by the FrontEndURL column
 * @method     TblcontentQuery groupByBackEndURL() Group by the BackEndURL column
 * @method     TblcontentQuery groupByStatus() Group by the Status column
 * @method     TblcontentQuery groupByEnteredDate() Group by the EnteredDate column
 * @method     TblcontentQuery groupByContentManagerNotes() Group by the ContentManagerNotes column
 * @method     TblcontentQuery groupByContentWriterNotes() Group by the ContentWriterNotes column
 *
 * @method     TblcontentQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblcontentQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblcontentQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblcontent findOne(PropelPDO $con = null) Return the first Tblcontent matching the query
 * @method     Tblcontent findOneOrCreate(PropelPDO $con = null) Return the first Tblcontent matching the query, or a new Tblcontent object populated from the query conditions when no match is found
 *
 * @method     Tblcontent findOneByContentID(int $ContentID) Return the first Tblcontent filtered by the ContentID column
 * @method     Tblcontent findOneByEnteredBy(int $EnteredBy) Return the first Tblcontent filtered by the EnteredBy column
 * @method     Tblcontent findOneByCompanyID(int $CompanyID) Return the first Tblcontent filtered by the CompanyID column
 * @method     Tblcontent findOneByAssignedTo(int $AssignedTo) Return the first Tblcontent filtered by the AssignedTo column
 * @method     Tblcontent findOneByCompletedDate(string $CompletedDate) Return the first Tblcontent filtered by the CompletedDate column
 * @method     Tblcontent findOneByMatchUserID(int $MatchUserID) Return the first Tblcontent filtered by the MatchUserID column
 * @method     Tblcontent findOneByIsSubmitted(int $IsSubmitted) Return the first Tblcontent filtered by the IsSubmitted column
 * @method     Tblcontent findOneByContentType(string $ContentType) Return the first Tblcontent filtered by the ContentType column
 * @method     Tblcontent findOneByContentTitle(string $ContentTitle) Return the first Tblcontent filtered by the ContentTitle column
 * @method     Tblcontent findOneByFrontEndURL(string $FrontEndURL) Return the first Tblcontent filtered by the FrontEndURL column
 * @method     Tblcontent findOneByBackEndURL(string $BackEndURL) Return the first Tblcontent filtered by the BackEndURL column
 * @method     Tblcontent findOneByStatus(string $Status) Return the first Tblcontent filtered by the Status column
 * @method     Tblcontent findOneByEnteredDate(string $EnteredDate) Return the first Tblcontent filtered by the EnteredDate column
 * @method     Tblcontent findOneByContentManagerNotes(string $ContentManagerNotes) Return the first Tblcontent filtered by the ContentManagerNotes column
 * @method     Tblcontent findOneByContentWriterNotes(string $ContentWriterNotes) Return the first Tblcontent filtered by the ContentWriterNotes column
 *
 * @method     array findByContentID(int $ContentID) Return Tblcontent objects filtered by the ContentID column
 * @method     array findByEnteredBy(int $EnteredBy) Return Tblcontent objects filtered by the EnteredBy column
 * @method     array findByCompanyID(int $CompanyID) Return Tblcontent objects filtered by the CompanyID column
 * @method     array findByAssignedTo(int $AssignedTo) Return Tblcontent objects filtered by the AssignedTo column
 * @method     array findByCompletedDate(string $CompletedDate) Return Tblcontent objects filtered by the CompletedDate column
 * @method     array findByMatchUserID(int $MatchUserID) Return Tblcontent objects filtered by the MatchUserID column
 * @method     array findByIsSubmitted(int $IsSubmitted) Return Tblcontent objects filtered by the IsSubmitted column
 * @method     array findByContentType(string $ContentType) Return Tblcontent objects filtered by the ContentType column
 * @method     array findByContentTitle(string $ContentTitle) Return Tblcontent objects filtered by the ContentTitle column
 * @method     array findByFrontEndURL(string $FrontEndURL) Return Tblcontent objects filtered by the FrontEndURL column
 * @method     array findByBackEndURL(string $BackEndURL) Return Tblcontent objects filtered by the BackEndURL column
 * @method     array findByStatus(string $Status) Return Tblcontent objects filtered by the Status column
 * @method     array findByEnteredDate(string $EnteredDate) Return Tblcontent objects filtered by the EnteredDate column
 * @method     array findByContentManagerNotes(string $ContentManagerNotes) Return Tblcontent objects filtered by the ContentManagerNotes column
 * @method     array findByContentWriterNotes(string $ContentWriterNotes) Return Tblcontent objects filtered by the ContentWriterNotes column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblcontentQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblcontentQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblcontent', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblcontentQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblcontentQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblcontentQuery) {
			return $criteria;
		}
		$query = new TblcontentQuery();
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
	 * @return    Tblcontent|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblcontentPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblcontentQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblcontentPeer::CONTENTID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblcontentQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblcontentPeer::CONTENTID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the ContentID column
	 * 
	 * @param     int|array $contentID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcontentQuery The current query, for fluid interface
	 */
	public function filterByContentID($contentID = null, $comparison = null)
	{
		if (is_array($contentID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblcontentPeer::CONTENTID, $contentID, $comparison);
	}

	/**
	 * Filter the query on the EnteredBy column
	 * 
	 * @param     int|array $enteredBy The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcontentQuery The current query, for fluid interface
	 */
	public function filterByEnteredBy($enteredBy = null, $comparison = null)
	{
		if (is_array($enteredBy)) {
			$useMinMax = false;
			if (isset($enteredBy['min'])) {
				$this->addUsingAlias(TblcontentPeer::ENTEREDBY, $enteredBy['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($enteredBy['max'])) {
				$this->addUsingAlias(TblcontentPeer::ENTEREDBY, $enteredBy['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblcontentPeer::ENTEREDBY, $enteredBy, $comparison);
	}

	/**
	 * Filter the query on the CompanyID column
	 * 
	 * @param     int|array $companyID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcontentQuery The current query, for fluid interface
	 */
	public function filterByCompanyID($companyID = null, $comparison = null)
	{
		if (is_array($companyID)) {
			$useMinMax = false;
			if (isset($companyID['min'])) {
				$this->addUsingAlias(TblcontentPeer::COMPANYID, $companyID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($companyID['max'])) {
				$this->addUsingAlias(TblcontentPeer::COMPANYID, $companyID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblcontentPeer::COMPANYID, $companyID, $comparison);
	}

	/**
	 * Filter the query on the AssignedTo column
	 * 
	 * @param     int|array $assignedTo The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcontentQuery The current query, for fluid interface
	 */
	public function filterByAssignedTo($assignedTo = null, $comparison = null)
	{
		if (is_array($assignedTo)) {
			$useMinMax = false;
			if (isset($assignedTo['min'])) {
				$this->addUsingAlias(TblcontentPeer::ASSIGNEDTO, $assignedTo['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($assignedTo['max'])) {
				$this->addUsingAlias(TblcontentPeer::ASSIGNEDTO, $assignedTo['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblcontentPeer::ASSIGNEDTO, $assignedTo, $comparison);
	}

	/**
	 * Filter the query on the CompletedDate column
	 * 
	 * @param     string|array $completedDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcontentQuery The current query, for fluid interface
	 */
	public function filterByCompletedDate($completedDate = null, $comparison = null)
	{
		if (is_array($completedDate)) {
			$useMinMax = false;
			if (isset($completedDate['min'])) {
				$this->addUsingAlias(TblcontentPeer::COMPLETEDDATE, $completedDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($completedDate['max'])) {
				$this->addUsingAlias(TblcontentPeer::COMPLETEDDATE, $completedDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblcontentPeer::COMPLETEDDATE, $completedDate, $comparison);
	}

	/**
	 * Filter the query on the MatchUserID column
	 * 
	 * @param     int|array $matchUserID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcontentQuery The current query, for fluid interface
	 */
	public function filterByMatchUserID($matchUserID = null, $comparison = null)
	{
		if (is_array($matchUserID)) {
			$useMinMax = false;
			if (isset($matchUserID['min'])) {
				$this->addUsingAlias(TblcontentPeer::MATCHUSERID, $matchUserID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($matchUserID['max'])) {
				$this->addUsingAlias(TblcontentPeer::MATCHUSERID, $matchUserID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblcontentPeer::MATCHUSERID, $matchUserID, $comparison);
	}

	/**
	 * Filter the query on the IsSubmitted column
	 * 
	 * @param     int|array $isSubmitted The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcontentQuery The current query, for fluid interface
	 */
	public function filterByIsSubmitted($isSubmitted = null, $comparison = null)
	{
		if (is_array($isSubmitted)) {
			$useMinMax = false;
			if (isset($isSubmitted['min'])) {
				$this->addUsingAlias(TblcontentPeer::ISSUBMITTED, $isSubmitted['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isSubmitted['max'])) {
				$this->addUsingAlias(TblcontentPeer::ISSUBMITTED, $isSubmitted['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblcontentPeer::ISSUBMITTED, $isSubmitted, $comparison);
	}

	/**
	 * Filter the query on the ContentType column
	 * 
	 * @param     string $contentType The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcontentQuery The current query, for fluid interface
	 */
	public function filterByContentType($contentType = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($contentType)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $contentType)) {
				$contentType = str_replace('*', '%', $contentType);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcontentPeer::CONTENTTYPE, $contentType, $comparison);
	}

	/**
	 * Filter the query on the ContentTitle column
	 * 
	 * @param     string $contentTitle The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcontentQuery The current query, for fluid interface
	 */
	public function filterByContentTitle($contentTitle = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($contentTitle)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $contentTitle)) {
				$contentTitle = str_replace('*', '%', $contentTitle);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcontentPeer::CONTENTTITLE, $contentTitle, $comparison);
	}

	/**
	 * Filter the query on the FrontEndURL column
	 * 
	 * @param     string $frontEndURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcontentQuery The current query, for fluid interface
	 */
	public function filterByFrontEndURL($frontEndURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($frontEndURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $frontEndURL)) {
				$frontEndURL = str_replace('*', '%', $frontEndURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcontentPeer::FRONTENDURL, $frontEndURL, $comparison);
	}

	/**
	 * Filter the query on the BackEndURL column
	 * 
	 * @param     string $backEndURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcontentQuery The current query, for fluid interface
	 */
	public function filterByBackEndURL($backEndURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($backEndURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $backEndURL)) {
				$backEndURL = str_replace('*', '%', $backEndURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcontentPeer::BACKENDURL, $backEndURL, $comparison);
	}

	/**
	 * Filter the query on the Status column
	 * 
	 * @param     string $status The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcontentQuery The current query, for fluid interface
	 */
	public function filterByStatus($status = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($status)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $status)) {
				$status = str_replace('*', '%', $status);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcontentPeer::STATUS, $status, $comparison);
	}

	/**
	 * Filter the query on the EnteredDate column
	 * 
	 * @param     string|array $enteredDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcontentQuery The current query, for fluid interface
	 */
	public function filterByEnteredDate($enteredDate = null, $comparison = null)
	{
		if (is_array($enteredDate)) {
			$useMinMax = false;
			if (isset($enteredDate['min'])) {
				$this->addUsingAlias(TblcontentPeer::ENTEREDDATE, $enteredDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($enteredDate['max'])) {
				$this->addUsingAlias(TblcontentPeer::ENTEREDDATE, $enteredDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblcontentPeer::ENTEREDDATE, $enteredDate, $comparison);
	}

	/**
	 * Filter the query on the ContentManagerNotes column
	 * 
	 * @param     string $contentManagerNotes The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcontentQuery The current query, for fluid interface
	 */
	public function filterByContentManagerNotes($contentManagerNotes = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($contentManagerNotes)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $contentManagerNotes)) {
				$contentManagerNotes = str_replace('*', '%', $contentManagerNotes);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcontentPeer::CONTENTMANAGERNOTES, $contentManagerNotes, $comparison);
	}

	/**
	 * Filter the query on the ContentWriterNotes column
	 * 
	 * @param     string $contentWriterNotes The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcontentQuery The current query, for fluid interface
	 */
	public function filterByContentWriterNotes($contentWriterNotes = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($contentWriterNotes)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $contentWriterNotes)) {
				$contentWriterNotes = str_replace('*', '%', $contentWriterNotes);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcontentPeer::CONTENTWRITERNOTES, $contentWriterNotes, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblcontent $tblcontent Object to remove from the list of results
	 *
	 * @return    TblcontentQuery The current query, for fluid interface
	 */
	public function prune($tblcontent = null)
	{
		if ($tblcontent) {
			$this->addUsingAlias(TblcontentPeer::CONTENTID, $tblcontent->getContentID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblcontentQuery
