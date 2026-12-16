<?php
/**
 * Dynamic sitemap for homeworkguru.com
 *
 *   /sitemap.xml                 sitemap index (lists the files below)
 *   /sitemap-main-1.xml          home page and main section pages
 *   /sitemap-pages-N.xml         homework help / content pages (pages table)
 *   /sitemap-jobs-1.xml          open academic jobs   (/academic-jobs/ID)
 *   /sitemap-joblistings-1.xml   job search pages     (/teacher-jobs-in-delhi ...)
 *   /sitemap-tutorjobs-N.xml     open tutor jobs      (/tutor-jobs/ID)
 *   /sitemap-tutors-N.xml        tutor profiles       (/tutors/profile/tutor-ID)
 *   /sitemap-tutorscity-N.xml    all tutors in a city   (/tutors/online/tutor-subject--in-City)
 *   /sitemap-tutorsonline-N.xml  tutors by subject + city (/tutors/online/...)
 *   /sitemap-tutorslocal-N.xml   tutors by subject + city + area (/tutors/locals/...)
 *   /sitemap-marketplace-N.xml   service/product categories and single products/services
 *
 * Replaces the old sitemap.xml, sitemap_jobs.php, sitemap_online.php,
 * sitemap_locality.php, sitemap_marketplace.php and sitemap_tutors.xml.
 * Uses the site's own database settings (app/Config/database.php).
 *
 * Built from the database on each request and cached for one hour, so new
 * jobs appear and expired jobs drop out by themselves.
 *
 * Needs two lines in app/Config/routes.php (see the README).
 */
App::uses('AppController', 'Controller');
App::uses('ConnectionManager', 'Model');

class SitemapsController extends AppController {

	public $uses = array();

	/** Main address of the site: https, no www, no trailing slash. */
	const SITE = 'https://homeworkguru.com';

	/** Max URLs per child file (Google allows 50,000; smaller keeps it fast). */
	const PER_FILE = 5000;

	/** Seconds a built file is kept before it is rebuilt. */
	const CACHE_SECONDS = 3600;

	/** Set to false to leave tutor profiles out of the sitemap. */
	const INCLUDE_TUTOR_PROFILES = true;

	/** Tutor jobs without a deadline count as open only this many days after posting. */
	const NO_DEADLINE_DAYS = 90;

	/**
	 * Tutor search pages (/tutors/online, /tutors/locals) are listed only when
	 * they show at least this many tutors. Pages with fewer are thin, and are
	 * marked noindex on the page (TutorsController::MIN_TUTORS_FOR_INDEX).
	 */
	const MIN_TUTORS_FOR_INDEX = 3;

	/** Main section pages (path => true). Change this list freely. */
	public static $mainPages = array(
		'/',
		'/all-questions',
		'/academic-jobs',
		'/tutor-jobs',
		'/find-experts',
		'/marketplace',
		'/tutor-services',
		'/tutor-products',
		'/employers/signup',
		'/education-loan/',
	);

	/**
	 * pages.name values that must never be in the sitemap (test pages, forms,
	 * payment, the HTML sitemap page). Compared in lower case.
	 */
	public static $skipPages = array(
		'test 1', 'test-1', 'test2', 'test', 'default', 'sitemap', 'registration',
		'make payment', 'copyright 2010-14', 'all questions',
	);

	public function beforeFilter() {
		parent::beforeFilter();
		Configure::write('debug', 0);
		$this->autoRender = false;
		$this->layout = false;
	}

	/* ------------------------------------------------------------------
	 * /sitemap.xml
	 * ------------------------------------------------------------------ */

