# Local player adapter example

This is a complete Moodle local plugin for developers using Modalview Focusmode's player adapter API v1. The files in this directory are licensed under GPL v3 or later. See [COPYING.txt](COPYING.txt). Modalview itself retains its separate licence.

The example finds marked player wrappers in native Page activities. It registers their intrinsic dimensions, applies resize notifications to a nested iframe and accepts source changes from your integration code. It stores no settings or personal data and has no administration page.

## Install and try the example

1. Use a development Moodle 4.5–5.3 site with Modalview Focusmode 1.14.0 or later, build 2026123000 or higher.
2. Copy this directory to Moodle's `local/modalviewexample`. The plugin files, including `version.php`, must be directly in that directory.
3. Open Site administration → Notifications to install it, or run `php admin/cli/upgrade.php --non-interactive` from the Moodle root.
4. Create a Page activity. In its HTML source, add the markup below and replace the example URL with your own trusted player URL. This placeholder address will not play a video.
5. Enable activity modals in Modalview. Set the Page to **In a modal** and select **Video** as its modal theme. Open it from the course as a learner.

```html
<div data-modalviewexample-player
     data-source-width="1920"
     data-source-height="1080">
  <iframe src="https://player.example.invalid/embed/123"
          title="Example lesson"
          allowfullscreen
          style="display:block;width:100%;height:100%;border:0"></iframe>
</div>
```

Use the player's original dimensions, including any controls that need space. A fixed Modalview theme ratio overrides the source ratio. Outside a suitable media dialog, registration returns `null` and the page retains its normal presentation.

Your Moodle editor and HTML policy must permit the wrapper's data attributes and the iframe. Confirm that they remain in the saved Page source. Use one marked wrapper with one visible player. Native video, H5P, supported ViMP players and SCORM retain Modalview's existing handling.

## Report a different source

When your player switches to a source with new intrinsic dimensions, dispatch this event from your Moodle-side integration module.

```js
const surface = document.querySelector('[data-modalviewexample-player]');
surface.dispatchEvent(new CustomEvent('modalviewexample:sourcechange', {
    detail: {width: 1080, height: 1920},
}));
```

The event is specific to this example. The underlying API call is `handle.update(event.detail)`. You can also supply `{aspectRatio: 9 / 16}`. Do not send the rendered iframe size back as the intrinsic size.

For cross-origin players, obtain source metadata through the provider's documented API. If it uses window messages, verify both the expected origin and the sending iframe before dispatching this event. This example does not read the remote document or accept provider messages.

## Adapt it to your project

Change the component name, PHP namespace, language filenames and AMD module name together. In `classes/local/output.php`, change the activity type and route filter to your target. Keep the native activity's existing login, access and availability checks.

If the activity plugin is yours, you can put this JavaScript in that plugin and load it with `$PAGE->requires->js_call_amd()`. An editor plugin can load the same integration for player embeds it provides. A separate local plugin is useful when adding support to an existing activity or provider. The API does not require a special Moodle plugin type.

For content mounted after Moodle's initial page load, call `init()` after the wrapper is inserted. Call the API's `unregister()` before replacing a player in a dynamic integration. The sample releases its registrations when the page closes. Modalview also detects removed elements.

## Files and rebuilding

`version.php` declares the dependency. `db/hooks.php` and `classes/local/output.php` load the adapter on Page views. `amd/src/player.js` contains the adapter. The supplied `amd/build/player.min.js` and its source map are ready for Moodle to load. `lang/en`, `lang/de` and `lang/de_du` contain the plugin name and privacy declaration. `classes/privacy/provider.php` declares that this example stores no personal data.

After editing the JavaScript, use Moodle's supported Node and Grunt setup from your Moodle checkout.

```sh
npx grunt amd --root=local/modalviewexample
php admin/cli/purge_caches.php
```

For a Moodle checkout with a `public` directory, install the plugin under `public/local/modalviewexample`. Run Grunt from the checkout root, where its Gruntfile and Node dependencies live, and use `npx grunt amd --root=public/local/modalviewexample`. The CLI scripts remain under the checkout's `admin/cli` directory. Keep generated files alongside the source.

## Licence

Copyright 2026 Andreas Giesen.

This example plugin is free software. You can redistribute it and modify it under the GNU General Public License as published by the Free Software Foundation, either version 3 of the License, or any later version.

It is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY, including the implied warranties of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See [COPYING.txt](COPYING.txt) for the full licence.
