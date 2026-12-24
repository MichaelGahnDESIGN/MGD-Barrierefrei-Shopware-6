# MGD Barrierefrei für Shopware 6

Kostenlose, lokal arbeitende Bedienhilfe mit einer konfigurierbaren Erklärung zur Barrierefreiheit. Das Plugin überträgt keine Nutzungsdaten und verwendet weder Tracking noch externe Schriftarten.

![Kompatibilität](https://img.shields.io/badge/Shopware-6.6%20%7C%206.7-0d6efd) ![Lizenz](https://img.shields.io/badge/Lizenz-GPL--2.0--or--later-1f883d)

## Funktionen

- zugängliches Bedienpanel mit Kontrast, Graustufen, sichtbarem Fokus, Schriftgröße und reduzierter Bewegung
- Speicherung der persönlichen Auswahl ausschließlich lokal im Browser
- konfigurierbare Schaltfläche, Position und Akzentfarbe
- öffentliche Route `/barrierefreiheit` mit Text aus den Plugin-Einstellungen
- Kontakt, verantwortliche Stelle, eigener Status und bekannte Barrieren frei pflegbar
- sichtbarer Hinweis auf [Michael-Gahn.de](https://michael-gahn.de) im Bedienpanel, stets in einem neuen Tab mit `noopener noreferrer`
- Admin-Seite **MGD Barrierefrei** (ab 1.6.0) mit Info, Updates (Knopf „Jetzt aktualisieren“), weiteren Plugins und dem Schalter „Installation melden“

## Installation und Updates

1. Lade `MgdBarrierefrei-<Version>.zip` aus dem passenden GitHub-Release.
2. Öffne in Shopware **Erweiterungen → Meine Erweiterungen → Apps** und lade das ZIP hoch.
3. Installiere und aktiviere das Plugin.
4. Konfiguriere die Angaben unter **Erweiterungen → MGD Barrierefrei → Konfiguration**.
5. Lege im Navigationsbereich einen Link auf `/barrierefreiheit` an.

Jedes GitHub-Release enthält das fertige Storefront-Paket (Ordner `src/Resources/app/storefront/dist`). Ein manuelles Bauen der Administration oder Storefront ist nicht nötig, du brauchst kein Node. Nach der Installation einmal **Einstellungen → System → Caches & Indizes → Cache leeren** (bzw. `bin/console theme:compile`), damit Shopware das Theme neu zusammenstellt. Vor einer Aktualisierung gehören Sicherung und Wartungsfenster zum Ablauf.

### Updates ab 1.6.0

1. Öffne **Einstellungen → Erweiterungen → MGD Barrierefrei**.
2. Steht dort „Version X ist verfügbar“, klicke **Jetzt aktualisieren**.
3. Das Plugin lädt die ZIP-Datei aus dem GitHub-Release. Es prüft Größe und Prüfsumme (SHA-256). Nur wenn alles stimmt, spielt Shopware sie ein.
4. Danach steht dort „Fertig“. Lade die Seite neu.
5. Klappt es nicht (zum Beispiel fehlen Schreibrechte), zeigt die Seite einen Link zur ZIP-Datei. Lade sie dann selbst unter **Erweiterungen → Meine Erweiterungen → Erweiterung hochladen** hoch und klicke beim Plugin auf **Aktualisieren**.

Den Knopf sehen nur Admins mit den Rechten „Erweiterungen hochladen“ und „Erweiterungen verwalten“.

## Weitere Plugins (ab 1.6.0)

Die Liste steht jetzt auf der Seite **Einstellungen → Erweiterungen → MGD Barrierefrei**. Die alte Seite „MGD Weitere Plugins“ gibt es nicht mehr.

- Die Liste kommt von theme.michael-gahn.de und wird 15 Minuten zwischengespeichert. Antwortet der Server nicht, siehst du die letzte gute Liste.
- Es wird nichts automatisch installiert.
- Im Shop für Besucher gibt es keine Anfrage an theme.michael-gahn.de.

Mehr dazu im [Wiki: Weitere Plugins](docs/wiki/Weitere-Plugins.md).

## Erklärung zur Barrierefreiheit

Die erzeugte Seite ist eine verständliche technische Vorlage, keine Rechtsberatung oder Konformitätszusage. Prüfe vor Veröffentlichung insbesondere Geltungsbereich, Kontakt, tatsächlichen Stand, bekannte Barrieren und die zuständige Durchsetzungsstelle. Das Plugin trifft keine automatische rechtliche Bewertung.

## Entwicklung und Release

```sh
composer validate --strict
find src -name '*.php' -print0 | xargs -0 -n1 php -l
php tests/catalog-check.php
node --check src/Resources/public/administration/js/mgd-barrierefrei.js
sh scripts/build-storefront.sh --check
sh scripts/build-release.sh
```

Änderst du das Storefront-JavaScript (`src/Resources/app/storefront/src/js`), danach `sh scripts/build-storefront.sh` ausführen und die geänderte `dist`-Datei mit committen. Das Release-Skript baut sie sowieso frisch, die CI schlägt bei veraltetem `dist` an.

Das Paket hat genau einen Plugin-Ordner `MgdBarrierefrei/` als ZIP-Wurzel. Die SHA-256-Datei im Release dokumentiert das gebaute Paket.

## Sicherheit und Datenschutz

Die Bedienhilfen speichern ausschließlich Einstellungen wie Kontrast oder Schriftgröße in `localStorage` auf dem jeweiligen Gerät. Keine personenbezogenen Daten, Tokens oder Shop-Zugangsdaten gelangen an MGD oder GitHub. Einzige Ausnahme ist die Admin-Seite **Weitere Plugins**: Dort verbindet sich der Shop-Server mit theme.michael-gahn.de (IP-Adresse des Servers sichtbar, keine Shop- oder Kundendaten) und der Browser lädt Bilder (IP-Adresse der angemeldeten Person sichtbar). Details stehen in [SECURITY.md](SECURITY.md) und im [Wiki](docs/wiki/Home.md).

## Wiki

- [Start](docs/wiki/Home.md)
- [Konfiguration](docs/wiki/Konfiguration.md)
- [Erklärung prüfen](docs/wiki/Erklaerung-pruefen.md)
- [Updates](docs/wiki/Updates.md)
- [Weitere Plugins](docs/wiki/Weitere-Plugins.md)
- [Datenschutz und Sicherheit](docs/wiki/Datenschutz-und-Sicherheit.md)

## Anmeldung der Installation (ab 1.5.0)

Meldet sich höchstens einmal am Tag bei theme.michael-gahn.de (Plugin, Version, Shopsystem, Domain, zufällige ID). Abschaltbar in den Einstellungen.

1. Die Meldung ist ab Werk eingeschaltet.
2. Gemeldet wird beim Installieren, Aktivieren und Updaten und danach höchstens einmal am Tag über eine geplante Aufgabe. Nie für Besucher im Storefront.
3. Abschalten: Auf der Seite **Einstellungen → Erweiterungen → MGD Barrierefrei** (ab 1.6.0) oder in **Erweiterungen → Meine Erweiterungen → MGD Barrierefrei → Konfigurieren** den Schalter **Installation bei Michael Gahn DESIGN melden** ausschalten und speichern. Dann wird der Eintrag auf der Plattform gelöscht.
4. Deinstallierst du das Plugin (ab 1.6.0), wird der Eintrag auf der Plattform ebenfalls gelöscht.
5. Das Plugin funktioniert immer voll, auch ohne Meldung oder wenn die Plattform nicht erreichbar ist.
- Technik (ab 1.6.0): gemeinsamer Plugin-Baukasten aus dem Pro-Repo (`php bin/build-plugin-kit.php … --platform=shopware6 --namespace='MgdBarrierefrei\Kit' --product=mgd-barrierefrei-shopware --technical-name=MgdBarrierefrei --name='MGD Barrierefrei' --catalog-slug=plugin-barrierefrei-shopware`), hier unter `src/Kit`. Diesen Ordner nicht von Hand ändern, er wird neu erzeugt.

<!-- MGD-RELATED:START -->
## Skill-Empfehlungen

## Verwandte MGD Projekte

<details><summary>Alle MGD-Skills und Werkzeuge anzeigen</summary>

| Projekt | Befehl | Wofür |
|---|---|---|
| [MGD_Todo_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Todo_SKILL) | `/todo` | Aufgabenliste in einer HTML-Datei, dazu /board, /wissen, /fragenkatalog, /prozesse |
| [MGD_DEV_SKILL](https://github.com/MichaelGahnDESIGN/MGD_DEV_SKILL) | `/dev` | Release, Sync, Backup, Cleanup, Tests und Wissensdokumentation |
| [MGD_Autopilot_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Autopilot_SKILL) | `/autopilot` | Projektziele sicher unbeaufsichtigt abarbeiten |
| [MGD_Backup_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Backup_SKILL) | `/backup` | Backups lokal, NAS und Cloud mit Prüfsummen |
| [MGD_AI-Thread](https://github.com/MichaelGahnDESIGN/MGD_AI-Thread) | `/thread` | Ehrliche Übergabe, bevor das Kontextfenster voll ist |
| [MGD_ProjectClean_SKILL](https://github.com/MichaelGahnDESIGN/MGD_ProjectClean_SKILL) | `/projectclean` | Abschluss und Aufräumen: Version, Tests, Commit, Doku, Backup |
| [MGD_Living-Documentation](https://github.com/MichaelGahnDESIGN/MGD_Living-Documentation) | `/doku` | Lebendige Dokumentation: keine Entscheidung geht verloren |
| [MGD_BugReport_SKILL](https://github.com/MichaelGahnDESIGN/MGD_BugReport_SKILL) | `/bugreport` | Handbuch für Bug-Reports, Feedback und QA in Apps |
| [MGD_AI-PlayTest_SKILL](https://github.com/MichaelGahnDESIGN/MGD_AI-PlayTest_SKILL) | `/playtest` | Test aus Nutzerperspektive für KI-gebaute Funktionen |
| [MGD_AI-Testaccount_SKILL](https://github.com/MichaelGahnDESIGN/MGD_AI-Testaccount_SKILL) | `/testaccount` | Testkonten per Plus-Adresse mit klaren Sicherheitsregeln |
| [MGD_Software-Updater_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Software-Updater_SKILL) | `/software-updater` | Update-Systeme planen und umsetzen |
| [MGD_Divi5-Dev_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Divi5-Dev_SKILL) | `/divi` | WordPress und Divi 5: Animationen, Plugins, Child-Themes |
| [MGD_JTL-OPC_SKILL](https://github.com/MichaelGahnDESIGN/MGD_JTL-OPC_SKILL) | `/jtl-opc` | JTL-Shop-5-Seiten im OnPage Composer automatisch befüllen |
| [MGD-SEO](https://github.com/MichaelGahnDESIGN/MGD-SEO) | `/seo` | SEO-Skill mit lokalem Prüfkern |
| [MGD-Motion-Graphics-Video-Skill](https://github.com/MichaelGahnDESIGN/MGD-Motion-Graphics-Video-Skill) | `/mgd-video` | Reels, YouTube, Werbefilme und Animationen |
| [MGD-Foundry-VTT_Skill](https://github.com/MichaelGahnDESIGN/MGD-Foundry-VTT_Skill) | `/vttl-notizbuch` | Foundry VTT und D&D-Notizbücher |
| [MGD_AI-Basic-Projektordner_TOOL](https://github.com/MichaelGahnDESIGN/MGD_AI-Basic-Projektordner_TOOL) | `Vorlage` | Projektordner für ChatGPT Codex, Cowork und Claude Code |
| [MGD_Docker_Projektbuilder](https://github.com/MichaelGahnDESIGN/MGD_Docker_Projektbuilder) | `Generator` | Docker-Plattform-Gerüste aus sechs Fragen |
| [MGD_Claude-Codex_MCP](https://github.com/MichaelGahnDESIGN/MGD_Claude-Codex_MCP) | `MCP` | Lokales MCP für Aufgaben, Chat und Übergaben zwischen KI-Agenten |

</details>

Mit `/skill-update` (im Todo-Skill) holst du alle lokal installierten MGD-Skills auf den neuesten Stand.
<!-- MGD-RELATED:END -->

Alle MGD-Plugins für WordPress, Shopware, JTL und Shopify findest du im Katalog: [theme.michael-gahn.de/plugins](https://theme.michael-gahn.de/plugins).

<!-- MGD-USAGE-SUPPORT:START -->
> [!CAUTION]
> **Nutzung auf eigene Gefahr**
>
> Die Nutzung dieses Projekts erfolgt auf eigene Verantwortung. Prüfe Funktionen, Anleitungen und Ergebnisse für deinen konkreten Einsatzzweck und sichere betroffene Daten vor Änderungen. Tests und Beispiele können nicht alle Systemumgebungen und Anwendungsfälle abdecken.

> [!TIP]
> **Support durch Michael Gahn DESIGN**
>
> Unterstützung bei Einrichtung, individuellen Anpassungen und Fehleranalyse erhältst du bei [Michael Gahn DESIGN](https://michael-gahn.de/kontakt/) oder per E-Mail an [Anfrage@Michael-Gahn.de](mailto:Anfrage@Michael-Gahn.de). Der Support kann kostenpflichtig sein; Umfang und Kosten werden vorab abgestimmt.
<!-- MGD-USAGE-SUPPORT:END -->

<!-- MGD-LEGAL -->
---

## Lizenz

Dieses Projekt steht unter der [GPL-2.0-or-later](https://www.gnu.org/licenses/gpl-2.0.html). Den vollständigen Text enthält die Datei [LICENSE](LICENSE).

## Impressum

**Angaben gemäß § 5 DDG (Digitale-Dienste-Gesetz)**

Michael Gahn DESIGN  
Michael Gahn  
Dr.-Theodor-Brugsch Str. 12  
08529 Plauen  
Sachsen  
Deutschland

Tel.: +49 (0) 151 59156639  
E-Mail: Anfrage@Michael-Gahn.de

Umsatzsteuer-Identifikationsnummer gemäß § 27 a Umsatzsteuergesetz:  
Ust-ID: DE288143343

Wir sind zur Teilnahme an einem Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle weder verpflichtet noch bereit.

**Redaktionell verantwortlich:**

Michael Gahn DESIGN  
Michael Gahn  
Dr.-Theodor-Brugsch Str. 12  
08529 Plauen  
Sachsen  
Deutschland

Tel.: +49 (0) 151 59156639  
E-Mail: Anfrage@Michael-Gahn.de
<!-- /MGD-LEGAL -->


## Lizenzwechsel und Dienste (Entwurf)

Bis Version 2.5.9: GPL (`LICENSE-GPL-bis-v2.5.9.txt`), diese Versionen bleiben GPL. Ab der nächsten Hauptversion (3.0.0) gilt der **MGD-Lizenzvertrag**: https://theme.michael-gahn.de/lizenzvertrag (ab Veröffentlichung). Kostenlose Nutzung bleibt möglich; keine Weitergabe/kein Weiterverkauf, Hinweise auf Michael Gahn DESIGN bleiben. Updates und Support mit Konto auf https://theme.michael-gahn.de und nur für unveränderte Installationen. Nach dem Update erscheint einmal ein Hinweis-Modal. _Entwurf, anwaltlich zu prüfen._
