<img src="docs/icon.svg" width="96" alt="" align="right">

# Success Screens for WPForms

Ready-made success screens for WPForms: an animation, a title, text and a button, shown in place of the plain message after a form is sent.

![The success screen editor: settings in groups on the left, live preview on the right](docs/screenshot.png)

![All screens as cards, each with its shortcode](docs/screenshot-screens.png)

## What it does

- **Animations**: Check burst, Ring and check, Circles, or none. Size, speed and colors are adjustable.
- **Content**: a title and text. WPForms smart tags such as `{field_id="1"}` work in both, and shortcodes work in the text.
- **Button**: text, link, colors, border and corner radius, plus an optional icon (Font Awesome Free) or an image, placed left or right of the text.
- **Style and alignment**: background, border, corners, shadow, alignment and padding.
- **Colors**: a color picker with opacity, an eyedropper and the theme's colors. With Woodmart, its primary color is the default.
- **Live preview** while editing, and a tile view of all screens with Copy shortcode, Duplicate and Delete.

## How to use

1. Go to **Success Screens → Add New Screen**, set it up and publish it.
2. Copy its shortcode, for example `[success_screen id="5"]`.
3. In WPForms, open **your form → Settings → Confirmations**, choose **Message** and paste the shortcode.

When the form is sent, the screen appears and its animation plays as it comes into view.

Only the admin's own text runs as shortcodes. Anything a visitor types is shown as plain text.

## Settings

Under **Success Screens → Settings**, choose which roles can use the plugin. Administrators always can.

## Reports to Relevant

Once a day, and when one of Relevant's plugins is installed, updated, activated, deactivated or deleted, the site tells Relevant AS its address, its WordPress and PHP versions, the plugin's version and the newer one WordPress offers, how many users of each role have access, and the role (never the name) of the user behind the change; also what the plugin says of itself: its description, author, requirements, latest changes and the pictures of its README. This is how Relevant knows where a fix is needed. Relevant can ask the site to report or to update the plugin. Nothing runs on the site's own pages.

See [beacon/README.md](beacon/README.md).

## Requirements

- WordPress 6.5 or later, PHP 7.4 or later
- WPForms (Lite or Pro)

## Installation

Download `success-screens.zip` from the latest release, then go to **Plugins → Add New → Upload Plugin**. Updates then come from this repository's releases.

Uninstalling the plugin removes its screens and settings from the database. Files in the media library are kept.

## Credits

Button icons: [Font Awesome Free](https://fontawesome.com) 7.3.1 by Fonticons, Inc., under CC BY 4.0 (see `assets/icons/LICENSE.txt`).
Color picker: [Pickr](https://github.com/simonwep/pickr), MIT.
Updates: [Plugin Update Checker](https://github.com/YahnisElsts/plugin-update-checker), MIT.

## Author

[Relevant AS](https://relevant.no/)

## License

GPLv2 or later.