	public function index() {
		$xml = $this->cached('index', function () {
			$counts = array(
				'main'        => 1,
				'pages'       => $this->files(count($this->pageUrls())),
				'jobs'        => $this->files(count($this->academicJobUrls())),
				'joblistings' => $this->files(count($this->jobListingUrls())),
				'tutorjobs'   => $this->files(count($this->tutorJobUrls())),
				'tutors'      => self::INCLUDE_TUTOR_PROFILES ? $this->files(count($this->tutorProfileUrls())) : 0,
				'tutorscity'   => $this->files(count($this->tutorCityUrls())),
				'tutorsonline' => $this->files(count($this->tutorOnlineUrls())),
				'tutorslocal'  => $this->files(count($this->tutorLocalUrls())),
				'marketplace'  => $this->files(count($this->marketplaceUrls())),
			);
			$out  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
			$out .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
			$today = date('Y-m-d');
			foreach ($counts as $type => $n) {
				for ($i = 1; $i <= $n; $i++) {
					$out .= "  <sitemap>\n";
					$out .= '    <loc>' . self::SITE . '/sitemap-' . $type . '-' . $i . ".xml</loc>\n";
					$out .= '    <lastmod>' . $today . "</lastmod>\n";
					$out .= "  </sitemap>\n";
				}
			}
			$out .= "</sitemapindex>\n";
			return $out;
		});
		return $this->send($xml);
	}

	/* ------------------------------------------------------------------
	 * /sitemap-TYPE-N.xml
	 * ------------------------------------------------------------------ */

	public function show($file = null) {
		if (!preg_match('/^([a-z]+)-([0-9]+)\.xml$/', (string)$file, $m)) {
			throw new NotFoundException();
		}
		$type = $m[1];
		$page = $m[2];
		$sources = array(
			'main'        => 'mainUrls',
			'pages'       => 'pageUrls',
			'jobs'        => 'academicJobUrls',
			'joblistings' => 'jobListingUrls',
			'tutorjobs'   => 'tutorJobUrls',
			'tutors'      => 'tutorProfileUrls',
			'tutorscity'   => 'tutorCityUrls',
			'tutorsonline' => 'tutorOnlineUrls',
			'tutorslocal'  => 'tutorLocalUrls',
			'marketplace'  => 'marketplaceUrls',
		);
		$page = max(1, (int)$page);
		if (!isset($sources[$type]) || ($type === 'tutors' && !self::INCLUDE_TUTOR_PROFILES)) {
			throw new NotFoundException();
		}
		$method = $sources[$type];
		$xml = $this->cached($type . '-' . $page, function () use ($method, $page) {
			$all = $this->$method();
			$urls = array_slice($all, ($page - 1) * self::PER_FILE, self::PER_FILE);
			if (empty($urls) && $page > 1) {
				return false;
			}
			$out  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
			$out .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
			foreach ($urls as $u) {
				$out .= "  <url>\n    <loc>" . $this->esc($u['loc']) . "</loc>\n";
				if (!empty($u['lastmod'])) {
					$out .= '    <lastmod>' . $u['lastmod'] . "</lastmod>\n";
				}
				$out .= "  </url>\n";
			}
			$out .= "</urlset>\n";
			return $out;
		});
		if ($xml === false) {
			throw new NotFoundException();
		}
		return $this->send($xml);
	}

	/* ------------------------------------------------------------------
	 * URL lists. Each returns array(array('loc' => ..., 'lastmod' => ...)).
	 * ------------------------------------------------------------------ */

	private function mainUrls() {
		$out = array();
		foreach (self::$mainPages as $path) {
			$out[] = array('loc' => self::SITE . ($path === '/' ? '/' : $path), 'lastmod' => null);
		}
		return $out;
	}

	/**
	 * Content and question pages from the pages table. The page is found by its
	 * name (PagesController::pageDetails), so the address is the name with spaces
	 * as dashes and "?" removed, the same rule as /sitemap-questions.
	 */
	private function pageUrls() {
		$rows = $this->db()->fetchAll(
			"SELECT name, modified FROM pages WHERE status = 1 AND name <> '' ORDER BY id ASC"
		);
		$seen = array();
		$out = array();
		foreach ($rows as $r) {
			$name = trim((string)$r['pages']['name']);
			if ($name === '' || in_array(strtolower($name), self::$skipPages, true)) {
				continue;
			}
			$path = str_replace(' ', '-', str_replace('?', '', $name));
			$key = strtolower($path);
			if ($path === '' || isset($seen[$key])) {
				continue;
			}
			$seen[$key] = true;
			$out[] = array(
				'loc'     => self::SITE . '/' . str_replace(array('%2C'), array(','), rawurlencode($path)),
				'lastmod' => $this->day($r['pages']['modified']),
			);
		}
		return $out;
	}

	/** Open, approved academic jobs, with the same joins the job board uses. */
	private function academicJobUrls() {
		$out = array();
		foreach ($this->openAcademicJobs() as $j) {
			$out[] = array(
				'loc'     => self::SITE . '/academic-jobs/' . (int)$j['id'],
				'lastmod' => $j['lastmod'],
			);
		}
		return $out;
	}

	/**
	 * Job search pages that have at least one open job:
	 * /teacher-jobs, /delhi-jobs, /teacher-jobs-in-delhi.
	 */
	private function jobListingUrls() {
		$paths = array();
		foreach ($this->openAcademicJobs() as $j) {
			$cat = trim($j['category']);
			$state = trim($j['state']);
			$candidates = array();
			if ($cat !== '') {
				$candidates[] = '/' . $this->slug($cat) . '-jobs';
			}
			if ($state !== '') {
				$candidates[] = '/' . $this->slug($state) . '-jobs';
			}
			if ($cat !== '' && $state !== '') {
				$candidates[] = '/' . $this->slug($cat) . '-jobs-in-' . $this->slug($state);
			}
			foreach ($candidates as $p) {
				if (!isset($paths[$p]) || $j['lastmod'] > $paths[$p]) {
					$paths[$p] = $j['lastmod'];
				}
			}
		}
		ksort($paths);
		$out = array();
		foreach ($paths as $p => $lastmod) {
			$out[] = array('loc' => self::SITE . $p, 'lastmod' => $lastmod);
		}
		return $out;
	}

	/** Open tutor jobs from request_tutors: decided by deadline only (status is not used). */
	private function tutorJobUrls() {
		$rows = $this->db()->fetchAll(
			"SELECT id, deadline, createdAt, updatedAt FROM request_tutors
			 WHERE deadline >= CURDATE()
			    OR deadline = '0000-00-00'
			    OR deadline IS NULL
			 ORDER BY id DESC"
		);
		$cutoff = date('Y-m-d', strtotime('-' . self::NO_DEADLINE_DAYS . ' days'));
		$out = array();
		foreach ($rows as $r) {
			$t = $r['request_tutors'];
			$noDeadline = empty($t['deadline']) || strpos($t['deadline'], '0000-00-00') === 0;
			if ($noDeadline && $this->day($t['createdAt']) < $cutoff) {
				continue;
			}
			$out[] = array(
				'loc'     => self::SITE . '/tutor-jobs/' . (int)$t['id'],
				'lastmod' => $this->day($t['updatedAt']) ?: $this->day($t['createdAt']),
			);
		}
		return $out;
	}

	/** Tutor profiles that have at least one grade (the profile page needs one). */
	private function tutorProfileUrls() {
		$rows = $this->db()->fetchAll(
			"SELECT DISTINCT tutors.id FROM tutors
			 INNER JOIN tutorgrades ON tutorgrades.tutor_id = tutors.id
			 ORDER BY tutors.id ASC"
		);
		$out = array();
		foreach ($rows as $r) {
			$id = (int)(isset($r['tutors']['id']) ? $r['tutors']['id'] : reset($r[0]));
			if ($id > 0) {
				$out[] = array('loc' => self::SITE . '/tutors/profile/tutor-' . $id, 'lastmod' => null);
			}
		}
		return $out;
	}

	/**
	 * Tutor search pages, built with the same matching the pages use
	 * (TutorsController::online / ::locals), so every listed page really
	 * shows tutors. A page is listed only when it shows at least
	 * MIN_TUTORS_FOR_INDEX tutors; thinner pages are marked noindex on the
	 * page itself. Returns array('online' => [slug => count], 'local' => [...]).
	 */
	private $tutorSearchMemo = null;

	private function tutorSearchCounts() {
		if ($this->tutorSearchMemo !== null) {
			return $this->tutorSearchMemo;
		}
		$streamNames = array();
		foreach ($this->db()->fetchAll("SELECT id, name FROM streams") as $r) {
			$f = $this->flat($r);
			$streamNames[(int)$f['id']] = trim((string)$f['name']);
		}
		// a name can go into the address only if the page can read it back
		$ok = function ($v) {
			return $v !== '' && strpos($v, '-') === false && strpos($v, '_') === false
				&& strpos($v, '/') === false && strpos($v, '?') === false && strpos($v, '#') === false;
		};
		$rows = $this->db()->fetchAll(
			"SELECT tutors.id, tutors.tutor_city, tutors.stream_list, tutors.tutor_locality
			 FROM tutors
			 WHERE tutors.tutor_city IS NOT NULL AND tutors.tutor_city != ''
			   AND tutors.stream_list IS NOT NULL AND tutors.stream_list != ''
			   AND EXISTS (SELECT 1 FROM tutorgrades WHERE tutorgrades.tutor_id = tutors.id)"
		);
		$online = array();
		$local = array();
		foreach ($rows as $r) {
			$f = $this->flat($r);
			$rawCity = (string)$f['tutor_city'];
			$city = $this->cityName($rawCity);
			if (!$ok($city)) {
				continue;
			}
			$streams = array();
			foreach (explode(',', (string)$f['stream_list']) as $sid) {
				$sid = trim($sid);
				// FIND_IN_SET needs the exact id between commas, no spaces
				if ($sid !== '' && ctype_digit($sid) && isset($streamNames[(int)$sid]) && $ok($streamNames[(int)$sid])) {
					$streams[$streamNames[(int)$sid]] = true;
				}
			}
			$localities = array();
			if ($rawCity === $city) { // locals() matches tutor_city without TRIM
				foreach (explode(',', (string)$f['tutor_locality']) as $loc) {
					$loc = trim(preg_replace('/\s+/', ' ', $loc));
					if ($ok($loc)) {
						$localities[$loc] = true;
					}
				}
			}
			foreach (array_keys($streams) as $stream) {
				$base = 'tutor-stream-' . str_replace(' ', '_', $stream) . '-in-' . str_replace(' ', '_', $city);
				$online[$base] = isset($online[$base]) ? $online[$base] + 1 : 1;
				foreach (array_keys($localities) as $loc) {
					$slug = $base . '-in-' . str_replace(' ', '_', $loc);
					$local[$slug] = isset($local[$slug]) ? $local[$slug] + 1 : 1;
				}
			}
		}
		ksort($online);
		ksort($local);
		return $this->tutorSearchMemo = array('online' => $online, 'local' => $local);
	}

	/** /tutors/online/tutor-stream-Maths-in-Delhi pages with enough tutors. */
	private function tutorOnlineUrls() {
		$counts = $this->tutorSearchCounts();
		$out = array();
		foreach ($counts['online'] as $slug => $n) {
			if ($n >= self::MIN_TUTORS_FOR_INDEX) {
				$out[] = array('loc' => self::SITE . '/tutors/online/' . rawurlencode($slug), 'lastmod' => null);
			}
		}
		return $out;
	}

	/**
	 * /tutors/online/tutor-subject--in-Delhi: all tutors in a city, any subject.
	 * Counted the way TutorsController::online() lists them (tutor_city matches, city set).
	 */
	private function tutorCityUrls() {
		$rows = $this->db()->fetchAll(
			"SELECT tutors.tutor_city, COUNT(*) AS n FROM tutors
			 WHERE tutors.tutor_city IS NOT NULL AND tutors.tutor_city != ''
			   AND tutors.city IS NOT NULL AND tutors.city != ''
			 GROUP BY tutors.tutor_city"
		);
		$counts = array();
		foreach ($rows as $r) {
			$f = $this->flat($r);
			$raw = (string)$f['tutor_city'];
			if ($raw !== ltrim($raw)) { // online() compares without TRIM
				continue;
			}
			$city = $this->cityName($raw);
			if ($city === '' || strpos($city, '-') !== false || strpos($city, '_') !== false
				|| strpos($city, '/') !== false || strpos($city, '?') !== false || strpos($city, '#') !== false) {
				continue;
			}
			$counts[$city] = (isset($counts[$city]) ? $counts[$city] : 0) + (int)$f['n'];
		}
		ksort($counts);
		$out = array();
		foreach ($counts as $city => $n) {
			if ($n >= self::MIN_TUTORS_FOR_INDEX) {
				$out[] = array('loc' => self::SITE . '/tutors/online/' . rawurlencode('tutor-subject--in-' . str_replace(' ', '_', $city)), 'lastmod' => null);
			}
		}
		return $out;
	}

	private $cityNamesMemo = null;

	/**
	 * A city as spelled in the city list (city_provinces), so "ghaziabad" and "Ghaziabad"
	 * become one address, the same one the page gives as its canonical address.
	 */
	private function cityName($raw) {
		$city = trim((string)$raw);
		if ($this->cityNamesMemo === null) {
			$this->cityNamesMemo = array();
			foreach ($this->db()->fetchAll("SELECT province FROM city_provinces") as $r) {
				$f = $this->flat($r);
				$name = trim((string)$f['province']);
				if ($name !== '' && !isset($this->cityNamesMemo[strtolower($name)])) {
					$this->cityNamesMemo[strtolower($name)] = $name;
				}
			}
		}
		$key = strtolower($city);
		if (isset($this->cityNamesMemo[$key])) {
			return $this->cityNamesMemo[$key];
		}
		// Not in the city list: still one spelling per city.
		$this->cityNamesMemo[$key] = $city;
		return $city;
	}

	/** /tutors/locals/tutor-stream-Maths-in-Delhi-in-Rohini pages with enough tutors. */
	private function tutorLocalUrls() {
		$counts = $this->tutorSearchCounts();
		$out = array();
		foreach ($counts['local'] as $slug => $n) {
			if ($n >= self::MIN_TUTORS_FOR_INDEX) {
				$out[] = array('loc' => self::SITE . '/tutors/locals/' . rawurlencode($slug), 'lastmod' => null);
			}
		}
		return $out;
	}

	/**
	 * Marketplace: service categories and sub-categories, the four product
	 * categories, and every single product/service page.
	 * Same addresses as the old sitemap_marketplace.php.
	 */
	private function marketplaceUrls() {
		$out = array();
		foreach (array('sell-courses', 'notes', 'research-paper', 'presentation') as $p) {
			$out[] = array('loc' => self::SITE . '/users/viewProductListing/' . $p, 'lastmod' => null);
		}
		$slug = function ($name) {
			return strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', (string)$name)));
		};
		$rows = $this->db()->fetchAll(
			"SELECT h.id AS help_id, h.help_name, s.subcategory_name
			 FROM helps h
			 LEFT JOIN service_subcategory s ON s.category_id = h.id AND s.is_deleted = 0
			 WHERE h.is_deleted = 0
			 ORDER BY h.help_name ASC"
		);
		$seen = array();
		foreach ($rows as $r) {
			$f = $this->flat($r);
			$help = $slug($f['help_name']);
			if ($help === '') {
				continue;
			}
			$paths = array($help);
			if (!empty($f['subcategory_name']) && $slug($f['subcategory_name']) !== '') {
				$paths[] = $help . '/' . $slug($f['subcategory_name']);
			}
			foreach ($paths as $p) {
				if (!isset($seen[$p])) {
					$seen[$p] = true;
					$out[] = array('loc' => self::SITE . '/users/viewServiceListing/' . $p, 'lastmod' => null);
				}
			}
		}
		$rows = $this->db()->fetchAll("SELECT id, post_type FROM products ORDER BY id DESC");
		foreach ($rows as $r) {
			$f = $this->flat($r);
			$type = strtolower(trim((string)$f['post_type']));
			if ($type !== 'product' && $type !== 'service') {
				continue;
			}
			$out[] = array('loc' => self::SITE . '/tutor-' . $type . 's/' . (int)$f['id'], 'lastmod' => null);
		}
		return $out;
	}

