# Projektbeschreibung

Die Catering-Einkaufs- und Rezept-App ist eine Webanwendung zur Planung und Organisation von Catering-Veranstaltungen. Sie verbindet das Kunden-Bestellsystem mit der internen Küchen- und Einkaufsplanung und bildet damit wesentliche Abläufe eines Catering-Unternehmens in einer gemeinsamen Anwendung ab.

Als praxisnahes Anwendungsszenario dient das eigens konzipierte Catering-Unternehmen **Lichtental Catering**, aus dessen Sicht die Plattform entworfen und präsentiert wird.

Die Anwendung verbindet das Kunden-Bestellsystem mit der internen Küchen- und Einkaufsplanung und bildet damit die wesentlichen Arbeitsabläufe eines Catering-Unternehmens in einer gemeinsamen Plattform ab:

- **Kundenangebot und Buchung:** Speisen und Serviceart werden ausgewählt und mit den erforderlichen Veranstaltungsdaten übermittelt.
- **Produktion/Küche:** Erhält auf Grundlage der gebuchten Veranstaltungen angepasste Rezepturen.
- **Einkauf/Lager:** Erhält zusammengefasste Einkaufslisten mit dem Gesamtbedarf an Zutaten sowie den berechneten Gebindemengen.

Speisen werden aus wiederverwendbaren Rezeptkomponenten zusammengestellt, die jeweils aus Zutaten mit festgelegten Rezeptmengen bestehen. Auf Basis der gewünschten Personenzahl lassen sich Rezepturen anpassen und der Gesamtbedarf an Zutaten für eine Veranstaltung ermitteln.

Dabei werden unterschiedliche Maßeinheiten, Lieferantenangebote und Verpackungsgrößen berücksichtigt. Die Verknüpfung dieser Informationen ermöglicht die Berechnung der voraussichtlichen Zutatenkosten und der benötigten Anzahl vollständiger Gebinde. Für jede Zutat kann außerdem ein bevorzugtes Lieferantenangebot festgelegt werden. Auch die Berücksichtigung von Allergenen ist vorgesehen.

## Entwicklungsverlauf

Das Projekt wird schrittweise in mehreren Entwicklungsphasen umgesetzt.

Die erste Implementierungsstufe konzentriert sich auf das Buchungs- und Bestellsystem mit Speisenauswahl, Formularverarbeitung und Datenbankspeicherung. Darauf aufbauend folgen die Rezeptverwaltung, die Mengen- und Kostenberechnung sowie die Einkaufsplanung.

## Technische Bereitstellung

Die Entwicklung und Erprobung erfolgt zunächst lokal mit XAMPP. Anschließend ist die Bereitstellung auf einem Webserver vorgesehen, sodass die Anwendung über das Internet erreichbar ist.