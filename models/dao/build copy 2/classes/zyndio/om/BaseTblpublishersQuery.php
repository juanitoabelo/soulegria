<?php


/**
 * Base class that represents a query for the 'tblPublishers' table.
 *
 * 
 *
 * @method     TblpublishersQuery orderByPublisherID($order = Criteria::ASC) Order by the PublisherID column
 * @method     TblpublishersQuery orderByPubName($order = Criteria::ASC) Order by the PubName column
 * @method     TblpublishersQuery orderByEmailAddress($order = Criteria::ASC) Order by the EmailAddress column
 * @method     TblpublishersQuery orderByPassword($order = Criteria::ASC) Order by the Password column
 * @method     TblpublishersQuery orderByCreatedDate($order = Criteria::ASC) Order by the CreatedDate column
 * @method     TblpublishersQuery orderByCompanyID($order = Criteria::ASC) Order by the CompanyID column
 *
 * @method     TblpublishersQuery groupByPublisherID() Group by the PublisherID column
 * @method     TblpublishersQuery groupByPubName() Group by the PubName column
 * @method     TblpublishersQuery groupByEmailAddress() Group by the EmailAddress column
 * @method     TblpublishersQuery groupByPassword() Group by the Password column
 * @method     TblpublishersQuery groupByCreatedDate() Group by the CreatedDate column
 * @method     TblpublishersQuery groupByCompanyID() Group by the CompanyID column
 *
 * @method     TblpublishersQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblpublishersQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblpublishersQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblpublishers findOne(PropelPDO $con = null) Return the first Tblpublishers matching the query
 * @method     Tblpublishers findOneOrCreate(PropelPDO $con = null) Return the first Tblpublishers matching the query, or a new Tblpublishers object populated from the query conditions when no match is found
 *
 * @method     Tblpublishers findOneByPublisherID(int $PublisherID) Return the first Tblpublishers filtered by the PublisherID column
 * @method     Tblpublishers findOneByPubName(string $PubName) Return the first Tblpublishers filtered by the PubName column
 * @method     Tblpublishers findOneByEmailAddress(string $EmailAddress) Return the first Tblpublishers filtered by the EmailAddress column
 * @method     Tblpublishers findOneByPassword(string $Password) Return the first Tblpublishers filtered by the Password column
 * @method     Tblpublishers findOneByCreatedDate(string $CreatedDate) Return the first Tblpublishers filtered by the CreatedDate column
 * @method     Tblpublishers findOneByCompanyID(int $CompanyID) Return the first Tblpublishers filtered by the CompanyID column
 *
 * @method     array findByPublisherID(int $PublisherID) Return Tblpublishers objects filtered by the PublisherID column
 * @method     array findByPubName(string $PubName) Return Tblpublishers objects filtered by the PubName column
 * @method     array findByEmailAddress(string $EmailAddress) Return Tblpublishers objects filtered by the EmailAddress column
 * @method     array findByPassword(string $Password) Return Tblpublishers objects filtered by the Password column
 * @method     array findByCreatedDate(string $CreatedDate) Return Tblpublishers objects filtered by the CreatedDate column
 * @method     array findByCompanyID(int $CompanyID) Return Tblpublishers objects filtered by the CompanyID column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblpublishersQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblpublishersQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblpublishers', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblpublishersQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblpublishersQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblpublishersQuery) {
			return $criteria;
		}
		$query = new TblpublishersQuery();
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
	 * @return    Tblpublishers|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblpublishersPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblpublishersQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblpublishersPeer::PUBLISHERID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblpublishersQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblpublishersPeer::PUBLISHERID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the PublisherID column
	 * 
	 * @param     int|array $publisherID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpublishersQuery The current query, for fluid interface
	 */
	public function filterByPublisherID($publisherID = null, $comparison = null)
	{
		if (is_array($publisherID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblpublishersPeer::PUBLISHERID, $publisherID, $comparison);
	}

	/**
	 * Filter the query on the PubName column
	 * 
	 * @param     string $pubName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpublishersQuery The current query, for fluid interface
	 */
	public function filterByPubName($pubName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($pubName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $pubName)) {
				$pubName = str_replace('*', '%', $pubName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpublishersPeer::PUBNAME, $pubName, $comparison);
	}

	/**
	 * Filter the query on the EmailAddress column
	 * 
	 * @param     string $emailAddress The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpublishersQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblpublishersPeer::EMAILADDRESS, $emailAddress, $comparison);
	}

	/**
	 * Filter the query on the Password column
	 * 
	 * @param     string $password The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpublishersQuery The current query, for fluid interface
	 */
	public function filterByPassword($password = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($password)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $password)) {
				$password = str_replace('*', '%', $password);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpublishersPeer::PASSWORD, $password, $comparison);
	}

	/**
	 * Filter the query on the CreatedDate column
	 * 
	 * @param     string|array $createdDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpublishersQuery The current query, for fluid interface
	 */
	public function filterByCreatedDate($createdDate = null, $comparison = null)
	{
		if (is_array($createdDate)) {
			$useMinMax = false;
			if (isset($createdDate['min'])) {
				$this->addUsingAlias(TblpublishersPeer::CREATEDDATE, $createdDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($createdDate['max'])) {
				$this->addUsingAlias(TblpublishersPeer::CREATEDDATE, $createdDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblpublishersPeer::CREATEDDATE, $createdDate, $comparison);
	}

	/**
	 * Filter the query on the CompanyID column
	 * 
	 * @param     int|array $companyID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpublishersQuery The current query, for fluid interface
	 */
	public function filterByCompanyID($companyID = null, $comparison = null)
	{
		if (is_array($companyID)) {
			$useMinMax = false;
			if (isset($companyID['min'])) {
				$this->addUsingAlias(TblpublishersPeer::COMPANYID, $companyID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($companyID['max'])) {
				$this->addUsingAlias(TblpublishersPeer::COMPANYID, $companyID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblpublishersPeer::COMPANYID, $companyID, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblpublishers $tblpublishers Object to remove from the list of results
	 *
	 * @return    TblpublishersQuery The current query, for fluid interface
	 */
	public function prune($tblpublishers = null)
	{
		if ($tblpublishers) {
			$this->addUsingAlias(TblpublishersPeer::PUBLISHERID, $tblpublishers->getPublisherID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblpublishersQuery
