-----------------------------------
For first time Beacon Cache users:
-----------------------------------
----------------
Requirements:
----------------
1) A dedicated server with a good internet connection.
2) PHP 5 (or up?) series (Tested with 5.2.6).
3) No restrictions upon the PHP
	- Use the precheck.php file (setup/precheck.php) to check your cache's runtime requirements!
	- Make sure it can use the fsockopen command!
		- An option was made for those without fsockopen.
	- Make sure it can read / write files to the server's Beacon Cache directory and subdirectories.
----------------
Directions:
----------------
1) Go to your cache's folder address(/Beacon) in your internet browser.
	- And type after it: installer.php
		- Configure your cache's options there.
		- Then DELETE the installer.php from your server's directory, so others can't access it.
1 Alternate) Go to setup/config/settings.php
	- Configure your cache's options there.
2) Go to any Beacon Cache and put your cache's full address(gwc.php) into the URL submit boxes (on the ?neturl=1 page)that apply. <- *******
- OR -
2 Alternate) Go to http://skulls.sourceforge.net/submit.php and put your cache's full address in (gwc.php). <- *******
----------------
Banning Clients:
----------------
1) If you want to edit the default banning of some clients.
	- edit: setup/config/ban_clients.php
	- Make sure you follow the patterns given.
	- If you DO NOT want the blocking, you can turn it off by running the installer (installer.php),
	or by editing the setup/config/settings.php file.
-----------------------------------
Adding a network not listed ('others'):
-----------------------------------
1) To add the name of a custom network you want to add to Beacon.
	- All you have to do is 'follow' the pattern given in setup/config/other_networks.php.
	- Then write the custom network(s) you want.
	- And enable 'other-networks' in the settings or online installer.
3) Make sure you erase the other name arrays given already as an example.
-----------------------------------
Custom IP & IP Range Banning:
-----------------------------------
1) To customize the IP and IP range banning:
	- All you have to do is 'follow' the patterns given in setup/config/ip_blocklist.php.
	- $ip_block_list[] for specific IPs.
	- $ip_block_list_vague[] for ranges.
	- Watch Out! Range setting can be tricky:
		- Make sure you put a dot (.) at the end of any range ban to prevent banning other ranges too!
			- Unless you're banning partial ranges (like 133.1, where you do want the 1XX banning).
			- e.x.: 188.12 - that will also ban the ranges 188.121, 188.122, 188.123............ get it? :)
-----------------------------------
To update Beacon Cache to a newer version:
-----------------------------------
1) Keep only the folders with the names of the enabled networks with the folders and files inside them intact.
2) Copy over the newer folders and files in place of the deleted.
3) It's recommended TO delete the setup/config/ folder, because the settings file's variables may change.
4) Redo your settings:
	- So, just redo the settings file under setup/config/settings.php after completing the outdated folders write-over.
	- Or re-run the installer.php file.
-----------------------------------
For all Beacon Cache users:
-----------------------------------
Last) Throw confetti in the air if successful! xD