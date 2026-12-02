=== Pay For Post with WooCommerce ===
Contributors: mattpramschufer, freemius
Tags: woocommerce, paywall, pay for post, sell content, restrict content
Donate link: https://www.paypal.com/cgi-bin/webscr?cmd=_donations&business=mattpram%40gmail%2ecom
Requires at least: 6.6
Requires PHP: 7.4
Tested up to: 7.2
Stable tag: 3.4.1
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Sell access to posts, pages and custom post types through WooCommerce. Customers buy a product, and the content it protects unlocks for them.

== Description ==

Pay For Post with WooCommerce puts a paywall on any post, page or custom post type and sells access to it as a WooCommerce product.

You choose the products that unlock a post. Visitors who have not bought one see your paywall message and the product, with its add-to-cart button, in place of the content. Customers who have bought one see the post. The sale is an ordinary WooCommerce order, so it works with the payment gateways, taxes, coupons and emails your store already uses.

**This page is for the free version**, which sells permanent access to whole posts. Everything under "In the Premium version" below, and every screenshot labelled Premium, needs the paid version.

= How it works =

1. Create a product in WooCommerce.
2. Open the post or page you want to sell.
3. In the **Pay For Post** panel, choose the product and save.

One product can unlock many posts, and a post can be unlocked by any one of several products.

= In the free version =

* Protect posts, pages and custom post types with one or more WooCommerce products
* Sell a single post, or a whole set of posts with one product
* One paywall message for the whole site, with a live preview, and any WooCommerce shortcode in it
* A panel in the block editor sidebar, and a box in the classic editor
* **Check a customer**: enter a customer's email and a page to see whether they have access, and why. It runs the real paywall as that customer, so the answer is the one they get.
* Protected content stays behind the paywall in archives, search results, feeds and the REST API
* Turn comments off on protected posts
* Choose whether administrators see protected posts or the paywall
* List a customer's content anywhere with the `[woocommerce-payperpost]` shortcode
* Template functions for themes that do not use `the_content()`
* Documentation inside the plugin, under **Pay For Post > Need Help > Docs**
* Works with WooCommerce High-Performance Order Storage and with multisite

= In the Premium version =

* **Free at first**: a post is free for a set time after it is published, then the paywall appears
* **Limited views**: each purchase allows a set number of views
* **Time limited**: each purchase gives access for a set time
* Show customers the views or time they have left
* A different paywall message for each post
* Protect part of a post with the `[wc-pay-for-post-inline]` shortcode
* A **Purchased Content** tab in WooCommerce My Account
* Links to the unlocked content on the order confirmation, in order emails and in My Account
* A **Protected Content** screen: every protected post, what unlocks it, and who bought it
* WooCommerce Subscriptions, including the subscription plans added in 9.0
* WooCommerce Memberships and Paid Memberships Pro
* Elementor: protect individual elements of a page
* Polylang
* A list on each product page of what the product unlocks
* Lock icons beside protected titles, roles that skip the paywall, and comments for customers only
* Priority support, and a 7-day trial