	/* ------------------------------------------------------------------
	 * Helpers
	 * ------------------------------------------------------------------ */

	/** Merge Cake's per-table result groups into one flat array. */
	private function flat($row) {
		$out = array();
		foreach ($row as $group) {
			if (is_array($group)) {
				$out = array_merge($out, $group);
			}
		}
		return $out;
	}

	private $openJobsMemo = null;

	/** id, category, state name, lastmod of every open approved academic job. */
	private function openAcademicJobs() {
		if ($this->openJobsMemo !== null) {
			return $this->openJobsMemo;
		}
		$approved = $this->hasColumn('jobs', 'is_approved') ? 'AND Job.is_approved = 1' : '';
		$rows = $this->db()->fetchAll(
			"SELECT Job.id, Job.job_category, Job.deadline, Job.createdAt, Job.updatedAt, City.city
			 FROM jobs AS Job
			 INNER JOIN cities AS City ON City.id = Job.state
			 INNER JOIN city_provinces AS CityProvince ON CityProvince.id = Job.city
			 INNER JOIN localities AS Localities ON Localities.id = Job.locality
			 WHERE 1 = 1 $approved
			 ORDER BY Job.id DESC"
		);
		$out = array();
		foreach ($rows as $r) {
			$j = $r['Job'];
			if (!$this->deadlineOpen($j['deadline'])) {
				continue;
			}
			$out[] = array(
				'id'       => $j['id'],
				'category' => (string)$j['job_category'],
				'state'    => (string)$r['City']['city'],
				'lastmod'  => $this->day($j['updatedAt']) ?: $this->day($j['createdAt']),
			);
		}
		return $this->openJobsMemo = $out;
	}

	/** Same rule as the job board: empty / 0000-00-00 = no deadline = open. */
	private function deadlineOpen($deadline) {
		$deadline = trim((string)$deadline);
		if ($deadline === '' || strpos($deadline, '0000-00-00') === 0) {
			return true;
		}
		$t = strtotime(str_replace('/', '-', $deadline));
		return $t === false || date('Y-m-d', $t) >= date('Y-m-d');
	}

	/** Same slug rule as the job search page: lower case, spaces to dashes. */
	private function slug($name) {
		return strtolower(trim(str_replace(' ', '-', trim((string)$name))));
	}

	private function hasColumn($table, $column) {
		$rows = $this->db()->fetchAll('SHOW COLUMNS FROM `' . $table . '` LIKE ?', array($column));
		return !empty($rows);
	}

	/** YYYY-MM-DD, or null for empty/zero dates. */
	private function day($value) {
		if (empty($value) || strpos($value, '0000-00-00') === 0) {
			return null;
		}
		$t = strtotime($value);
		return $t ? date('Y-m-d', $t) : null;
	}

	private function files($count) {
		return max(1, (int)ceil($count / self::PER_FILE));
	}

	private function esc($s) {
		return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
	}

	private function db() {
		return ConnectionManager::getDataSource('default');
	}

	/** Keep a built file in app/tmp/cache/ for CACHE_SECONDS. */
	private function cached($key, $build) {
		$dir = TMP . 'cache' . DS;
		$file = $dir . 'sitemap_' . preg_replace('/[^a-z0-9_-]/', '', $key) . '.xml';
		if (is_file($file) && filemtime($file) > time() - self::CACHE_SECONDS) {
			return file_get_contents($file);
		}
		$xml = call_user_func($build);
		if ($xml !== false && is_dir($dir) && is_writable($dir)) {
			@file_put_contents($file, $xml, LOCK_EX);
		}
		return $xml;
	}

	private function send($xml) {
		$this->response->type('xml');
		$this->response->charset('UTF-8');
		$this->response->header('X-Robots-Tag', 'noindex');
		$this->response->body($xml);
		return $this->response;
	}
}
