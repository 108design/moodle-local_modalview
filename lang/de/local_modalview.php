<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Deutsche Oberflächentexte.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
$string['pluginname'] = 'Modalview Focusmode';
$string['profile_media'] = 'Video';
$string['display_sizing'] = 'Größenverhalten';
$string['sizing_standard'] = 'Fenster oder Inhalt';
$string['sizing_media'] = 'An Medienformat anpassen';
$string['display_sizing_help'] = '„An Medienformat anpassen“ erhält das Seitenverhältnis eines einzelnen Hauptvideos oder eingebetteten Players innerhalb der maximalen Breite und Höhe. Beide Grenzen gelten für das gesamte Modal einschließlich Innenabstand und Titelzeile. Bei H5P gilt die Videoanpassung nur für eigenständiges Interactive Video. Course Presentation, Interactive Book sowie unbekannte oder noch ladende Inhalte behalten eine stabile Fläche innerhalb derselben Grenzen, auch mit dem Theme „Video“. Videos innerhalb eines Buches oder einer Präsentation ändern nicht die Größe des gesamten Modals. Farben und Bedienelemente folgen weiterhin dem Theme; zusätzliche Inhalte können gescrollt werden.';
$string['display_mediaratio'] = 'Medien-Seitenverhältnis';
$string['mediaratio_auto'] = 'Automatisch';
$string['display_mediaratio_help'] = '„Automatisch“ liest die ursprünglichen Maße eines einzelnen Hauptvideos, sobald dessen Metadaten geladen sind. Bis verlässliche Maße vorliegen, bleibt die Ladefläche stabil. Eingebettete Player ohne ursprüngliche Maße verwenden das eingestellte Ersatzverhältnis oder 16:9. Ein ausdrücklich gewähltes Verhältnis gilt für geeignete Medien; H5P-Bücher und Präsentationen behalten eine stabile Fläche. Wiederholt pendelnde Messwerte führen ebenfalls zu einer stabilen Fläche. Das Einpassverhalten des Players bleibt erhalten; ein abweichendes Quellformat kann Balken erzeugen.';
$string['mediawidth'] = 'Maximale Modalbreite';
$string['mediawidth_help'] = '100–3840 Pixel oder 10–100 %/vw. Vorgabe ist 80 vw. Breite und Höhe sind Obergrenzen: Durch das Seitenverhältnis kann das Ergebnis kleiner ausfallen. % bezieht sich auf den verfügbaren Modalbereich, vw auf die Viewportbreite. Ein Abstand zum Viewportrand bleibt erhalten.';
$string['mediaheight'] = 'Maximale Modalhöhe';
$string['mediaheight_help'] = '100–2000 Pixel oder 10–100 %/vh. Vorgabe ist 60 vh. Das Seitenverhältnis bleibt innerhalb beider Obergrenzen erhalten. % bezieht sich auf den verfügbaren Modalbereich, vh auf die Viewporthöhe. Titelzeile, Rahmen, Innenabstand und weitere Aktivitätsinhalte zählen zur Höhe hinzu.';
$string['previewmedia'] = 'Beispiel-Videofläche';
$string['activitytype'] = 'Aktivitätstyp';
$string['modalview:manage'] = 'Öffnungspräferenzen von Aktivitäten verwalten';
$string['openingregion'] = 'Darstellung beim Öffnen';
$string['opening'] = 'Öffnen';
$string['opening_help'] = 'Die Auswahl bestimmt, wie die Aktivität über Kurs- und Frontpage-Links geöffnet wird. „Übergeordnete Einstellung übernehmen“ verwendet die nächste allgemeinere Vorgabe: Aktivitätstyp im Kurs, Kurs, websiteweiter Aktivitätstyp und Website. Diese Einstellungen erscheinen nur für websiteweit freigegebene Aktivitätstypen. Bei einer Sperre werden sie ausgeblendet; gespeicherte Vorgaben bleiben erhalten. Zugriffssperren und der Ausschluss der FP-Kursseite gelten immer. Die übernommene Öffnungsvorgabe und ihre Herkunft stehen unter diesem Feld, auch vor dem ersten Speichern einer neuen Aktivität. Der Hinweis zeigt die gespeicherten übergeordneten Vorgaben unabhängig von der aktuellen Auswahl.';
$string['mode_inherit'] = 'Übergeordnete Einstellung übernehmen';
$string['mode_page'] = 'Als Seite';
$string['mode_modal'] = 'Im Modal';
$string['profile'] = 'Modal-Theme';
$string['profile_help'] = 'Globales Theme, Theme aus diesem Kurs oder übergeordnete Auswahl verwenden. Das ist unabhängig von der Öffnungspräferenz. Auf Einstellungsseiten von Modalview Focusmode zeigt das Vorschauicon die aktuelle Auswahl ohne Speichern. Globale Themes werden durch Administratoren verwaltet; Kursthemes benötigen die eigene Kursberechtigung.';
$string['profile_inherit'] = 'Übergeordnete Einstellung übernehmen';
$string['profile_compact'] = 'Kompakt';
$string['profile_information'] = 'Mit Aktivitätsinformationen';
$string['profile_custom'] = 'Bisherige individuelle Darstellung';
$string['option_inherit'] = 'Übergeordnete Einstellung übernehmen';
$string['option_show'] = 'Anzeigen';
$string['option_hide'] = 'Ausblenden';
$string['option_compact'] = 'Kompakt';
$string['option_comfortable'] = 'Großzügig';
$string['option_standard'] = 'Standard';
$string['option_wide'] = 'Breit';
$string['option_maximised'] = 'Maximiert';
$string['display_title'] = 'Titel im Modalkopf';
$string['display_icon'] = 'Aktivitätsicon';
$string['display_description'] = 'Aktivitätsbeschreibung';
$string['display_completion'] = 'Abschlussaktionen';
$string['display_navigation'] = 'Aktivitätsnavigation';
$string['display_spacing'] = 'Inhaltsabstände';
$string['display_size'] = 'Modalbreite';
$string['operation'] = 'Verfügbarkeit';
$string['enabled'] = 'Aktivitätsmodals aktivieren';
$string['enabled_help'] = 'Dies ist der websiteweite Hauptschalter. Ist er ausgeschaltet, öffnen alle Aktivitäten als Seite, auch bei gespeicherten Modalpräferenzen. Ist er eingeschaltet, legt „Standardmäßig öffnen“ die Website-Vorgabe fest; engere Regeln können sie übersteuern. Beim Ausschalten bleiben alle gespeicherten Präferenzen erhalten.';
$string['compatibility'] = 'Weitere Aktivitätstypen';
$string['generictypes'] = 'Generisches Darstellungsprofil verwenden';
$string['generictypes_help'] = 'Weitere installierte Aktivitätstypen lassen sich in ihren normalen Einstellungen konfigurieren. Wählen Sie einen Typ hier erst nach Prüfung seiner Ansicht, Tabs, Formulare und möglicher Prüfungsabläufe aus. Die Freigabe macht seine gespeicherten Modalpräferenzen wirksam. Native Unterseiten können im Modal bleiben, wenn Moodle denselben Aktivitätskontext bestätigt. Externe Ziele und Seiten außerhalb dieses Kontexts öffnen regulär.';
$string['effective'] = 'Gespeicherte wirksame Einstellung';
$string['effectivevalue'] = '{$a->mode}. Herkunft: {$a->source}.';
$string['inheritedopening'] = 'Übernommene Öffnungsvorgabe: {$a->mode}. Herkunft: {$a->source}.';
$string['source_website'] = 'Website-Vorgabe';
$string['source_websitetype'] = 'websiteweiter Aktivitätstyp';
$string['source_course'] = 'Kursvorgabe';
$string['source_coursetype'] = 'Aktivitätstyp in diesem Kurs';
$string['source_activity'] = 'diese Aktivität';
$string['reason_disabled'] = 'Aktivitätsmodals sind auf dieser Website derzeit ausgeschaltet.';
$string['reason_unavailable'] = 'Diese Aktivität ist im Modal nicht verfügbar.';
$string['reason_unsupported'] = 'Dieser Aktivitätstyp ist nicht für die Modalansicht freigegeben.';
$string['reason_frontpagecourse'] = 'Diese Aktivität ist die Kursseite des FP-Kursformats und öffnet immer als Kursseite.';
$string['reason_frontpageembedded'] = 'Dieser Frontpage-Inhalt ist dauerhaft in seinen Kurs eingebettet.';
$string['reason_frontpageadapter'] = 'Diese Frontpage-Version bietet die erforderliche Anbindung der Leseansicht noch nicht.';
$string['newactivity'] = 'Die wirksame Einstellung wird nach dem Speichern der Aktivität berechnet.';
$string['cascade_desc'] = 'Die Öffnungspräferenz folgt dieser Reihenfolge: Website, websiteweiter Aktivitätstyp, Kurs, Aktivitätstyp im Kurs, einzelne Aktivität. Jede ausdrückliche Einstellung überstimmt die allgemeinere Vorgabe. Zugriff und Darstellungsausschlüsse haben Vorrang.';
$string['types'] = 'Aktivitätstypen';
$string['types_desc'] = 'Unterstützung und Freigabe sind unabhängig. Personen mit Website-Konfigurationsrecht können jeden Aktivitätstyp websiteweit freigeben oder sperren; Öffnungs- und Theme-Vorgaben folgen der Einstellungskaskade.';
$string['saved'] = 'Öffnungspräferenzen gespeichert.';
$string['loading'] = 'Aktivität wird geladen …';
$string['openpage'] = 'Als Seite öffnen';
$string['expand'] = 'Vergrößern';
$string['reduce'] = 'Verkleinern';
$string['close'] = 'Aktivität schließen';
$string['loadfailed'] = 'Die Aktivität konnte nicht dargestellt werden. Sie kann als Seite geöffnet werden.';
$string['dirtytitle'] = 'Ungespeicherte Änderungen verwerfen?';
$string['dirtybody'] = 'Änderungen in dieser Aktivität wurden noch nicht gespeichert. Die Bearbeitung kann fortgesetzt oder vor dem Verlassen verworfen werden.';
$string['discard'] = 'Änderungen verwerfen';
$string['keepediting'] = 'Weiter bearbeiten';
$string['busy'] = 'Die Aktivität verarbeitet eine Abgabe. Sie muss vor dem Schließen abgeschlossen sein.';
$string['opensmodal'] = 'Öffnet im Dialog';
$string['notmodal'] = 'Diese Aktivität wird derzeit als Seite geöffnet.';
$string['toomanycontexts'] = 'Vor dem Öffnen einer weiteren Aktivität muss ein vorhandener Aktivitätsdialog geschlossen werden.';
$string['privacy:metadata'] = 'Modalview Focusmode speichert Darstellungsregeln für Aktivitäten ohne Nutzerkennungen. Moodle verwaltet kurzlebige Sitzungsnavigation, Abschlüsse und seine eigenen Ereignisprotokolle.';
$string['helptopics'] = 'Hilfethemen';
$string['helpmore'] = 'Mehr dazu im Hilfepanel';
$string['help_inheritance'] = 'Übergeordnete Einstellungen';
$string['help_inheritance_brief'] = 'Der Hauptschalter steuert die Verfügbarkeit von Modals. Die Website-Vorgabe kann durch engere Regeln übersteuert werden.';
$string['help_inheritance_article'] = '<p>„Aktivitätsmodals aktivieren“ ist der Hauptschalter. Ist er ausgeschaltet, öffnen alle Aktivitäten als Seite, auch wenn für einen Kurs oder eine Aktivität eine Modalpräferenz gespeichert ist. Gespeicherte Präferenzen bleiben erhalten.</p><p>Bei eingeschaltetem Hauptschalter legt „Standardmäßig öffnen“ die Website-Vorgabe fest. „Als Seite“ behält die normale Moodle-Ansicht bei; ausgewählte Typen, Kurse oder Aktivitäten können weiterhin Modals verwenden. „Im Modal“ öffnet geeignete Aktivitäten standardmäßig im Dialog. Zugriffssperren und Darstellungsausschlüsse gelten immer.</p><p>Die Reihenfolge lautet Website, websiteweiter Aktivitätstyp, Kurs, Aktivitätstyp im Kurs und einzelne Aktivität. Jede ausdrückliche Einstellung überstimmt die allgemeinere Vorgabe. „Übergeordnete Einstellung übernehmen“ verwendet diese allgemeinere Vorgabe.</p><p>Unter der Öffnungsauswahl zeigt die übernommene Öffnungsvorgabe, was „Übernehmen“ verwenden würde und woher es stammt, auch bei einer ausdrücklichen eigenen Auswahl. Maßgeblich sind die beim Laden des Formulars gespeicherten übergeordneten Vorgaben. Die getrennte Anzeige der gespeicherten wirksamen Einstellung im Aktivitätsformular beschreibt die gespeicherte Aktivität, keine ungespeicherte Auswahl. Das Speichern einer geerbten Auswahl entfernt die bisherige eigene Öffnungsvorgabe.</p><p>„Modal-Hinweisicons“ unterscheidet Aktivitätseinträge und frei gesetzte Links auf Aktivitäten. Beide haben eine Website-Vorgabe und eine unabhängige Kursausnahme. Zu den Einträgen zählen Kurslisten, Kursindex und Frontpage-Aktivitätskarten. Links in Texten werden getrennt behandelt. Diese Einstellungen betreffen nur die sichtbaren Hinweisicons; Öffnungspräferenz und Screenreader-Hinweis bleiben erhalten.</p>';
$string['help_appearance'] = 'Modaldarstellung';
$string['help_appearance_brief'] = 'Das Modal-Theme bestimmt Rahmen, sichtbare Informationen, Farben und Inhaltsabstände.';
$string['help_appearance_article'] = '<p>„Modaldarstellung“ wählt ein Theme, sobald eine Aktivität im Modal öffnet, auch bei Ausnahmen von der Website-Vorgabe „Als Seite“. Öffnungspräferenz und Theme-Auswahl übernehmen ihre übergeordneten Vorgaben unabhängig voneinander.</p><p>„Kompakt“ verwendet eine Standardbreite und 12 px Inhaltsabstand. „Ultrakompakt“ verwendet 8 px Abstand und kleinere Aktionen rechts oben auf einer deckenden Kontrastfläche ohne Titelzeile. „Mit Aktivitätsinformationen“ verwendet einen breiten Rahmen, 24 px Abstand und die Aktivitätsbeschreibung. „Lesemodus“ verwendet einen breiten Rahmen, 32 px Abstand und die Aktivitätsnavigation. Abschlussaktionen bleiben in allen mitgelieferten Vorlagen verfügbar.</p><p>Die Grundfläche ist standardmäßig deckend weiß. „Website-Theme folgen“ verwendet Hintergrund- und Textfarben des aktiven Moodle-Themes. Eigene Hintergründe innerhalb der Aktivität bleiben darüber erhalten.</p><p>Website-Navigation und Theme-Footer entfallen. Native Abgabe- und Bewertungsaktionen bleiben Teil der Aktivität. „Als Seite öffnen“ verlässt den Dialog.</p><p>Unter „Rahmenaktionen“ stellt „Schmale Aktionszeile“ die drei kompakten Icons ohne Titel in eine eigene Zeile oberhalb des Inhalts. Bedienelemente des Pakets rechts oben bleiben dadurch erreichbar. Die Zeile zählt zur maximalen Gesamthöhe des Modals. Titelzeile und Overlay bleiben weiterhin wählbar.</p><p>„Startgröße“ verwendet standardmäßig „Nicht maximiert“. „Maximiert“ startet das Modal in der verfügbaren Browserfenstergröße und erhält die normalen Maße für „Verkleinern“. Das Aktivitätsformular kann die Startvorgabe des Themes übernehmen oder übersteuern. Unter „Farben“ können Aktivitäten die Themefarben beibehalten oder mit demselben OKLCH-first-Picker eigene Hintergrundfarben wählen. Text- und Iconkontrast folgen automatisch. Kurs- und Modulsicherungen erhalten diese Aktivitätsausnahmen.</p><p>„Ersatzverhältnis für Medien“ an der Aktivität ergänzt fehlende Medienmaße, ohne das gemeinsame Theme zu ändern. Bei automatischer Anpassung gelten zuerst verlässliche Playermaße, dann die Aktivitätsvorgabe, das Ersatzverhältnis der Einbettung und schließlich 16:9. Ein festes Theme-Verhältnis bleibt fest. Tiny ViMP kann ein Ersatzverhältnis an jeder neuen Einbettung speichern. Die ViMP-Anpassung erhält den externen Player; Verbindungshinweise bleiben scrollbar. Breiten- und Höhenlimits, Hintergründe und Startgröße folgen weiterhin dem gewählten Theme und den erlaubten Aktivitätsausnahmen.</p>';
$string['help_frontpage'] = 'Frontpage';
$string['help_frontpage_brief'] = 'Die ausgewählte FP-Kursseite bleibt immer eine reguläre Kursseite.';
$string['help_frontpage_article'] = '<p>Eigenständige veröffentlichte FP-Aktivitäten können im Modal geöffnet werden. Zugängliche Aktivitätslinks aus Frontpage können ebenfalls die Modalansicht verwenden.</p><p>Die als FP-Kursseite ausgewählte Aktivität bleibt immer ausgeschlossen, auch über direkte Links auf diese Aktivität. Die Kursseite selbst kann andere Aktivitäten in Dialogen öffnen. Dauerhaft eingebettete Inhalte, Editor und Versionshistorie behalten ihre normalen Seiten.</p>';
$string['help_compatibility'] = 'Geeignete Aktivitätsansichten';
$string['help_compatibility_brief'] = '„Unterstützung“ beschreibt die Darstellung; „Freigabe“ zeigt, ob der Typ Modals verwenden darf. Administratoren können jeden Typ über seine Zeilenaktionen websiteweit freigeben oder sperren. Öffnungs- und Theme-Vorgaben bleiben davon unabhängig.';
$string['help_compatibility_article'] = '<p>„Unterstützung“ beschreibt die Darstellung eines Aktivitätstyps. „Von Modalview Focusmode angepasst“ kennzeichnet eine auf diesen Typ abgestimmte Darstellung. „Allgemeine Darstellung“ verwendet die gewöhnliche eingebettete Ansicht der Aktivität. Die Unterstützung ist unabhängig von der Freigabe.</p><p>„Freigegeben“ erlaubt Modals, erzwingt sie aber nicht. „Nicht freigegeben“ sperrt Modals in allen Kursen, auch bei einer ausdrücklichen Modalwahl an der einzelnen Aktivität. Gespeicherte Öffnungs- und Theme-Vorgaben bleiben erhalten. Hauptschalter, Kurszugriff und Aktivitätsausschlüsse gelten weiterhin.</p><p>Personen mit Website-Konfigurationsrecht können jeden Typ über seine Zeilenaktionen freigeben oder sperren, auch aus der Kursliste. Die Bestätigung gilt für die ganze Website. Kursverantwortliche sehen beide Spalten, können die websiteweite Freigabe aber nicht ändern. „Bearbeiten“ ändert Öffnungs- und Theme-Vorgaben innerhalb der aktuellen Ebene.</p><p>„Als Seite“ ist eine Öffnungsvorgabe: Eine engere Aktivitätswahl kann sie übersteuern. Eine websiteweite Sperre kann weder im Kurs noch an der Aktivität übersteuert werden. „Übernehmen“ verwendet die nächste allgemeinere Öffnungs- oder Theme-Vorgabe. Die Tooltips beider Icons erscheinen beim Darüberfahren oder mit Tastaturfokus. Bereits geöffnete Kursseiten müssen nach einer Freigabeänderung neu geladen werden.</p><p>Auf den Aktivitätstyp abgestimmte Darstellungen gibt es für Textseite, Buch, Verzeichnis, Moodles native H5P-Aktivität, SCORM und eigenständige Frontpage-Aktivitäten. Bei ViMP gibt es außerdem eigene Playeranpassungen mit „An Medienformat anpassen“. Seine websiteweite Freigabe bleibt unabhängig davon. Vor der Freigabe weiterer Typen sind deren Ansichten, Tabs, Formulare und mögliche Prüfungsabläufe zu prüfen. Native Unterseiten können im Modal bleiben, wenn Moodle denselben Aktivitätskontext bestätigt. Andere Ziele öffnen als normale Seiten.</p><p>Die Unterstützung für ViMP-Aktivitäten und Tiny-ViMP-Einbettungen wird anhand der installierten Layout-Erweiterungen getrennt geprüft. Die Aktivitätstypenliste zeigt "Angepasste ViMP-Anbindung verfügbar" oder "Nur allgemeine Darstellung". Bei fehlenden Erweiterungen erläutert ein Hinweis die Einschränkung. Die websiteweite Freigabe bleibt davon unabhängig: Die Prüfung gibt keinen Typ frei und sperrt ihn nicht. Bei allgemeiner Darstellung kann zusätzlicher Leerraum bleiben; die Medienanpassung kann das eingestellte Ersatzverhältnis verwenden. Auch bei erkannter Anbindung sind ein nutzbarer Player und der normale ViMP-Zugang der Person erforderlich. Wenden Sie sich beim Erscheinen des Hinweises für ein ViMP-Plugin mit passenden Layout-Erweiterungen an Ihre Administration. Unbekannte Implementierungen werden bis zur Erkennung ihrer Anbindung als allgemeine Darstellung ausgewiesen.</p>';
$string['searchbarfilters'] = 'Filter';
$string['searchbardisplay'] = 'Anzeige';
$string['searchbarreset'] = 'Filter zurücksetzen';
$string['searchbarremove'] = 'Filter entfernen: {$a}';
$string['searchbarloading'] = 'Ergebnisse werden geladen …';
$string['searchbarerror'] = 'Die Ergebnisse konnten nicht aktualisiert werden. Bitte die Suche erneut absenden.';
$string['searchactivities'] = 'Aktivitätsnamen durchsuchen';
$string['defaultbehaviour'] = 'Standardverhalten';
$string['defaultopening'] = 'Standardmäßig öffnen';
$string['defaultopening_help'] = 'Die Website-Vorgabe gilt, wenn „Aktivitätsmodals aktivieren“ eingeschaltet ist. „Als Seite“ verwendet die normale Moodle-Ansicht; Typ-, Kurs- und Einzelregeln können weiterhin „Im Modal“ festlegen. „Im Modal“ öffnet geeignete Aktivitäten standardmäßig im Dialog. Bei ausgeschaltetem Hauptschalter öffnen alle Aktivitäten als Seite, unabhängig von diesen Vorgaben.';
$string['activityopeningregion'] = 'Modalview Focusmode: Darstellung beim Öffnen';
$string['profile_reading'] = 'Lesemodus';
$string['profile_site'] = 'Website-Theme folgen';
$string['themes'] = 'Themes';
$string['help_themes'] = 'Modal-Themes verwalten';
$string['help_themes_brief'] = 'Administratoren legen Themes zentral fest. Änderungen wirken überall, wo das Theme ausgewählt ist.';
$string['help_themes_article'] = '<p>Administratoren verwalten globale Themes unter Modalview Focusmode → Themes. Kursbearbeitende mit „Modal-Themes im Kurs verwalten“ können im Kurs-Tab „Themes“ eigene Themes anlegen sowie mitgelieferte, globale und kurseigene Themes kopieren. Eine Kurskopie ist unabhängig von ihrer Vorlage und wird nur im eigenen Kurs angeboten.</p><p>Die Kursberechtigung übernimmt zunächst die vorhandenen Verwaltungsrechte für Modalview Focusmode und kann separat entzogen werden. Bestehende Kursthemes bleiben für Personen auswählbar, die Modalview Focusmode konfigurieren dürfen. Globale Themes können im Kurs kopiert werden; zum Ändern des Originals sind Website-Administrationsrechte erforderlich.</p><p>Die äußere Fokus-Outline steuert die Fokuskontur des Modalcontainers. Der innere Rahmen hat eigene Einstellungen. Buttons und Eingabefelder behalten ihre eigenen Fokusmarkierungen. Eigene Farben verwenden deckendes OKLCH oder HEX; Text und Rahmenicons wählen ihren Kontrast automatisch.</p><p>Jede Ebene von der Website bis zur einzelnen Aktivität wählt ein vollständiges Theme oder übernimmt die übergeordnete Auswahl. Aktivitäten können zusätzlich Startgröße und die beiden Hintergrundfarben übersteuern. Änderungen wirken auf dessen Verwendungen im jeweiligen Geltungsbereich. Nur unbenutzte eigene Themes können gelöscht werden. Mitgelieferte Vorlagen bleiben als Ausgangspunkt verfügbar.</p><p>Kurssicherungen enthalten Kursthemes. Die Wiederherstellung kopiert sie mit neu zugeordneten Referenzen, sofern die wiederherstellende Person im Zielkurs Themes verwalten darf. Bestehende Zielkursregeln und globale Themes bleiben erhalten. Verfügbare globale Referenzen werden beibehalten; fehlende Referenzen verwenden Kompakt. Ohne Berechtigung zur Kurstheme-Bearbeitung verwenden auch nicht verfügbare Kurstheme-Referenzen Kompakt.</p>';
$string['themes_desc'] = 'Themes legen die gesamte Modaldarstellung fest. Eine mitgelieferte Vorlage kann dupliziert oder ein benanntes Theme neu angelegt werden. Änderungen an einem Theme wirken auf alle Regeln, die es auswählen.';
$string['themeidentity'] = 'Theme';
$string['themecolours'] = 'Farben';
$string['themesurface'] = 'Hintergrundmodus';
$string['surface_white'] = 'Weiß';
$string['surface_site'] = 'Website-Theme folgen';
$string['surface_colour'] = 'Eigene Farben';
$string['themesurface_help'] = 'Weiß ist die deckende Standardgrundfläche. „Website-Theme folgen“ verwendet Hintergrund- und Textfarben des aktiven Moodle-Themes. „Eigene Farben“ bietet getrennte Hintergründe für Titelzeile und Inhaltsgrundfläche; Text und Rahmenicons erhalten automatisch eine Kontrastfarbe. Eigene Hintergründe der Aktivität bleiben erhalten.';
$string['themebackground'] = 'Inhaltshintergrund';
$string['themeheaderbackground'] = 'Hintergrund der Titelzeile';
$string['themebackground_help'] = 'Deckenden Hintergrund mit dem OKLCH-Farbwähler wählen oder auf HEX wechseln. Text erhält automatisch eine Kontrastfarbe.';
$string['themeheaderbackground_help'] = 'Farbe der Titelzeile und der Fläche hinter kompakten Aktionen mit dem OKLCH-Farbwähler oder HEX wählen. Text und Icons erhalten automatisch eine Kontrastfarbe.';
$string['themepadding'] = 'Inhaltsabstand (px)';
$string['themepadding_help'] = 'Innenabstand um den eingebetteten Aktivitätsinhalt von 0 bis 64 Pixeln. Auf schmalen Bildschirmen wird der Abstand auf höchstens 16 Pixel begrenzt.';
$string['themeinvalid'] = 'Farben, Innenabstand und eigene Maße prüfen. Farben akzeptieren deckende HEX- oder OKLCH-Werte.';
$string['themeconflict'] = 'Die Theme-Liste wurde inzwischen geändert. Vor dem Speichern muss die Seite neu geladen werden.';
$string['themenameused'] = 'Ein Theme mit diesem Namen ist bereits vorhanden.';
$string['thememissing'] = 'Theme nicht vorhanden (verwendet Kompakt)';
$string['themeimported'] = 'Übernommene Darstellung {$a}';
$string['themeinuse'] = 'Dieses Theme ist noch in einer Regel ausgewählt und kann nicht gelöscht werden.';
$string['themedeleted'] = 'Theme gelöscht.';
$string['themesaved'] = 'Theme gespeichert.';
$string['themecopy'] = 'Kopie von {$a}';
$string['themedeleteconfirm'] = 'Das ungenutzte Theme „{$a}“ löschen?';
$string['themecreate'] = 'Theme hinzufügen';
$string['themetype'] = 'Typ';
$string['themefeatures'] = 'Darstellung';
$string['themeuses'] = 'Regeln mit diesem Theme';
$string['themetemplate'] = 'Mitgelieferte Vorlage';
$string['themeown'] = 'Eigenes Theme';
$string['display_title_help'] = 'Sichtbaren Titel im Modalkopf anzeigen oder ausblenden. Der zugängliche Dialogname bleibt erhalten.';
$string['display_icon_help'] = 'Aktivitätsicon neben dem Titel anzeigen oder ausblenden. Aktionsicons bleiben verfügbar.';
$string['display_description_help'] = 'Aktivitätsbeschreibung anzeigen oder ausblenden, sofern die Aktivität eine Beschreibung bereitstellt.';
$string['display_completion_help'] = 'Native Moodle-Abschlussaktionen im Modal anzeigen oder ausblenden. Abschlussbedingungen bleiben unverändert.';
$string['display_navigation_help'] = 'Native Links zur vorherigen und nächsten Aktivität im Modal anzeigen oder ausblenden. Berücksichtigt werden nur zugängliche Aktivitäten des Kurses. Ein Link zu einer anderen Aktivität öffnet deren normale Seite.';
$string['display_size_help'] = '„Standard“, „Breit“, „Custom“ oder „Maximiert“ wählen. „Custom“ bietet Wert und Einheit. „Maximiert“ verwendet die gesamte Fensterbreite und -höhe; beim Verkleinern gelten wieder die Theme-Maße.';
$string['profile_ultracompact'] = 'Ultrakompakt';
$string['themechrome'] = 'Rahmenaktionen';
$string['chrome_header'] = 'Titelzeile';
$string['chrome_overlay'] = 'Kompakte Aktionen über dem Inhalt';
$string['chrome_toolbar'] = 'Schmale Aktionszeile';
$string['themechrome_help'] = 'Die Titelzeile enthält Aktivitätsname und Aktionen. Kompakte Aktionen über dem Inhalt liegen rechts oben über der Inhaltsfläche. Die schmale Aktionszeile reserviert eine kleine Zeile oberhalb des Inhalts, ohne Titel. Dadurch bleiben Bedienelemente des Pakets frei. Die Zeile zählt zur maximalen Gesamthöhe des Modals. Alle Varianten behalten einen zugänglichen Dialognamen.';
$string['height_content'] = 'An Inhalt anpassen';
$string['height_viewport'] = 'Verfügbare Fensterhöhe';
$string['height_custom'] = 'Custom';
$string['display_height'] = 'Modalhöhe';
$string['display_height_help'] = '„An Inhalt anpassen“ folgt der Höhe des Aktivitätsinhalts, einschließlich nachgeladener Bilder und wechselnder Tabs, bis zur verfügbaren Fensterhöhe. „Verfügbare Fensterhöhe“ nutzt den verfügbaren vertikalen Platz. „Custom“ verwendet eine eigene Höhe mit internem Scrollen. Maximieren verwendet das gesamte Fenster.';
$string['themecustomheight'] = 'Eigene Höhe';
$string['themecustomheight_help'] = 'px (200–2000), % oder vh (10–100). Prozentwerte beziehen sich auf den verfügbaren Modalbereich; vh bezieht sich auf die Browserfensterhöhe. Das sichtbare Fenster bleibt die Obergrenze. Längerer Aktivitätsinhalt wird innerhalb des Modals gescrollt.';
$string['themepreview'] = 'Theme-Vorschau';
$string['themepreview_desc'] = 'Das Vorschauicon öffnet Beispielinhalt in einem Modal mit dem gewählten Theme.';
$string['previewactivity'] = 'Beispielaktivität';
$string['previewdescription'] = 'Eine Aktivitätsbeschreibung ergänzt den Inhalt um weitere Informationen.';
$string['previewcontent'] = 'Beispielinhalt';
$string['previewbody'] = 'Dieser Beispielinhalt macht Innenabstand und Hintergrund sichtbar. Längere Aktivitätsinhalte werden innerhalb der gewählten Höhe gescrollt.';
$string['previewinvalid'] = 'Bis die Eingaben vollständig sind, behält die Vorschau die letzten gültigen Farben und Maße bei.';
$string['help_preview'] = 'Modal-Themes in der Vorschau';
$string['help_preview_brief'] = '„Layout anzeigen“ öffnet im Editor eine kleine mitlaufende Skizze. Das Vorschauicon eines Themes öffnet ein Beispielmodal.';
$string['help_preview_article'] = '<p>Das Vorschauicon neben der Theme-Auswahl zeigt die aktuelle Auswahl ohne Speichern. Bei „Übergeordnete Einstellung übernehmen“ erscheint das wirksame Theme der übergeordneten Vorgaben. Das Beispiel verwendet keine Aktivitätsdaten.</p><p>Das Vorschauicon in der Theme-Liste öffnet ein Beispielmodal mit den gespeicherten Farben, Abständen, sichtbaren Elementen, Maßen und der Position dieses Themes. Es verwendet Beispielinhalt.</p><p>Im Editor öffnet „Layout anzeigen“ eine kleine schematische Ansicht. Breite Formulare reservieren rechts Platz; schmalere Ansichten zeigen die Skizze unten. Feldfokus hebt den zugehörigen Bereich hervor; ungespeicherte Änderungen aktualisieren die Skizze. „Layout ausblenden“ schließt sie.</p><p>„Modalhöhe“ bietet „An Inhalt anpassen“, „Verfügbare Fensterhöhe“ und „Custom“. Eigene Breite und Höhe stehen unmittelbar unter ihrer Auswahl. Höhen verwenden px, % oder vh; Breiten px, % oder vw. „Position im Fenster“ bietet „Oben“, „Vertikal mittig“ und „Unten“. Hoher Inhalt bleibt innerhalb des Fensters scrollbar; Maximieren füllt es aus.</p><p>Der Farbwähler beginnt mit OKLCH und bietet auch HEX. Deckende Farben erhalten die geschlossene Modalgrundfläche; Text und Rahmenicons wählen ihren Kontrast automatisch. Bei unvollständigen Farben oder Maßen bleibt die letzte gültige Skizze erhalten. „Änderungen speichern“ übernimmt das Theme.</p><p>Die farbigen Chips unter der Skizze führen zu den passenden Einstellungen und öffnen deren Region. Dieselbe Farbe markiert die Formularzeilen. Der Layout-Button beginnt neben dem Theme-Namen und bleibt beim Scrollen erreichbar; in breiter Ansicht kann er im reservierten unteren Bereich der Skizze stehen.</p><p>„Innerer Modalrahmen“ folgt dem Website-Theme, blendet den Rahmen aus oder verwendet eigene Farbe und Stärke. „Titelschriftgröße (px)“ und „Schriftgewicht des Titels“ gelten für einen sichtbaren Titel; leere Größe und „Theme-Vorgabe“ erhalten die bisherige Darstellung.</p><p>„Größenverhalten“ → „An Medienformat anpassen“ passt einen Player in „Maximale Modalbreite“ und „Maximale Modalhöhe“ ein, anfangs 80 vw und 60 vh. Beide Grenzen umfassen das gesamte Modal. „Automatisch“ liest native Videometadaten, auch bei nativem H5P Interactive Video. Bedienelemente, Fragen und Abgabe bleiben bei H5P. Externe iframe-Player verwenden 16:9 oder das gewählte Verhältnis. Zusätzlicher Inhalt benötigt Platz und bleibt scrollbar.</p>';
$string['themecustomwidth'] = 'Eigene Breite';
$string['themeheightunit'] = 'Höheneinheit';
$string['themewidthunit'] = 'Breiteneinheit';
$string['option_custom'] = 'Custom';
$string['themecustomwidth_help'] = 'px (200–3840), % oder vw (10–100). Prozentwerte beziehen sich auf den verfügbaren Modalbereich; vw bezieht sich auf die Browserfensterbreite. Das sichtbare Fenster mit seinen Randabständen bleibt die Obergrenze. Eine Mindestbreite von 200 Pixeln hält die Rahmenaktionen erreichbar, soweit das Fenster es zulässt.';
$string['showindicators'] = 'Modal-Hinweisicons anzeigen';
$string['indicatorregion'] = 'Modal-Hinweisicons';
$string['activityindicators'] = 'Hinweisicons bei Aktivitätseinträgen';
$string['activityindicators_help'] = 'Kleines Dialogicon bei Aktivitätsnamen in Kurslisten, im Kursindex und auf Frontpage-Aktivitätskarten anzeigen. Im Kurs kann die Website-Vorgabe übernommen oder übersteuert werden. Das betrifft nur das sichtbare Icon; Öffnungsregeln und Screenreader-Hinweis bleiben erhalten.';
$string['linksindicators'] = 'Hinweisicons bei Links auf Aktivitäten';
$string['linksindicators_help'] = 'Kleines Dialogicon bei frei gesetzten Links auf geeignete Aktivitäten anzeigen, etwa in Texten oder Frontpage-Inhalten. Im Kurs kann die Website-Vorgabe übernommen oder übersteuert werden. Das betrifft nur das sichtbare Icon; Öffnungsregeln und Screenreader-Hinweis bleiben erhalten.';
$string['showindicators_help'] = 'Kleines Dialogicon neben Links anzeigen, die im Modal öffnen. Beim Ausschalten bleiben Öffnungsverhalten und Screenreader-Hinweis erhalten. Änderungen gelten nach dem erneuten Laden der Seite.';
$string['display_position'] = 'Position im Fenster';
$string['display_position_help'] = '„Oben“, „Vertikal mittig“ oder „Unten“ wählen. Die Position wird besonders bei „An Inhalt anpassen“ oder eigener Höhe sichtbar. Ein Modal mit verfügbarer Fensterhöhe füllt diesen Bereich aus; Maximieren füllt das Fenster. Hoher Inhalt bleibt begrenzt und scrollbar.';
$string['position_top'] = 'Oben';
$string['position_centre'] = 'Vertikal mittig';
$string['position_bottom'] = 'Unten';
$string['scopedefaultopening'] = 'Standardmäßig öffnen';
$string['scopedefaultopening_help'] = 'Standardverhalten für diesen Bereich wählen. „Übergeordnete Einstellung übernehmen“ folgt der allgemeineren Vorgabe. Regeln für Aktivitätstypen und einzelne Aktivitäten können diese Vorgabe übersteuern. Der Website-Hauptschalter hat Vorrang. Die übernommene Öffnungsvorgabe und ihre Herkunft stehen unter diesem Feld. Engere Regeln können sie weiterhin übersteuern.';
$string['sketchshow'] = 'Layout anzeigen';
$string['sketchhide'] = 'Layout ausblenden';
$string['sketchtitle'] = 'Theme-Layout';
$string['sketchframe'] = 'Rahmen';
$string['display_border'] = 'Innerer Modalrahmen';
$string['display_border_help'] = 'Inneren Rahmen des Website-Themes verwenden, ausblenden oder eigene deckende Farbe und Stärke wählen. Die äußere Fokus-Outline wird separat eingestellt.';
$string['border_site'] = 'Website-Theme folgen';
$string['border_none'] = 'Kein Rahmen';
$string['border_custom'] = 'Eigener Rahmen';
$string['borderwidth'] = 'Rahmenstärke (px)';
$string['borderwidth_help'] = '0–12 Pixel wählen. Null blendet den eigenen Rahmen aus.';
$string['bordercolour'] = 'Rahmenfarbe';
$string['bordercolour_help'] = 'Eigene Rahmenfarbe mit dem OKLCH-Farbwähler oder HEX wählen. Sie ist unabhängig vom Inhaltshintergrund.';
$string['titlefontsize'] = 'Titelschriftgröße (px)';
$string['titlefontsize_help'] = 'Leer lassen, um die Theme-Vorgabe beizubehalten. Eigene Größen erlauben 10–48 Pixel und gelten nur für den Modaltitel.';
$string['display_titleweight'] = 'Schriftgewicht des Titels';
$string['display_titleweight_help'] = 'Theme-Vorgabe beibehalten oder normalen beziehungsweise fetten Titel wählen. Die Auswahl gilt bei angezeigter Titelzeile und eingeblendetem Titel.';
$string['titleweight_site'] = 'Theme-Vorgabe';
$string['titleweight_normal'] = 'Normal';
$string['titleweight_bold'] = 'Fett';
$string['sketchjump'] = 'Zu den Einstellungen für {$a} springen';
$string['themeframe'] = 'Rahmen und Fokuskontur';
$string['display_outline'] = 'Äußere Fokus-Outline';
$string['display_outline_help'] = 'Fokuskontur des Website-Themes verwenden oder eigene Farbe und Stärke für dieses Modal wählen. Nur der Modalcontainer wird angepasst; Buttons und Eingabefelder behalten ihre eigenen Fokusmarkierungen.';
$string['outline_custom'] = 'Eigene Outline';
$string['outlinewidth'] = 'Outline-Stärke (px)';
$string['outlinewidth_help'] = '1–12 Pixel wählen. Die eigene Outline beginnt mit 4 Pixeln und erscheint, wenn der Modalcontainer den Fokus hat.';
$string['outlinecolour'] = 'Outline-Farbe';
$string['outlinecolour_help'] = 'Deckende Farbe mit OKLCH oder HEX wählen. Sie bestimmt die Fokuskontur außerhalb des inneren Modalrahmens.';
$string['previewselected'] = 'Ausgewähltes Modal-Theme in der Vorschau öffnen';
$string['modalview:managethemes'] = 'Modal-Themes im Kurs verwalten';
$string['coursethemechoice'] = 'Kurstheme: {$a}';
$string['themeglobal'] = 'Globales Theme';
$string['themecourse'] = 'Kurstheme';
$string['coursethemes_desc'] = 'Kursthemes stehen nur in diesem Kurs zur Verfügung. Mitgelieferte oder globale Themes können kopiert und für den Kurs angepasst werden; auch neue Kursthemes sind möglich. Die Kopie ist unabhängig von ihrer Vorlage. Die eigene Berechtigung „Modal-Themes im Kurs verwalten“ steuert die Bearbeitung; die Auswahl verfügbarer Themes folgt der Kursberechtigung für Modalview Focusmode.';

