<?php
class flatfile {
}
class shared_mem {
}
class sql {
}
class gwc {
	public $externals;
	public $spec;
	public $warn;
	public $error;
	public $internals;
	public $gwc_variables;
	const CACHE_NAME = 'Beacon Cache';
	const CACHE_VERSION = '0.1.0';
	const CACHE_VENDOR = 'BCII';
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
		if (isset($this->internals)) {
			(isset($this->internals['url'])) ? $this->gwc_variables['url'] = $this->internals['url'] : $this->gwc_variables['url'] = false;
			(isset($this->internals['url1'])) ? $this->gwc_variables['url'] = $this->internals['url1'] : $this->gwc_variables['url'] = false;
			(isset($this->internals['ip'])) ? $this->gwc_variables['ip'] = $this->internals['ip'] : $this->gwc_variables['ip'] = false;
			(isset($this->internals['ip1'])) ? $this->gwc_variables['ip'] = $this->internals['ip1'] : $this->gwc_variables['ip'] = false;
			(isset($this->internals['client'])) ? $this->gwc_variables['client'] = $this->internals['client'] : $this->gwc_variables['client'] = false;
			(isset($this->internals['version'])) ? $this->gwc_variables['version'] = $this->internals['version'] : $this->gwc_variables['version'] = false;
			(isset($this->internals['net'])) ? $this->gwc_variables['net'] = $this->internals['net'] : $this->gwc_variables['net'] = false;
			(isset($this->internals['cluster'])) ? $this->gwc_variables['cluster'] = $this->internals['cluster'] : $this->gwc_variables['cluster'] = false;
			(isset($this->internals['x_leaves'])) ? $this->gwc_variables['x_leaves'] = $this->internals['x_leaves'] : $this->gwc_variables['x_leaves'] = false;
			(isset($this->internals['get'])) ? $this->gwc_variables['get'] = true : $this->gwc_variables['get'] = false;
			(isset($this->internals['hostfile'])) ? $this->gwc_variables['hostfile'] = true : $this->gwc_variables['hostfile'] = false;
			(isset($this->internals['urlfile'])) ? $this->gwc_variables['urlfile'] = true : $this->gwc_variables['urlfile'] = false;
			(isset($this->internals['bfile'])) ? $this->gwc_variables['bfile'] = true : $this->gwc_variables['bfile'] = false;
			(isset($this->internals['statfile'])) ? $this->gwc_variables['statfile'] = true : $this->gwc_variables['statfile'] = false;
			(isset($this->internals['gwcs'])) ? $this->gwc_variables['gwcs'] = true : $this->gwc_variables['gwcs'] = false;
			(isset($this->internals['ping'])) ? $this->gwc_variables['ping'] = true : $this->gwc_variables['ping'] = false;
			(isset($this->internals['info'])) ? $this->gwc_variables['info'] = true : $this->gwc_variables['info'] = false;
			(isset($this->internals['support'])) ? $this->gwc_variables['support'] = true : $this->gwc_variables['support'] = false;
			(isset($this->internals['multi'])) ? $this->gwc_variables['multi'] = true : $this->gwc_variables['multi'] = false;
			(isset($this->internals['cache'])) ? $this->gwc_variables['cache'] = true : $this->gwc_variables['cache'] = false;
			(isset($this->internals['update'])) ? $this->gwc_variables['update'] = true : $this->gwc_variables['update'] = false;
		}
	}
	public function specification() {
		$this->spec = 1;
		if ($this->gwc_variables['client'] === false) {
			$this->warn[] = 'Client Name Required';
		}
		elseif (strlen($this->gwc_variables['client']) <= 4) {
			if (strlen($this->gwc_variables['client']) < 4) {
				$this->warn[] = 'Improper Client Name';
			}
			elseif ($this->gwc_variables['version'] === false) {
				$this->warn[] = 'Version Number Required';
			}
		}
		elseif (strlen($this->gwc_variables['client']) > 20) {
			$this->warn[] = 'Improper Client Name';
		}
		if ($this->gwc_variables['net'] === false) {
			$this->gwc_variables['net'] = 'gnutella';
		}
		else {
			$this->spec = 2;
		}
		if ($this->gwc_variables['get']) {
			$this->spec = 2;
		}
		elseif ($this->gwc_variables['info']) {
			$this->spec = 2;
		}
		elseif ($this->gwc_variables['support']) {
			$this->spec = 2;
		}
		if ($this->gwc_variables['update']) {
			$this->spec = 2;
			if ($this->gwc_variables['ip'] === false && $this->gwc_variables['url'] === false) {
				$this->warn[] = 'Improper Update';
			}
		}
		elseif ($this->gwc_variables['cluster'] || $this->gwc_variables['x_leaves']) {
			$this->spec = 2;
			if (this->gwc_variables['ip'] === false && $this->gwc_variables['url'] === false) {
				$this->warn[] = 'Improper Request';
			}
		}
	}
}
$main = new gwc();
?>