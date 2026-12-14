<p align="center">
  <img src="https://raw.githubusercontent.com/108design/moodle-local_modalview/main/docs/branding/logo.svg" alt="108design Modalview logo" width="125" height="125">
</p>

# Modalview

Open a reading, video or SCORM activity in a dialog over the course. Learners can expand the dialog, open the activity as a full page or close it to return to the same place in the course.

## Screenshots

<details>
<summary>View two SCORM examples</summary>

| Resume a lesson | Answer a question |
| --- | --- |
| [![A SCORM lesson showing the saved observation and the contents panel](https://raw.githubusercontent.com/108design/moodle-local_modalview/main/docs/screenshots/tidal-rhythms.jpg)](https://github.com/108design/moodle-local_modalview/blob/main/docs/screenshots/tidal-rhythms.jpg) | [![A learner sees feedback on a question about low tide](https://raw.githubusercontent.com/108design/moodle-local_modalview/main/docs/screenshots/field-notes.jpg)](https://github.com/108design/moodle-local_modalview/blob/main/docs/screenshots/field-notes.jpg) |

</details>

## Set up your first activity

1. Install the plugin in `local/modalview` using Moodle’s plugin installer. Modalview supports Moodle 4.5 to 5.3.
2. In **Site administration → Plugins → Local plugins → Modalview**, turn on **Enable activity modals**. Leave **Open by default** set to **As a page** if you want to start with just one activity.
3. Edit the activity and choose how it opens under **Modalview opening behaviour**. Try a Page, Book, Folder, native H5P activity or SCORM package.
4. Open the activity from the course as a learner. Check that the frame fits the content and that learners can reach the activity controls.

The course’s **Modalview** list shows how each activity opens and which setting determines that choice. A new installation starts with dialogs disabled. Switching them off keeps your saved preferences.

## Choose where dialogs appear

An individual activity takes precedence over the activity type in the course, the course default, the site setting for that type and the site default, in that order. Choose **Inherit** to follow the next setting. Moodle still checks access to each activity.

You can show separate indicators on activity names and links in course text. Turning off an icon keeps the screen reader announcement. Optional previous and next links follow Moodle’s activity navigation.

Frontpage is optional. Links on a published Frontpage page and independent Frontpage activities can open in dialogs. The course page itself, its source activity, editors and revision history keep their regular pages.

Administrators can enable a generic profile for other activities. Check the full workflow first, especially for submissions, timed attempts and external tools.

## Choose a layout

In **Themes**, preview a template or make a copy. For a long reading, set the width and padding and let the content scroll. For a video, fit the dialog to the media or choose an aspect ratio. An explicit ratio works well for external players whose dimensions Moodle cannot read.

Choose whether the dialog starts maximised. **Reduce** returns it to its configured size. Each activity can override the opening size and colours. A slim action bar keeps the frame controls above the content, leaving the top right of the player free.

Administrators can share site themes. Editors with **Manage course modal themes** can make independent course copies. Changes to a shared theme affect every activity using it.

## SCORM packages

Choose the current window in the SCORM activity settings. Packages configured for a new window open through Moodle’s normal page. The dialog uses Moodle’s player, start form, access rules and attempt settings.

Keep the contents panel available if learners use it to move between learning objects. The **SCORM – package only** template hides Moodle’s player header, contents and navigation. Use it when the package provides its own controls. If you use `local_efscorm`, Modalview respects its direct entry setting for learners.

When learners close the dialog, Modalview keeps the player available while the learning object finishes and Moodle acknowledges its progress updates. If saving fails, choose **Try saving again**. **Close anyway** can discard unsaved progress. Closing the browser itself follows the behaviour of the package and Moodle.

Test multi-object SCORM 2004 packages in Moodle’s player before enabling dialogs. On Moodle 5.3, switching objects after the first one ended its session produced error 104 in both the standard player and the dialog. Check that the next object opens and reports its own result.

## Backup and privacy

Modalview stores course and activity settings and course themes. Backups include individual activity choices. Restoring course themes requires permission to manage them in the destination course. If a referenced theme is unavailable, the activity uses **Compact**. Moodle and the activity plugin manage submissions, grades and completion records.

## Licence

This release is available free of charge under the 108design Software License.

Read the [108design Modalview Software License](LICENSE.md) for the full terms.