$string['reason_scormpopup'] = 'Diese SCORM-Aktivität öffnet in einem neuen Fenster. Wählen Sie in den nativen SCORM-Einstellungen das aktuelle Fenster, um das Modalprofil zu verwenden.';

$string['scormsaving'] = 'SCORM-Fortschritt wird gespeichert…';

$string['scormsavefailed'] = 'Die Speicherung des SCORM-Fortschritts konnte nicht bestätigt werden. Versuchen Sie die Speicherung erneut oder schließen Sie das Modal nach Bestätigung des möglichen Fortschrittsverlusts.';

$string['help_scorm'] = 'SCORM im Modal';

$string['help_scorm_brief'] = 'Der native Player im aktuellen Fenster verwendet das gewählte Modal-Theme. Vor dem Schließen wird der Fortschritt gespeichert.';

$string['help_scorm_article'] = '<p>SCORM verwendet das gewählte globale oder kurseigene Theme. Wählen Sie in der SCORM-Aktivität das aktuelle Fenster für die Paketanzeige. Popup-Pakete behalten ihren normalen Startablauf.</p><p>Im Theme kann "SCORM-Einstieg" das Paket direkt über sein natives Startformular öffnen. Moodle prüft weiterhin Verfügbarkeit, Versuche und Zugriff. Mit Berichtsrechten wird die Vorschau verwendet, sofern verfügbar. Die Vorlage "SCORM – nur Paketinhalt" aktiviert den Direkteinstieg und blendet Moodles Kopfbereich, Inhaltsverzeichnis und Vor-/Zurück-Navigation aus. Jede Option ist unabhängig einstellbar. Bei ausgeblendeter Moodle-Navigation muss das Paket die erforderlichen Wege selbst anbieten. Vorschau- und Wiederholungsmodus bleiben gekennzeichnet.</p><p>Die Medienanpassung erkennt unterstützte Playerflächen und verwendet andernfalls 16:9 oder das gewählte Verhältnis. Breiten- und Höhenlimits gelten für das gesamte Modal. Das gemessene Verhältnis wird pro Lernobjekt beibehalten, damit keine fortlaufende Größenanpassung entsteht. Paketnavigation und notwendige Scrollbalken bleiben verfügbar. Bestehende eigene Themes behalten ihre nativen SCORM-Einstellungen, bis sie geändert werden.</p><p>Beim Schließen über die Aktionsleiste oder Escape speichert Modalview Focusmode über die native API und entlädt das Lernobjekt bei weiter aktivem Player. Native Speicheraufrufe werden der Reihe nach übertragen und benötigen eine erfolgreiche Serverantwort. Bei einem Fehler wiederholt "Speicherung erneut versuchen" die ausstehenden Aufrufe. "Trotzdem schließen" verlangt eine Bestätigung, dass ungespeicherter Fortschritt verloren gehen kann. Beim Schließen des Browsers selbst gilt das native Entladeverhalten von Moodle und dem Paket.</p><p>Unterstützte Medienflächen schließen ohne ihren leeren äußeren Saum an den Rahmen an. Der Playergrund folgt dem Modalhintergrund; Inhaltsfarben und Bedienelemente bleiben beim Paket. Unbekannte Bühnen behalten die native Anzeige und das eingestellte Ersatzverhältnis.</p>';

