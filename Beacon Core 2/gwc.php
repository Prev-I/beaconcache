<?php
class flatfile {
}
class shared_mem {
}
class sql {
}
class gwc {
	public $externals;
	public $fspec;
	public $lspec;
	public $spec;
	public $warn;
	public $error;
	public $internals;
	const $cache_name = 'Beacon Cache';
	const $cache version = '0.1.0';
	const $cache_vend = 'BCII';
	function __construct() {
		gwc::get_vars();
		gwc::process_variables();
		gwc::specification();
	}
	public function get_vars() {
		if (isset($_GET)) {
			foreach ($_GET as $key=>$value) {
				$key = strtolower($key);
				(isset($value)) ? $this->externals[$key] = $value : $this->externals[$key] = false;
			}
		}
	}
	public function process_variables() {
		if (isset($this->externals)) {
			foreach ($this->externals as $key=>$value) {
				switch ($key) {
					case 'url':
					case 'url1':
					case 'ip':
					case 'ip1':
					case 'client':
					case 'version':
					case 'net':
					case 'cluster':
					case 'x_leaves':
						$this->internals[$key] = $value;
						break;
					default:
						$this->internals[$key] = true;
				}
			}
		}
	}
	public function specification() {
		if (isset($this->internals)) {
		}
	}
}
$main = new gwc();
?>