Compare the two versions at [pramadillo.com/plugins/woocommerce-pay-per-post](https://pramadillo.com/plugins/woocommerce-pay-per-post/).

= Requirements =

* WordPress 6.6 or later
* WooCommerce 6.9 or later (tested up to 11.3)
* PHP 7.4 or later
* **Guest checkout turned off.** Access belongs to a customer account, so every buyer needs one.

= Shortcodes =

`[woocommerce-payperpost template='purchased']`
A list of the posts the logged-in customer has bought. The other templates are `has_access` (posts they can open now), `remaining` (posts they cannot open yet) and `all` (every protected post, marked locked or unlocked).

Every shortcode and attribute is in the Shortcodes reference, under **Pay For Post > Need Help > Docs**.

= Template functions =

The plugin works with any theme that prints post content with WordPress's `the_content()`. For a theme or page builder that does not, use these in your templates.

`Woocommerce_Pay_Per_Post_Helper::has_access()`
Whether the current visitor may see the post. Returns true or false.

`Woocommerce_Pay_Per_Post_Helper::get_no_access_content()`
The paywall for the current post.

The Template functions reference in the plugin's docs has the full list and an example.

= Demo =

There is a front-end demo at [demo.pramadillo.com](https://demo.pramadillo.com). To see the admin side, ask for a Plugin Admin Demo at [pramadillo.com/support](https://pramadillo.com/support).

== Installation ==

1. In wp-admin, go to **Plugins > Add New Plugin** and search for "Pay For Post with WooCommerce". Click **Install Now**, then **Activate**. WooCommerce must already be active.
2. Go to **WooCommerce > Settings > Accounts & Privacy** and turn guest checkout off, so that every buyer has an account.
3. Go to **Pay For Post > Settings** and review the paywall message.
4. Edit a post or page, choose a product in the **Pay For Post** panel, and save.

The step-by-step guide, "Protect your first post in five minutes", is in the plugin under **Pay For Post > Need Help > Docs**.

== Frequently Asked Questions ==

= Do customers need an account? =

Yes. Access belongs to a WordPress user account, so turn guest checkout off under **WooCommerce > Settings > Accounts & Privacy**. A customer who checks out as a guest has no account to log in to, and cannot see what they paid for.

= Can I protect pages and custom post types? =

Yes. Posts and pages are on by default. Add custom post types under **Pay For Post > Settings > Editor**.

= Can one product unlock many posts? Can a post have several products? =

Yes to both. Choose the same product on each post to sell them as a set. Choose several products on one post, and buying any one of them unlocks it.

= A customer paid but still sees the paywall. What do I check? =

Go to **Pay For Post > Need Help > Check a customer** and enter their email and the page. It runs the real paywall as that customer and tells you why they were let in or kept out. The usual reasons are an order that is still On hold or Pending payment, and an order placed as a guest.

= Why do I see the paywall when I am the administrator? =

Administrators see what customers see, so that you can check your own paywall. To read every protected post without buying it, turn on **Administrators see everything** under **Pay For Post > Settings > Access**.

= How do customers get back to what they bought? =

Put `[woocommerce-payperpost template='purchased']` on a page, for example "My content", and link to it from your menu. The Premium version adds a Purchased Content tab to WooCommerce My Account, and links to the content on the order confirmation and in order emails.

= Can I see who bought a post? =

In the free version, go to **WooCommerce > Orders** and search for the product's name to list the orders that contain it. The Premium version adds a Protected Content screen that lists each protected post with its buyers.

= What is the difference between the free and Premium versions? =

The free version sells permanent access to whole posts. Premium adds time limits, view limits and delayed paywalls, protection for part of a post, a paywall message for each post, the My Account tab and order links, the Protected Content screen, and the WooCommerce Subscriptions, WooCommerce Memberships, Paid Memberships Pro, Elementor and Polylang integrations.

= Does this work with WooCommerce Subscriptions 9.0 subscription plans? =

Yes, in the premium version. WooCommerce Subscriptions 9.0 added subscription plans, which let any product be sold one-time, on a subscription, or both. Pay For Post decides by how the customer bought it. A customer who bought the product one-time has access permanently, like any ordinary purchase. A customer who bought it on a plan has access while that subscription is active or pending cancellation. When it is cancelled, expires or goes on hold, access ends, unless they also bought the product one-time.

The classic "Simple subscription" and "Variable subscription" product types work as before.

= The products in the paywall look wrong. Can I change them? =

The paywall lists products with WooCommerce's own `[products]` shortcode, so your theme styles them as it styles your shop. You can change the shortcode in your paywall message: for example, `[products ids='{{product_id}}' columns='1']` shows one product to a row. See [WooCommerce's shortcode documentation](https://woocommerce.com/document/woocommerce-shortcodes/products/).

= Are titles, featured images and media files protected? =

No. The paywall replaces the post's content. The title, the featured image and an excerpt you wrote yourself stay visible to everyone, and a file in the Media Library can be opened by anyone who has its link. To sell a file, use a WooCommerce downloadable product.

= Does it work with page caching? =

Yes, as long as logged-in customers are never served cached pages. The plugin's docs have a guide, "Use Pay For Post with full-page caching".

= My theme shows the whole post to everyone. Why? =

The theme, or a page builder, is printing the content without WordPress's `the_content()`. Use the template functions described above, or see "Protect content in themes that do not use the_content" in the plugin's docs.

= What happens to my data if I deactivate the plugin? =

Nothing is deleted. Your settings and protected posts are removed only if you delete the plugin with **Delete all Pay For Post data when the plugin is deleted** turned on under **Pay For Post > Settings > Advanced**.

= Does the plugin send data anywhere? =

Only if you opt in. When you first activate the plugin it asks whether to share some information with Freemius, the service that handles licensing and updates for the Premium version. You can skip that, and the plugin works the same. If you opt in, Freemius receives your name and email address, your site's address, title and language, its WordPress and PHP versions, and the names and versions of its plugins and themes. See [Freemius's privacy policy](https://freemius.com/privacy/).

= Where is the documentation? =

In the plugin, under **Pay For Post > Need Help > Docs**, so it always matches the version you have installed.

= Do you offer support, installation or customization? =

Yes. I do the best I can to support the free version in the [support forum](https://wordpress.org/support/plugin/woocommerce-pay-per-post/), and the Premium version includes priority support. For help with installation, or for custom work on your site, use the form at [pramadillo.com/support](https://pramadillo.com/support).

= I have an idea for a feature =

Add it to the feature request board at [pramadillo.com/feature-requests](https://pramadillo.com/feature-requests).

== Screenshots ==

1. Free version: a protected post as a visitor sees it, with your message and the product that unlocks it.
2. Free version: the Pay For Post panel in the block editor. Choose the products that unlock the post, and how it is protected.
3. Free version: write the paywall message once under Settings, and preview it on any post.
4. Free version: Check a customer. Enter an email and a page to see whether they have access, and why.
5. Free version: the documentation is in the plugin, matched to the version you have installed.
6. Premium version only: the Protected Content screen lists every protected post, what unlocks it, and who bought it.
7. Premium version only: sell access for a set time or a set number of views, or make a post free at first.
8. Premium version only: the Purchased Content tab in WooCommerce My Account.
9. Premium version only: customers see how long they have left on a time-limited post.
10. Premium version only: links to the purchased content on the customer's order and in order emails.

== Changelog ==

= 3.4.1 =
* CHANGE - Who can comment on protected posts now applies everywhere comments appear, not only on the post's own page. With Nobody (the default) or Customers with access, a latest comments block or comment list elsewhere on the site no longer shows comments from protected posts, and a trackback to such a post is refused like a comment. With Customers with access, customers read and add comments on the post itself. To keep comments on protected posts visible to everyone, choose Everyone under Settings > Paywall.
* CHANGE - Tested with WordPress 7.2 and PHP 8.6. Nothing needed changing for either.
* CHANGE - Preparing for jQuery 4, which WordPress plans to move to in 7.3: Pay For Post's own admin scripts no longer use the features jQuery 4 removes.
* BUG FIX - The changelog on WordPress.org and in the plugin's "View details" window shows each version as a heading with its list of changes again.
* BUG FIX (PREMIUM) - Deleting a page view from a customer's profile asks for confirmation once. After the table had been sorted, searched or paged, one click on Delete asked again for each time it had been redrawn.
* SECURITY - Security hardening.

= 3.4.0 =
* CHANGE - Redesigned admin screens: Settings, Protected Content (Premium) and Need Help. Getting Started, Documentation, What's New, Debug (now Check a customer) and Tools (now Status and tools) are in Need Help, and links to the old pages open the new place. Settings are unchanged and need no re-saving.
* CHANGE - Requires WordPress 6.6 or later and WooCommerce 6.9 or later. Sites below these versions keep the version they have, and WordPress will not offer them this update.
* CHANGE - Settings has a tab per section (Paywall, Access, Customers, Editor, Integrations, Advanced), an On checkbox beside each yes-or-no setting, one Save for every tab, one choice for who can comment on protected posts, a paywall token table with Insert buttons, and a list of detected integrations. Choosing Customers with access for comments (Premium) keeps them closed to everyone if the licence lapses.
* CHANGE - The Access Diagnostic, now Need Help > Check a customer, leads with the answer, then each check in the order the paywall runs them, marking the ones that kept the customer out, beside their orders. Status and tools shows versions, guest checkout and debug log status, and the maintenance tools.
* CHANGE (PREMIUM) - The Protected Content screen loads a page at a time and lists a post's buyers when asked, so it opens quickly on large stores. Search by title, filter by post type, and check a buyer's access from the list. Links to a post's buyers from earlier versions still work.
* CHANGE - The Pay For Post box in the post editor is one screen instead of five tabs, and the block editor panel has the same layout: whether the post is protected and what a visitor gets, links to preview its paywall and check a customer, the products that unlock it, the protection type (Buy once, Free at first, Limited views or Time limited) with its settings, and the paywall message. Choosing the default message and saving deletes the post's own message. In the block editor the post's own message is written in the panel. Posts' settings are unchanged.
* CHANGE - On the free plan, the post editor box shows Premium protection types and the per-post message locked, with a link to the plans, instead of advertising images. A post set to a Premium type, or with its own paywall message, says so.
* CHANGE - Protected Content and Check a customer name a post's protection type as the post editor does: Buy once, Free at first, Limited views or Time limited.
* CHANGE - Clearer settings help. "Delete all Pay For Post data" applies when the plugin is deleted, not deactivated, and removes every post's protection as well as the settings.
* CHANGE - The debug log has a new file name. A log left by an earlier version is deleted when you update.
* CHANGE - Tested with WordPress 7.1 and WooCommerce 11.3.
* NEW - The full documentation is now in the plugin, under Pay For Post > Need Help > Docs, with search, links between pages and a list of each page's sections. It matches the version you have installed.
* NEW - Need Help opens on a Start view: check a customer's access, search the docs, or copy your status report and contact support.
* NEW - While WooCommerce guest checkout is on, Settings and Need Help say so in red, with a link to turn it off: guests have no account, so their purchase unlocks nothing.
* NEW - Turn off and delete: while the debug log is on, Need Help offers to turn logging off and delete the log in one click.
* NEW - The debug log has its own view under Need Help, shown while logging is on or a log is left, with Copy, Delete and Turn off and delete.
* NEW - On the free plan, Premium badges in Settings link to the plans.
* NEW - The Access Diagnostic names the order behind the answer. An order waiting for payment, cancelled or refunded is named with its status in the reason, and Open order goes straight to it.
* NEW - Paywall preview on the settings page: see a post's paywall with the message as you have it, before saving.
* NEW - Who can set protection, under Settings > Editor: show the Pay For Post panel only to the roles you choose. Someone outside them cannot change a post's protection.
* NEW (PREMIUM) - Settings for things that needed code before: where purchased content links on orders appear and their heading, the My Account tab's name and headings, roles that skip the paywall, where the views or time remaining box goes, whether an expiry post reloads when access runs out, and turning the WooCommerce Subscriptions integration off. Code using the matching filters keeps working and overrides the setting.
* NEW (PREMIUM) - {{memberships}} token for the restricted content message. On a page protected by a membership it places a Paid Memberships Pro checkout link for each level, or a members-only notice when the membership cannot be bought. The wc_pay_per_post_paywall_membership_offer filter changes or removes them.
* NEW (PREMIUM) - The Access Diagnostic warns when a page cannot be bought because it is protected only by memberships that nothing sells.
* NEW (PREMIUM) - wc_pay_per_post_can_use_paid_memberships_pro filter, to turn the Paid Memberships Pro integration off.
* BUG FIX - Saving a post in the classic editor no longer removes its products. Products whose IDs an import or other code had stored as numbers showed as not selected, so saving the post, even to fix a typo, removed them and left the post free to read. Both editors now also keep a product, plan or level they cannot list, such as an unpublished product or a plan whose plugin is switched off. It shows as "not available" and stays on the post until you remove it.
* BUG FIX - Saving a post no longer gives its protection to another post that a different plugin updates during the same save.
* BUG FIX - The link for deleting the debug log did nothing. Delete it from Need Help, Debug log.
* BUG FIX (PREMIUM) - Posts protected by a WooCommerce Memberships plan or a Paid Memberships Pro level now show a way to get access instead of an empty product block: the plan's products (with a link to any the product list cannot show, such as a variation or a hidden product), a link to the level's checkout, or a members-only notice with a login link.
* BUG FIX (PREMIUM) - The block editor's Pay For Post panel now lists WooCommerce Memberships plans and Paid Memberships Pro levels, as the classic editor does. It listed products only, so a post protected by a plan or level lost it the first time anything was changed in the panel.
* BUG FIX (PREMIUM) - Buyer lists on the Protected Content screen now include orders on stores using High-Performance Order Storage.
* BUG FIX (PREMIUM) - Polylang support can be turned on from the settings page, and saving the settings while Polylang is deactivated no longer turns it off.
* BUG FIX (PREMIUM) - Leaving the purchased content links out of order emails works again on WooCommerce's current email template, and the order link filters work from a theme's functions.php.
* BUG FIX (PREMIUM) - With Polylang support on, the headings above the purchased content links on orders and above each post's other languages were missing.
* BUG FIX (PREMIUM) - Customers with access now see a protected post's comments when comments are open only to them. Their comment count read 0, so many themes hid the comments.
* BUG FIX (PREMIUM) - No more "Non-canonical cast (boolean) is deprecated" warnings on PHP 8.5.
* SECURITY - Security hardening.

= 3.3.0 =
* SECURITY - General security hardening.
* BUG FIX - Fixed a block editor save removing a post's protection. A post protected in the classic editor, through the meta box with Block Editor Integration off, by an import, or before the block editor sidebar existed lost all its products, and so became free to read, the first time it was saved in the block editor, even if only the title changed. A post whose sidebar settings were left over from an earlier edit went back to those settings instead. Sidebar settings are now applied only when they were changed.
* BUG FIX - The block editor sidebar now shows a post's products as selected when an import or other code stored their IDs as numbers. They appeared unselected, and the next change made in the sidebar removed them.
* BUG FIX - Fixed content lists, including the My Account Purchased Content tab, showing another list's posts for up to an hour. Lists that differed only in their product_ids attribute or in a wc_pay_per_post_args filter shared one cached result. A wc_pay_per_post_args filter now takes effect immediately.
* BUG FIX - The Access Diagnostic's purchase history now counts the same orders as the access check. It marked orders with no paid date as not counting, such as Cash on Delivery orders that have not been completed, and did the same to guest orders and orders on another account placed under the customer's email address, so a report could say the customer has access while none of their orders counted. On Expiry and Page View pages it now names the order the access window is measured from, and says when that order has no paid date.
* BUG FIX (PREMIUM) - A cancelled, expired or on-hold subscription bought through a WooCommerce Subscriptions plan kept access to protected content. After updating, those customers see the paywall. Stores using the classic subscription product types are unaffected.
* BUG FIX (PREMIUM) - Fixed a fatal error on the My Account Purchased Content tab when Polylang support is enabled.
* BUG FIX (PREMIUM) - Fixed a fatal error in the purchased-datatables list for any customer who had made a purchase. With Polylang support enabled it now keeps its table.
* BUG FIX (PREMIUM) - Purchased content lists no longer report posts with Expiry protection as expired while access is still valid. Only templates customised to show $post->expiration_status were affected.
* BUG FIX (PREMIUM) - The inline shortcode's paywall_message now offers the products that unlock the post the region is in, and its {{add_to_cart_link}} placeholder renders an add-to-cart link for each product. It rendered nothing before.
* NEW (PREMIUM) - Support for WooCommerce Subscriptions 9.0+ subscription plans. A product sold on plans unlocks content when the customer bought it one-time, or while they hold an active or pending-cancel subscription containing it. Classic subscription product types are unchanged.
* NEW (PREMIUM) - The Access Diagnostic explains a lapsed subscription plan instead of reporting that the customer never bought the product.
* NEW (PREMIUM) - wc_pay_per_post_is_subscription_plan_product filter. Return false to treat a product as an ordinary product, or true to keep the plan rule for a product whose plans were removed.
* NEW (PREMIUM) - Sort order for the Purchased Content tab on the WooCommerce My Account page. Under Settings > General Options, choose Title A–Z, Title Z–A, Newest published first, Oldest published first or Menu order for both lists on the tab. Newest published first remains the default, so nothing changes until you pick another order.
* NEW (PREMIUM) - wc_pay_per_post_my_account_shortcode_atts filter. Receives the shortcode attributes for each section of the Purchased Content tab and the section (has_access or purchased).
* NEW - wc_pay_per_post_shortcode_posts filter. Receives the list a [woocommerce-payperpost] template is about to render, already filtered and sorted, plus the template and the shortcode attributes.
* ENHANCEMENT (PREMIUM) - orderby="title" on the [woocommerce-payperpost] shortcode now sorts titles naturally, so "Lesson 2" comes before "Lesson 10".

= 3.2.35 =
* SECURITY - General security hardening.
* BUG FIX - Fixed a fatal error on the free version for any post configured with Delay, Page View or Expiry protection, typically settings left over from a premium licence that has since lapsed. Because the check runs through the_content, one such post took down every archive page listing it, for every visitor. Those posts now fall back to standard protection: still locked, purchase still required. The delay window, page-view allowance and expiry are simply not applied. Settings are untouched and resume if a licence is reactivated. An admin notice reports how many posts are affected.
* BUG FIX - The block editor bundle was served with no version number and no declared dependencies, so a browser or CDN holding an older copy had no reason to fetch an updated one, and editor packages could load in the wrong order. Both now come from the build manifest.
* BUG FIX - The block editor sidebar was built on an API WordPress deprecated in 6.6. It now uses the current API with a fallback for older WordPress, so the protection panel keeps working when the old one is removed.
* BUG FIX (PREMIUM) - On sites using High-Performance Order Storage, Expiry and Page View protection could measure a customer's access window from an older order than the one they had most recently placed. Sites on legacy order storage were unaffected.
* BUG FIX - Removed the false "you must enable custom field support" warning for custom post types that already had it enabled. The check ran before most post types were registered. Reported with Custom Post Type UI; it affected nearly every custom post type.
* NEW - Access Diagnostic on the Debug page. Enter a customer's email address and the URL of the page they cannot open, and the plugin reports whether they have access and why: which products protect the page, which of them the customer bought, every order containing a required product and why each did or did not count, products they bought that do NOT unlock the page, and when access expires or how many page views remain. It runs the real protection engine as that customer, so its answer cannot differ from what the customer sees, and it never consumes a page view. A plain-text developer export with no personal data is included for support replies. It also flags configurations known to cause tickets: guest checkout enabled, protection disabled site-wide by the wcppp_is_active filter, and a WooCommerce Subscriptions compatibility layer supplying the subscription classes.
* NEW - Admin notice when posts are configured for Delay, Page View or Expiry protection on an install that cannot apply them.
* NEW - wc_pay_per_post_is_admin_call filter. Receives the is_admin() result and the post ID, and decides whether the protection engine takes its admin shortcut (which grants access to everything). Lets tools evaluate access from wp-admin and still get the front-end answer.
* NEW - Woocommerce_Pay_Per_Post_Helper::can_use_premium_protection(), the single gate for whether premium protection types may be applied.
* ENHANCEMENT (PREMIUM) - Subscription lookups are cached for the duration of a request. On a product page listing 60 unlocked posts this took database queries from 69 to 6. The cache is cleared when a subscription changes status.
* ENHANCEMENT - The block editor bundle is now built in production mode: 466 KB down to 97 KB, no functional change.
* UPDATE - Updated Freemius SDK to the latest version
* UPDATE - Tested up to WordPress 7.1
* UPDATE - Tested up to WooCommerce 11.2.1
* UPDATE (PREMIUM) - Tested with Elementor 4.3.4 and Elementor Pro 4.3.1
* KNOWN LIMITATION (PREMIUM) - WooCommerce Subscriptions 9.0+ can sell any product on a subscription plan, and its classic Simple/Variable subscription product types are off by default on new stores. Pay For Post recognises subscriptions by the classic product types only. A product sold through a subscription plan still unlocks the page, but its subscription status is not checked, so cancelling does not remove access. Stores using the classic product types are unaffected. Subscription plan support is planned for the next release.

= 3.2.34 =
* BUG FIX (PREMIUM) - Fixed expire protection reloading a page over and over. The countdown that ends timed access on an open page was scheduled even when the expiry had already passed while the visitor could still see the content, so the page reloaded roughly once a second. Timed access that is genuinely still running is unaffected and still ends on the page the visitor is on.
* BUG FIX - Fixed the debug log reporting the opposite of the access decision it had just made, which made access issues much harder to diagnose. The access decision itself was always correct.
* ENHANCEMENT - The access check is now performed once per request instead of twice, removing duplicate database queries on every protected page.
* ENHANCEMENT - Added the wc_pay_per_post_can_use_woocommerce_subscriptions filter. Pay For Post detects WooCommerce Subscriptions by class name, which also matches plugins that ship a WooCommerce Subscriptions compatibility layer (such as Flexible Subscriptions by WP Desk). On those stores a subscription product requires both a purchase and an active subscription record, so customers who paid can be refused if no subscription record was created. Returning false treats those products as ordinary purchases so purchase plus expiration works as configured: add_filter( 'wc_pay_per_post_can_use_woocommerce_subscriptions', '__return_false' );
* BUG FIX (PREMIUM) - Page View Restriction now grants exactly the number of views configured. Previously the view being served was not counted until after access had been granted, so a post set to 3 views was readable 4 times and the paywall appeared on the 5th load. A post set to 3 views is now readable 3 times, with the paywall on the 4th. This also corrects the "Page Views: X out of Y" line, which previously showed 0 out of Y on the first view.
* UPDATE (PREMIUM) - The wc_pay_per_post_enable_pageview_fix filter now defaults to true. Sites that want the previous, more lenient count back can restore it with: add_filter( 'wc_pay_per_post_enable_pageview_fix', '__return_false' );
* BUG FIX (PREMIUM) - Fixed page view counter not resetting when a user repurchases access to a page/post. Views recorded before the new purchase no longer count against the new allowance.
* BUG FIX (PREMIUM) - Fixed Elementor element-level protection showing the paywall to users who had already purchased access. Elementor's per-document element cache stored the paywalled markup and served it to everyone; the cache is now cleared and bypassed on PPP-protected documents.
* UPDATE - Updated Freemius SDK to v2.13.4
* UPDATE - Tested up to WordPress 7.0.2
* UPDATE - Tested up to WooCommerce 10.9.4
* UPDATE (PREMIUM) - Tested with Elementor and Elementor Pro 4.2.0

= 3.2.33 =
* BUG FIX - Fixed fatal error when using the purchased content shortcode on free version of the plugin.

= 3.2.32 =
* SECURITY - Hardened against XSS attacks.
* BUG FIX (PREMIUM) - Fixed issue where canceled WooCommerce Subscriptions sometimes still granted access to protected content.
* BUG FIX (PREMIUM) - Fixed My Account "Purchased Content" endpoint displaying blank page when shortcode display options were saved with no selections. The endpoint now defaults to showing both "has access" and "purchased" sections when no specific selections are made, preventing empty display. Also improved admin settings UI to clarify default behavior.
* ENHANCEMENT (PREMIUM) - Added show_status_classes parameter to [wc-pay-for-post-product-unlocks] shortcode for performance optimization. When set to "false", the shortcode skips has_access() database queries and omits locked/unlocked CSS classes.
* BUG FIX (PREMIUM) - Fixed {{excerpt}} token in paywall messages not respecting manually-entered excerpts from Block Editor or Classic Editor. The token now uses the manual excerpt when available, falling back to auto-generated excerpt only when none exists.
* BUG FIX (PREMIUM) - Fixed issue where on rare occasions having a subscription product and standard product would cause the post not to be unprotected on purchase.
* UPDATE - Tested up to WordPress 6.9.0
* UPDATE - Tested up to WooCommerce 10.4.3
* UPDATE (PREMIUM) - Tested with Elementor 3.34.0

= 3.2.31 =
* SECURITY - Hardened against XSS attacks
* UPDATE - Updated Symfony polyfill packages to v1.33.0
* UPDATE - Updated Freemius SDK to v2.13.0
* BUG FIX - Fixed issue where on rare occasions the check for active WooSubscription subscriptions would fail.

= 3.2.30 =
* UPDATE - Updated all third-party libraries.
* FIX - Fixed _load_textdomain_just_in_time notice

= 3.2.29 =
* UPDATE - Reverted custom function of customer_has_purchased_product() and conditionalized it to only be used on WC 9.6.0 and 9.6.1 and to use the native wc_customer_bought_product() otherwise, now that WC has fixed the bug in 9.6

= 3.2.28 =
* UPDATE - Updated all 3rd party vendor libraries
* UPDATE - Added custom function for wc_customer_bought_product() since that function is broke in WooCommerce version 9.6, 9.6.1, and 9.7.0-pre-release

= 3.2.27 =
* BUGFIX - Fixed fatal error on some Elementor integrations.

= 3.2.26 =
* UPDATE - Added additional parameters when creating transients to account for missing attributes.
* UPDATE - Updated all third-party libraries

= 3.2.25 =
* UPDATE - Added in new filter for wc_pay_per_post_enable_pageview_fix which when protected pages view page view protection and setting amount to 1 causes issues on some installs.

= 3.2.24 =
* UPDATE - Added in a filter to disable the last_purchase_date on shortcodes which is an expensive operation. wc_pay_per_post_enable_last_purchase_date
* FEATURE - WooMemberships, WooSubscriptions and PaidMembershipPro now work with Elementor integration.
* UPDATE - Updated Freemius Library


= 3.2.23 =
* BUGFIX - Fixed issue with Remaining shortcode not outputting results when used inside of Elementor page.
* UPDATE - Updated to latest Freemius library
* FEATURE - Added the filter wc_pay_per_post_shortcode_remaining_no_posts for changing the text when there is no posts remaining to be purchased.
* FEATURE - Added new helper function get_last_purchase_date by post ID.  Can be used to sort purchased products by date of last purchase on the Purchased shortcode template.

= 3.2.22 =
* Feature - Added in tools menus
* UPDATE - Updated all third party libries

= 3.1.21 =
* BUGFIX - Corrected issue if you have homepage set to display latest posts with full content, posts would not be protected until you click on them.  This has been fixed.
* BUGFIX - Corrected issue with improperly identifying membership products.
* UPDATE - Added more support for AVADA page builder.

= 3.1.20 =
* BUGFIX - Fixed issue with inline shortcode not working correctly on some installations.


= 3.1.19 =
* ROLLBACK - Rolled back refactoring of protection checks as it introduced more issues than it corrected
* UPDATE - Compatibility with new WooCommerce High-Performance Order Storage (HOPS) was added.
* UPDATE - A feature was added to append body classes to protected posts along with information about whether users have access to a set post or not.
* UPDATE - A helper function for checking for HOPs was added.
* UPDATE - Code for Elementor plugin integration was refactored. Adjustments have been made in the logic for checking the ability to view content and subscription status.
* UPDATE - The function 'can_user_view_content' in the WooCommerce plugin was optimized. It returns directly instead of using a variable. Also, a check for posts containing Elementor Widgets was added.
* UPDATE - The code was updated and refactored, including some changes to CSS for Elementor integration, streamlining logic in 'check_if_protected' function, and using Carbon::now() instead of current_time('timestamp') in a method in 'class-woocommerce-pay-per-post-helper.php'.
* UPDATE - Elementor pages now show up in the purchased content shortcode
* UPDATE - Updated all third-party libraries to latest versions
* BUGFIX - Fixed issue with PHP Notice displaying for WooMemberships.
* BUGFIX - Fixed issue where if checkbox to allow admins to view content was checked, admins couldn't view elementor protected widgets.

= 3.1.18 =
* BUGFIX - Updated logic for delay protection which would sometimes not show content on certain installs.
* BUGFIX - Added in helper function to check to see if REST/Admin request when saving from Block Editor

= 3.1.17 =
* UPDATE - Changed the filter name from wc_pay_per_post_hide_item_meta to wc_pay_per_post_show_item_meta for easier readability
* BUGFIX - Fixed bug which shortcodes with different parameters would overwrite the transient.  Unique transients are now in place for all variations of shortcode attributes.
* BUGFIX - Updated logic which would cause specific installs it WooSubscriptions to allow access to content after a subscription has expired.
* UPDATE - completely reworked all of the protection checks.  Please double check your site to ensure everything works correctly.

= 3.1.16 =
* HOTFIX - Fixed issue where protected content does not show up in email and order confirmation since new filter was added.

= 3.1.15 =
* BUGFIX - Fixed a bug which protected content would still be visible when subscription expires for some installs.
* BUGFIX - Fixed a bug that wouldn't allow admins to view protected content if content was expired.
* BUGFIX - Fixed issue where the users page views on user profile wouldn't show up in certain circumstances.
* UPDATE - Reworked logic and variables to make it easier to understand

= 3.1.14 =
* FEATURE - Added new filter to easily disable the purchased content from being output in checkout confirmation and email. wc_pay_per_post_hide_item_meta

= 3.1.13 =
* HOTFIX - Fixes fatal error that happens on some installs with colliding vendor packages.

= 3.1.12 =
* BUGFIX - Addressed issue where purchased content link sometimes still showed up in order email when cancelling order.
* BUGFIX - Fixed issue where on specific installs having a subscription product and standard product would cause the post not to be unprotected on purchase.
* BUGFIX - Fixed PHP Warning message
* UPDATE - Prefixed all namespaces to prevent unwanted vendor collisions
* FEATURE - Compatibility with new WooCommerce High-Performance Order Storage (HOPS)
* FEATURE - Body classes are now added to all protected posts 'ppp-protected', and 'ppp-has-access' if they have access and 'ppp-has-no-access' if they do not have access




= 3.1.11 =
* UPDATE - Updated third-party dependencies to latest versions (Freemius 2.5.9 to 2.5.10, Carbon 2.67.0 to 2.68.1)


= 3.1.10 =
* UPDATE - Updated third-party dependencies to latest versions (Freemius 2.5.7 to 2.5.9, Carbon 2.66.0 to 2.67.0)
* UPDATE - Fixed PHP Warning with Elementor integration
* UPDATE - Confirmed Working with WC 7.8x, El 3.14.x, El Pro 3.14.x

= 3.1.9 =
* UPDATE - Reworked code to check if a subscription product was purchased.
* UPDATE - Corrected multiple typos and issues found in Phpcs
* UPDATE - Confirmed working with latest WP and WC
* UPDATE - Updated third-party dependencies
* BUG FIX - Fixed issue which access was still granted if a subscription was canceled on certain installs.
* BUG FIX - Fixed bug where filters for showing shortcodes on my account pages were incorrectly being called.
* BUG FIX - Fixed bug where comments would still show but the ability to post new comments was not shown.  Now comments are hidden.

= 3.1.8 =
* UPDATE - Block editor integration now follows post type and roles set in settings and filters.
* UPDATE - Added in warning for when utilizing block editor on custom post types that do not support custom fields
* BUG FIX - Fixed issue with inline shortcode protecting entire page.

= 3.1.7 =
* UPDATE - Set defaults for new checkboxes in settings screen.
* UPDATE - Added in notice on admin page for Custom Post Types, that any Custom Post type needs to support custom fields in order to save from the Block Editor.
* UPDATE - Added in CSS classes to be able to target shortcode h3 tags  class="wc-ppp-my-account-shortcode-heading"
* UPDATE - Added in setting to disable new Block Editor integration.

= 3.1.6 =
* FEATURE - Fully integrated Block Editor metabox.  The metabox is now in the sidebar rather than at the bottom of the page.
* FEATURE - Added in filter wc_pay_for_post_the_content_priority which you can set the priority of when the protection check on the_content filter is fired.
* FEATURE - Added in filter wc_pay_for_post_is_frontend_edit that allows you to define if the post is being edited in frontend, instead of backend.  This is to assist with other page builders.
* UPDATE - Updated the filter priority for the_content filter from 10 to 99
* UPDATE - Updated logic for detecting protected posts.  This should help with other page builder integrations.
* UPDATE - Updated third-party libraries to the latest versions.
* UPDATE - Updated Debug Log, now requires you to add ?wc-ppp-debug=true to your URL to log to debug file.  This will make it much easier to debug on a live site.
* UPDATE - Transients for shortcodes will automatically clear after post edit.  Can be disabled using filter wc_pay_per_post_clear_transients_on_post_edit
* BUGFIX - Fix for entire page priority protection over elementor widget protection.
* BUGFIX - Fix for paywall in Elementor protected widgets.
* BUGFIX - Fix for DIVI builder integration.
* BUGFIX - Fix for Beaver builder integration.

= 3.1.5 =
* FEATURE - Added new filter wc_pay_for_post_show_paywall_in_archives which allows you to control if content get protected in archives showing full post content.  Defaults to true;
* BUG FIX - Fixed bug in premium version which viewing protected content from admin and only showing the admin user as the customer.
* BUG FIX - Fixed bug which was causing some page builders not to render protected content correctly.
* UPDATE - Updated Elementor integration to now clearly show which elements are protected by outlining them in red.
* UPDATE - Added Filter wc_pay_for_post_show_paywall_in_archives to indicate if paywall should show in archives or not, default is true


= 3.1.4 =
* HOTFIX - Bug with is_protected protection check returning false in some instances when it should be true.

= 3.1.3 =
* BUG FIX - Fixed PHP notices in error_log for when no products associated with post.
* UPDATE - Updated logic for when protected posts are being pulled in via third party shortcode to allow protection settings to be checked for embedded posts.


= 3.1.2 =
* BUG FIX - Addressed bug with custom post types and standard protection
* BUG FIX - Addressed bug with has_access and purchased shortcodes not displaying correct products in some cases.
* BUG FIX - Removed Premium name from Free version

= 3.1.1 =
* BUG FIX - Fixed bug in premium version which expiration protection was throwing fatal error.

= 3.1.0 =
* UPDATE - Updated Freemius, Monolog and Carbon libraries to the latest versions
* UPDATE - Confirmed working with WooCommerce 6.8+, WordPress 6.0+, and (Pro Version of pay for post) Elementor 3.7.5
* UPDATE - Significant refactoring to improve overall performance.
* UPDATE - Performance updates for sites with heavy Elementor usage.
* UPDATE - Changed default transient expiration time from 1 day to 1 hour
* UPDATE - Added in a lot more debugging logs for when investigating issues
* UPDATE - Elementor support for Pro users now can easily see which elements are protected


= 3.0.10 =
* BUG FIX - Fixed issue with extreme slowness with WooSubscriptions running
* UPDATE - Added compatibility filter for page builders to disable plugin programmatically
* BUG FIX - Fixed shortcode ordering, was using post_date instead of just date
* FEATURE - Added in ability to bypass transients on shortcodes using flag `bypass_transients='true'`
* BUG FIX - Adjusted shortcode flags to be case-insensitive


= 3.0.9 =
* UPDATE - Updated all third party SDKs
* UPDATE - Updated Elementor integration to account for meta_box_roles filter.
* BUG FIX - Corrected issue with pagination and deleting page views on user profiles
* BUG FIX - Fixed PHP Notice Error for undefined transient variable
* BUG FIX - Fixed PHP error when viewing protected content panel and elementor protection
* UPDATE - Updated translation POT files

= 3.0.7 =
* UPDATE - Accounted for the use of tag AND category filters in shortcodes with new transient caching.

= 3.0.6 =
* BUGFIX - Reworked how transients are stored to account for premium shortcode usage
* BUGFIX - Corrected PHP warnings with array vs string
* FEATURE - Added in transient clear/refresh to debug page
* UPDATE - Updated all third-party libraries

= 3.0.5 =
* UPDATE - Added in additional logic to enhance performance on Elementor integrations
* UPDATE - Reworked admin logic to improve performance
* UPDATE - Pay for Post pages are now stored in a transient for faster lookups with a 1 day cache
* UPDATE - Added in new filter called wc_pay_per_post_posts_transient_time which can be used to set the cache expiration
* UPDATE - Added in more debugging when debug mode is enabled

= 3.0.4 =
* BUGFIX - Fixed PHP non-countable Warning
* BUGFIX - Reworked how product_ids are found in Elementor element data
* BUGFIX - Fixed bug which would show not purchased when the user has purchased.


= 3.0.3 =
* BUGFIX - Fixed tricky bug with Elementor that could have improperly marked a page as protected
* UPDATE - Added in a bunch more debug logging around Elementor

= 3.0.2 =
* BUGFIX - Fixed PHP Warning when activating with Elementor pages
* BUGFIX - Made sure protection only happens on specified post types set in admin.
* BUGFIX - Fixed issue with Elementor protecting entire page.
* UPDATE - added in filter wc_pay_per_post_force_elementor_full_page_protection to allow people to still use full page elementor protection if necessary.  The default is now false.

= 3.0.1 =
* BUGFIX - Fixed noInspection PHPInclude text from being displayed in admin.

= 3.0.0 =
* UPDATE - PHP Version 7.2+ is now required.  This could be a breaking change for some people.  Upgrade PHP to latest version.
* UPDATE - New filter wc_pay_per_post_all_product_args to allow for filtering what products show up in the product meta box
* UPDATE - New filter wc_pay_per_post_paywall_icon to allow you change the icon used for locked posts.
* UPDATE - Reworked the is_subscriber() function to be more performant, thanks @Konrad
* UPDATE - Updated Select2 and DataTables library
* UPDATE - New shortcode wc_pay_per_post_apply_the_content_filter_to_inline_shortcode to disable the_content filter from being applied to inline-shortcode output
* UPDATE - Updated default protected content message to include the column parameter [products ids='{{product_id}}' columns='1']
* PREMIUM FEATURE - All new Elementor integration! You can now protect any block in Elementor!
* PREMIUM UPDATE - Completely rewrote the expiration protection to upgrade to Carbon 2.0!
* PREMIUM UPDATE - Made the shortcode [wc-pay-for-post-product-unlocks] able to handle variable products
* PREMIUM UPDATE - Now possible to associated VARIABLE subscription products with posts.
* PREMIUM UPDATE - Added in new filter wc_pay_per_post_allowed_roles_for_user_profile_edit to allow to control which roles can see user edit page views
* BUG FIX - Fixed logic relating to multiple page views on page view tracking on some themes
* BUG FIX - Fixed issue which displaying the shortcode has_access would actually count a pageview
* BUG FIX - Fixed bug when wanting to protect whole page in Elementor
* BUG FIX - Updated premium code to remove php warnings when viewing protected content admin page.
* BUG FIX - Added in fallback for when the last purchase date can not be found.
* BUG FIX - Fixed French translation on default restricted content shortcode.
* BUG FIX - Corrected issue in shortcode-all file which incorrectly referenced the post object as an array
* BUG FIX - Fixed issue which if using page view protection and the order_date was not found, access to content could be had.
* BUG FIX - Fixed PHP Notice when viewing user profile and there was no page views.
* BUG FIX - Correct URL for adding new product link if using a wordpress install in sub folder
* BUG FIX - Added in logic to account for the pending-cancel status for woo subscriptions
* BUG FIX - Corrected issue with 500 error when using the REST API to pull products WHILE using the product unlocks shortcode.
* BUG FIX - Addressed issue with incorrect product_id being used when browsing archive views and using full content
* BUG FIX - Updated translation for shortcode on French .po file
* BUG FIX - Updated expiration-status template to account for when a user has access and there is no actual purchase date
*

= 2.6.8 =
* UPDATE - Confirmed working with WC 4.7x
* BUGFIX - Fixed bug with inline shortcode and elementor displaying whole page content in editor
* BUGFIX - Fixed PHP Warning when saving post protected by pay for post

= 2.6.7 =
* BUG FIX - Fixed javascript error due to missing DataTables.

= 2.6.6 =
* UPDATE - Updated the filter variables for wc_pay_per_post_hide_item_meta_in_email to remove php warnings

= 2.6.5 =
* BUG FIX - Version number bump, for some reason several users are not getting the full release for 2.6.4 so I am bumping the version number to force the new download.

= 2.6.4 =
* PREMIUM FEATURE - Added in a Purchased Content tab to admin to show protected pages and what users purchased them.  This is still in active development!
* PREMIUM FEATURE - Added in new premium shortcode wc-pay-for-post-product-unlocks which you can embed on your product page to show what content purchasing this product unlocks.
* PREMIUM FEATURE - Added in new option in settings for displaying a lock icon next to protected post titles
* BUG FIX - Fixed long standing bug with expiration protection products not showing up in has access shortcode!!!
* UPDATE - Added the class locked or unlocked to the shortcode list for ALL Protected Content
* UPDATE - Ensured compatibility with WooCommerce 4.6.x
* UPDATE - Updated to latest version of DataTables
* UPDATE - Updated to latest version of Freemius SDK

= 2.6.3 =
* UPDATE - With the change of the purchased shortcode, the tab in woocommerce my account has now changed.  It will now display both protected and has access products. With this we have added in additonal filters.
* NEW FILTER - wc_pay_per_post_my_account_show_has_access - return true/false for displaying the has access shortcode on tab
* NEW FILTER - wc_pay_per_post_my_account_show_purchased - return true/false for displaying the has purchased shortcode on tab
* NEW FILTER - wc_pay_per_post_my_account_has_access_title - Default is "Content you have access to"
* NEW FILTER - wc_pay_per_post_my_account_purchased_title - Default is "Content purchased"

= 2.6.2 =
* IMPORTANT - Changed the way the shortcode PURCHASED works.  The shortcode now returns all purchased products, not just ones the user has access to.

* BUGFIX - Fixed issue with orders in the processing state when using Expiration protection was not getting the last order date.
* BUGFIX - Fixed issue with shortcode not accepting multiple product ids.
* BUGFIX - Fixed issue with inline shortcode returning content that did not process shortcodes.

* UPDATE - Confirmed working for WooCommerce 4.5.x
* UPDATE - Added video library to Getting Started page.

* FEATURE - Added in new shortcode for HAS ACCESS which is what the old PURCHASED shortcode was.  You can now have two shortcodes, one to show if the user has access to posts, and one to show if they purchased the product.
* FEATURE - Added in new filters for no posts short code messages. wc_pay_per_post_shortcode_has_access_no_posts,wc_pay_per_post_shortcode_purchased_no_posts
* FEATURE - Added in admin notification if debug mode is running in production.

= 2.6.1 =
* HOTFIX - Duplicate filter name for wc_pay_per_post_allowed_roles, changed the newly released filter to be wc_pay_per_post_allowed_roles_for_meta_box

= 2.6.0 =
* FEATURE - Added in filter wc_pay_per_post_allowed_roles_for_meta_box which allows users to limit the meta box from displaying to specific roles.
* UPDATE - Confirmed working with Wordpress 5.5
* UPDATE - Confirmed everything works with WooCommerce 4.4.x
* UPDATE - Updated to latest Freemius package
* BUGFIX - On activation of premium plugin, the pageviews table sometimes would not get created due to foreign key restraints.  We have a fallback in place now for this.
* BUGFIX - Fixed PHP Warning on activation
* BUGFIX - Fixed PHP Warnings on Debug Page.

= 2.5.9 =
* UPDATE - Confirmed everything works with WooCommerce 4.3.1
* FEATURE - Added in crude debug log viewer on debug page.
* FEATURE - Implemented new template engine to allow for overwriting of the template through the wc_pay_for_post_locate_template filter.
* PREMIUM FEATURE - Added in two new shortcodes for [wc-pay-for-post-status template="expiration-status"] and [wc-pay-for-post-status template="pageview-status"]

= 2.5.8 =
* UPDATE - Confirmed everything works with WooCommerce 4.2.2
* UPDATE - Wrapped Paywall content in <div class="wc_ppp_paywall"> for easier styling
* FEATURE - Added a css class to paywall `wc_ppp_paywall` to make it easier to style
* FEATURE - Added the ability to protect attachment pages
* PREMIUM FEATURE - Inline Shortcodes for protecting content! BETA You can now protect multiple pieces of content using the shortcode [wc-pay-for-post-inline][/wc-pay-for-post-inline]!!!
* PREMIUM FEATURE - Added new filter wc_pay_per_post_modify_excerpt for modifying excerpt when using {{excerpt}}
* PREMIUM FEATURE - Added in action wc_pay_per_post_page_view_threshold_reached for when users page views reach 3 page views left
* PREMIUM FEATURE - Added in filter wc_pay_per_post_page_view_action_threshold to allow to override page_view threshold action
* PREMIUM FEATURE - Added in filter wc_pay_for_post_allowed_roles to allow specific user roles to bypass paywall
* PREMIUM FEATURE - Added in filter wc_pay_for_post_show_warnings_position to allow to control the position of the warning box either TOP of post or BOTTOM of post

= 2.5.7 =
* BUGFIX - Correct javascript error when multiple versions of Select2 library are running

= 2.5.6 =
* BUGFIX - Corrected PHP 7.4 error when using template tags
* UPDATE - Added in new filter wc_pay_per_post_override_purchase_date_sql to override the purchase date SQL.

= 2.5.5 =
* UPDATE - Added filter wc_pay_per_post_disable_in_the_loop to account for some themes that do not use the_loop
* BUGFIX - Corrected issue of purchased content links not showing up in order emails if using a variable product.

= 2.5.4 =
* PERFORMANCE - Refactored function that checks if post is protected to be 2x faster.
* BUGFIX - Applied fix to account for themes that call the_content filter multiple times on page which would cause the pageview counter to fire multiple times.  Thanks @Elio for the assist!
* PREMIUM FEATURE - Added in a new short tag {{excerpt}} which will automatically pull the excerpt from the current post.  This can be used in the global Restricted Content Message or in the Override Restricted Content Section.

= 2.5.3 =
* UPDATE - Exposed ability to turn on or off tracking at a code level.
* UPDATE - Updated all vendor files
* BUGFIX - Addressed bug for tracking page views.  Previously if you had page view to be set to one, it would actually allow two page views
* BUGFIX - Addressed bug for pageview tracking which used a users pageview when firing the purchased_content shortcode
* REMOVAL - Removed old database upgrade functions.

= 2.5.2 =
* BUGFIX - Fixed issue introduced in 2.5.1 with saving product_ids not storing correctly in database.
* SECURITY FIX - Implemented custom sanitization function for product_ids array.

= 2.5.1 =
* PREMIUM FEATURE - Added in support for Paid Memberships Pro!
* UPDATE - Removed all logos of WooCommerce in banner images and logos
* UPDATE - Corrected two instances to properly sanitize data before saving in database.

= 2.5.0 =
* UPDATE - Changed name of plugin for legal reasons. :( The name going forward will be Pay For Post with WooCommerce

= 2.4.15 =
* FEATURE - Added new filter wc_pay_per_post_woocommerce_email_args
* FEATURE - Added new filter wc_pay_per_post_hide_delay_restricted_posts_when_paywall_should_not_be_shown
* SECURITY FIX - Added esc_html() to page title that was outputted and not escaped.
* UPDATE - Updated to latest version of Freemius SDK

= 2.4.14 =
* FEATURE - Added ability to delete log file from settings page.
* BUG FIX - Fixed CSS issue with badge icon

= 2.4.13 =
* BUG FIX - Fixed issue with readme.txt VS README.txt on what's new page
* UPDATE - Accounted for post_meta being stored as boolean rather than yes/no on woocommerce items.

= 2.4.12 =
* BUG FIX - Removed the +1 from premium page view counter
* BUG FIX - Excluded shortcodes from processing in the admin when using builders like Gutenberg

= 2.4.11 =
* BUG FIX - Addressed wc_pay_per_post_hide_item_meta_in_email filter bug which stopped working with 2.4 release.

= 2.4.10 =
* BUG FIX - Correctly Addressed the issue when free version users had WooSubscriptions or WooMemberships active, and not utilizing premium version.

= 2.4.9 =
* BUG FIX - Addressed issue when free version users had WooSubscriptions or WooMemberships active

= 2.4.8 =
* BUG FIX - Corrected issue when Debug Mode was enabled it would throw a fatal error in Free Version
* BUG FIX - Corrected issue of __premium_only functions not being found in free version.

= 2.4.7 =
* Public 2.4x Release!
* UPDATE - Complete rewrite of majority of code base to put added emphasis on scalability!
* UPDATE - Added in Monolog Logger for more robust debugging
* UPDATE - Updated to latest Freemius SDK for a wide range of account related updates
* UPDATE - Made the navigation menus a bit more friendly.
* UPDATE - Changed the logic behind has_purchased function to be has_access instead to account for Premium Membership protection.
* PREMIUM FEATURE - Added in support for Woo Memberships!!
* PREMIUM FEATURE - Added in support for Woo Subscriptions!!
* PREMIUM FEATURE - Added in javascript page refresh for page expiration protection
* PREMIUM FEATURE - Filter added wc_pay_per_post_enable_javascript_expiration_refresh to disable javascript refresh protection
* PREMIUM UPDATE - Added in conditional logic for expiration-status partial to account for admins that have access.
* BUG FIX - Corrected bug which would cause admin screen to refresh when viewing an expired post - Thanks @ryan!
* BUG FIX - Corrected bug which would improperly set the expiration status of the post - Thanks @ryan!
* BUG FIX - Corrected issue when protecting posts with membership they would not show up in purchased shortcode - Thanks @ryan!
* BUG FIX - Fixed issue with purchased and remaining shortcode which would not display standard protection products
* BUG FIX - If setting enabled to allow admin's to view protected post content, then do not enforce the javascript page reloading.
* BUG FIX - Corrected issue with expiration protection for if last purchase date was empty it would allow access to protected content. - Thanks @ryan!

= 2.4.6 =
* BUG FIX - Corrected issue with expiration protection for if last purchase date was empty it would allow access to protected content. - Thanks @ryan!
* UPDATE - Added in conditional logic for expiration-status partial to account for admins that have access.

= 2.4.5 =
* BUG FIX - If setting enabled to allow admin's to view protected post content, then do not enforce the javascript page reloading.

= 2.4.4 =
* BUG FIX - Fixed issue with purchased and remaining shortcode which would not display standard protection products
* FEATURE - Filter added wc_pay_per_post_enable_javascript_expiration_refresh to disable javascript refresh protection

= 2.4.3 =
* BUG FIX - Corrected issue when protecting posts with membership they would not show up in purchased shortcode - Thanks @ryan!
* UPDATE - Changed the logic behind has_purchased function to be has_access instead to account for Membership protection.

= 2.4.2 =
* BUG FIX - Corrected bug which would cause admin screen to refresh when viewing an expired post - Thanks @ryan!
* BUG FIX - Corrected bug which would improperly set the expiration status of the post - Thanks @ryan!

= 2.4.1 =
* PREMIUM FEATURED - Added in support for Woo Memberships!!
* PREMIUM FEATURED - Added in support for Woo Subscriptions!!
* PREMIUM FEATURED - Added in javascript page refresh for page expiration protection

* UPDATE - Complete rewrite of majority of code base to put added emphasis on scalability
* UPDATE - Added in Monolog Logger for more robust debugging
* UPDATE - Updated to latest Freemius SDK for a wide range of account related updates
* UPDATE - Made the navigation menus a bit more friendly.

= 2.3.2 =
* BUGFIX - Fixed issue with template replacements not working in 2.3.1

= 2.3.1 =
* FEATURE - Added in new filter to hide the purchased content links from woocommerce receipt emails.
* UPDATE - Refactored a ton of code for performance increases!
* BUGFIX - Updated links in settings page to work with installs that are not in the root directory.

= 2.3.0 =
* FEATURE - Added in Debug tools to check if page view tables are created, and if WooCommerce products are created.
* FEATURE - Added in new shortcode parameter for the purchased shortcode, to allow to group by product ids!
* UPDATE - Added in timezone locale to date of last purchase for page view protection
* UPDATE - Added in Wordpress Version check for the Debug Screen.  Older versions of Wordpress do not have SiteHealth functions.
* UPDATE - Removed animated GIFs from getting started section and introduced more documentation at pramadillo.com
* UPDATE - Included latest version of symfony translation library
* UPDATE - Updated language translations to latest machine translations.  If anyone is wanting to help translate please reach out!

= 2.2.9 =
* UPDATE - Added in new Getting Started section
* UPDATE - Added in new Debug section
* UPDATE - Refactored functions to be more performant
* UPDATE - Dynamically pulling in change log from README.TXT
* UPDATE - Updated premium feature screen shots.
* BUG FIX - Corrected issue with Polylang support which was only querying the default language.
* BUG FIX - Fixed issue with orders in the Processing state and Page View protection
* BUG FIX - Fixed bug which wasn't displaying the protected content heading on the order page without filter.

= 2.2.8 =
* PREMIUM FEATURED - Added in Polylang support

= 2.2.7 =
* UPDATE - Added in saving permalinks after turning on the my account tab.

= 2.2.6 =

* PREMIUM FEATURE - Added ability to have a tab on the My Account section appear with purchased content
* PREMIUM FEATURE - Added in filter to change My Account Tab name
* PREMIUM FEATURE - Added in two actions before and after shortcode for My Account section

= 2.2.5 =

* PREMIUM FEATURE - Purchased content links now appear on Order Confirmation screen AND in all Order Receipt emails!
* PREMIUM FEATURE - Added in filter to change purchased content title on emails.

* UPDATE - Updated translations with latest content
* UPDATE - Removed unnecessary filter call.
* UPDATE - Added more documentation links and links to pramadillo.com for feature requests

= 2.2.4 =

* FEATURE - Added in expiration status attribute to purchased shortcode template
* UPDATE - Confirmed working with WooCommerce 3.7.x
* UPDATE - Updated Symphony SDK, Carbon SDK, and Freemius SDK to latest versions

= 2.2.3 =
* UPDATE - Updated Symphony SDK, Carbon SDK, and Freemius SDK
* UPDATE - Limited product list meta box to only published products.

= 2.2.2 =
* BUG FIX - Fixed issue with Fatal error when displaying pageviews remaining without having a end date
* BUG FIX - Fixed issue where if user purchased product again, it would not reset pageviews
* UPDATE - Updated Symphony SDK, Carbon SDK, and Freemius SDK
* UPDATE - Confirmed working with WP 5.1.1 and WC 3.6.1

= 2.2.1 =
* BUG FIX - Fixed issue on what's new page and GIANT Pramadillo taking over screen on free version!
* UPDATE - Updated Symphony SDK
* UPDATE - Confirmed working with WP 5.1 and WC 3.5.5

= 2.2.0 =
* BUG FIX - Fixed issue in pro version for Expiration timeframe, date/time of last order now comes from order_completed date rather than post_date
* UPDATE - Updated Freemius SDK to latest version
* UPDATE - Updated Carbon Library to latest version
* UPDATE - Updated Symfony Library to latest version

= 2.1.16 =
* BUG FIX - Fixed issue if admin's were allowed to view paid content, and comment restriction was enabled, to allow admins to view comments too.

= 2.1.15 =
* BUG FIX - Fixed plugin conflict with WC Email Verification by XL plugins

= 2.1.14 =
* BUG FIX - Fixed issue with PHP Warning on PHP 7.1
* UPDATE - Updated to latest Freemius SDK
* UPDATE - Confirmed compatibility with Wordpress 5.0 & WooCommerce 3.5.2
* UPDATE - Confirmed working, not pretty, but working with Gutenberg

= 2.1.13 =
* NEW FEATURE - Added in two new filters wc_pay_per_post_all_product_args and wc_pay_per_post_virtual_product_args
* UPDATE - Updated the virtual product filter to adhere to new WooCommerce meta values
* UPDATE - Addressed more pages to make them translatable
* BUG FIX - Corrected PHP warning message for invalid argument when using implode()

= 2.1.12 =
* BUG FIX - Corrected issue with debug code displaying on protected products

= 2.1.11 =
* BUG FIX - Fixed issue with comments being displayed through entire site instead of just on protected posts

= 2.1.10 =
* BUG FIX - Fixed issue where if multiple products were associated with post it would only look for the first product

= 2.1.9 =
* Updated composer to default to php 5.6 instead of php 7

= 2.1.8 =
* Modified codebase to conform with Wordpress coding standards.
* NEW PREMIUM FEATURE - Ability to turn comments off for JUST folks that have not purchased page
* NEW PREMIUM FEATURE - Added the ability to show how many pageviews / how much time was remaining before post expired.
* FIXED issue with premium page view expiration
* FIXED issue with help page tabs not working

= 2.1.7 =
* NEW PREMIUM FEATURE Ability to utilize product variations
* NEW Shortcode replacement for {{parent_id}} which is to be used with Variations to get the main product ID
* FIXED issue which help page tabs would not work

= 2.1.6 =
* REFACTOR refactored the way the Select2 javascript library was enqueued to minimize conflicts with other plugins using Select2

= 2.1.5 =
* FIXED minor bug with upgrade script that accounts for blank records on post_meta

= 2.1.4 =
* FIXED bug which if upgraded would still show as FREE license sometimes.
* UPDATED Freemius Wordpress SDK to latest version
* UPDATED POT File for translations
* UPDATED Spanish translation
* UPDATED French translation

= 2.1.3 =
* FIXED allow for multiple product ids to be show in shortcode
* FIXED issue with trial subscriptions which still showed upgrade to premium even though you were in premium trial

= 2.1.2 =
* FIXED PHP Notice on Upgrade complete page
* FIXED bug which did not account for custom post types in upgrade process
* FIXED bug in shortcode that did not account for custom post types

= 2.1.1 =
* FIXED bug which if toggle for allow admins to view protected content it would allow users to view protected content
* FIXED bug which was double encoding the restricted message before saving in database.

= 2.1.0 =
* Initial public release!

= 2.0.3 =
* fixed issue when activating and post_type options blank causing PHP notice
* Added text to clarify the Override Restricted Content Message
* Fixed issue when viewing posts in EXCEPT view that restricted content message would appear.
* Added new option to only show Virtual / Downloadable products in Products Dropdown
* Added English POT file for translations
* Added Spanish translation

= 2.0.0 =
* Complete Rewrite

= 1.4.9 =
* Changed dependency code for WC to work correctly with MU. Thanks @sdbox

= 1.4.8 =
* Tested Wordpress 4.8 Compatibility
* Tested WooCommerce 3.0.8 Compatibility
* Added in template wrapper functions to be able to integrate with more themes.

= 1.4.7 =
* Tested Wordpress 4.7 Compatibility
* Tested WooCommerce 2.6.11 Compatibility
* Laid the ground work for many new features
* Delay Restriction Coming Soon in PRO version
* Page View Restriction Coming Soon in PRO version
* Post Expiry Restriction Coming Soon in PRO version

= 1.4.6 =
* Added in a "Do Not Protect" option to the dropdown of the PPP Meta box.  You can now select that to remove restrictions from post.

= 1.4.5 =
* Changed the way I query the products to display the meta box on the admin pages.  This should correct issue with other plugin meta boxes not displaying previously inputted data.

= 1.4.4 =
* Changed the logic on custom post types.  Instead of including all post types by default and allowing users to exclude specific post types.  I now include only page, and post by default and then let users INCLUDE specific post types.
* Not sure why I didn't program it that way to begin with.  Sorry all!

= 1.4.3 =
* Updated the PURCHASED Shortcode to work with all custom post types by default.  Uses same Exclude post type functionality from settings screen.
* Fixed PHP Warning message due to type

= 1.4.2 =
* Excluded WooCommerce default custom post types from adding PPP Meta Box on.
* Added in field in settings for users to be able to exclude specific custom post types.

= 1.4.1 =
* Quick fix for the multiple select field for product ID.  Add in nopaging=true.

= 1.4 =
* Made it so if you are an ADMIN you can view the post content.  If you need to see what the Oops screen looks like, just use a non logged in user.
* Add in support for all registered custom post types, so you now do not need to hack the plugin to make it work for your custom post type!
* Made it easier to enter in product ids, you now have a multiple select box instead of just a text field
* Confirmed support for Wordpress 4.3
* Confirmed support for WooCommerce 2.4.5

= 1.3 =
* Added in the ability for multiple product IDs per post/page *
* Updated FAQ Section *
= 1.2.2 =
* Removed the pagination from the products listed out on the purchased page. *
= 1.2.1 =
* Fixed error displaying when debug mode is enabled for Missing argument 2 on get() function *
= 1.2 =
* Initial Release

== Upgrade Notice ==

= 3.4.1 =
Security hardening. Who can comment on protected posts now applies everywhere: with Nobody (the default) or Customers with access, comment lists elsewhere on the site no longer show protected posts' comments. Choose Everyone under Settings > Paywall to keep them visible.

= 3.4.0 =
Requires WordPress 6.6 and WooCommerce 6.9. Redesigned admin screens; settings are unchanged. In the post editor, choosing the default paywall message and saving deletes the post's own message. Security hardening.

= 3.3.0 =
Security hardening, and a fix for block editor saves that could remove a post's protection: check protected posts you have saved in the block editor, as protection already lost is not restored. Premium: customers whose WooCommerce Subscriptions plan subscription has lapsed now lose access.

= 3.2.35 =
Security hardening, plus a fix for a fatal error on the free version. Behaviour changes: without a premium licence, Delay, Page View and Expiry posts fall back to standard protection (expiry is not enforced); on HPOS sites, Expiry and Page View measure from the most recent qualifying order.

= 3.2.34 =
Behaviour change for Page View Restriction (premium): the configured number of views is now exact. Posts previously served one view more than configured, so customers on those posts get one fewer free view after updating. To keep the old behaviour, add: add_filter( 'wc_pay_per_post_enable_pageview_fix', '__return_false' );

= 3.2.32 =
Important security and bug fix release. 