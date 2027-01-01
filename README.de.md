# webtrees-contribution-request

[English](README.md) · **Deutsch**

Ein Modul für [webtrees](https://webtrees.net/), mit dem man eine einzelne Person per Link mit jemandem teilen
kann, der **kein** webtrees-Konto hat – zum Beispiel einer Tante, die bestimmt weiß, wann ihr Vater geboren
wurde, aber selbst nie ein Konto anlegen würde. Ein gewöhnliches Zusatzmodul: Es liegt in `modules_v4/`,
der webtrees-Kern wird nicht verändert.

**Noch einfacher mit der App:** [webtrees mobile](https://github.com/Schoaf/webtrees-mobile), die kostenlose App
für iPhone, iPad und Android, hat dieses Modul eingebaut. Bei einer Person auf „Um Mithilfe bitten“ tippen, den
Link per Nachricht oder E-Mail schicken und die Antwort direkt am Handy prüfen – Foto drehen und zuschneiden,
Angaben auswählen, fertig. Ganz ohne Computer, wo immer du gerade bist.

<a href="https://apps.apple.com/app/id6815108154"><img src="docs/app-store-badge.svg" height="40" alt="Laden im App Store"></a>
<a href="https://play.google.com/store/apps/details?id=net.webtrees.webtreesmobile"><img src="docs/google-play-badge.png" height="40" alt="Jetzt bei Google Play"></a>

| Die Seite für Verwandte – ohne Konto | Prüfen in der App | Prüfen in webtrees |
| :-: | :-: | :-: |
| <img src="docs/guest-page.png" width="240" alt="Die Seite hinter dem Link: Foto mit Rahmen, Name, Daten"> | <img src="docs/review-app.png" width="240" alt="webtrees mobile: Antwort prüfen, Foto drehen und zuschneiden"> | <img src="docs/review-web.png" width="320" alt="webtrees: Antwort prüfen und übernehmen"> |

| | |
| - | - |
| webtrees | 2.3.x (für 2.2 siehe [Welche Version?](#welche-version)) |
| PHP | 8.3 oder neuer |
| Lizenz | GPL-3.0 |

## Wie es funktioniert

1. **Anfragen:** Ein angemeldeter Bearbeiter öffnet eine Person und lässt einen Link erzeugen – in webtrees in
   der Seitenleiste „Um Mithilfe bitten“ auf der Personenseite, in [webtrees mobile](https://github.com/Schoaf/webtrees-mobile)
   mit „Um Mithilfe bitten“. Der Link lässt sich dort gleich kopieren oder per E-Mail verschicken. Dabei wird sofort eine Momentaufnahme der
   wichtigsten Angaben zu dieser Person gespeichert (Geburt/Tod, Datum und Ort).
2. **Der Link** führt zu einer schlichten, für Handys geeigneten webtrees-Seite – kein Login nötig. Die
   angefragte Person sieht genau das, was zum Zeitpunkt der Anfrage bekannt war (nicht den aktuellen Stand
   des Stammbaums), kann die Angaben ergänzen oder korrigieren, ein Foto hinzufügen und dazu eine freie
   Notiz hinterlassen.
3. **Die Antwort** geht an die Person zurück, die die Anfrage gestellt hat – als Benachrichtigung (Icon in
   webtrees, optional in einer begleitenden App) und per E-Mail. Es gibt in webtrees keine private
   Nachrichtenfunktion, deshalb speichert dieses Modul Anfrage und Antwort selbst, in einer einzigen Tabelle.
4. **Übernehmen:** Wer die Anfrage gestellt hat, sieht alte und vorgeschlagene Werte nebeneinander, wählt aus,
   was übernommen werden soll, und speichert. Das läuft als ganz normale Bearbeitung über das eigene Konto –
   genau so, als hätte man die Angaben am Telefon bekommen und selbst eingetragen. Bestehende Regeln
   (Moderation, „Änderungen automatisch annehmen“ …) gelten dabei unverändert.
5. **Weiterfragen:** Nach dem Absenden schlägt die Seite vor, auch Eltern oder Kinder der Person zu ergänzen,
   sortiert danach, wie viel bei ihnen noch fehlt – ohne dass dafür ein neuer Link erzeugt werden muss.

Ein Link ist **2 Tage** gültig.

## Welche Version?

| webtrees | Modul |
| - | - |
| 2.3 oder neuer | 1.x – [neuestes Release](https://github.com/Schoaf/webtrees-contribution-request/releases/latest) |
| 2.2 | 0.5 – [Release v0.5.3](https://github.com/Schoaf/webtrees-contribution-request/releases/tag/v0.5.3) |

**Vor dem Aktualisieren lesen.** Version 1.0 läuft nur mit webtrees 2.3. Zuerst webtrees aktualisieren, dann das
Modul. Mit webtrees 2.2 bleibt Version 1.0 ausgeschaltet und sagt das den Administratoren; sonst ändert sich
nichts. Noch auf webtrees 2.2? Dann bei 0.5 bleiben – webtrees bietet dir dann nur Updates für 0.5 an.
Umgekehrt bleibt 0.5 mit webtrees 2.3 ausgeschaltet und bittet darum, das Modul zu aktualisieren.

## Installation

1. `webtrees-contribution-request-<Version>.zip` aus dem
   [neuesten Release](https://github.com/Schoaf/webtrees-contribution-request/releases/latest) herunterladen.
2. In `modules_v4/` entpacken, sodass `modules_v4/webtrees-contribution-request/module.php` existiert.
3. Fertig. Das Modul legt beim ersten Aufruf seine Tabelle (`webtreesshare_request`) an und ist dann aktiv,
   zu sehen unter *Verwaltung → Module → Alle Module*. Dort zeigt webtrees auch an, wenn es eine neuere
   Version gibt.

Aktualisieren: Ordner ersetzen. Entfernen: Ordner löschen (die Tabelle bleibt und kann bei Bedarf von Hand
gelöscht werden).

## Datenschutz und Rechte

- Eine Anfrage kann nur erzeugen, wer die betreffende Person ohnehin bearbeiten darf.
- Wer den Link öffnet, sieht nur die eingefrorene Momentaufnahme, nie den aktuellen, unter Umständen
  privateren Stand des Stammbaums.
- Die Antwort wird **nicht automatisch** in den Stammbaum übernommen – erst wenn die anfragende Person sie
  Feld für Feld bestätigt, entsteht eine echte Bearbeitung, mit denselben Regeln wie jede andere Bearbeitung
  auch.

## Für Entwickler

Einstieg in den Quelltext ist der Kopf von `WebtreesShareModule.php`. Die wichtigsten Endpunkte
(`index.php?route=/module/_webtrees-contribution-request_/<Aktion>[/<Baum>]`, wie bei jedem webtrees-Modul ohne eigene Routen):

| Aktion | Methode | Angemeldet? | Zweck |
| - | - | - | - |
| `Info` | GET | nein | `{active, version}` – z. B. für eine App, um zu prüfen, ob das Modul aktiv ist |
| `CreateRequest` | POST | ja, Bearbeiter | Anfrage anlegen, liefert `{url, expires}` |
| `RequestEmailTemplate` | GET | ja | Vorschau des E-Mail-Textes zum Personalisieren |
| `SendRequestEmail` | POST | ja | verschickt die E-Mail serverseitig |
| `Request` | GET/POST | nein | die Formularseite für die angefragte Person |
| `RequestContinue` | POST | nein | legt aus der Weiterfragen-Liste eine neue Anfrage an |
| `RequestReview` | GET/POST | ja, Ersteller | Liste bzw. Vergleichs-/Übernahme-Seite |
| `RequestPhoto` | GET | ja, Ersteller | liefert ein noch nicht geprüftes Foto für die Vergleichsseite |
| `RequestNotifications` | GET | ja | `{unread}` für ein Benachrichtigungssymbol |

Ein eingereichtes Foto liegt zunächst im eigenen „data“-Ordner von webtrees, nicht im Medienarchiv des
Baums – erst wenn die anfragende Person es auf der Vergleichsseite annimmt, wird daraus ein echtes
Medienobjekt.

## Release

`customModuleVersion()` und `latest-version-2.3.txt` erhöhen, einen Abschnitt in `CHANGELOG.md` ergänzen, dann
einen Tag `v<Version>` pushen. Der Release-Workflow prüft, dass alle drei passen, baut das ZIP und
veröffentlicht das Release.
`latest-version.txt` bleibt auf der letzten 0.x-Version: Seiten mit webtrees 2.2 prüfen darin auf Updates.

## Buy me a bagel 🥯

Die Arbeit an diesem Projekt kostet Zeit und Geld. Wenn du das Projekt unterstützen möchtest, lad mich auf einen Bagel ein: Scanne den QR-Code mit deiner Banking-App.

<img src="docs/buy-me-a-bagel.png" alt="QR-Code für eine SEPA-Überweisung über 5 Euro" width="200">

Andreas Scharf · IBAN DE59 1001 1001 2074 1651 75 · BIC NTSBDEB1XXX

Danke, und guten Appetit mir! 🙂