$string['scorm_native'] = 'Aktivitätseinstellung übernehmen';

$string['display_scormheader'] = 'Moodle-SCORM-Kopfbereich';

$string['display_scormheader_help'] = 'Native Beenden-Leiste und Aktivitätsname beibehalten oder ausblenden. Die Schließen-Aktion des Modals speichert und beendet den Player weiterhin. Vorschau- und Wiederholungsmodus bleiben gekennzeichnet.';

$string['display_scormtoc'] = 'Moodle-SCORM-Inhaltsverzeichnis';

$string['display_scormtoc_help'] = 'Aktivitätseinstellung übernehmen oder Moodles Inhaltsbaum samt Umschalter und Inhaltsmenü ausblenden. Nur ausblenden, wenn das Paket die erforderliche Navigation selbst bereitstellt.';

$string['display_scormnavigation'] = 'Moodle-SCORM-Navigation';

$string['display_scormnavigation_help'] = 'Aktivitätseinstellung übernehmen oder Moodles Vor-/Zurück-Bedienelemente ausblenden. Navigation im Paket und automatischer Lernobjektwechsel werden dadurch nicht verändert.';

$string['profile_scorm'] = 'SCORM – nur Paketinhalt';

$string['display_scormentry'] = 'SCORM-Einstieg';

$string['display_scormentry_help'] = 'Bei „Aktivitätseinstellung übernehmen“ legt die SCORM-Aktivität fest, ob Lernende die Einstiegsseite beim ersten Aufruf, bei jedem Aufruf oder nie überspringen. „Direkt ins Lernpaket“ nutzt das Moodle-Startformular. Wer Berichte einsehen darf, öffnet dabei die Vorschau, sofern sie verfügbar ist. Moodle prüft weiterhin Verfügbarkeit, Versuche und Zugriff.';

$string['scorm_direct'] = 'Direkt ins Lernpaket';

$string['scormretry'] = 'Speicherung erneut versuchen';

$string['scormcloseanyway'] = 'Trotzdem schließen';

$string['scormdiscardtitle'] = 'Ohne bestätigte Speicherung schließen?';

$string['scormdiscardbody'] = 'Die Speicherung des letzten Fortschritts konnte nicht bestätigt werden. Beim Schließen kann ungespeicherter Fortschritt verloren gehen.';

$string['scormkeepopen'] = 'Geöffnet lassen';

$string['display_initialstate'] = 'Startgröße';

$string['initialstate_normal'] = 'Nicht maximiert';

$string['initialstate_maximised'] = 'Maximiert';

$string['display_initialstate_help'] = 'Standardmäßig öffnet das Modal in der eingestellten normalen oder an Medien angepassten Größe. Optional startet es maximiert im Browserfenster. Das Icon „Verkleinern“ stellt die eingestellte Größe wieder her; der Browser-Vollbildmodus wird dadurch nicht aktiviert. Einzelne Aktivitäten können diese Vorgabe übersteuern.';

