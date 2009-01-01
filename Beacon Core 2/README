--------------------------------------
Beacon Cache (Core 2)
--------------------------------------
How to Install / Configure automatically
	- Open installer.php in your web browser
		- Make sure you have part.txt for the initial install!
		- gwc.php will be created and will be the web application's file.
		- Delete installer.php when you're done, as it's not needed anymore after the install.
--------------------------------------
How To Configure manually at install / after install:
	- You must configure the settings within the gwc.php file
		- within the settings class
--------------------------------------
WARNING: Make sure the part.txt file has been deleted after configuring / installing!
--------------------------------------
---Important!---
You need to seed your cache to other caches available for it to be known!
	- Seed your cache and other caches with your cache's URL by using the URL submits.
		- Submit by opening Beacon Cache, clicking on a network name, then submitting another cache's URL by the URL submission on the bottom.
--------------------------------------
List Of The Settings:
	STORAGE
		- What storage method should be used?
		- only 'flat' is supported for now.
		- format: text
	FOLDER
		- Folder name for the GWC data.
		- format: text
	DBA_ADDRESS
		- SQL server address.
		- format: text
	DBA_USERNAME
		- SQL server username.
		- format: text
	DBA_PASSWORD
		- SQL server password.
		- format: text
	DBA_NAME
		- SQL server database for Beacon.
		- format: text
	CACHE_ADDRESS
		- If included, this address will be enforced.
		- Makes sure that there are entries to the GWC through one address.
		- format: text
	HOSTS_IN
		- How many hosts to store.
		- format: integer (number)
	HOSTS_OUT
		- How many hosts to output.
		- format: integer (number)
	URLS_IN
		- How many URLs to store.
		- format: integer (number)
	URLS_OUT
		- How many URLs to output.
		- format: integer (number)
	BANNED_URLS_IN
		- How many temp. banned URLs to keep track of per network.
		- format: integer (number)
	SHUFFLE_HOSTS
		- Shall the cache shuffle hosts on output?
		- format: true / false
	SHUFFLE_URLS
		- Shall the cache shuffle URLs on output?
		- format: true / false
	EXPIRE_HOSTS
		- At how many hours shall a host expire?
		- It also is the minimum update time allowed for a host.
		- format: integer (number)
	EXPIRE_URLS
		- At how many hours shall a URL expire?
		- format: integer (number)
	EXPIRE_BANNED_URLS
		- At how many hours shall a temp. banned URL expire?
		- format: integer (number)
	ENABLE_V1
		- Shall the cache accept GWC specification 1 requests?
		- format: true / false
	ENABLE_V2
		- Shall the cache accept GWC specification 2 requests?
		- format: true / false
	DEFAULT_NET
		- The defaulting network of this cache.
			- The network of specification 1.
			- The network of specification 2 when no network is present.
		- format: text
	FSOCKOPEN
		- Can this cache use sockets?
		- format: true / false
	IP_ALT_CACHES
		- Shall this cache accept IP addresses as URLs?
		- format: true / false
	NON_HTTP
		- Can this cache connect on ports other than port 80 for sockets?
		- format: true / false
	RETRY_URLS
		- Can the cache retry expired URLs?
		- format: true / false
	RETRY_BAD_URLS
		- Can the cache retry expired bad URLs?
		- format: true / false
	TIMEOUT
		- Timeout for the sockets.
		- format: integer (number)
	WEB_FRONT
		- Shall a web front be displayed?
		- format: true / false
	BLOCK_NO_USER_AGENT
		- Shall the cache block clients with no user agent header from updating an IP?
		- format: true / false
	WEBFRONT_URL_ADDS
		- Shall the cache accept URL adds through the web front?
		- format: true / false
	ENABLE_STATS
		- Shall the cache keep track of statistics?
		- format: true / false
	STATS_THROTTLE
		- How many clients shall be kept track of at any one time in the stats?
		- format: integer (number)
	ADD_URL_TO_SHAREAZA
		- This adds the extra link to each URL to let the user have the URL auto-entered into Shareaza.
		- format: true / false
	UPDATE_SELF_TO_REMOTE
		- Shall the cache update self-url to other GWCs?
		- format: true / false
	LOG_UPDATE_WARNINGS
		- Shall the cache log update warnings generated in the update class?
		- format: true / false
	LOG_BAN_WARNINGS
		- Shall the cache log ban warnings generated in the client check class?
		- format: true / false
	LOG_SPLIT_SIZE
		- The size of a log file in bytes at which a new one is generated.
		- format: integer (number)
		- size in bytes
	NETWORKS
		- List of allowed networks.
		- format: array (comma separated)
	BANNED
		- Banned IPs and IP ranges.
		- format: array (comma separated)
	VENDOR_CODE_BAN
		- Banned vendor codes.
		- format: array (comma separated)
	BANNED_URLS
		- Used to ban bad URLs on a permanent basis...
		- format: array (comma separated)
	USER_AGENT_BAN
		- Banned user-agent headers.
		- format: array (comma separated)
	BROWSER_DETECT
		- User-agent matchings for browser detection.
		- Used to prevent IP updates through Internet browsers.
		- format: array (comma separated)
	NET_SPEC1
		- Used to isolate certain specification 1 clients to prevent network leakage.
		- format: array (comma separated)
			- Use this format: Client+Version=>Network
				- ex: 'MUTE'=>'mute','CRAP3.3'=>'crapnet'
	BAN_GDNA_CLONES
		- To block specific vendor codes that use the GDNA specific user-agent.
		- format: array (comma separated)
	IP_EXCEPTION
		- Which networks shall submitted IP addresses be ignored and replaced by server-detected IP addresses?
		- format: array (comma separated)