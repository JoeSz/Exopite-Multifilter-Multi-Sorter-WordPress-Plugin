=== Exopite multifilter ===
Contributors: Joe Szalai
Donate link: https://www.joeszalai.org
Tags: multisort, sort, filter, miltiple filter, custom post type filter, AJAX infinite load, AJAX load more, AJAX pagination, AJAX search
Requires at least: 4.7.0
Tested up to: 5.5.1
Stable tag: 4.8.0
License: GPLv3 or later
License URI: http://www.gnu.org/licenses/gpl-3.0.html
Version: 20261218

AJAX sorter/filter any post types by multiple taxonomies and/or terms (like post by categories and/or tags).

== Description ==

IMPORTANT<br />
From version 20261209<br />
* Security update: clear the page cache after the update.
* Updates come from the GitHub releases now (https://github.com/JoeSz/Exopite-Multifilter-Multi-Sorter-WordPress-Plugin/releases). Install this version by hand once (replace the plugin folder), then WordPress shows new versions under Plugins > Updates.

From version 20180921<br />
* taxonomies_terms changed to include_taxonomies, select posts in taxonomies, terms are not allowed<br />
filter will be displayed default.
* Update URL changed, need to update manually once!

Exopite multifilter, mutlisortable, multi selectable, multi filterable sortable Wordpress Plugin

AJAX sorter/filter for any page or post types by multiple taxonomies or terms. <br />
(like post by categories/tags or any custom post type taxonomies like "portfolio-categories"). <br />
Plugin working with a basic Bootstrap 4 Flex grid. Only enqueued, if style with 'bootstrap' or 'bootstrap-4' slug not already enqueued.

* Working with any Themes and any post types.
* Multiple styles as normal, same height, masonry, timeline, gallery or carousel (slider).
* Single or multiple filter based on taxonomies and terms. Multi selectable.
* Search in pre-selected taxonomies and terms.
* Working via shortcode, can be used multiple times on a posts or pages (or any custom post types).
* AJAX pagination.
* AJAX infinite loading.
* AJAX read more loading.
* Update browser URL with infintie or read more loading based on page and scroll position.
* Store session (page number, selected filters and search). <br />
Useful if visitor is hit back or click on back button (if any) on the sinlge page/post.
* Bootstrap 4 Flex grid.
* JavaScript Hooks. <br />
https://github.com/carldanley/WP-JS-Hooks
* Translatable via po/mo files. Pot included.
* Multiple hover effects. <br />
https://tympanus.net/Development/HoverEffectIdeas/index.html <br />
https://tympanus.net/Development/HoverEffectIdeas/index2.html

== Usage ==
The plugin working via `[exopite-multifilter]` shortcodes, does not display any admin options. <br />
You can use multiple shortcodes on the same page/post. On posts with 'pretty' permalink, pagination not working well.

Examples:
* To display posts with a selected categories, eg.:
'[exopite-multifilter thumbnail-size-single-row="your-big-size" thumbnail-size-multi-row="your-small-size" posts_per_page="6" posts_per_row="3" effect="goliath" pagination="readmore" taxonomy_terms__in="category(cat1-slug, cat1-slug)"]'
* Custom post type, eg.:
'[exopite-multifilter post_type="exopite-portfolio" thumbnail-size-single-row="blog-list-full" thumbnail-size-multi-row="blog-list-multiple" taxonomies_terms="exopite-portfolio-category, exopite-portfolio-tag"]'
* '[exopite-multifilter thumbnail-size-single-row="blog-list-full" thumbnail-size-multi-row="blog-list-multiple"]'

== Note ==
With Lazy load the masonry-desandro type not working completly nice.

== Available options ==

* 'post_type'                   => ['post-type-slug'] as post type slug
* 'post_status'                 => ['post status'] comma separated list
* 'posts_per_page'              => ['number'] how many post per page per shortcode
* 'posts_per_row'               => ['1' - '4'] how many posts per row per shortcode
* 'display_title'               => ['true' or 'false'] display post title
* 'display_filter'              => ['true' or 'false'] display filter
* 'display_filter_title'        => ['true' or 'false'] display filter title
* 'blog_layout'                 => ['top', 'left', 'right', 'zigzag' or 'none']
* 'no-gap'                      => ['true' or 'false'] hide gap between post
* 'except_lenght'               => ['number'] the lenght of the exceprt by words, '0' means no exceprt
* 'except_more'                 => ['text'] excerpt more
* 'pagination'                  => ['pagination', 'readmore', 'infinite' or none] the type of the pagination
* 'multi_selectable'            => ['true' or 'false'] single or multiselect: true or false
* 'thumbnail-size-single-row'   => ['thumbnail-size-slug'] thumbnail size for single post per row
* 'thumbnail-size-multi-row'    => ['thumbnail-size-slug'] thumbnail size for multipe post per row
* 'include_taxonomies'          => ['category, post_tag' or 'post_tag' etc...] display selected taxonomies.
* 'taxonomy_terms__in'          => ['category(term1, terms2, ...)] display selected terms in taxonomy.
* 'in_all_taxnomies'            => ['true' or 'false'] If true, match all taxonomy queries (subtractive query), otherwise posts which match at least one taxonomy query (additive query) | true
* 'update_paged'                => ['true' or 'false'] Update page in browser URL bar on readmore and infinite loading based on viewport
* 'display_page_number'         => ['true' or 'false'] Show page number between loads in infinite and readmore
* 'paged'                       => ['number'], Set start page number if not already paged
* 'effect'                      => ['apollo', 'duke', 'goliath', 'julia', 'lexi', 'ming', 'steve' or none]
https://tympanus.net/Development/HoverEffectIdeas/index.html
https://tympanus.net/Development/HoverEffectIdeas/index2.html
* 'search'                      => ['search'] search in previously definied post type. If set, filter will be disabled.
* 'load_from_url'               => ['true of false'] if set, plugin load filters, pagination or search from URL. Will override localstorage. Set 'container_id' in shortcode is required to enable this option. Format need to be a JSON object, like: //www.site.com/?[...&]multifilter={"[container_id]":{"[taxonomies_terms_name]":{"[taxonomy1]":["subtaxonomy[,...]"],"[taxonomy2]":["subtaxonomy[,...]"]},"paged":[page_number],"search":"[search_for]"}}, the [container_id] is required
* 'store_session'               => ['true' or 'false'] Store current session (page, filters and search). Useful if visitor is hit back or click on back button.
* 'random'                      => ['true' or 'false'] randomize query (pagination, filters and search are off)
* 'order'                       => ['asc' or 'desc'] Designates the ascending or descending order of the 'orderby' parameter.
* 'orderby'                     => ['string' or 'string1|string2|...'] Sort retrieved posts by parameter. WordPress default is 'date (post_date)'.
* 'meta_key'                    => ['meta-key'] Custom Field Parameter
* 'display_metas'               => ['author', 'date', 'taxonomy', 'last-modified' or 'commentcount'] display meta on post item
* 'display_metas_taxonomies'    => only if display_metas has 'taxonomy', taxonomy name to display (eg. for posts: category, post_tag), string or comma separated list
* 'container_id'                => ['string'], Set wrapper/container id
* 'container_classes'           => ['string or a comma searated list'], Set wrapper/container class[es]
* 'style'                       => ['masonry', 'equal-height', carousel, timeline or empty], style
* 'masonry_type'                => ['waterfall-kudago', 'masonry-desandro'], type of masonry
* 'col_min_width'               => ['number'] in px, only for waterfall-kudago
* 'gallery_mode'                => ['true', 'false'] Galley mode. On thumbnail click, open images insted of post type single. Post without a thumbnail will be ignored.
* 'archive_mode'                => ['true', 'false'] Automatically deal with archives. Only for posts. (Random, search, filters and taxonomies_terms will be disabled)
* 'ajax_mode'                   => ['true', 'false'] Possibility to turn off AJAX loading. (Filters are off, no infinite or readmore pagination)
* 'target_override'             => ['true', 'false'] Override target location. Use <!-- exopite-multifilter-external-link: custom (absolute/relative) url --> or <!-- exopite-multifilter-internal-link: custom (absolute/relative) url --> from content instead of the 'the_perlamink', on 'gallery_mode' this won't change image url. Open exopite-multifilter-external-link in new tab and display taxonomies without links.
* 'post_in'                     => ['post_id,post_id,...'] use post ids. Specify posts to retrieve.
* 'post_not_in'                 => ['post_id,post_id,...'] use post ids. Specify post NOT to retrieve.
* 'date_from'                   => ['2001-12-31'] iso date. Specify date to retrieve post AFTER.
* 'date_to'                     => ['2002-12-31'] iso date. Specify date to retrieve post BEFORE.
* 'video'                       => ['meta_field_name'] get video url from video field name. Set poster to post thumbnail. If empty video url, post thumbnail will be displayed.
* 'video-args'                  => ['controls muted autoplay'] extra args to video tag.
* 'autoplay'                    => [true] carousel autoplay (only style="carousel")
* 'arrows'                      => [true] carousel display arrows (only style="carousel")
* 'autoplay_speed'              => [3000] carousel time to display each slide (only style="carousel")
* 'infinite'                    => [true] carousel infinite (loop) play (only style="carousel")
* 'speed'                       => [1000] carousel slide changing speed (only style="carousel")
* 'pause_on_hover'              => [true] carousel paise play on mouse hover (only style="carousel")
* 'dots'                        => [true] carousel display dots (only style="carousel")
* 'adaptive_height'             => [false] carousel adaptive height (only style="carousel")
* 'mobile_first'                => [false] carousel mobile first (only style="carousel")
* 'slides_per_row'              => [1] carousel slides per row (only style="carousel")
* 'slides_to_show'              => [1] carousel slides to show (only style="carousel")
* 'slides_to_scroll'            => [1] carousel to scroll per turn (only style="carousel")
* 'use_transform'               => [true] carousel use css transition (only style="carousel")
* 'meta_key'                    => ['meta-key'] custom field key.
* 'meta_value'                  => ['meta-value'] custom field value.
* 'timeline-sub-date'           => [string/html] content under the timline date.
* 'timeline-date-format'        => ['date-string' eg.: 'j. F Y'] date format, <b> tag allowed, uses date_i18n.
* 'timeline-sticky'             => ['true' or 'false'] make date sticky on scroll.

== Hooks (filters) ==

* exopite-multifilter-thumbnail-image-url
* exopite-multifilter-thumbnail-oembed-url
* exopite-multifilter-thumbnail-link-url
* exopite-multifilter-thumbnail-video_url
* exopite-multifilter-thumbnail-link-target
* exopite-multifilter-filter-taxonomy-name
* exopite-multifilter-article-thumbnail
* exopite-multifilter-article-link
* exopite-multifilter-article-link-target
* exopite-multifilter-article-wrapper-begin
* exopite-multifilter-article-wrapper-end

== Installation ==

1. Upload `exopite-multifilter` files to the `/wp-content/plugins/exopite-multifilter` directory

OR

1. Install plugin from WordPress repository (not yet)

2. Activate the plugin through the 'Plugins' menu in WordPress
3. Place [exopite-multifilter] shortcode to your content

Update: since 20261209 the plugin updates from its GitHub releases (Plugins > Updates). GitHub is asked at most every 48 hours, so a new release can take up to 48 hours to appear (to check at once: wp transient delete exopite_multifilter_github_release --network). By hand: download exopite-multifilter.zip from the latest release (https://github.com/JoeSz/Exopite-Multifilter-Multi-Sorter-WordPress-Plugin/releases), deactivate the plugin, replace the plugin folder, activate it again. Clear the page cache after an update.

Private repository: the plugin needs a GitHub token (fine-grained, "Contents: Read-only", for its repository). Enter it with the pencil in the plugin's row on the plugin list or under Settings > Exopite Updates (one token per plugin, stored encrypted, never shown again, only sent to api.github.com), or in wp-config.php: define( 'EXOPITE_GITHUB_TOKENS', array( 'owner/repository' => '...' ) ); (wins over a saved token; the key may also be the plugin folder name), or one token for all: define( 'EXOPITE_GITHUB_TOKEN', '...' );. The plugin list shows the state in the plugin's row; if a token is missing or does not work (expired, wrong, no access), a notice is shown on the dashboard, the plugin list and the update page (it can be hidden for good, the plugin list row stays). The results of the last checks are also stored in the site option exopite_github_update_status (no tokens) for site monitors.

Creating the token on GitHub (needed only while the repository is private):

1. Settings > Developer settings > Personal access tokens > Fine-grained tokens > Generate new token, direct link: https://github.com/settings/personal-access-tokens/new
2. Token name: e.g. Exopite Updates. Expiration: as you like; GitHub sends an e-mail before it expires, then use "Regenerate token" and enter the new value on the sites.
3. Resource owner: JoeSz (the owner of the repository).
4. Repository access: "Only select repositories" and choose Exopite-Multifilter-Multi-Sorter-WordPress-Plugin (more repositories can be added later with "Edit", the token value stays the same).
5. Permissions > Repository permissions > Contents: Read-only ("Metadata: Read-only" is added by itself). Nothing else.
6. "Generate token" and copy it at once: GitHub shows it only once (it starts with github_pat_).
7. Enter it on the site (see above). Your tokens: https://github.com/settings/personal-access-tokens

== Screenshots ==

1. Multiple taxomonies as filter, pagination, thumbnail only and apollo hover effect.
2. Multiple taxomonies as filter, read more loading, thumbnail with title and ming effect.
2. Multiple taxomonies as filter selected, thumbnail with title and ming effect.

== Upgrade Notice ==
= 20261209 =
Security update, clear the page cache after the update. Updates come from GitHub now: install this version by hand once.

= 20180921 =
Taxonomies_terms changed  to include_taxonomies, (select posts in taxonomies) terms are not allowed, filter displayed by default!

== Changelog ==

= 20261218 - 2026-12-18 =
* Change: quieter GitHub token notice: one short line in the plugin row (details in the tooltip), the warning shows only on the plugin list and the update page

= 20261209 - 2026-12-09 =
* New: GitHub token for private repositories (Settings > Exopite Updates or EXOPITE_GITHUB_TOKEN in wp-config.php), one token per plugin (pencil on the plugin list), stored encrypted; notice if a token is missing or does not work
* Security: the AJAX request could change every setting of the shortcode, so anybody could request drafts, private, scheduled or trashed posts of any post type. The shortcode now signs its settings; the AJAX request may only change the page, the selected filters and the search. Clear the page cache after the update.
* Fixed: PHP 8 deprecation "Optional parameter declared before required parameter" in get_thumbnail()
* Security: list drafts, pending, scheduled and trashed posts only for users who may edit the posts of others (also with post_status="any"); private posts only for users who may read them (before, the post_status setting showed them to every visitor).
* Security: video-args keeps only known video attributes (controls, autoplay, loop, muted, playsinline, preload, width, height, controlslist ...); event handlers are dropped.
* Security: escape the timeline sub date meta value, the links (also the links from the exopite-multifilter-*-link comments; a relative link there, e.g. kontakt.html, is relative to the site URL) and the video poster URL.
* Security: password protected posts do not show their video, oEmbed and full size image (gallery mode) anymore.
* Security: the AJAX request may select terms only in the taxonomies of the filter, the taxonomy_terms__in limit always applies; page and search are checked.
* Changed: updates come from the GitHub releases now (Plugins > Updates, checked at most every 48 hours). The old update checker (plugin-update-checker 4.x, outdated, deprecation notices on PHP 8.4) and the private update server were removed.

= 20261120 - 2026-11-20 =
* Update: slick carousel 1.8.1 to 2.0.1 (jQuery 4 compatible, RTL and centerMode fixes, woff2 font)
* Change: the carousel start code was inside the bundled slick.js, now in js/exopite-multifilter-slick.(dev|min).js, so slick stays unchanged; slidesToShow / slidesToScroll / slidesPerRow below 1 fall back to 1 (instead of the infinite loop guard patched into slick)

= 20201020 - 2020-10-20 =
* Fixed: Uncaught ReferenceError: changeBrowserUrl is not defined
* Fixed: Uncaught ReferenceError: isElementInViewport is not defined

= 20190711 - 2019-07-11 =
* Added: Post status

= 20190129 - 2019-01-29 =
* Added: display filter title.
* Added hooks (filters):
	exopite-multifilter-thumbnail-image-url
	exopite-multifilter-thumbnail-oembed-url
	exopite-multifilter-thumbnail-link-url
	exopite-multifilter-thumbnail-video_url
	exopite-multifilter-thumbnail-link-target
	exopite-multifilter-filter-taxonomy-name
	exopite-multifilter-article-thumbnail
	exopite-multifilter-article-link
	exopite-multifilter-article-link-target
	exopite-multifilter-article-wrapper-begin
	exopite-multifilter-article-wrapper-end

= 20180993 - 2018-09-29 =
* Added: oembed as thumbnail from post meta.
* Added: sticky date and subtitle for timeline.

= 20180923 - 2018-09-23 =
* Added: timeline style.

= 20180921 - 2018-09-21 =
* Added: taxonomy_terms__in, select posts only in selected terms in taxonomy
* Changed: IMPORTANT: taxonomies_terms to include_taxonomies, select posts in taxonomies, terms are not allowed


= 20180718 - 2018-07-18 =
* Fixed: PHP v7: string "true" || "false" is evaluated to TRUE everytime, thanks for Fires04 (GitHub)

= 20180712 - 2018-07-12 =
* Fixed: Plugin won't load (Fatal error), thanks for 0x4d0x44 (GitHub)

= 20180509 - 2018-05-09 =
* Improvement: First display meta then title
* Fixed: Do not display meta list if empty

= 20180223 - 2018-02-23 =
* Added: order, orderby and meta_key
* Fixed: Slick carousel JavaScript type juggling

= 20180218 - 2018-02-18 =
* Fixed: some error for slider

= 20180216 - 2018-02-16 =
* Fixed: remove widget to avoid actiovation error

= 20180123 - 2018-01-23 =
* Added: meta_key and meta_value

= 20180121 - 2018-01-21 =
* Added: carousel mode
* Added: date query (from date and/or to date)

= 20180106 - 2018-01-06 =
* Added: post_in and post_not_in

= 20171204 - 2017-12-04 =
* Added: Target override. Override target location. Use <!-- exopite-multifilter-internal-link: link or image -->  from content instead of the 'the_perlamink'.
* Added: On <!-- exopite-multifilter-external-link: link or image --> open in new tab and taxonomies displayed without links.

= 20171101 - 2017-11-01 =
* Added: Target override. Override target location. Use <!-- exopite-multifilter-external-link: link or image -->  from content instead of the 'the_perlamink'.

= 20171015 - 2017-10-15 =
* Added: Archive mode. Automatically deal with archives.

= 20171009 - 2017-10-09 =
* Added: Galley mode. On thumbnail click, open images insted of post/page. It will not display post/pages/etc... without a thumbnail.

= 20171008 - 2017-10-08 =
* Added: masonry style options.

= 20171005 - 2017-10-05 =
* Improvement: equal-height for columns (flex)
* Improvement: enqueue scripts and styles only if shortcode present (enqueue both in footer)

= 20171004 - 2017-10-04 =
* Added: style options for equal-height.
* Improvement: load plugin scripts and styles only if shortcode present

= 20171003 - 2017-10-03 =
* Added: can load filter, pagination or search from URL.
* Added: container_id option to set wrapper/container id.
* Added: container_classes option to set wrapper/container class/es.

= 20170930 - 2017-09-30 =
* Fixed: some effects css didn't showed up property
* Improvement: "display_pagination" is moved to pagination: none

= 20170923 - 2017-09-23 =
* Added: placeholder image if thumbnail does not exist

= 1.0.4 - 2017-07-18 =
* Added: options to choose between additive and subtractive query.
* Added: options to randomize query.
* Added: options to display meta.
* Added: AJAX nonce.

= 1.0.3 - 2017-03-21 =
* Added: update function (for private hosting). <br />
This will be removed if plugin is submitted to WordPress repository.
https://github.com/YahnisElsts/wp-update-server


= 1.0.2 - 2017-03-05 =
* Improvement: Automatic script and style versioning for local css and js files based on file time.
https://www.doitwithwp.com/enqueue-scripts-styles-automatic-versioning/

= 1.0.1 - 2017-03-04 =
* Added: restore previous session (localstorage).
* Added: more filters.

= 1.0 =
* Initial release.
