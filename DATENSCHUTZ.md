# Datenschutz: MGD Barrierefrei (Shopware 6)

**Entwurf, bitte anwaltlich prüfen lassen.** Grundlage ist nur der Programmcode. Was auf den Gegenstellen (Servern) passiert, wurde nicht geprüft.

## Kurz gesagt

- Die Bedienhilfe speichert die Darstellungswünsche nur im Browser des Besuchers.
- Besucher- und Kundendaten werden laut Code nicht an andere Stellen gesendet.
- Automatische Updates sind **ab Werk aus**. Erst wenn du sie einschaltest, meldet sich das Plugin bei theme.michael-gahn.de.

Hinweis: Darstellungswünsche (zum Beispiel großer Kontrast) können Rückschlüsse auf die Gesundheit zulassen. Sie bleiben laut Code im Browser. Bitte rechtlich einordnen lassen.

## Welche Daten werden gespeichert?

| Daten | Wo |
|---|---|
| Einstellungen und deine Angaben zur Barrierefreiheits-Erklärung: Unternehmen, Webadresse, verantwortliche Person, Funktion, Kontakt-E-Mail, Telefon, bekannte Barrieren | Shopware-Konfiguration. Die Angaben erscheinen auf der Erklärungs-Seite im Shop. |
| Zufällige Installations-ID, Schlüssel, Zwischenspeicher | Shopware-Konfiguration |
| Bilder für die Liste „Weitere Plugins“ | Ordner `var/mgd-kit` |

## Was passiert beim Deinstallieren?

- Der Eintrag auf der Plattform wird gelöscht (wenn sie erreichbar ist).
- Ohne „Daten behalten“ entfernt das Plugin die Einträge des gemeinsamen Grundbausteins. Die übrigen Einstellungen verwaltet Shopware (nicht in einem Shop geprüft).

## Was geht wohin?

Alle Verbindungen in dieser Tabelle startet der Server deines Shops. Die Gegenstelle sieht dabei technisch bedingt die IP-Adresse des Servers und eine Programmkennung.

| Zweck und Zeitpunkt | Ziel-Adresse | Gesendete Angaben |
|---|---|---|
| Automatische Updates, nur wenn du sie einschaltest: beim Einschalten, Installieren, Aktivieren, Aktualisieren, dann höchstens 1x am Tag | `https://theme.michael-gahn.de/api/v1/updates/mgd-barrierefrei-shopware.json` | Installations-ID, Shopsystem, Shop-Domain, Plugin-Version, später zusätzlich der vergebene Schlüssel |
| Abmelden: Schalter aus oder Deinstallation | `https://theme.michael-gahn.de/api/v1/installs` | Produktname, Installations-ID, Schlüssel |
| Klick auf „Jetzt prüfen“ (geht auch mit ausgeschaltetem Schalter) | `https://theme.michael-gahn.de/plugin-updates/mgd-barrierefrei-shopware.json` | keine Shopdaten |
| Zweite Update-Prüfung, nur auf Klick | `https://api.github.com/repos/…/releases/latest` | keine Shopdaten |
| Liste „Weitere Plugins“ | `https://theme.michael-gahn.de/api/catalog/plugins.json` und `…/api/v1/recommendations/shopware6.json` | keine Shopdaten |
| Konto verbinden: Statusabfrage, Verbinden und Trennen | `https://theme.michael-gahn.de/api/connect/…` | Produktname, Installations-ID, Schlüssel. Beim Verbinden ruft die Plattform zur Bestätigung deinen Shop auf. |

- Lizenzprüfung: in diesem Plugin ausgeschaltet.
- Eine Feedback-Funktion wurde im Code nicht gefunden.
- Schriften oder Skripte von fremden Netzwerken (CDN) wurden im Code nicht gefunden.

**Abschalten:** In den Plugin-Einstellungen „Automatische Updates“ ausschalten.

## Cookies und Browser-Speicher

- Shop-Besucher: localStorage-Eintrag `mgd-barrierefrei-v2` mit den gewählten Darstellungshilfen. Cookies wurden im Plugin-Code nicht gefunden.

Ausführlicher: [docs/wiki/Datenschutz-und-Sicherheit.md](docs/wiki/Datenschutz-und-Sicherheit.md)

## Textbaustein für die Datenschutzerklärung

> **Bedienhilfe zur Barrierefreiheit**
> Verantwortlich ist [Name und Anschrift]. In unserem Shop können Sie die Darstellung anpassen (zum Beispiel Schriftgröße oder Kontrast). Ihre Auswahl wird nur im lokalen Speicher Ihres Browsers abgelegt, damit sie beim nächsten Seitenaufruf erhalten bleibt. Sie wird nicht an uns oder an den Anbieter der Erweiterung übertragen. Sie können den Eintrag in den Einstellungen Ihres Browsers löschen.

## Nicht geprüft

- Speicherdauer, Protokolle und Empfänger auf theme.michael-gahn.de und GitHub.
- Verhalten von Shopware selbst und von anderen Erweiterungen.
