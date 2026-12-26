# BtW Importer

**BtW Importer** migrates your Blogger/Blogspot content to WordPress with a single click using your `.atom` file.

A powerful yet simple migration tool, BtW Importer helps you seamlessly transfer posts, images, and formatting from Blogger (Blogspot) to WordPress. Whether you're a casual blogger or managing a large archive, this plugin handles the complex parts so you don’t have to.


## Changelog
### 4.3.4
- Updated: GitHub updater now using v6 of `Plugin Update Checker` instead of v5. The updater also moved to a separate files.
- Compatibility: Checked with WordPress 7.2.x.
- Added: Option to keep the uploaded `.atom` or `.xml` export file after import. The file is now deleted by default when the import completes.
- Fixed: Prevented repeated batch requests from processing posts again after an import has completed.
- Fixed: Added missing translator comment for a plural string with placeholders.

### 4.3.3
- Changed: Now you can delete single redirect URL instead purging all redirect url at once.
- Fixed: Redirect loop when the old permalink and new permalink are exact match. Credit: [Alessandro Aili](https://www.alessandroaili.it/blog/wordpress/migrare-da-blogger-a-wordpress/)
- Improved: Aligned importer button icons with their labels.


### 4.3.2
- Changed: License from MIT to GPLv3.
- Compatibility: Checked with WordPress 7.1.2.
- Fixed: Preserved external image links during import while localizing Blogger-hosted image links. Credit: [WordPress.org support issue](https://wordpress.org/support/topic/issue-with-image-links-and-multiple-images-when-importing-blogger-atom-feed/)
- Improved: Aligned importer button icons with their labels.

### 4.3.1
- Fixed: `WP_Scripts::localize` notice by passing localization data as an array.
- Added: Import success popup with a local Lottie celebration animation.
- Fixed: Replaced discouraged native `parse_url()` usage with `wp_parse_url()`.
- Fixed: Some inconsistant icon color.

### 4.3.0
- Added: Optional conversion from imported Blogger HTML to WordPress block markup.
- Added: Collapsible Advanced Options panel in the importer UI.
- Improved: Advanced importer options layout and icon color consistency.

### 4.2.1
- Minor improvements
- Compability update for WordPress 7.0

### 4.2.0
- Added: Author selection for imported posts (choose specific user or original Blogger author)
- Added: Dedicated AJAX endpoint for reliable user fetching (bypasses browser cache issues)

### 4.1.0
- Added: Batch processing with 4 speed options
- Added: Support for modern Blogger image URLs without file extensions
- Added: Automatic image format detection using MIME type
- Added: Image format preservation (PNG, GIF, WEBP, BMP keep original format)
- Fixed: Image URLs in posts now correctly replaced with local WordPress URLs
- Fixed: Images without extensions not downloading
- Fixed: Long filename handling (100+ characters now use short hash)
- Fixed: TIFF images auto-converted to JPG for browser compatibility
- Improved: Caching system to prevent re-downloading same images
- Improved: Better error handling for expired Blogger URLs
- Note: Batch size `Fastest` only recommended for VPS/dedicated servers

### 4.0.0
- Add multi-step import UI with visual step indicator (Upload → Extract → Import)
- Add steps pagination behavior
- Add modern styling for import controls (Start, Pause, Resume, Cancel buttons)
- Add stats display with card layout (Total Items, Posts, Pages)
- Add scrollable import log and auto-scroll
- Add timer pause/resume, elapsed time pauses when import is paused
- Now `.atom` file temporary stored in `wp-content/uploads/btw-importer-temp/`. Auto deleted after import finished
- Disable/enable button states based on import status
- Using batch delay system to imporve Nginx-based server performance
- Batch delay 50ms for faster imports
- Remove import overlay completely
- UI improvements

### 3.0.0 
- Compability test with WordPress 6.9
- Add styling on Importer and Redirect Log page
- Add legacy image URL (now support more image format and URL type)
- Add `wp_safe_redirect` in redirect for better security
- Security update based on WordPress 6.9 and PCP 1.7.0

### 2.2.0 
- Fix HTML content on pages not imported

### 2.1.4
- Fix post type: `page` redirect not working properly
- Auto hide overlay on fail, error, or stopped import

### 2.1.3
- Security improvement to comply with wordpress standard
- Performance optimization

### 2.1.2
- Skip comment so the comment not imported instead imported as post

### 2.1.1
- Fix updater not working when your plugin folder isn't using `btw-importer`. Usually when you download the plugin from github, the folder will be `btw-updater-x.x`

### 2.1.0
- Fix draft and deleted content on .atom imported as published in WordPress

### 2.0.0
🔥 Major Update 🔥
- Add notice before you start importing (required)
- Add warning on leaving, reloading, or closing page during import to avoid accidentaly stop the process
- Add redirect log page to check list of redirection has beed made, also option to clear redirection logs
- Add 301 redirect from blogspot permalink to new wordpress URL to keep your SEO (only for post with `/YYYY/MM/slug.html` format). Only work if your previous blogspot using same Domain Name
- Posts or Pages date now sync as date in the .atom file (eg. your blogspot post published on 2022/02/02, then the post in wordpress also 2022/02/02)
- Categories added or use existing category based on .atom file
- Only blogspot/google images downloaded, others external (saving your hosting storage, especially if you use external CDN)
- Only download originial size images (avoid duplicated)

### 1.1.1
- Add Updater, so you won't miss an update
- Fix embed content or iframe not imported

### 1.1.0
- Fix Pages imported as Posts. Should now correctly import pages as WordPress Pages

### 1.0.0
- Initial release  
- Replaced `parse_url()` with `wp_parse_url()`  
- Used `wp_delete_file()` instead of `unlink()`  
- Sanitized input using `wp_unslash()`  
- Sanitized content with `wp_kses_post()`
