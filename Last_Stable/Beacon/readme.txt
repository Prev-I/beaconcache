-----------------------------------
For first time Beacon Cache users:
-----------------------------------
----------------
Requirements:
----------------
1) A dedicated server with a good internet connection.
2) PHP 5 (or up?) series (Tested with 5.2.5).
3) No restrictions upon the PHP
	- Make sure it can use the fsockopen command!
	- Make sure it can read / write files to the server's directory.
----------------
Directions:
----------------
1) Go to setup/config/settings.php
	- Configure all the cache settings from there.
		- DDoS protection MAY severely hurt the number of updates...
		- Flood protection MAY limit some mainstream clients (Some clients were notorious for multiple connects :P).
		- Plus, don't forget to add your cache's full address :P	
2) Upload your cache.
3) Go to http://skulls.sourceforge.net/submit.php and put your cache's full address in. <- *********************************************
*(In later versions I will implement an auto-bootstrap to other caches).
-----------------------------------
To update Beacon Cache to a newer version:
-----------------------------------
1) Keep only the Gnutella and Gnutella2 folders with the folders and files inside them intact.
2) Copy over the newer folders and files in place of the deleted.
3) It's recommended TO delete the setup/config/ folder, because the settings file's variables may change.
	- So, just redo the settings file under setup/config/settings.php after completing the outdated folders write-over.
-----------------------------------
For all Beacon Cache users:
-----------------------------------
Last) Throw confetti in the air if successful! xD