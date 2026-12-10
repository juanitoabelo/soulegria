<?php


/**
 * Base class that represents a query for the 'tblPages' table.
 *
 * 
 *
 * @method     TblpagesQuery orderByPageID($order = Criteria::ASC) Order by the PageID column
 * @method     TblpagesQuery orderByDomainKey($order = Criteria::ASC) Order by the DomainKey column
 * @method     TblpagesQuery orderByPageTitle($order = Criteria::ASC) Order by the PageTitle column
 * @method     TblpagesQuery orderByMetaDesc($order = Criteria::ASC) Order by the MetaDesc column
 * @method     TblpagesQuery orderByOtherTags($order = Criteria::ASC) Order by the OtherTags column
 * @method     TblpagesQuery orderByPageHTML($order = Criteria::ASC) Order by the PageHTML column
 * @method     TblpagesQuery orderByPageStatus($order = Criteria::ASC) Order by the PageStatus column
 * @method     TblpagesQuery orderByCreatedDate($order = Criteria::ASC) Order by the CreatedDate column
 * @method     TblpagesQuery orderByModifiedDate($order = Criteria::ASC) Order by the ModifiedDate column
 * @method     TblpagesQuery orderByCreatedBy($order = Criteria::ASC) Order by the CreatedBy column
 * @method     TblpagesQuery orderByLayout($order = Criteria::ASC) Order by the Layout column
 * @method     TblpagesQuery orderByHeadText1($order = Criteria::ASC) Order by the HeadText1 column
 * @method     TblpagesQuery orderByHeadText2($order = Criteria::ASC) Order by the HeadText2 column
 * @method     TblpagesQuery orderByHeadImage($order = Criteria::ASC) Order by the HeadImage column
 * @method     TblpagesQuery orderByRightContent($order = Criteria::ASC) Order by the RightContent column
 * @method     TblpagesQuery orderByBlock1($order = Criteria::ASC) Order by the Block1 column
 * @method     TblpagesQuery orderByBlock2($order = Criteria::ASC) Order by the Block2 column
 * @method     TblpagesQuery orderByBlock3($order = Criteria::ASC) Order by the Block3 column
 * @method     TblpagesQuery orderByBlock4($order = Criteria::ASC) Order by the Block4 column
 * @method     TblpagesQuery orderByBlock5($order = Criteria::ASC) Order by the Block5 column
 * @method     TblpagesQuery orderByBlock6($order = Criteria::ASC) Order by the Block6 column
 * @method     TblpagesQuery orderByBlock7($order = Criteria::ASC) Order by the Block7 column
 * @method     TblpagesQuery orderByBlock8($order = Criteria::ASC) Order by the Block8 column
 * @method     TblpagesQuery orderByBlock9($order = Criteria::ASC) Order by the Block9 column
 * @method     TblpagesQuery orderByBlock10($order = Criteria::ASC) Order by the Block10 column
 *
 * @method     TblpagesQuery groupByPageID() Group by the PageID column
 * @method     TblpagesQuery groupByDomainKey() Group by the DomainKey column
 * @method     TblpagesQuery groupByPageTitle() Group by the PageTitle column
 * @method     TblpagesQuery groupByMetaDesc() Group by the MetaDesc column
 * @method     TblpagesQuery groupByOtherTags() Group by the OtherTags column
 * @method     TblpagesQuery groupByPageHTML() Group by the PageHTML column
 * @method     TblpagesQuery groupByPageStatus() Group by the PageStatus column
 * @method     TblpagesQuery groupByCreatedDate() Group by the CreatedDate column
 * @method     TblpagesQuery groupByModifiedDate() Group by the ModifiedDate column
 * @method     TblpagesQuery groupByCreatedBy() Group by the CreatedBy column
 * @method     TblpagesQuery groupByLayout() Group by the Layout column
 * @method     TblpagesQuery groupByHeadText1() Group by the HeadText1 column
 * @method     TblpagesQuery groupByHeadText2() Group by the HeadText2 column
 * @method     TblpagesQuery groupByHeadImage() Group by the HeadImage column
 * @method     TblpagesQuery groupByRightContent() Group by the RightContent column
 * @method     TblpagesQuery groupByBlock1() Group by the Block1 column
 * @method     TblpagesQuery groupByBlock2() Group by the Block2 column
 * @method     TblpagesQuery groupByBlock3() Group by the Block3 column
 * @method     TblpagesQuery groupByBlock4() Group by the Block4 column
 * @method     TblpagesQuery groupByBlock5() Group by the Block5 column
 * @method     TblpagesQuery groupByBlock6() Group by the Block6 column
 * @method     TblpagesQuery groupByBlock7() Group by the Block7 column
 * @method     TblpagesQuery groupByBlock8() Group by the Block8 column
 * @method     TblpagesQuery groupByBlock9() Group by the Block9 column
 * @method     TblpagesQuery groupByBlock10() Group by the Block10 column
 *
 * @method     TblpagesQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblpagesQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblpagesQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblpages findOne(PropelPDO $con = null) Return the first Tblpages matching the query
 * @method     Tblpages findOneOrCreate(PropelPDO $con = null) Return the first Tblpages matching the query, or a new Tblpages object populated from the query conditions when no match is found
 *
 * @method     Tblpages findOneByPageID(int $PageID) Return the first Tblpages filtered by the PageID column
 * @method     Tblpages findOneByDomainKey(string $DomainKey) Return the first Tblpages filtered by the DomainKey column
 * @method     Tblpages findOneByPageTitle(string $PageTitle) Return the first Tblpages filtered by the PageTitle column
 * @method     Tblpages findOneByMetaDesc(string $MetaDesc) Return the first Tblpages filtered by the MetaDesc column
 * @method     Tblpages findOneByOtherTags(string $OtherTags) Return the first Tblpages filtered by the OtherTags column
 * @method     Tblpages findOneByPageHTML(string $PageHTML) Return the first Tblpages filtered by the PageHTML column
 * @method     Tblpages findOneByPageStatus(string $PageStatus) Return the first Tblpages filtered by the PageStatus column
 * @method     Tblpages findOneByCreatedDate(string $CreatedDate) Return the first Tblpages filtered by the CreatedDate column
 * @method     Tblpages findOneByModifiedDate(string $ModifiedDate) Return the first Tblpages filtered by the ModifiedDate column
 * @method     Tblpages findOneByCreatedBy(int $CreatedBy) Return the first Tblpages filtered by the CreatedBy column
 * @method     Tblpages findOneByLayout(string $Layout) Return the first Tblpages filtered by the Layout column
 * @method     Tblpages findOneByHeadText1(string $HeadText1) Return the first Tblpages filtered by the HeadText1 column
 * @method     Tblpages findOneByHeadText2(string $HeadText2) Return the first Tblpages filtered by the HeadText2 column
 * @method     Tblpages findOneByHeadImage(string $HeadImage) Return the first Tblpages filtered by the HeadImage column
 * @method     Tblpages findOneByRightContent(string $RightContent) Return the first Tblpages filtered by the RightContent column
 * @method     Tblpages findOneByBlock1(string $Block1) Return the first Tblpages filtered by the Block1 column
 * @method     Tblpages findOneByBlock2(string $Block2) Return the first Tblpages filtered by the Block2 column
 * @method     Tblpages findOneByBlock3(string $Block3) Return the first Tblpages filtered by the Block3 column
 * @method     Tblpages findOneByBlock4(string $Block4) Return the first Tblpages filtered by the Block4 column
 * @method     Tblpages findOneByBlock5(string $Block5) Return the first Tblpages filtered by the Block5 column
 * @method     Tblpages findOneByBlock6(string $Block6) Return the first Tblpages filtered by the Block6 column
 * @method     Tblpages findOneByBlock7(string $Block7) Return the first Tblpages filtered by the Block7 column
 * @method     Tblpages findOneByBlock8(string $Block8) Return the first Tblpages filtered by the Block8 column
 * @method     Tblpages findOneByBlock9(string $Block9) Return the first Tblpages filtered by the Block9 column
 * @method     Tblpages findOneByBlock10(string $Block10) Return the first Tblpages filtered by the Block10 column
 *
 * @method     array findByPageID(int $PageID) Return Tblpages objects filtered by the PageID column
 * @method     array findByDomainKey(string $DomainKey) Return Tblpages objects filtered by the DomainKey column
 * @method     array findByPageTitle(string $PageTitle) Return Tblpages objects filtered by the PageTitle column
 * @method     array findByMetaDesc(string $MetaDesc) Return Tblpages objects filtered by the MetaDesc column
 * @method     array findByOtherTags(string $OtherTags) Return Tblpages objects filtered by the OtherTags column
 * @method     array findByPageHTML(string $PageHTML) Return Tblpages objects filtered by the PageHTML column
 * @method     array findByPageStatus(string $PageStatus) Return Tblpages objects filtered by the PageStatus column
 * @method     array findByCreatedDate(string $CreatedDate) Return Tblpages objects filtered by the CreatedDate column
 * @method     array findByModifiedDate(string $ModifiedDate) Return Tblpages objects filtered by the ModifiedDate column
 * @method     array findByCreatedBy(int $CreatedBy) Return Tblpages objects filtered by the CreatedBy column
 * @method     array findByLayout(string $Layout) Return Tblpages objects filtered by the Layout column
 * @method     array findByHeadText1(string $HeadText1) Return Tblpages objects filtered by the HeadText1 column
 * @method     array findByHeadText2(string $HeadText2) Return Tblpages objects filtered by the HeadText2 column
 * @method     array findByHeadImage(string $HeadImage) Return Tblpages objects filtered by the HeadImage column
 * @method     array findByRightContent(string $RightContent) Return Tblpages objects filtered by the RightContent column
 * @method     array findByBlock1(string $Block1) Return Tblpages objects filtered by the Block1 column
 * @method     array findByBlock2(string $Block2) Return Tblpages objects filtered by the Block2 column
 * @method     array findByBlock3(string $Block3) Return Tblpages objects filtered by the Block3 column
 * @method     array findByBlock4(string $Block4) Return Tblpages objects filtered by the Block4 column
 * @method     array findByBlock5(string $Block5) Return Tblpages objects filtered by the Block5 column
 * @method     array findByBlock6(string $Block6) Return Tblpages objects filtered by the Block6 column
 * @method     array findByBlock7(string $Block7) Return Tblpages objects filtered by the Block7 column
 * @method     array findByBlock8(string $Block8) Return Tblpages objects filtered by the Block8 column
 * @method     array findByBlock9(string $Block9) Return Tblpages objects filtered by the Block9 column
 * @method     array findByBlock10(string $Block10) Return Tblpages objects filtered by the Block10 column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblpagesQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblpagesQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblpages', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblpagesQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblpagesQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblpagesQuery) {
			return $criteria;
		}
		$query = new TblpagesQuery();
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
	 * @return    Tblpages|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblpagesPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblpagesPeer::PAGEID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblpagesPeer::PAGEID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the PageID column
	 * 
	 * @param     int|array $pageID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function filterByPageID($pageID = null, $comparison = null)
	{
		if (is_array($pageID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblpagesPeer::PAGEID, $pageID, $comparison);
	}

	/**
	 * Filter the query on the DomainKey column
	 * 
	 * @param     string $domainKey The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblpagesPeer::DOMAINKEY, $domainKey, $comparison);
	}

	/**
	 * Filter the query on the PageTitle column
	 * 
	 * @param     string $pageTitle The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function filterByPageTitle($pageTitle = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($pageTitle)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $pageTitle)) {
				$pageTitle = str_replace('*', '%', $pageTitle);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpagesPeer::PAGETITLE, $pageTitle, $comparison);
	}

	/**
	 * Filter the query on the MetaDesc column
	 * 
	 * @param     string $metaDesc The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function filterByMetaDesc($metaDesc = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($metaDesc)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $metaDesc)) {
				$metaDesc = str_replace('*', '%', $metaDesc);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpagesPeer::METADESC, $metaDesc, $comparison);
	}

	/**
	 * Filter the query on the OtherTags column
	 * 
	 * @param     string $otherTags The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function filterByOtherTags($otherTags = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($otherTags)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $otherTags)) {
				$otherTags = str_replace('*', '%', $otherTags);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpagesPeer::OTHERTAGS, $otherTags, $comparison);
	}

	/**
	 * Filter the query on the PageHTML column
	 * 
	 * @param     string $pageHTML The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function filterByPageHTML($pageHTML = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($pageHTML)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $pageHTML)) {
				$pageHTML = str_replace('*', '%', $pageHTML);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpagesPeer::PAGEHTML, $pageHTML, $comparison);
	}

	/**
	 * Filter the query on the PageStatus column
	 * 
	 * @param     string $pageStatus The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function filterByPageStatus($pageStatus = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($pageStatus)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $pageStatus)) {
				$pageStatus = str_replace('*', '%', $pageStatus);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpagesPeer::PAGESTATUS, $pageStatus, $comparison);
	}

	/**
	 * Filter the query on the CreatedDate column
	 * 
	 * @param     string|array $createdDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function filterByCreatedDate($createdDate = null, $comparison = null)
	{
		if (is_array($createdDate)) {
			$useMinMax = false;
			if (isset($createdDate['min'])) {
				$this->addUsingAlias(TblpagesPeer::CREATEDDATE, $createdDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($createdDate['max'])) {
				$this->addUsingAlias(TblpagesPeer::CREATEDDATE, $createdDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblpagesPeer::CREATEDDATE, $createdDate, $comparison);
	}

	/**
	 * Filter the query on the ModifiedDate column
	 * 
	 * @param     string|array $modifiedDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function filterByModifiedDate($modifiedDate = null, $comparison = null)
	{
		if (is_array($modifiedDate)) {
			$useMinMax = false;
			if (isset($modifiedDate['min'])) {
				$this->addUsingAlias(TblpagesPeer::MODIFIEDDATE, $modifiedDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($modifiedDate['max'])) {
				$this->addUsingAlias(TblpagesPeer::MODIFIEDDATE, $modifiedDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblpagesPeer::MODIFIEDDATE, $modifiedDate, $comparison);
	}

	/**
	 * Filter the query on the CreatedBy column
	 * 
	 * @param     int|array $createdBy The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function filterByCreatedBy($createdBy = null, $comparison = null)
	{
		if (is_array($createdBy)) {
			$useMinMax = false;
			if (isset($createdBy['min'])) {
				$this->addUsingAlias(TblpagesPeer::CREATEDBY, $createdBy['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($createdBy['max'])) {
				$this->addUsingAlias(TblpagesPeer::CREATEDBY, $createdBy['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblpagesPeer::CREATEDBY, $createdBy, $comparison);
	}

	/**
	 * Filter the query on the Layout column
	 * 
	 * @param     string $layout The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function filterByLayout($layout = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($layout)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $layout)) {
				$layout = str_replace('*', '%', $layout);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpagesPeer::LAYOUT, $layout, $comparison);
	}

	/**
	 * Filter the query on the HeadText1 column
	 * 
	 * @param     string $headText1 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function filterByHeadText1($headText1 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($headText1)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $headText1)) {
				$headText1 = str_replace('*', '%', $headText1);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpagesPeer::HEADTEXT1, $headText1, $comparison);
	}

	/**
	 * Filter the query on the HeadText2 column
	 * 
	 * @param     string $headText2 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function filterByHeadText2($headText2 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($headText2)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $headText2)) {
				$headText2 = str_replace('*', '%', $headText2);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpagesPeer::HEADTEXT2, $headText2, $comparison);
	}

	/**
	 * Filter the query on the HeadImage column
	 * 
	 * @param     string $headImage The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function filterByHeadImage($headImage = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($headImage)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $headImage)) {
				$headImage = str_replace('*', '%', $headImage);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpagesPeer::HEADIMAGE, $headImage, $comparison);
	}

	/**
	 * Filter the query on the RightContent column
	 * 
	 * @param     string $rightContent The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function filterByRightContent($rightContent = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($rightContent)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $rightContent)) {
				$rightContent = str_replace('*', '%', $rightContent);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpagesPeer::RIGHTCONTENT, $rightContent, $comparison);
	}

	/**
	 * Filter the query on the Block1 column
	 * 
	 * @param     string $block1 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function filterByBlock1($block1 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($block1)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $block1)) {
				$block1 = str_replace('*', '%', $block1);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpagesPeer::BLOCK1, $block1, $comparison);
	}

	/**
	 * Filter the query on the Block2 column
	 * 
	 * @param     string $block2 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function filterByBlock2($block2 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($block2)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $block2)) {
				$block2 = str_replace('*', '%', $block2);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpagesPeer::BLOCK2, $block2, $comparison);
	}

	/**
	 * Filter the query on the Block3 column
	 * 
	 * @param     string $block3 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function filterByBlock3($block3 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($block3)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $block3)) {
				$block3 = str_replace('*', '%', $block3);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpagesPeer::BLOCK3, $block3, $comparison);
	}

	/**
	 * Filter the query on the Block4 column
	 * 
	 * @param     string $block4 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function filterByBlock4($block4 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($block4)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $block4)) {
				$block4 = str_replace('*', '%', $block4);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpagesPeer::BLOCK4, $block4, $comparison);
	}

	/**
	 * Filter the query on the Block5 column
	 * 
	 * @param     string $block5 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function filterByBlock5($block5 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($block5)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $block5)) {
				$block5 = str_replace('*', '%', $block5);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpagesPeer::BLOCK5, $block5, $comparison);
	}

	/**
	 * Filter the query on the Block6 column
	 * 
	 * @param     string $block6 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function filterByBlock6($block6 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($block6)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $block6)) {
				$block6 = str_replace('*', '%', $block6);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpagesPeer::BLOCK6, $block6, $comparison);
	}

	/**
	 * Filter the query on the Block7 column
	 * 
	 * @param     string $block7 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function filterByBlock7($block7 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($block7)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $block7)) {
				$block7 = str_replace('*', '%', $block7);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpagesPeer::BLOCK7, $block7, $comparison);
	}

	/**
	 * Filter the query on the Block8 column
	 * 
	 * @param     string $block8 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function filterByBlock8($block8 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($block8)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $block8)) {
				$block8 = str_replace('*', '%', $block8);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpagesPeer::BLOCK8, $block8, $comparison);
	}

	/**
	 * Filter the query on the Block9 column
	 * 
	 * @param     string $block9 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function filterByBlock9($block9 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($block9)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $block9)) {
				$block9 = str_replace('*', '%', $block9);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpagesPeer::BLOCK9, $block9, $comparison);
	}

	/**
	 * Filter the query on the Block10 column
	 * 
	 * @param     string $block10 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function filterByBlock10($block10 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($block10)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $block10)) {
				$block10 = str_replace('*', '%', $block10);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpagesPeer::BLOCK10, $block10, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblpages $tblpages Object to remove from the list of results
	 *
	 * @return    TblpagesQuery The current query, for fluid interface
	 */
	public function prune($tblpages = null)
	{
		if ($tblpages) {
			$this->addUsingAlias(TblpagesPeer::PAGEID, $tblpages->getPageID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblpagesQuery
