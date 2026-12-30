# Changes

## 1.14.0

- Keep sizing responsive when an adapter changes the player’s intrinsic aspect ratio repeatedly.
- Decline player adapter registrations on SCORM entry pages as well as the SCORM player.

- Moodle plugins can register their own player surfaces, update the aspect ratio and respond to resizing through the public player adapter API v1.
- Section 6b of the licence covers independent extensions and adapters, including commercial distribution.

## 1.13.0

- Keep H5P Course Presentation, Interactive Book and loading content stable when a video theme is selected. Videos within these content types no longer resize the whole modal.
- Fit standalone H5P Interactive Video after its media dimensions are available, within the theme's width and height limits.
- Ignore rounding noise and use a stable display if repeated size changes would make the modal flicker.

## 1.12.2

- Show the inherited opening preference and its source below the opening choice in course, activity type and native activity forms, including new activities.
- Explain the difference between inherited parent preferences and the saved effective activity setting.

## 1.12.1

- Show Modalview Focusmode settings in new and existing activity forms only when the activity type is enabled site-wide.
- Retain saved opening and appearance preferences while the type is blocked.

## 1.12.0

- Detect the installed ViMP activity and Tiny embed layout extensions separately.
- Show adapted integration or general display in global and course settings, with guidance when extensions are missing.
- Preserve existing availability, opening preferences and themes.

## 1.11.0

- Include ViMP's existing media display adjustments in the support status. Its site-wide availability remains an independent administrator choice.

## 1.10.0

- Show display support and site-wide availability separately in the global and course activity type lists.
- Allow administrators to block any activity type, including types with a tailored Modalview Focusmode display. A site-wide block takes precedence over course and activity opening preferences.
- Keep existing type availability, themes and opening preferences when upgrading.

## 1.5.0

- **Use activity settings** now follows the SCORM activity even when another player requests direct entry.

## 1.4.0

- This release adds the Moodle Marketplace distribution permission, clarifies how usage rights can end and updates the file headers. The guide now covers SCORM progress, quiz results and a limitation when switching learning objects in Moodle 5.3.

## 1.3.1

- Keep the complete SCORM stage visible when reducing an initially maximised modal. The empty-edge crop can shrink with the player while its measured aspect ratio stays stable.

## 1.3.0

- Optional maximised opening in themes, with an individual activity override. The default remains not maximised.
- Activity background and title-bar colours can use the theme or the shared OKLCH-first picker, with automatic contrast.
- Retain these activity preferences when backing up and restoring courses or modules.

## 1.2.3

- Prevent repeated SCORM modal resizing caused by fractional viewport widths.

## 1.2.2

- Use the supplied Modalview product logo throughout the plugin.

- Fit supported SCORM stages without their empty outer gutter; use the modal background beneath the stage.
- Remove empty media spacing and recognise native H5P content surfaces as well as video players.
- Optional slim action bar above the content, preserving access to package controls in the top-right corner.

## 1.2.1

- Allow learners to open a SCORM package directly through Moodle’s native start form.
- Stable media sizing for supported SCORM player stages without continuous resizing or fractional-zoom scrollbars.
- Recognise native SCORM 2004 save acknowledgements with sequencing notices and prevent a learning object from reopening during modal close.
- Retry failed saves or leave after confirming a warning about potentially unsaved progress; keep visible exit bars reachable.

## 1.2.0

- SCORM – package only template, with independent theme options for Moodle's SCORM header, contents and navigation.
- Correct player width, compact preview/review labels and internal scrolling for fixed-height themes.
- Keep the dialog dimensions when the SCORM player requests the full window.

## 1.1.0

- Native SCORM modal profile using the existing themes and native navigation.
- Controlled modal close with progress commit, learning-object unload and acknowledged native tracking writes.
- Responsive SCORM player sizing and contextual help.

## 1.0.0

First stable release for Moodle 4.5–5.3.

- Activity dialogs with website, activity-type, course and individual activity preferences.
- Global and course themes, reusable templates, a layout sketch and example previews.
- Media sizing within configurable width and height limits, with a video template and native H5P Interactive Video support.
- Independent indicator preferences for activity entries and activity links, including course overrides.
- Optional Frontpage integration with course pages kept outside modal targets.
- Native course backup and restore, separate course-theme management permission and contextual help.
