<?php


/**
 * Base class that represents a query for the 'tblSearchSubCategory' table.
 *
 * 
 *
 * @method     TblsearchsubcategoryQuery orderBySubCategoryID($order = Criteria::ASC) Order by the SubCategoryID column
 * @method     TblsearchsubcategoryQuery orderBySubCategoryName($order = Criteria::ASC) Order by the SubCategoryName column
 * @method     TblsearchsubcategoryQuery orderByPar1($order = Criteria::ASC) Order by the Par1 column
 * @method     TblsearchsubcategoryQuery orderByPar2($order = Criteria::ASC) Order by the Par2 column
 * @method     TblsearchsubcategoryQuery orderByDomainKey($order = Criteria::ASC) Order by the DomainKey column
 *
 * @method     TblsearchsubcategoryQuery groupBySubCategoryID() Group by the SubCategoryID column
 * @method     TblsearchsubcategoryQuery groupBySubCategoryName() Group by the SubCategoryName column
 * @method     TblsearchsubcategoryQuery groupByPar1() Group by the Par1 column
 * @method     TblsearchsubcategoryQuery groupByPar2() Group by the Par2 column
 * @method     TblsearchsubcategoryQuery groupByDomainKey() Group by the DomainKey column
 *
 * @method     TblsearchsubcategoryQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblsearchsubcategoryQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblsearchsubcategoryQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblsearchsubcategory findOne(PropelPDO $con = null) Return the first Tblsearchsubcategory matching the query
 * @method     Tblsearchsubcategory findOneOrCreate(PropelPDO $con = null) Return the first Tblsearchsubcategory matching the query, or a new Tblsearchsubcategory object populated from the query conditions when no match is found
 *
 * @method     Tblsearchsubcategory findOneBySubCategoryID(int $SubCategoryID) Return the first Tblsearchsubcategory filtered by the SubCategoryID column
 * @method     Tblsearchsubcategory findOneBySubCategoryName(string $SubCategoryName) Return the first Tblsearchsubcategory filtered by the SubCategoryName column
 * @method     Tblsearchsubcategory findOneByPar1(string $Par1) Return the first Tblsearchsubcategory filtered by the Par1 column
 * @method     Tblsearchsubcategory findOneByPar2(string $Par2) Return the first Tblsearchsubcategory filtered by the Par2 column
 * @method     Tblsearchsubcategory findOneByDomainKey(string $DomainKey) Return the first Tblsearchsubcategory filtered by the DomainKey column
 *
 * @method     array findBySubCategoryID(int $SubCategoryID) Return Tblsearchsubcategory objects filtered by the SubCategoryID column
 * @method     array findBySubCategoryName(string $SubCategoryName) Return Tblsearchsubcategory objects filtered by the SubCategoryName column
 * @method     array findByPar1(string $Par1) Return Tblsearchsubcategory objects filtered by the Par1 column
 * @method     array findByPar2(string $Par2) Return Tblsearchsubcategory objects filtered by the Par2 column
 * @method     array findByDomainKey(string $DomainKey) Return Tblsearchsubcategory objects filtered by the DomainKey column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsearchsubcategoryQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblsearchsubcategoryQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblsearchsubcategory', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblsearchsubcategoryQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblsearchsubcategoryQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblsearchsubcategoryQuery) {
			return $criteria;
		}
		$query = new TblsearchsubcategoryQuery();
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
	 * @return    Tblsearchsubcategory|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblsearchsubcategoryPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblsearchsubcategoryQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblsearchsubcategoryPeer::SUBCATEGORYID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblsearchsubcategoryQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblsearchsubcategoryPeer::SUBCATEGORYID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the SubCategoryID column
	 * 
	 * @param     int|array $subCategoryID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchsubcategoryQuery The current query, for fluid interface
	 */
	public function filterBySubCategoryID($subCategoryID = null, $comparison = null)
	{
		if (is_array($subCategoryID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblsearchsubcategoryPeer::SUBCATEGORYID, $subCategoryID, $comparison);
	}

	/**
	 * Filter the query on the SubCategoryName column
	 * 
	 * @param     string $subCategoryName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchsubcategoryQuery The current query, for fluid interface
	 */
	public function filterBySubCategoryName($subCategoryName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($subCategoryName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $subCategoryName)) {
				$subCategoryName = str_replace('*', '%', $subCategoryName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchsubcategoryPeer::SUBCATEGORYNAME, $subCategoryName, $comparison);
	}

	/**
	 * Filter the query on the Par1 column
	 * 
	 * @param     string $par1 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchsubcategoryQuery The current query, for fluid interface
	 */
	public function filterByPar1($par1 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($par1)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $par1)) {
				$par1 = str_replace('*', '%', $par1);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchsubcategoryPeer::PAR1, $par1, $comparison);
	}

	/**
	 * Filter the query on the Par2 column
	 * 
	 * @param     string $par2 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchsubcategoryQuery The current query, for fluid interface
	 */
	public function filterByPar2($par2 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($par2)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $par2)) {
				$par2 = str_replace('*', '%', $par2);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchsubcategoryPeer::PAR2, $par2, $comparison);
	}

	/**
	 * Filter the query on the DomainKey column
	 * 
	 * @param     string $domainKey The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchsubcategoryQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblsearchsubcategoryPeer::DOMAINKEY, $domainKey, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblsearchsubcategory $tblsearchsubcategory Object to remove from the list of results
	 *
	 * @return    TblsearchsubcategoryQuery The current query, for fluid interface
	 */
	public function prune($tblsearchsubcategory = null)
	{
		if ($tblsearchsubcategory) {
			$this->addUsingAlias(TblsearchsubcategoryPeer::SUBCATEGORYID, $tblsearchsubcategory->getSubCategoryID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblsearchsubcategoryQuery
