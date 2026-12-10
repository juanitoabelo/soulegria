<?php


/**
 * Base class that represents a query for the 'tblSearchListingStaff' table.
 *
 * 
 *
 * @method     TblsearchlistingstaffQuery orderByStaffID($order = Criteria::ASC) Order by the StaffID column
 * @method     TblsearchlistingstaffQuery orderBySearchListingID($order = Criteria::ASC) Order by the SearchListingID column
 * @method     TblsearchlistingstaffQuery orderByUserID($order = Criteria::ASC) Order by the UserID column
 * @method     TblsearchlistingstaffQuery orderByStaffName($order = Criteria::ASC) Order by the StaffName column
 * @method     TblsearchlistingstaffQuery orderByStaffTitle($order = Criteria::ASC) Order by the StaffTitle column
 * @method     TblsearchlistingstaffQuery orderByStaffBio($order = Criteria::ASC) Order by the StaffBio column
 * @method     TblsearchlistingstaffQuery orderByStaffImage($order = Criteria::ASC) Order by the StaffImage column
 * @method     TblsearchlistingstaffQuery orderByPriority($order = Criteria::ASC) Order by the Priority column
 *
 * @method     TblsearchlistingstaffQuery groupByStaffID() Group by the StaffID column
 * @method     TblsearchlistingstaffQuery groupBySearchListingID() Group by the SearchListingID column
 * @method     TblsearchlistingstaffQuery groupByUserID() Group by the UserID column
 * @method     TblsearchlistingstaffQuery groupByStaffName() Group by the StaffName column
 * @method     TblsearchlistingstaffQuery groupByStaffTitle() Group by the StaffTitle column
 * @method     TblsearchlistingstaffQuery groupByStaffBio() Group by the StaffBio column
 * @method     TblsearchlistingstaffQuery groupByStaffImage() Group by the StaffImage column
 * @method     TblsearchlistingstaffQuery groupByPriority() Group by the Priority column
 *
 * @method     TblsearchlistingstaffQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblsearchlistingstaffQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblsearchlistingstaffQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblsearchlistingstaff findOne(PropelPDO $con = null) Return the first Tblsearchlistingstaff matching the query
 * @method     Tblsearchlistingstaff findOneOrCreate(PropelPDO $con = null) Return the first Tblsearchlistingstaff matching the query, or a new Tblsearchlistingstaff object populated from the query conditions when no match is found
 *
 * @method     Tblsearchlistingstaff findOneByStaffID(int $StaffID) Return the first Tblsearchlistingstaff filtered by the StaffID column
 * @method     Tblsearchlistingstaff findOneBySearchListingID(int $SearchListingID) Return the first Tblsearchlistingstaff filtered by the SearchListingID column
 * @method     Tblsearchlistingstaff findOneByUserID(int $UserID) Return the first Tblsearchlistingstaff filtered by the UserID column
 * @method     Tblsearchlistingstaff findOneByStaffName(string $StaffName) Return the first Tblsearchlistingstaff filtered by the StaffName column
 * @method     Tblsearchlistingstaff findOneByStaffTitle(string $StaffTitle) Return the first Tblsearchlistingstaff filtered by the StaffTitle column
 * @method     Tblsearchlistingstaff findOneByStaffBio(string $StaffBio) Return the first Tblsearchlistingstaff filtered by the StaffBio column
 * @method     Tblsearchlistingstaff findOneByStaffImage(string $StaffImage) Return the first Tblsearchlistingstaff filtered by the StaffImage column
 * @method     Tblsearchlistingstaff findOneByPriority(int $Priority) Return the first Tblsearchlistingstaff filtered by the Priority column
 *
 * @method     array findByStaffID(int $StaffID) Return Tblsearchlistingstaff objects filtered by the StaffID column
 * @method     array findBySearchListingID(int $SearchListingID) Return Tblsearchlistingstaff objects filtered by the SearchListingID column
 * @method     array findByUserID(int $UserID) Return Tblsearchlistingstaff objects filtered by the UserID column
 * @method     array findByStaffName(string $StaffName) Return Tblsearchlistingstaff objects filtered by the StaffName column
 * @method     array findByStaffTitle(string $StaffTitle) Return Tblsearchlistingstaff objects filtered by the StaffTitle column
 * @method     array findByStaffBio(string $StaffBio) Return Tblsearchlistingstaff objects filtered by the StaffBio column
 * @method     array findByStaffImage(string $StaffImage) Return Tblsearchlistingstaff objects filtered by the StaffImage column
 * @method     array findByPriority(int $Priority) Return Tblsearchlistingstaff objects filtered by the Priority column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsearchlistingstaffQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblsearchlistingstaffQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblsearchlistingstaff', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblsearchlistingstaffQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblsearchlistingstaffQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblsearchlistingstaffQuery) {
			return $criteria;
		}
		$query = new TblsearchlistingstaffQuery();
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
	 * @return    Tblsearchlistingstaff|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblsearchlistingstaffPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblsearchlistingstaffQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblsearchlistingstaffPeer::STAFFID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblsearchlistingstaffQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblsearchlistingstaffPeer::STAFFID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the StaffID column
	 * 
	 * @param     int|array $staffID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingstaffQuery The current query, for fluid interface
	 */
	public function filterByStaffID($staffID = null, $comparison = null)
	{
		if (is_array($staffID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblsearchlistingstaffPeer::STAFFID, $staffID, $comparison);
	}

	/**
	 * Filter the query on the SearchListingID column
	 * 
	 * @param     int|array $searchListingID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingstaffQuery The current query, for fluid interface
	 */
	public function filterBySearchListingID($searchListingID = null, $comparison = null)
	{
		if (is_array($searchListingID)) {
			$useMinMax = false;
			if (isset($searchListingID['min'])) {
				$this->addUsingAlias(TblsearchlistingstaffPeer::SEARCHLISTINGID, $searchListingID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($searchListingID['max'])) {
				$this->addUsingAlias(TblsearchlistingstaffPeer::SEARCHLISTINGID, $searchListingID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingstaffPeer::SEARCHLISTINGID, $searchListingID, $comparison);
	}

	/**
	 * Filter the query on the UserID column
	 * 
	 * @param     int|array $userID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingstaffQuery The current query, for fluid interface
	 */
	public function filterByUserID($userID = null, $comparison = null)
	{
		if (is_array($userID)) {
			$useMinMax = false;
			if (isset($userID['min'])) {
				$this->addUsingAlias(TblsearchlistingstaffPeer::USERID, $userID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($userID['max'])) {
				$this->addUsingAlias(TblsearchlistingstaffPeer::USERID, $userID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingstaffPeer::USERID, $userID, $comparison);
	}

	/**
	 * Filter the query on the StaffName column
	 * 
	 * @param     string $staffName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingstaffQuery The current query, for fluid interface
	 */
	public function filterByStaffName($staffName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($staffName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $staffName)) {
				$staffName = str_replace('*', '%', $staffName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingstaffPeer::STAFFNAME, $staffName, $comparison);
	}

	/**
	 * Filter the query on the StaffTitle column
	 * 
	 * @param     string $staffTitle The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingstaffQuery The current query, for fluid interface
	 */
	public function filterByStaffTitle($staffTitle = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($staffTitle)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $staffTitle)) {
				$staffTitle = str_replace('*', '%', $staffTitle);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingstaffPeer::STAFFTITLE, $staffTitle, $comparison);
	}

	/**
	 * Filter the query on the StaffBio column
	 * 
	 * @param     string $staffBio The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingstaffQuery The current query, for fluid interface
	 */
	public function filterByStaffBio($staffBio = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($staffBio)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $staffBio)) {
				$staffBio = str_replace('*', '%', $staffBio);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingstaffPeer::STAFFBIO, $staffBio, $comparison);
	}

	/**
	 * Filter the query on the StaffImage column
	 * 
	 * @param     string $staffImage The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingstaffQuery The current query, for fluid interface
	 */
	public function filterByStaffImage($staffImage = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($staffImage)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $staffImage)) {
				$staffImage = str_replace('*', '%', $staffImage);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingstaffPeer::STAFFIMAGE, $staffImage, $comparison);
	}

	/**
	 * Filter the query on the Priority column
	 * 
	 * @param     int|array $priority The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingstaffQuery The current query, for fluid interface
	 */
	public function filterByPriority($priority = null, $comparison = null)
	{
		if (is_array($priority)) {
			$useMinMax = false;
			if (isset($priority['min'])) {
				$this->addUsingAlias(TblsearchlistingstaffPeer::PRIORITY, $priority['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($priority['max'])) {
				$this->addUsingAlias(TblsearchlistingstaffPeer::PRIORITY, $priority['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingstaffPeer::PRIORITY, $priority, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblsearchlistingstaff $tblsearchlistingstaff Object to remove from the list of results
	 *
	 * @return    TblsearchlistingstaffQuery The current query, for fluid interface
	 */
	public function prune($tblsearchlistingstaff = null)
	{
		if ($tblsearchlistingstaff) {
			$this->addUsingAlias(TblsearchlistingstaffPeer::STAFFID, $tblsearchlistingstaff->getStaffID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblsearchlistingstaffQuery
