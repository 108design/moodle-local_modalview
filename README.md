<p align="center">
  <img src="https://raw.githubusercontent.com/108design/moodle-local_modalview/main/docs/branding/logo.svg" alt="108design Modalview Focusmode logo" width="125" height="125">
</p>

# Modalview Focusmode

Open a Moodle activity over the course page. A learner can check a short list, turn a page in a book or work through a SCORM lesson, then close the dialog and pick up where they left off in the course.

**Modalview Focusmode** keeps the course visible around the dialog. Choose **Expand** for **Focusmode**. The same dialog fills the browser window and the activity stays open. **Reduce** brings the course back into view.

## Screenshots

<details>
<summary>Compare the dialog and Focusmode, then explore activities, themes and settings</summary>

The first two images show the same slide in the German iSpring course *Cybersecurity – Jährlicher Auffrischungskurs*. Select any image to see it at full size.

| Dialog · In the course | Focusmode · Maximised |
| --- | --- |
| [![The Cybersecurity lesson opens over the dimmed course page with room around the dialog](https://raw.githubusercontent.com/108design/moodle-local_modalview/main/docs/screenshots/scorm-modal.jpg)](https://github.com/108design/moodle-local_modalview/blob/main/docs/screenshots/scorm-modal.jpg) | [![The same slide fills more of the window, with a dark background matching the iSpring player](https://raw.githubusercontent.com/108design/moodle-local_modalview/main/docs/screenshots/scorm-focusmode.jpg)](https://github.com/108design/moodle-local_modalview/blob/main/docs/screenshots/scorm-focusmode.jpg) |

| Book · Chapter navigation | Page · A short checklist |
| --- | --- |
| [![A wide book dialog shows a chapter beside its table of contents](https://raw.githubusercontent.com/108design/moodle-local_modalview/main/docs/screenshots/book.jpg)](https://github.com/108design/moodle-local_modalview/blob/main/docs/screenshots/book.jpg) | [![A compact page dialog shows a checklist for sending a proposal](https://raw.githubusercontent.com/108design/moodle-local_modalview/main/docs/screenshots/page.jpg)](https://github.com/108design/moodle-local_modalview/blob/main/docs/screenshots/page.jpg) |

| Themes · Seven starting points | Colours · Match the player |
| --- | --- |
| [![Course themes list with separate Video and SCORM templates and actions to preview or duplicate each one](https://raw.githubusercontent.com/108design/moodle-local_modalview/main/docs/screenshots/themes.jpg)](https://github.com/108design/moodle-local_modalview/blob/main/docs/screenshots/themes.jpg) | [![The colour picker shows the player background colour next to the theme layout preview](https://raw.githubusercontent.com/108design/moodle-local_modalview/main/docs/screenshots/colours.jpg)](https://github.com/108design/moodle-local_modalview/blob/main/docs/screenshots/colours.jpg) |

| SCORM · Hide or keep package controls | Activity · Start in Focusmode |
| --- | --- |
| [![Direct entry with the Moodle SCORM header, contents and navigation hidden](https://raw.githubusercontent.com/108design/moodle-local_modalview/main/docs/screenshots/scorm-settings.jpg)](https://github.com/108design/moodle-local_modalview/blob/main/docs/screenshots/scorm-settings.jpg) | [![The activity uses In a modal with Opening size set to Maximised](https://raw.githubusercontent.com/108design/moodle-local_modalview/main/docs/screenshots/opening-size.jpg)](https://github.com/108design/moodle-local_modalview/blob/main/docs/screenshots/opening-size.jpg) |

</details>

## Set up your first activity

1. Install the [release ZIP](https://github.com/108design/moodle-local_modalview/releases/latest) in `local/modalview` using Moodle’s plugin installer. Modalview Focusmode supports Moodle 4.5 to 5.3.
2. Go to **Site administration → Plugins → Local plugins → Modalview Focusmode** and turn on **Enable activity modals**. Leave **Open by default** set to **As a page** to try one activity first.
3. Edit a Page or Book. Under **Modalview Focusmode opening behaviour**, set **Open** to **In a modal** and choose a **Modal theme**. Save your changes.
4. Open the activity from the course as a learner. Try **Expand**, **Reduce** and **Close activity**.

To start directly in Focusmode, keep **In a modal** and set **Opening size** to **Maximised**. Choose **Not maximised** for the smaller dialog. **As a page** opens the regular Moodle page and bypasses the dialog.

## Match the layout to the activity

In the course, open **Modalview Focusmode → Themes**. Preview a template or duplicate it to make a course theme. **Show layout** gives you a sketch of the frame, title bar, controls and content as you edit.

- **Compact** fits a short Page to its content. **Reading view** gives a Book more room for chapters and navigation.
- **Video** fits the dialog to a media player. Set an aspect ratio if the player cannot report its dimensions.
- **SCORM – package only** opens the package directly and leaves navigation to the package. Check that learners can reach every part of the lesson with its own controls.

Administrators can share site themes. Editors with **Manage course modal themes** can make independent course copies. Editing a shared theme changes every activity that uses it. You can override colours and opening size for a single activity.

## Start a SCORM lesson in Focusmode

1. Set the SCORM activity to display in the current window. Packages configured for a new window follow Moodle’s regular launch process.
2. Duplicate **SCORM – package only**. In the screenshots the course copy is called *Focus mode*. Under **SCORM in a modal**, keep **Open the package directly** and set **Moodle SCORM header**, **Moodle SCORM contents** and **Moodle SCORM navigation** to **Hide**.
3. Choose **Slim action bar** so the dialog controls sit above the player. In **Colours**, choose **Custom colours**. Match the content and title bar backgrounds to the player. This example uses `#201F24` for both.
4. Save the theme. In the activity, open **Modalview Focusmode opening behaviour**. Set **Open** to **In a modal**, select your copy under **Modal theme** and set **Opening size** to **Maximised**. Save the activity.

Learners now go straight from the course to the maximised package. **Close activity** takes them back to the course. To offer the smaller dialog first, choose **Not maximised**. Learners can then switch to Focusmode with **Expand**, as shown in the first two screenshots.

If learners need Moodle’s contents tree to move between learning objects, choose **Use activity settings** for **Moodle SCORM contents**. You can set the header and the previous and next controls independently.

For **SCORM entry**, choose **Use activity settings** to follow the SCORM activity. It determines whether learners skip the entry page on their first visit, on every visit or never. **Opening size** controls whether the dialog starts maximised.

### Progress and attempts

Moodle checks access and attempt limits. When a learner closes the dialog, Modalview Focusmode keeps the player available while the learning object finishes and Moodle acknowledges its progress updates. If saving fails, choose **Try saving again**. **Close anyway** can discard unsaved progress. Closing the browser itself follows the behaviour of the package and Moodle.

Test SCORM 2004 packages with multiple learning objects in Moodle’s player before enabling dialogs. In a Moodle 5.3 test, switching objects after the first one ended its session produced error 104 in both the standard player and the dialog. Check that the next object opens and reports its own result.

## Choose which links open in a dialog

In **Modalview Focusmode → Activities**, check how each activity opens and where that setting comes from. Moodle applies the first explicit choice in this order.

1. The individual activity
2. The activity type in this course
3. The course default
4. The site setting for the activity type
5. The site default

Choose **Inherit** to follow the next setting. A new installation starts with dialogs disabled. Switching them off keeps your saved preferences. Moodle still checks access to each activity.

You can show separate indicators on activity names and links in course text. Turning off an icon keeps the screen reader announcement. Optional previous and next links follow Moodle’s activity navigation.

You can also open folders and native H5P activities in dialogs. In the activity type list, **Support** describes the display and **Availability** controls whether modals are permitted. Administrators can block any type site-wide, including types adapted by Modalview Focusmode. A course or activity cannot override that block. Opening and theme preferences are retained. Before enabling general display for another type, check the full workflow, especially submissions, timed attempts and external tools.

For ViMP, the global and course lists check the installed activity plugin and Tiny embed plugin separately. **Adapted ViMP integration available** means their matching layout extensions were detected. **General display only** means the player can still use the ordinary modal view when enabled, but automatic sizing may leave extra space or use a fallback aspect ratio. A notice explains when a compatible ViMP plugin is needed. The check leaves existing availability and theme choices in place.

If you use Frontpage, links on published pages and independent Frontpage activities can open in dialogs. The course page itself, its source activity, editors and revision history keep their regular pages.

## Backup and privacy

Modalview Focusmode stores course and activity settings and course themes. Backups include individual activity choices. Restoring course themes requires permission to manage them in the destination course. If a referenced theme is unavailable, the activity uses **Compact**. Moodle and the activity plugin manage submissions, grades and completion records.

## Licence

This release is available free of charge under the 108design Software License.

Read the [108design Modalview Software License](LICENSE.md) for the full terms.
