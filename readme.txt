=== [Beta] BtW Importer - Free Blogger/Blogspot Migration ===
Contributors: silversh  
Tags: blogger, blogspot, blogger importer, blogspot importer, import blogspot  
Requires at least: 6.8.0  
Tested up to: 7.2  
Stable tag: 4.3.4  
Requires PHP: 8.1  
License: GPLv3  
License URI: https://www.gnu.org/licenses/gpl-3.0.html  

Import your Blogger .atom file from Google Takeout and migrate to WordPress, free and automatic.

== Description ==
BtW Importer is a powerful yet simple migration tool that helps you seamlessly transfer your content from Blogger (Blogspot) to WordPress with minimal effort. Whether you're a casual blogger or managing a large archive, this plugin handles the complex parts so you don’t have to.

With just 3 steps, BtW Importer lets you upload your .atom file from Google Takeout and automatically imports your posts—images, links, formatting, and more. It also enhances your content by downloading embedded images, replacing Blogger URLs with WordPress-friendly links, and setting featured images based on the first image in each post. Plus, you’ll get real-time progress feedback so you can watch the migration unfold with confidence.

Designed to be fast, reliable, and compatible with WordPress 6.9+, this plugin streamlines the process and saves you hours of manual work.

Notice: Nginx-based server maybe slower when importing content than Apache or Litespeed. If you're using Nginx-based server, it's recommended to import blogspot content in wordpress localhost, then upload to hosting or server.

== Features ==

* Scans and downloads embedded images  
* Replaces outdated Blogger URLs with WordPress-friendly links  
* Sets featured images using the first image in each post  
* Displays real-time progress during import  
* Supports image formats: `jpg, jpeg, png, gif, webp, bmp, svg, tiff, avif, ico`. Undownloaded images and videos still embedded, but with external files.  
* Support legacy image download (for content older than 2008)
* Import content based on post type  
* Keep external embedded content  
* Posts or Pages date sync as date in the .atom file (e.g. your Blogspot post published on 2022/02/02, then the post in WordPress also 2022/02/02)  
* Categories added or use existing category based on .atom file  
* Only Blogspot/Google images downloaded, others external (saving your hosting storage, especially if you use external CDN)  
* Only download original size images (avoid duplicated)  
* Automatically add 301 redirect from Blogspot permalink to new WordPress URL to keep your SEO (only for post with `/YYYY/MM/slug.html` format)  
* Redirect log page to check list of redirection has been made, also option to delete selected redirections or clear all redirection logs
* Optional conversion from imported Blogger HTML to WordPress block markup

== Note ==
Make sure to check your content after you import contents. Also, this plugin doesn't overwrite current post or pages, so if you've imported posts or pages and want to import again, kindly delete the previous imported posts, pages, and images.


== Usage ==

1. Download your `.atom` file:  
   Blogger → Settings → Back Up → Download → redirects to Google Takeout  
2. Open the BtW Importer menu in WordPress  
3. Read and check the agreement
3. Upload the `.atom` file from your local storage  
4. Extract the atom file in second step
5. Start the migration  
5. Monitor the live progress  
6. Done! Your Blogger content is now in WordPress

== Requirements ==
* PHP 8.1 or later  
* cURL PHP Extension  
* `SimpleXML` PHP Extension
* `allow_url_fopen` enabled  
* Writable `wp-content/uploads` folder (default setting already meets this)

== Installation ==
1. Upload the plugin files to `/wp-content/plugins/btw-importer`, or install via the WordPress plugin screen directly.  
2. Activate the plugin via the **Plugins** screen in WordPress.  
3. Open the **BtW Importer** menu from your dashboard.

== Screenshots ==
1. Preview of the import process interface

== Changelog ==

= 4.3.4 =
* Updated: GitHub updater now uses v6 of `Plugin Update Checker` instead of v5. The updater has also been moved to separate files.
* Compatibility: Checked with WordPress 7.2.x.
* Added: Option to keep the uploaded `.atom` or `.xml` export file after import. By default, the file is now deleted when the import completes.
* Fixed: Prevented repeated batch requests from processing posts again after an import has completed.
* Fixed: Added missing translator comment for a plural string with placeholders.

= 4.3.3 =
* Changed: Now you can delete single redirect URL instead purging all redirect url at once.
* Fixed: Redirect loop when the old permalink and new permalink are exact match. Credit: https://www.alessandroaili.it/blog/wordpress/migrare-da-blogger-a-wordpress/
* Improved: Aligned importer button icons with their labels.

