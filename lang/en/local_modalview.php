<?php
// This file is part of Moodle - https://moodle.org/
/**
 * English interface text.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
$string['pluginname'] = 'Modalview Focusmode';
$string['profile_media'] = 'Video';
$string['display_sizing'] = 'Sizing behaviour';
$string['sizing_standard'] = 'Window or content';
$string['sizing_media'] = 'Fit media aspect ratio';
$string['display_sizing_help'] = '"Fit media aspect ratio" keeps a single main video or embedded player in proportion within the maximum width and height. Both limits apply to the entire modal, including padding and its title bar. For H5P, video sizing applies only to standalone Interactive Video. Course Presentation, Interactive Book and unknown or loading content keep a stable area within the same limits, even with the "Video" theme. Videos inside a book or presentation do not resize the whole modal. Colours and controls still follow the theme; additional content can scroll.';
$string['display_mediaratio'] = 'Media aspect ratio';
$string['mediaratio_auto'] = 'Automatic';
$string['display_mediaratio_help'] = '"Automatic" reads the intrinsic dimensions of a single main video after its metadata loads. The loading area stays stable until reliable measurements are available. Embedded players without intrinsic dimensions use the configured fallback ratio or 16:9. An explicit ratio applies to suitable media; H5P books and presentations keep a stable area. Repeated alternating measurements also fall back to a stable area. The player retains its own fitting behaviour; a different source ratio may show bars.';
$string['mediawidth'] = 'Maximum modal width';
$string['mediawidth_help'] = '100–3840 pixels or 10–100 %/vw. The supplied value is 80 vw. Width and height are maximum limits: the aspect ratio can make the result smaller. % uses the available modal area; vw uses the viewport width. The modal retains a margin inside the viewport.';
$string['mediaheight'] = 'Maximum modal height';
$string['mediaheight_help'] = '100–2000 pixels or 10–100 %/vh. The supplied value is 60 vh. The aspect ratio is preserved within both maximum limits. % uses the available modal area; vh uses the viewport height. Title bar, borders, padding and other activity content count towards this height.';
$string['previewmedia'] = 'Example video area';
$string['activitytype'] = 'Activity type';
$string['modalview:manage'] = 'Manage activity opening preferences';
$string['openingregion'] = 'Opening behaviour';
$string['opening'] = 'Open';
$string['opening_help'] = 'Choose how this activity opens from course and Frontpage links. "Inherit" uses the next broader setting: course activity type, course, website activity type and website. These settings appear only for activity types enabled site-wide. Blocking a type hides them and retains saved preferences. Access restrictions and the Frontpage course page exclusion always apply. The inherited opening preference and its source appear below this field, including before a new activity is saved. This shows the saved parent preferences, independently of the current selection.';
$string['mode_inherit'] = 'Inherit';
$string['mode_page'] = 'As a page';
$string['mode_modal'] = 'In a modal';
$string['profile'] = 'Modal theme';
$string['profile_help'] = 'Choose a global theme, a theme from this course, or inherit the broader selection. This is independent of the opening preference. On Modalview Focusmode settings pages, the preview icon shows the current choice without saving. Global themes are managed by administrators; course themes require the separate course theme permission.';
$string['profile_inherit'] = 'Inherit';
$string['profile_compact'] = 'Compact';
$string['profile_information'] = 'With activity information';
$string['profile_custom'] = 'Legacy individual display';
$string['option_inherit'] = 'Use the inherited value or profile';
$string['option_show'] = 'Show';
$string['option_hide'] = 'Hide';
$string['option_compact'] = 'Compact';
$string['option_comfortable'] = 'Comfortable';
$string['option_standard'] = 'Standard';
$string['option_wide'] = 'Wide';
$string['option_maximised'] = 'Maximised';
$string['display_title'] = 'Title in the modal header';
$string['display_icon'] = 'Activity icon';
$string['display_description'] = 'Activity description';
$string['display_completion'] = 'Completion controls';
$string['display_navigation'] = 'Activity navigation';
$string['display_spacing'] = 'Content spacing';
$string['display_size'] = 'Modal width';
$string['operation'] = 'Availability';
$string['enabled'] = 'Enable activity modals';
$string['enabled_help'] = 'This is the website-wide switch. When it is off, every activity opens as a page, including activities with a saved modal preference. When it is on, “Open by default” supplies the website default and narrower settings can override it. Turning the switch off preserves all saved preferences.';
$string['compatibility'] = 'Additional activity types';
$string['generictypes'] = 'Use the generic display profile';
$string['generictypes_help'] = 'Additional installed activity types are configurable in their normal settings. Select a type here only after checking its view, tabs, forms and any assessment workflow. Enabling a type makes its saved modal preferences effective. Native subpages can stay in the modal when Moodle confirms the same activity context. External destinations and pages outside that context use normal pages.';
$string['effective'] = 'Saved effective setting';
$string['effectivevalue'] = '{$a->mode}. Source: {$a->source}.';
$string['inheritedopening'] = 'Inherited opening preference: {$a->mode}. Source: {$a->source}.';
$string['source_website'] = 'website default';
$string['source_websitetype'] = 'website activity type';
$string['source_course'] = 'course default';
$string['source_coursetype'] = 'activity type in this course';
$string['source_activity'] = 'this activity';
$string['reason_disabled'] = 'Activity modals are currently disabled for this website.';
$string['reason_unavailable'] = 'This activity is not available in a modal.';
$string['reason_unsupported'] = 'This activity type is not enabled for modal display.';
$string['reason_frontpagecourse'] = 'This activity is the Frontpage course page and always opens as a course page.';
$string['reason_frontpageembedded'] = 'This Frontpage content is permanently embedded in its course.';
$string['reason_frontpageadapter'] = 'This Frontpage version does not provide the required reader integration.';
$string['newactivity'] = 'The effective setting is calculated after this activity is saved.';
$string['cascade_desc'] = 'Opening preferences follow this order: website, website activity type, course, activity type in the course, individual activity. Each explicit setting overrides the broader setting. Access and display exclusions take precedence.';
$string['types'] = 'Activity types';
$string['types_desc'] = 'Support and availability are separate. Users with website configuration permission can enable or block every activity type site-wide; opening and theme preferences follow the settings hierarchy.';
$string['saved'] = 'Opening preferences saved.';
$string['loading'] = 'Loading activity…';
$string['openpage'] = 'Open as a page';
$string['expand'] = 'Expand';
$string['reduce'] = 'Reduce';
$string['close'] = 'Close activity';
$string['loadfailed'] = 'The activity could not be displayed. Open it as a page to continue.';
$string['dirtytitle'] = 'Discard unsaved changes?';
$string['dirtybody'] = 'Changes in this activity have not been saved. Continue editing or discard the changes before leaving.';
$string['discard'] = 'Discard changes';
$string['keepediting'] = 'Continue editing';
$string['busy'] = 'The activity is processing a submission. Wait for it to finish before closing.';
$string['opensmodal'] = 'Opens in a dialog';
$string['notmodal'] = 'This activity currently opens as a page.';
$string['toomanycontexts'] = 'Close an open activity dialog before opening another one.';
$string['privacy:metadata'] = 'Modalview Focusmode stores activity display configuration without user identifiers. Moodle manages temporary session navigation, completion and its own event records.';
$string['helptopics'] = 'Help topics';
$string['helpmore'] = 'More in the help panel';
$string['help_inheritance'] = 'Inherited preferences';
$string['help_inheritance_brief'] = 'The main switch controls whether modals are available. The website default can be overridden by narrower preferences.';
$string['help_inheritance_article'] = '<p>“Enable activity modals” is the main switch. When it is off, every activity opens as a page, even if a course or activity has a saved modal preference. Saved preferences are retained.</p><p>When the switch is on, “Open by default” supplies the website default. “As a page” keeps ordinary Moodle views while allowing selected types, courses or activities to use modals. “In a modal” opens suitable activities in dialogs by default. Access restrictions and display exclusions always apply.</p><p>The order is website, website activity type, course, course activity type and individual activity. Each explicit setting overrides the broader setting. “Inherit” follows that broader setting.</p><p>Below the opening choice, the inherited opening preference shows what “Inherit” would use and where it comes from, even when an explicit choice is selected. It uses the parent preferences saved when the form was loaded. The separate saved effective setting in the activity form describes the saved activity, not an unsaved selection. Saving an inherited choice removes the previous opening exception.</p><p>“Modal indicators” separates activity entries from freely placed activity links. Each has a site default and an independent course override. Activity entries include course lists, the course index and Frontpage activity cards. Links in text remain separate. These preferences affect visible hint icons only; opening preferences and screen-reader announcements are retained.</p>';
$string['help_appearance'] = 'Modal appearance';
$string['help_appearance_brief'] = 'A modal theme determines the frame, visible information, colours and content padding.';
$string['help_appearance_article'] = '<p>“Modal appearance” selects a theme whenever an activity opens in a modal, including exceptions to the website default “As a page”. Opening behaviour and theme selection inherit independently.</p><p>“Compact” uses a standard width and 12 px of content padding. “Ultracompact” uses 8 px of padding and smaller actions at the top right on a solid contrasting backing, without a title bar. “With activity information” uses a wide frame, 24 px of padding and the activity description. “Reading view” uses a wide frame, 32 px of padding and activity navigation. Completion controls remain available in all supplied templates.</p><p>The default base is solid white. “Follow site theme” uses the active Moodle theme’s background and text colours. Activity-owned backgrounds remain above the modal base.</p><p>Website navigation and the theme footer are omitted. Native submission and grading controls remain part of the activity. “Open as a page” leaves the dialog.</p><p>Under “Frame controls”, “Slim action bar” places the three compact icons in a separate row above the content, without a title. This keeps package controls in the top-right corner accessible. The row counts towards the maximum modal height. Existing title bars and overlays remain selectable.</p><p>“Opening size” defaults to “Not maximised”. “Maximised” starts the modal at the available browser window size, with its normal dimensions retained for Reduce. The activity form can inherit or override the theme’s start choice. Under “Colours”, activities can keep the theme colours or set their own two backgrounds with the same OKLCH-first picker. Text and icon contrast follows automatically. Course and module backups retain these activity exceptions.</p><p>“Media fallback ratio” on an activity supplies missing media dimensions without changing the shared theme. With automatic sizing, reliable player dimensions take priority, followed by the activity fallback, the embed fallback and 16:9. A fixed theme ratio stays fixed. Tiny ViMP can store a fallback with each new embed. ViMP wrapper sizing retains the external player; connection guidance remains scrollable. Width and height limits, backgrounds and opening size still come from the selected theme and the permitted activity exceptions.</p>';
$string['help_frontpage'] = 'Frontpage';
$string['help_frontpage_brief'] = 'The selected Frontpage course page always stays a regular course page.';
$string['help_frontpage_article'] = '<p>Independent published Frontpage activities can open in a modal. Accessible activity links from Frontpage can also use modal display.</p><p>The activity selected as a Frontpage course page is always excluded, including direct links to that activity. The course page itself can open other activities in dialogs. Permanently embedded content, editors and revision history keep their normal pages.</p>';
$string['help_compatibility'] = 'Suitable activity views';
$string['help_compatibility_brief'] = '“Support” describes the display; “Availability” shows whether the type can use modals. Administrators can enable or block every type site-wide through its row actions. Opening and theme preferences remain separate.';
$string['help_compatibility_article'] = '<p>“Support” describes how an activity type is displayed. “Adapted by Modalview Focusmode” identifies activity-specific display adjustments. “General display” uses the activity’s ordinary embedded view. Support is independent of availability.</p><p>“Enabled” permits modals without requiring them. “Not enabled” blocks modals across all courses, including individual activity choices. Existing opening and theme preferences are retained. The main switch, course access and activity exclusions still apply.</p><p>Users with website configuration permission can enable or block every type through its row actions, including from the course list. The confirmation applies to the whole website. Course managers see both columns but cannot change site-wide availability. “Edit” changes opening and theme preferences in the current scope.</p><p>“As a page” is an opening preference: a more specific activity choice can override it. A site-wide block cannot be overridden by a course or activity. “Inherit” follows the next broader opening or theme setting. Hover over either icon or focus it with the keyboard to read its tooltip. Reload an open course page after changing availability.</p><p>Activity-specific adjustments cover Page, Book, Folder, Moodle’s native H5P activity, SCORM and independent Frontpage activities. ViMP also has tailored player adjustments when using “Fit media aspect ratio”. Its website-wide availability remains independent. Before enabling general display for another type, check its views, tabs, forms and assessment workflows. Native subpages can retain the modal when Moodle confirms the same activity context. Other destinations open as ordinary pages.</p><p>ViMP activity support and Tiny ViMP embeds are checked separately against the installed layout extensions. The activity type list reports "Adapted ViMP integration available" or "General display only". A missing-extension notice explains the limitation. This is separate from site-wide availability: the check does not enable or block a type. With general display, the player may retain extra space and media sizing can use the configured fallback ratio. A detected integration still requires a usable player and the user\'s normal ViMP access. If the notice appears, ask your administrator for a ViMP plugin with the matching layout extensions. An unfamiliar implementation is reported as general display until its integration is recognised.</p>';
$string['searchbarfilters'] = 'Filter';
$string['searchbardisplay'] = 'Display';
$string['searchbarreset'] = 'Reset filters';
$string['searchbarremove'] = 'Remove filter: {$a}';
$string['searchbarloading'] = 'Loading results …';
$string['searchbarerror'] = 'The results could not be updated. Please submit the search again.';
$string['searchactivities'] = 'Search activity names';
$string['defaultbehaviour'] = 'Default behaviour';
$string['defaultopening'] = 'Open by default';
$string['defaultopening_help'] = 'Choose the website default when “Enable activity modals” is on. “As a page” uses the ordinary Moodle view; activity type, course and individual activity settings can still choose “In a modal”. “In a modal” opens suitable activities in dialogs by default. Turning off “Enable activity modals” makes every activity open as a page, regardless of these preferences.';
$string['activityopeningregion'] = 'Modalview Focusmode opening behaviour';
$string['profile_reading'] = 'Reading view';
$string['profile_site'] = 'Follow site theme';
$string['themes'] = 'Themes';
$string['help_themes'] = 'Manage modal themes';
$string['help_themes_brief'] = 'Administrators define themes centrally. Editing a theme updates every place that selects it.';
$string['help_themes_article'] = '<p>Administrators manage global themes in Modalview Focusmode → Themes. Course editors with “Manage course modal themes” can use the course’s Themes tab to create course themes or copy supplied, global and course themes. A course copy is independent of its source and is offered only in its own course.</p><p>The course permission initially follows existing Modalview Focusmode management permissions and can be withdrawn separately. Existing course themes remain selectable by people who can configure Modalview Focusmode. Global themes can be copied from a course; editing the original requires site administration permission.</p><p>The outer focus outline controls the modal container’s focus ring. The inner border has separate settings. Buttons and form controls retain their own focus indicators. Custom colours use opaque OKLCH or HEX values; text and frame icons choose contrast automatically.</p><p>Each level from website to individual activity selects a complete theme or inherits the broader selection. Activities can additionally override the opening size and the two background colours. Saving a theme affects its uses in that scope. Only unused custom themes can be deleted. Supplied templates remain available as starting points.</p><p>Course backups include course themes. Restore copies and remaps them when the restoring user can manage themes in the destination course. Existing destination rules and global themes remain intact. Global theme references are retained if available; missing references use Compact. Without course theme authoring permission, unavailable course theme references also use Compact.</p>';
$string['themes_desc'] = 'Themes define the complete modal appearance. Duplicate a supplied template or create a named theme. Editing a theme affects every rule that selects it.';
$string['themeidentity'] = 'Theme';
$string['themecolours'] = 'Colours';
$string['themesurface'] = 'Background mode';
$string['surface_white'] = 'White';
$string['surface_site'] = 'Follow site theme';
$string['surface_colour'] = 'Custom colours';
$string['themesurface_help'] = 'White is the default solid base. Follow site theme uses the active Moodle theme’s background and text colours. Custom colours provide separate backgrounds for the title bar and content base; text and frame icons automatically contrast with them. Activity-owned backgrounds remain intact.';
$string['themebackground'] = 'Content background';
$string['themeheaderbackground'] = 'Title bar background';
$string['themebackground_help'] = 'Choose an opaque background with the OKLCH-first colour picker, or switch to HEX. Text automatically uses a contrasting colour.';
$string['themeheaderbackground_help'] = 'Choose the title-bar and compact-action backing colour with the OKLCH-first picker or HEX. Text and icons automatically use a contrasting colour.';
$string['themepadding'] = 'Content padding (px)';
$string['themepadding_help'] = 'Inner spacing around the embedded activity content, from 0 to 64 pixels. On narrow screens the padding is limited to 16 pixels.';
$string['themeinvalid'] = 'Check the colours, padding and custom dimensions. Colours accept opaque HEX or OKLCH values.';
$string['themeconflict'] = 'The theme list has changed. Reload this page before saving.';
$string['themenameused'] = 'A theme with this name already exists.';
$string['thememissing'] = 'Unavailable theme (uses Compact)';
$string['themeimported'] = 'Retained display {$a}';
$string['themeinuse'] = 'This theme is still selected by a rule and cannot be deleted.';
$string['themedeleted'] = 'Theme deleted.';
$string['themesaved'] = 'Theme saved.';
$string['themecopy'] = 'Copy of {$a}';
$string['themedeleteconfirm'] = 'Delete the unused theme “{$a}”?';
$string['themecreate'] = 'Add theme';
$string['themetype'] = 'Type';
$string['themefeatures'] = 'Appearance';
$string['themeuses'] = 'Rules using this theme';
$string['themetemplate'] = 'Supplied template';
$string['themeown'] = 'Custom theme';
$string['display_title_help'] = 'Show or hide the visible title in the modal header. The activity retains an accessible dialog name.';
$string['display_icon_help'] = 'Show or hide the activity icon beside the title. Action icons remain available.';
$string['display_description_help'] = 'Show or hide the activity description when the activity provides one.';
$string['display_completion_help'] = 'Show or hide Moodle’s native completion controls in the modal. The completion requirements remain unchanged.';
$string['display_navigation_help'] = 'Show or hide native previous and next activity links inside the modal. Only accessible activities in the course are included. Following a link to another activity opens its normal page.';
$string['display_size_help'] = 'Choose Standard, Wide, Custom or Maximised. Custom provides a value and unit. Maximised uses the full window width and height; reducing restores the theme dimensions.';
$string['profile_ultracompact'] = 'Ultracompact';
$string['themechrome'] = 'Frame controls';
$string['chrome_header'] = 'Title bar';
$string['chrome_overlay'] = 'Compact actions over content';
$string['chrome_toolbar'] = 'Slim action bar';
$string['themechrome_help'] = 'The title bar contains the activity name and actions. Compact actions over content place smaller actions over the top right of the content. The slim action bar reserves a narrow row above the content, without a title, so package controls stay unobstructed. Its height is included in the total modal height. All variants retain an accessible dialog name.';
$string['height_content'] = 'Fit to content';
$string['height_viewport'] = 'Available window height';
$string['height_custom'] = 'Custom';
$string['display_height'] = 'Modal height';
$string['display_height_help'] = 'Fit to content follows the activity’s height, including loaded images and changing tabs, up to the available window height. Available window height uses all available vertical space. Custom uses a chosen height with internal scrolling. Maximising uses the full window.';
$string['themecustomheight'] = 'Custom height';
$string['themecustomheight_help'] = 'Choose px (200–2000), % or vh (10–100). Percentages refer to the available modal area; vh refers to the browser window height. The visible window remains the upper limit. Longer activity content scrolls inside the modal.';
$string['themepreview'] = 'Theme preview';
$string['themepreview_desc'] = 'The preview icon opens example content in a modal using the selected theme.';
$string['previewactivity'] = 'Example activity';
$string['previewdescription'] = 'An activity description adds context above the content.';
$string['previewcontent'] = 'Example content';
$string['previewbody'] = 'This sample makes the inner spacing and background visible. Longer activity content scrolls within the chosen height.';
$string['previewinvalid'] = 'The preview keeps the last valid colours and dimensions until the entries are complete.';
$string['help_preview'] = 'Preview modal themes';
$string['help_preview_brief'] = 'Open “Show layout” in the editor for a small floating sketch, or use a theme’s preview icon to open an example modal.';
$string['help_preview_article'] = '<p>The preview icon beside the theme selector opens the currently selected theme without saving. Inherit previews the effective theme from the broader settings. The example uses no activity data.</p><p>The preview icon in the theme list opens an example modal with that theme’s saved colours, padding, visible elements, dimensions and position. Example content is used.</p><p>In the editor, “Show layout” opens a small schematic view. Wide forms reserve space on the right; narrower views show the sketch at the bottom. Field focus highlights the corresponding part; unsaved changes update the sketch. “Hide layout” closes it.</p><p>“Modal height” offers “Fit to content”, “Available window height” and “Custom”. Place a custom width or height directly below its selector. Height units are px, % or vh; width units are px, % or vw. “Viewport position” offers “Top”, “Vertically centred” and “Bottom”. Tall content scrolls within the window; maximising fills it.</p><p>The colour picker starts in OKLCH and also offers HEX. Opaque colours keep the modal base solid; text and frame icons choose contrast automatically. Incomplete colours or dimensions retain the last valid sketch. “Save changes” applies the theme.</p><p>The coloured chips below the sketch jump to the matching settings and open their section. The same colour marks the form rows. The layout button starts beside the theme name and stays reachable while scrolling; in a wide view it can settle into the sketch’s reserved lower area.</p><p>“Inner modal border” follows the site theme, hides the border or uses a custom colour and thickness. “Title font size (px)” and “Title weight” apply to a visible title; empty size and “Theme default” preserve the existing appearance.</p><p>“Sizing behaviour” → “Fit media aspect ratio” fits one player within “Maximum modal width” and “Maximum modal height”, initially 80 vw and 60 vh. Both limits include the entire modal. “Automatic” reads native video metadata, including native H5P Interactive Video. Its controls, questions and submission stay with H5P. External iframe players use 16:9 or the selected ratio. Surrounding content uses space and remains scrollable.</p>';
$string['themecustomwidth'] = 'Custom width';
$string['themeheightunit'] = 'Height unit';
$string['themewidthunit'] = 'Width unit';
$string['option_custom'] = 'Custom';
$string['themecustomwidth_help'] = 'Choose px (200–3840), % or vw (10–100). Percentages refer to the available modal area; vw refers to the browser window width. The visible window and its edge spacing remain the upper limit. A minimum width of 200 pixels keeps the frame actions reachable, where the window permits.';
$string['showindicators'] = 'Show modal indicators';
$string['indicatorregion'] = 'Modal indicators';
$string['activityindicators'] = 'Indicators on activity entries';
$string['activityindicators_help'] = 'Show a small dialog icon on activity names in course lists, the course index and Frontpage activity cards. Course settings can inherit or override the site default. This changes only the visible icon; opening rules and screen-reader announcements remain active.';
$string['linksindicators'] = 'Indicators on links to activities';
$string['linksindicators_help'] = 'Show a small dialog icon on freely placed links to eligible activities, such as links in text or Frontpage content. Course settings can inherit or override the site default. This changes only the visible icon; opening rules and screen-reader announcements remain active.';
$string['showindicators_help'] = 'Show a small dialog icon beside links that open in a modal. Turning this off keeps the opening behaviour and the screen-reader announcement. Changes apply when the page is reloaded.';
$string['display_position'] = 'Viewport position';
$string['display_position_help'] = 'Choose “Top”, “Vertically centred” or “Bottom”. The position is most visible with “Fit to content” or a custom height. A modal using the available window height fills that space; maximising fills the window. Tall content remains capped and scrollable.';
$string['position_top'] = 'Top';
$string['position_centre'] = 'Vertically centred';
$string['position_bottom'] = 'Bottom';
$string['scopedefaultopening'] = 'Open by default';
$string['scopedefaultopening_help'] = 'Choose the default opening behaviour for this scope. “Inherit” follows the broader setting. Activity type and individual activity rules can override this default. The website main switch takes precedence. The inherited opening preference and its source appear below this field. Narrower rules can still override it.';
$string['sketchshow'] = 'Show layout';
$string['sketchhide'] = 'Hide layout';
$string['sketchtitle'] = 'Theme layout';
$string['sketchframe'] = 'Frame';
$string['display_border'] = 'Inner modal border';
$string['display_border_help'] = 'Use the site theme’s inner border, hide it, or choose a custom opaque colour and thickness. The outer focus outline has separate settings.';
$string['border_site'] = 'Follow site theme';
$string['border_none'] = 'No border';
$string['border_custom'] = 'Custom border';
$string['borderwidth'] = 'Border thickness (px)';
$string['borderwidth_help'] = 'Choose 0–12 pixels. Zero hides the custom border.';
$string['bordercolour'] = 'Border colour';
$string['bordercolour_help'] = 'Choose the custom border colour with the OKLCH-first picker or HEX. This is independent of the content background.';
$string['titlefontsize'] = 'Title font size (px)';
$string['titlefontsize_help'] = 'Leave empty to keep the theme default. Custom sizes accept 10–48 pixels and affect the modal title only.';
$string['display_titleweight'] = 'Title weight';
$string['display_titleweight_help'] = 'Keep the theme default or choose regular or bold. This applies when the title bar and title are shown.';
$string['titleweight_site'] = 'Theme default';
$string['titleweight_normal'] = 'Regular';
$string['titleweight_bold'] = 'Bold';
$string['sketchjump'] = 'Go to {$a} settings';
$string['themeframe'] = 'Frame and focus outline';
$string['display_outline'] = 'Outer focus outline';
$string['display_outline_help'] = 'Use the site theme’s focus ring or choose its colour and thickness for this modal. Only the modal container is affected; buttons and form controls retain their own focus indicators.';
$string['outline_custom'] = 'Custom outline';
$string['outlinewidth'] = 'Outline thickness (px)';
$string['outlinewidth_help'] = 'Choose 1–12 pixels. Custom starts at 4 pixels. The outline appears when the modal container has focus.';
$string['outlinecolour'] = 'Outline colour';
$string['outlinecolour_help'] = 'Choose an opaque colour with OKLCH or HEX. This controls the focus ring outside the inner modal border.';
$string['previewselected'] = 'Preview selected modal theme';
$string['modalview:managethemes'] = 'Manage course modal themes';
$string['coursethemechoice'] = 'Course theme: {$a}';
$string['themeglobal'] = 'Global theme';
$string['themecourse'] = 'Course theme';
$string['coursethemes_desc'] = 'Course themes are available in this course only. Duplicate a supplied or global theme, or create a new course theme. Changing a course copy leaves its source theme unchanged. The separate “Manage course modal themes” permission controls editing; selecting available themes follows the course’s Modalview Focusmode permission.';

$string['reason_scormpopup'] = 'This SCORM activity opens in a new window. Choose the native current-window setting to use its modal profile.';

$string['scormsaving'] = 'Saving SCORM progress…';

$string['scormsavefailed'] = 'The SCORM progress could not be confirmed as saved. Try saving again, or close the modal after acknowledging that unsaved progress may be lost.';

$string['help_scorm'] = 'SCORM in a modal';

$string['help_scorm_brief'] = 'Use the native current-window player with any modal theme. Progress is saved before the modal closes.';

$string['help_scorm_article'] = '<p>SCORM uses the selected global or course theme. Choose the current-window display in the SCORM activity. Popup packages retain their normal start process.</p><p>In the theme, "SCORM entry" can open the package directly through its native start form. Moodle still checks availability, attempts and access. Report users enter preview when available. The "SCORM – package only" template enables direct entry and hides Moodle’s header, contents and previous/next controls. Each option can be changed independently. Hidden Moodle navigation requires suitable navigation inside the package. Preview and review modes remain labelled.</p><p>Media sizing recognises supported player stages and otherwise uses 16:9 or the selected ratio. Width and height limits apply to the entire modal. The measured stage ratio is retained for each learning object to prevent continuous resizing. Package navigation and necessary scrollbars remain available. Existing custom themes retain native SCORM settings until changed.</p><p>Closing through the toolbar or Escape commits the native API and unloads the learning object while its player remains active. Native progress writes are sent in order and require a successful server response. If this fails, "Try saving again" retries the pending writes. "Close anyway" requires confirmation that unsaved progress may be lost. Closing the browser itself uses the native Moodle and package behaviour.</p><p>Supported media stages fit the frame without their empty outer gutter. The player background follows the modal background while the package keeps its own content colours and controls. Unknown stages retain native display and the configured ratio fallback.</p>';

$string['scorm_native'] = 'Use activity settings';

$string['display_scormheader'] = 'Moodle SCORM header';

$string['display_scormheader_help'] = 'Keep the native exit bar and activity name, or hide them. The modal close button still saves and closes the player. Preview and review modes remain labelled.';

$string['display_scormtoc'] = 'Moodle SCORM contents';

$string['display_scormtoc_help'] = 'Use the activity setting or hide Moodle’s contents tree, its toggle and its contents menu. Hide these only when the package provides the navigation learners need.';

$string['display_scormnavigation'] = 'Moodle SCORM navigation';

$string['display_scormnavigation_help'] = 'Use the activity setting or hide Moodle’s previous and next controls. This does not change navigation within the package or automatically advance learning objects.';

$string['profile_scorm'] = 'SCORM – package only';

$string['display_scormentry'] = 'SCORM entry';

$string['display_scormentry_help'] = 'With "Use activity settings", the SCORM activity determines whether learners skip the entry page on their first visit, on every visit or never. "Open the package directly" uses the Moodle start form and opens a preview for users with report access when available. Moodle still checks availability, attempts and access.';

$string['scorm_direct'] = 'Open the package directly';

$string['scormretry'] = 'Try saving again';

$string['scormcloseanyway'] = 'Close anyway';

$string['scormdiscardtitle'] = 'Close without a confirmed save?';

$string['scormdiscardbody'] = 'The latest progress could not be confirmed as saved. Closing now may lose unsaved progress.';

$string['scormkeepopen'] = 'Keep open';

$string['display_initialstate'] = 'Opening size';

$string['initialstate_normal'] = 'Not maximised';

$string['initialstate_maximised'] = 'Maximised';

$string['display_initialstate_help'] = 'By default, the modal opens at its configured normal or media size. Optionally start maximised within the browser window. The Reduce icon restores the configured size; this does not enable browser fullscreen. Individual activities can override this choice.';

$string['activityinitialstate'] = 'Opening size';

$string['activityinitialstate_help'] = '“Use theme” follows the selected or inherited modal theme. “Not maximised” and “Maximised” apply only to this activity. Closing and reducing remain available. This choice applies when the activity opens in a modal.';

$string['activityusetheme'] = 'Use theme';

$string['activitycolours'] = 'Colours';

$string['activitycustomcolours'] = 'Custom';

$string['activitycolours_help'] = '“Use theme” keeps the colours of the selected or inherited modal theme. “Custom” replaces only the modal background and title-bar or action-bar background for this activity. Text and icons automatically choose a contrasting colour. Activity content keeps its own colours; other theme settings remain unchanged. Returning to “Use theme” removes the colour exception.';
$string['typeavailability'] = 'Availability';
$string['typestatus_enabled'] = 'Enabled';
$string['typestatus_disabled'] = 'Not enabled';
$string['typeenable'] = 'Enable for modals site-wide';
$string['typedisable'] = 'Block modals site-wide';
$string['typeenableconfirm'] = 'Enable {$a} for modals across the website? Check its views, tabs, forms and assessment workflows first. Existing opening preferences will take effect. Course access and the main switch still apply.';
$string['typedisableconfirm'] = 'Block modals for {$a} across the website? Activities will open as ordinary pages. Their saved opening and theme preferences will be retained.';
$string['mediafallback'] = 'Media fallback ratio';
$string['mediafallback_embed'] = 'From the embed, otherwise 16:9';
$string['mediafallbackcustom'] = 'Custom ratio (width:height)';
$string['mediafallback_help'] = 'Used with automatic media sizing when the player supplies no reliable dimensions. This activity value overrides an embed fallback; otherwise the embed value or 16:9 applies. Native video dimensions take priority. A fixed theme ratio stays fixed. Include any chapter interface in the fallback ratio. Modal width and height limits still apply. The native SCORM profile uses its own stage measurement.';
$string['mediafallbackcustom_help'] = 'Enter positive whole numbers as width:height, for example 21:9. Each number can be 1–9999 and the resulting ratio must be between 1:20 and 20:1.';
$string['mediafallbackinvalid'] = 'Enter a ratio such as 16:9, with values from 1 to 9999 and a result between 1:20 and 20:1.';

$string['inheritshort'] = 'Inherit';

$string['typesupport'] = 'Support';

$string['typesupport_tailored'] = 'Adapted by Modalview Focusmode';

$string['typesupport_generic'] = 'General display';
$string['vimp_activity'] = 'ViMP activity';
$string['vimp_embeds'] = 'ViMP embeds (Tiny)';
$string['vimp_adapted'] = 'Adapted ViMP integration available';
$string['vimp_general'] = 'General display only';
$string['vimp_missing'] = 'The installed ViMP plugin does not provide the recognised layout extensions. General modal display remains available when enabled, but automatic media sizing may leave extra space or use a fallback ratio. Ask your administrator for a compatible ViMP plugin. Activity and Tiny embed support are checked separately; saved opening and theme choices are retained.';
