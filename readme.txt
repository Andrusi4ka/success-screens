=== Success Screens for WPForms ===
Contributors: relevantas
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Ready-made success screens for WPForms: an animation, text and colors shown after a form is sent.

== Description ==

Build success screens under Success Screens in the admin menu: pick an
animation, write a title and text, add a button, set the colors and the
layout, and see it all in a live preview.

Each screen has a shortcode, [success_screen id="5"]. Paste it into
WPForms → your form → Settings → Confirmations → Message: after the form is
sent, the screen shows instead of the plain message, its animation playing
as it comes into view. WPForms smart tags such as {field_id="1"} work in the
screen's title and text.

Other shortcodes work in WPForms confirmation messages too. Only the
admin's own text is run, never what visitors type.

Settings: choose which roles have access to the plugin. Administrators
always have access.

Reports to Relevant: once a day, and when one of Relevant's plugins is
installed, updated, switched on or off or deleted, the site tells Relevant AS
its address, its WordPress and PHP versions, the plugin's version and the
newer one WordPress offers, how many users of each role have access, and the
role (never the name) of the user behind the change; also what the plugin
says of itself: its description, author, requirements, latest changes and the
pictures of its README. This is how Relevant knows where a fix is needed. Relevant
can ask the site to report or to update the plugin.

== Credits ==

Button icons: Font Awesome Free 7.3.1 by Fonticons, Inc.
(https://fontawesome.com), icons under CC BY 4.0. See assets/icons/LICENSE.txt.

== Installation ==

1. Plugins → Add New → Upload Plugin → choose success-screens.zip.
2. Activate. Success screens show in WPForms (Lite or Pro) confirmations, so WPForms should be active too.

== Changelog ==

= 1.1.4 =
* Updates: the site reads one small file of the latest release instead of asking GitHub's API, which allows few requests from one server. No more "Could not determine if updates are available" (HTTP status code: 403) where many sites or plugins share a server. This update itself may still meet it once: try again an hour later.

= 1.1.3 =
* New screenshots of the editor and of the list of screens, and an icon for the plugin.

= 1.1.2 =
* Reports to Relevant also tell what the plugin says of itself (description, author, requirements, latest changes, the pictures of its README) and which newer version WordPress offers, so Relevant sees at once which sites need an update.

= 1.1.1 =
* Reports to Relevant no longer hold user names, only the role of whoever made a change.
* The "Reports to Relevant" switch is gone from Settings. What is sent is listed in the plugin's description.
* A report that did not get through also goes out with the next visit to the admin.

= 1.1.0 =
* The site tells Relevant which version it has and when the plugin is updated, and Relevant can update the plugin from afar. If the site fails after such an update, the former version is put back.
* Settings: "Reports to Relevant" can be switched off.

= 1.0.2 =
* WPForms is no longer locked on: it can be deactivated or deleted while Success Screens is active, and WPForms Lite works too. Without WPForms, the plugin's pages show a notice.

= 1.0.1 =
* Fixed: the text color from the settings is used inside WPForms confirmations (WPForms painted the paragraphs dark grey).
* Fixed: Woodmart's primary color is the default for new screens also when it was never saved in Theme Settings, and with Woodmart presets.
* The button text color holds against themes that color links.
* Lists in the text keep their bullets next to centered text.

= 1.0.0 =
* First release.
* Success screens: three animations (Check burst, Ring and check, Circles) or none, title, text, button, style and alignment, with a live preview.
* Editor settings in groups: Animation, Content, Button, Style, Alignment.
* Button: background, text and border colors, corner radius.
* Button icon (Font Awesome Free: Solid, Regular, Brands, with search) or image from the media library, left or right of the text, any size. An icon takes the color of the button text.
* Color picker with opacity, an eyedropper and the theme's colors (Woodmart's own when it is the theme).
* New screens take Woodmart's primary color for the animation and the button (green without Woodmart).
* All Screens as tiles that play their animation; Copy shortcode, Duplicate and Delete.
* [success_screen id=""] shortcode for WPForms confirmation messages, with smart tags.
* Settings: which roles have access.
* Shortcodes in WPForms confirmation messages.
* "What's new" window after updates; updates from GitHub.
