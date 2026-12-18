# The beacon

Reports to the centre (the Plugin Monitor plugin) which of our plugins a site has. The same folder goes into every plugin, unchanged.

## Adding it to a plugin

1. Copy this folder into the plugin as `beacon/`.
2. In the plugin's main file, before its own code:

   ```php
   require_once __DIR__ . '/beacon/load.php';
   Relevant_Beacon_Loader::plugin( 'my-plugin', __FILE__, 'My Plugin', 'capability_that_lets_one_use_it', 'Owner/repository' );
   ```
3. In `uninstall.php`, after the plugin's own cleaning (in a multisite: for every site):

   ```php
   require_once __DIR__ . '/beacon/load.php';
   Relevant_Beacon_Loader::uninstall( 'my-plugin' );
   ```
4. On the settings page: `Relevant_Beacon_Setting::register( $group )` on `admin_init`, and `Relevant_Beacon_Setting::render()` inside the form.

The latest GitHub release must have the plugin as `my-plugin.zip`: that is what "Update" in the centre installs.

## Good to know

- The centre can ask for two things, each signed: report now, update one of our plugins. After an update the site is checked; if it fails, the former version is put back.
- A folder with `.git` in it is never updated.
- Several plugins on one site: only the newest copy runs, for all of them. After a change here, raise the version in `load.php`.
- `class-relevant-beacon-loader.php` may come from an older copy: keep its public methods.
- Nothing runs on the site's own pages. Signals go out from the admin (after the page is sent) and from WP-Cron.
- Without a public key in `config.php` the beacon does nothing.
- Stored in options named `relevant_beacon_…`, removed with the last of our plugins.