= 4.3.2 =
* Changed: License from MIT to GPLv3.
* Compatibility: Checked with WordPress 7.1.2.
* Fixed: Preserved external image links during import while localizing Blogger-hosted image links. Credit: https://wordpress.org/support/topic/issue-with-image-links-and-multiple-images-when-importing-blogger-atom-feed/
* Improved: Aligned importer button icons with their labels.

= 4.3.1 =
* Fixed: `WP_Scripts::localize` notice by passing localization data as an array.
* Added: Import success popup with a local Lottie celebration animation.
* Fixed: Replaced discouraged native `parse_url()` usage with `wp_parse_url()`.
* Fixed: Some inconsistant icon color.

= 4.3.0 =
* Added: Optional conversion from imported Blogger HTML to WordPress block markup.
* Added: Collapsible Advanced Options panel in the importer UI.
* Improved: Advanced importer options layout and icon color consistency.

= 4.2.1 =
* Minor improvements
* Compability update for WordPress 7.0

= 4.2.0 =
* Added: Author selection for imported posts (choose specific user or original Blogger author)
* Added: Dedicated AJAX endpoint for reliable user fetching (bypasses browser cache issues)

= 4.1.0 =
* Added: Batch processing with 4 speed options
* Added: Support for modern Blogger image URLs without file extensions
* Added: Automatic image format detection using MIME type
* Added: Image format preservation (PNG, GIF, WEBP, BMP keep original format)
* Fixed: Image URLs in posts now correctly replaced with local WordPress URLs
* Fixed: Images without extensions not downloading
* Fixed: Long filename handling (100+ characters now use short hash)
* Fixed: TIFF images auto-converted to JPG for browser compatibility
* Improved: Caching system to prevent re-downloading same images
* Improved: Better error handling for expired Blogger URLs
* Note: Batch size `Fastest` only recommended for VPS/dedicated servers

= 4.0.0 =
* Add multi-step import UI with visual step indicator (Upload → Extract → Import)
* Add steps pagination behavior
* Add modern styling for import controls (Start, Pause, Resume, Cancel buttons)
* Add stats display with card layout (Total Items, Posts, Pages)
* Add scrollable import log and auto-scroll
* Add timer pause/resume, elapsed time pauses when import is paused
* Now `.atom` file temporary stored in `wp-content/uploads/btw-importer-temp/`. Auto deleted after import finished
* Disable/enable button states based on import status
* Using batch delay system to imporve Nginx-based server performance
* Batch delay 50ms for faster imports
* Remove import overlay completely
* UI improvements

= 3.0.0 =
* Compability test with WordPress 6.9
* Add styling on Importer and Redirect Log page
* Add legacy image URL (now support more image format and URL type)
* Add `wp_safe_redirect` in redirect for better security
* Security update based on WordPress 6.9 and PCP 1.7.0

= 2.2.0 =
* Fix HTML content on pages not imported

= 2.1.4 =
* Fix post type: `page` redirect not working properly
* Auto hide overlay on fail, error, or stopped import

= 2.1.3 =
* Security improvement to comply with wordpress standard
* Performance optimization

= 2.1.2 =
* Skip comment so the comment not imported instead imported as post

= 2.1.1 =
* Fix updater not working when your plugin folder isn't using `btw-importer`. Usually when you download the plugin from github, the folder will be `btw-updater-x.x`

= 2.1.0 =
* Fix draft and deleted content on .atom imported as published in WordPress

= 2.0.0 =
🔥 Major Update 🔥 

* Add notice before you start importing (required)  
* Add warning on leaving, reloading, or closing page during import to avoid accidentally stopping the process  
* Add redirect log page to check list of redirection has been made, also option to clear redirection logs  
* Add 301 redirect from Blogspot permalink to new WordPress URL to keep your SEO (only for post with `/YYYY/MM/slug.html` format). Only works if your previous Blogspot used the same Domain Name  
* Posts or Pages date now sync as date in the .atom file (e.g. your Blogspot post published on 2022/02/02, then the post in WordPress also 2022/02/02)  
* Categories added or use existing category based on .atom file  
* Only Blogspot/Google images downloaded, others external (saving your hosting storage, especially if you use external CDN)  
* Only download original size images (avoid duplicated)

= 1.1.1 =
* Add Updater, so you won't miss an update
* Fix embed content or iframe not imported

= 1.1.0 =
* Fix Pages imported as Posts. Should now correctly import pages as WordPress Pages

= 1.0.0 =
* Initial release  
* Replaced `parse_url()` with `wp_parse_url()`  
* Used `wp_delete_file()` instead of `unlink()`  
* Sanitized input using `wp_unslash()`  
* Sanitized content with `wp_kses_post()`

== Upgrade Notice ==
= 4.3.4 =
 Please check the changelog tab to check what's new.