$string['activityinitialstate'] = 'Startgröße';

$string['activityinitialstate_help'] = '„Wie Vorlage“ verwendet das ausgewählte oder geerbte Modal-Theme. „Nicht maximiert“ und „Maximiert“ gelten nur für diese Aktivität. Schließen und Verkleinern bleiben verfügbar. Diese Auswahl gilt, wenn die Aktivität im Modal geöffnet wird.';

$string['activityusetheme'] = 'Wie Vorlage';

$string['activitycolours'] = 'Farben';

$string['activitycustomcolours'] = 'Benutzerdefiniert';

$string['activitycolours_help'] = '„Wie Vorlage“ übernimmt die Farben des ausgewählten oder geerbten Modal-Themes. „Benutzerdefiniert“ ersetzt für diese Aktivität nur den Modalhintergrund und den Hintergrund der Titelzeile oder Aktionsleiste. Text und Icons erhalten automatisch eine Kontrastfarbe. Aktivitätsinhalte behalten ihre eigenen Farben; die übrigen Theme-Einstellungen bleiben erhalten. Die Rückkehr zu „Wie Vorlage“ entfernt die Farbausnahme.';
$string['typeavailability'] = 'Freigabe';
$string['typestatus_enabled'] = 'Freigegeben';
$string['typestatus_disabled'] = 'Nicht freigegeben';
$string['typeenable'] = 'Websiteweit für Modals freigeben';
$string['typedisable'] = 'Websiteweit für Modals sperren';
$string['typeenableconfirm'] = '{$a} websiteweit für Modals freigeben? Prüfen Sie vorher Ansichten, Tabs, Formulare und mögliche Prüfungsabläufe. Gespeicherte Öffnungsvorgaben werden dadurch wirksam. Kurszugriff und Hauptschalter bleiben maßgeblich.';
$string['typedisableconfirm'] = 'Modals für {$a} websiteweit sperren? Die Aktivitäten öffnen dann als normale Seiten. Ihre gespeicherten Öffnungs- und Theme-Vorgaben bleiben erhalten.';
$string['mediafallback'] = 'Ersatzverhältnis für Medien';
$string['mediafallback_embed'] = 'Aus der Einbettung, sonst 16:9';
$string['mediafallbackcustom'] = 'Eigenes Verhältnis (Breite:Höhe)';
$string['mediafallback_help'] = 'Wirkt bei automatischer Medienanpassung, wenn der Player keine verlässlichen Maße liefert. Diese Aktivitätsvorgabe hat Vorrang vor einem Ersatzverhältnis der Einbettung; andernfalls gilt deren Angabe oder 16:9. Native Videomaße haben Vorrang. Ein festes Theme-Verhältnis bleibt fest. Das Ersatzverhältnis muss eine gegebenenfalls eingeblendete Kapitelübersicht einschließen. Breiten- und Höhenlimits des Modals gelten weiterhin. Das native SCORM-Profil verwendet seine eigene Bühnenmessung.';
$string['mediafallbackcustom_help'] = 'Geben Sie positive ganze Zahlen als Breite:Höhe ein, zum Beispiel 21:9. Jede Zahl darf 1–9999 betragen; das Verhältnis muss zwischen 1:20 und 20:1 liegen.';
$string['mediafallbackinvalid'] = 'Ein Verhältnis wie 16:9 mit Zahlen von 1 bis 9999 und einem Ergebnis zwischen 1:20 und 20:1 eingeben.';

$string['inheritshort'] = 'Übernehmen';

$string['typesupport'] = 'Unterstützung';

$string['typesupport_tailored'] = 'Von Modalview Focusmode angepasst';

$string['typesupport_generic'] = 'Allgemeine Darstellung';
$string['vimp_activity'] = 'ViMP-Aktivität';
$string['vimp_embeds'] = 'ViMP-Einbettungen (Tiny)';
$string['vimp_adapted'] = 'Angepasste ViMP-Anbindung verfügbar';
$string['vimp_general'] = 'Nur allgemeine Darstellung';
$string['vimp_missing'] = 'Das installierte ViMP-Plugin stellt die erkannten Layout-Erweiterungen nicht bereit. Bei erteilter Freigabe bleibt die allgemeine Modaldarstellung verfügbar. Die automatische Medienanpassung kann dabei zusätzlichen Leerraum belassen oder ein Ersatzverhältnis verwenden. Wenden Sie sich für ein kompatibles ViMP-Plugin an Ihre Administration. Die Unterstützung für Aktivitäten und Tiny-Einbettungen wird getrennt geprüft; gespeicherte Öffnungs- und Theme-Vorgaben bleiben erhalten.';
