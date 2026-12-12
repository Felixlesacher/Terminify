<?php
/** KonstAnth → Hilfe: short chapters with screenshots for institution accounts; administrators also see the platform chapters. */
defined( 'ABSPATH' ) || exit;

class KN_Guide {
    public static function render() {
        if ( ! current_user_can( 'kn_access' ) ) wp_die( 'Keine Berechtigung.', '', array( 'response' => 403 ) );
        $admin = KN_Core::is_admin();
        $network = current_user_can( KN_Network::CAP );
        $page = function ( $slug ) { return esc_url( admin_url( 'admin.php?page=' . $slug ) ); };
        $org = $admin ? 0 : KN_Core::org_id();
        $profile = $admin ? esc_url( admin_url( 'edit.php?post_type=kn_institution' ) ) : ( $org ? esc_url( (string) get_edit_post_link( $org, 'raw' ) ) : '' );
        // A screenshot with numbered marks; the marks are positioned in percent so they scale with the picture.
        $shot = function ( $file, $alt, $marks, $caption ) {
            $html = '<figure class="kn-guide-shot"><img src="' . esc_url( KN_URL . 'assets/hilfe/' . $file ) . '" width="800" height="500" alt="' . esc_attr( $alt ) . '">';
            foreach ( $marks as $i => $at ) $html .= '<span class="kn-guide-mark" style="left:' . $at[0] . '%;top:' . $at[1] . '%" aria-hidden="true">' . ( $i + 1 ) . '</span>';
            return $html . '<figcaption>' . esc_html( $caption ) . '</figcaption></figure>';
        };
        $chapters = array(
            'kn-start' => 'So finden Sie sich zurecht',
            'kn-veranstaltung' => 'Eine Veranstaltung eintragen',
            'kn-pruefen' => 'Prüfen und veröffentlichen',
            'kn-aendern' => 'Ändern, absagen, kopieren',
            'kn-stelle' => 'Eine Stelle eintragen',
            'kn-nachricht' => 'Eine Nachricht schreiben',
            'kn-profil' => 'Unsere Einrichtung',
            'kn-rundmail' => 'Die Rundmail',
            'kn-treffen' => 'Netzwerktreffen',
            'kn-bilder' => 'Bilder und Flyer',
            'kn-fragen' => 'Wenn etwas nicht klappt',
        );
        if ( $network ) $chapters += array( 'kn-spenden' => 'Spenden für das Netzwerk' );
        if ( $admin ) $chapters += array(
            'kn-import' => 'Alte Mailtexte importieren',
            'kn-bausteine' => 'Bausteine auf der Website',
            'kn-darstellung' => 'Darstellung und Standard-Kopfbild',
            'kn-kategorien' => 'Kategorien und Farben',
            'kn-konten' => 'Institutionen und Konten',
            'kn-versand' => 'Brevo und Rundmails',
        );
        ?>
<div class="wrap kn-admin kn-guide">
<h1>Hilfe</h1>
<p class="kn-admin-intro">Hier steht, wie Sie Veranstaltungen, Stellen und Nachrichten eintragen und Ihre Einrichtung vorstellen. Jedes Kapitel erklärt eine Aufgabe, mit Bildern aus dem Programm. <?php echo $admin ? 'Am Ende folgen die Kapitel zur Einrichtung der Plattform.' : 'Fragen zur Website selbst beantwortet die Betreuung von KonstAnth.'; ?></p>
<p><button type="button" class="kn-guide-print" data-kn-print hidden>Hilfe drucken</button></p>
<nav class="kn-guide-toc" aria-label="Inhalt der Hilfe"><?php foreach ( $chapters as $id => $title ) echo '<a href="#' . esc_attr( $id ) . '">' . esc_html( $title ) . '</a>'; ?></nav>

<section class="kn-guide-section" id="kn-start">
<h2>So finden Sie sich zurecht</h2>
<p>Nach dem Anmelden sehen Sie die Startseite „Was möchten Sie tun?“. Von hier aus kommen Sie überallhin.</p>
<?php echo $shot( '01-startseite.jpg', 'Die Startseite „Was möchten Sie tun?“ mit den Kacheln „Veranstaltung eintragen“, „Stelle eintragen“, „Nachricht schreiben“, „Unsere Einrichtung“ und „Hilfe“, rechts daneben die Kachel „Nächstes Netzwerktreffen“, darunter die Listen „Ihre nächsten Veranstaltungen“ und „Ihre offenen Stellen“. Links steht das Menü.', array( array( 14, 18 ), array( 14, 29.5 ), array( 42.6, 29.5 ), array( 14, 57.5 ), array( 9, 40 ) ), 'Die Startseite einer Einrichtung.' ); ?>
<ol class="kn-guide-steps">
<li>Die Kachel „Veranstaltung eintragen“ startet eine neue Veranstaltung. Mit „Stelle eintragen“ und „Nachricht schreiben“ geht es genauso.</li>
<li>„Unsere Einrichtung“ öffnet Ihr Profil: Adresse, Logo und Spendenangaben.</li>
<li>„Hilfe“ öffnet diese Seite. Rechts daneben steht das nächste Netzwerktreffen.</li>
<li>Unter „Ihre nächsten Veranstaltungen“ stehen die nächsten Veranstaltungen Ihrer Einrichtung. Ein Klick auf den Titel öffnet die Veranstaltung zum Ändern. Rechts daneben stehen „Ihre offenen Stellen“.</li>
<li>Das Menü links führt zu denselben Seiten.</li>
</ol>
<details class="kn-guide-more"><summary>Mehr dazu</summary>
<p>Das Menü heißt: Startseite, Veranstaltungen, Stellen, Nachrichten, Unsere Einrichtung, Rundmails, Hilfe. Das Konto des Netzwerks hat zusätzlich „Netzwerktreffen“ und „Spenden für das Netzwerk“. „Veranstaltungen“, „Stellen“ und „Nachrichten“ zeigen jeweils die Liste Ihrer Einträge. Unter „Rundmails“ sehen Sie, welche Rundmail geplant, verschickt oder angehalten ist.</p>
<p>Beim Eintragen führt „‹ Zur Startseite“ oben links zurück. Oben rechts öffnet „Hilfe“ diese Seite in einem neuen Fenster, damit Ihre Eingaben stehen bleiben.</p>
<p class="kn-guide-tip">Sie sehen und bearbeiten nur die Einträge Ihrer eigenen Einrichtung. Auf der Website steht als Veranstalter immer der Name der Einrichtung, nicht Ihr Benutzername.</p>
</details>
</section>

<section class="kn-guide-section" id="kn-veranstaltung">
<h2>Eine Veranstaltung eintragen</h2>
<p>Klicken Sie auf der Startseite auf „Veranstaltung eintragen“. Ein Assistent stellt Ihnen neun Fragen, eine nach der anderen.</p>
<?php echo $shot( '02-schritt-titel.jpg', 'Der erste Schritt des Assistenten: oben die Schrittliste, darunter die Frage „Wie heißt die Veranstaltung?“ mit einem Titelfeld und den Knöpfen „Weiter ›“ und „Zwischendurch speichern“. Rechts steht die Vorschau „So sieht es auf der Website aus“.', array( array( 2.3, 11.8 ), array( 2.2, 31.5 ), array( 3, 48.7 ), array( 32.2, 62 ), array( 25, 68.6 ), array( 93, 22 ) ), 'Schritt 1 von 9: der Titel.' ); ?>
<ol class="kn-guide-steps">
<li>Oben stehen alle Schritte. Sie können jeden anklicken.</li>
<li>Darunter steht die Frage des Schritts.</li>
<li>Hier tragen Sie die Antwort ein.</li>
<li>„Weiter ›“ führt zum nächsten Schritt. Ab Schritt 2 gibt es auch „‹ Zurück“.</li>
<li>„Zwischendurch speichern“ legt die Veranstaltung als Entwurf ab. Besucher der Website sehen sie noch nicht.</li>
<li>Rechts sehen Sie sofort, wie es auf der Website aussehen wird.</li>
</ol>
<p class="kn-guide-tip">Drei Angaben sind Pflicht: der Titel, Datum und Beginn sowie ein bis drei Themen. Alles andere ist freiwillig.</p>
<details class="kn-guide-more"><summary>Mehr dazu</summary>
<h3>Die neun Schritte</h3>
<ol class="kn-guide-steps">
<li><strong>Titel:</strong> Ein kurzer, klarer Titel, zum Beispiel „Vortrag über die Kraft der Farben“.</li>
<li><strong>Wann:</strong> Datum und Beginn genügen. Das Ende ist freiwillig; ohne Angabe gilt es zwei Stunden nach dem Beginn. Endet die Veranstaltung an einem anderen Tag, setzen Sie das Häkchen „Endet an einem anderen Tag“ und tragen das Enddatum ein. Tragen Sie keine Uhrzeit für das Ende ein, gilt die Veranstaltung bis 23:59 Uhr am Enddatum.</li>
<li><strong>Wo:</strong> Der Name des Ortes ist freiwillig, etwa „Großer Saal“. Darunter stehen Straße, Postleitzahl, Ort, Land und Bundesland oder Kanton. Findet die Veranstaltung bei Ihnen statt, genügt ein Klick auf „Adresse unserer Einrichtung übernehmen“.</li>
<li><strong>Beschreibung:</strong> Ein paar Sätze: worum es geht, wer mitwirkt, was man wissen sollte. Die Eingabetaste beginnt einen neuen Absatz.</li>
<li><strong>Themen:</strong> Wählen Sie ein bis drei. Nach den Themen suchen die Besucher, und wer ein Thema abonniert hat, bekommt Ihre Rundmail.</li>
<li><strong>Bild und Flyer:</strong> Beides ist freiwillig. Die Formate stehen im Kapitel <a href="#kn-bilder">Bilder und Flyer</a>.</li>
<li><strong>Eintritt und Anmeldung:</strong> Wählen Sie „Keine Angabe“, „Kostenlos“ oder „Mit Preis“. Den Preis schreiben Sie als Text, zum Beispiel „15 €, ermäßigt 10 €“ oder „20 CHF“. Wer sich über eine Internetseite anmelden soll, trägt deren Adresse bei „Link zur Anmeldung“ ein; auf der Website wird daraus der Knopf „Zur Anmeldung“.</li>
<li><strong>Rundmail:</strong> Mehr dazu im Kapitel <a href="#kn-rundmail">Die Rundmail</a>.</li>
<li><strong>Prüfen:</strong> Hier sehen Sie alles noch einmal und veröffentlichen (nächstes Kapitel).</li>
</ol>
<h3>Der Schritt „Wann“ im Bild</h3>
<?php echo $shot( '03-schritt-wann.jpg', 'Der zweite Schritt des Assistenten: die Frage „Wann findet die Veranstaltung statt?“ mit den Feldern Datum, Beginn und Ende (freiwillig). Rechts zeigt die Vorschau die Datumszeile.', array( array( 3.2, 59 ), array( 3.2, 82 ), array( 3.2, 96.5 ), array( 80, 36 ) ), 'Schritt 2 von 9: Datum und Uhrzeit.' ); ?>
<ol class="kn-guide-steps">
<li>Datum: Tippen Sie es ein, zum Beispiel 24.12.2026, oder wählen Sie es im Kalender.</li>
<li>Beginn: die Uhrzeit, zum Beispiel 19:30.</li>
<li>Ende: freiwillig. Die Zeit gilt in der Zeitzone der Website.</li>
<li>In der Vorschau steht die Zeile gleich so, wie Besucher sie lesen.</li>
</ol>
<h3>So sieht die Veranstaltungsseite aus</h3>
<p>Oben steht das Kopfbild mit einer Karte für Datum und Titel. Darunter links das Bild und der Flyer, rechts die Beschreibung mit Ort, Eintritt und Veranstalter. Dazu kommen die Knöpfe „Zur Anmeldung“ und „In den Kalender“. Ganz unten führt „Alle Veranstaltungen“ zurück zur Liste. „In den Kalender“ lädt eine Kalenderdatei; Handys öffnen sie direkt im Kalender.</p>
</details>
</section>

<section class="kn-guide-section" id="kn-pruefen">
<h2>Prüfen und veröffentlichen</h2>
<p>Im letzten Schritt „Prüfen“ stehen Ihre Angaben noch einmal untereinander. Hier veröffentlichen oder speichern Sie die Veranstaltung.</p>
<?php echo $shot( '04-schritt-pruefen.jpg', 'Der Schritt „Prüfen“ mit der Frage „Stimmt alles?“. Eine Tabelle zeigt in jeder Zeile eine Angabe mit dem Link „Ändern“. Bei „Themen“ steht rot „fehlt noch“.', array( array( 3, 48 ), array( 41.5, 48 ), array( 16.8, 84 ) ), 'Schritt 9 von 9: alle Angaben auf einen Blick.' ); ?>
<ol class="kn-guide-steps">
<li>Jede Zeile nennt eine Angabe, hier den Titel.</li>
<li>„Ändern“ bringt Sie zurück zum passenden Schritt.</li>
<li>„fehlt noch“ steht bei einer Pflichtangabe, die Sie noch eintragen müssen. Ohne sie lässt sich nichts veröffentlichen.</li>
</ol>
<?php echo $shot( '05-veroeffentlichen.jpg', 'Das untere Ende des Schritts „Prüfen“: die Tabelle, darunter das aufklappbare Feld „Weitere Angaben (freiwillig)“ und die Knöpfe „‹ Zurück“, „Auf der Website veröffentlichen“ und „Speichern, noch nicht sichtbar“.', array( array( 16.8, 41.4 ), array( 3, 73.6 ), array( 7.9, 94.5 ), array( 19, 84.8 ), array( 19.5, 91 ) ), 'Unten auf der Seite „Prüfen“.' ); ?>
<ol class="kn-guide-steps">
<li>Fehlt noch etwas, klicken Sie in der Zeile auf „Ändern“ und tragen Sie es nach.</li>
<li>„Weitere Angaben (freiwillig)“ lässt sich aufklappen.</li>
<li>„‹ Zurück“ geht einen Schritt zurück.</li>
<li>„Auf der Website veröffentlichen“ macht die Veranstaltung sofort sichtbar.</li>
<li>„Speichern, noch nicht sichtbar“ legt sie nur als Entwurf ab.</li>
</ol>
<details class="kn-guide-more"><summary>Mehr dazu</summary>
<h3>Nach dem Speichern</h3>
<?php echo $shot( '06-fertig.jpg', 'Nach dem Veröffentlichen: ein grüner Kasten mit „Ihre Veranstaltung steht jetzt auf der Website.“ und den Knöpfen „Auf der Website ansehen“, „Noch eine Veranstaltung eintragen“ und „Zur Startseite“. Darunter stehen wieder die Angaben.', array( array( 3, 47.4 ), array( 4.8, 53.6 ), array( 4.8, 61 ), array( 38.2, 58.2 ) ), 'Die Bestätigung nach dem Veröffentlichen.' ); ?>
<ol class="kn-guide-steps">
<li>Der grüne Kasten sagt, was passiert ist.</li>
<li>„Auf der Website ansehen“ öffnet die fertige Seite in einem neuen Fenster.</li>
<li>„Noch eine Veranstaltung eintragen“ beginnt von vorn.</li>
<li>„Zur Startseite“ bringt Sie zurück zur Übersicht.</li>
</ol>
<h3>Wenn etwas fehlt</h3>
<p>Klicken Sie auf „Auf der Website veröffentlichen“, obwohl eine Pflichtangabe fehlt, springt der Assistent zu diesem Schritt und sagt in einem roten Kasten, was zu tun ist. Gespeichert wird erst, wenn alles stimmt.</p>
<h3>Weitere Angaben (freiwillig)</h3>
<ul class="kn-guide-list">
<li><strong>Kopfbild:</strong> ein breites Bild ganz oben auf der Veranstaltungsseite. Ohne eigenes Kopfbild erscheint das Standardbild der Plattform.</li>
<li><strong>Informationen für Besucher:</strong> zum Beispiel „Bitte warme Kleidung mitbringen“. Das erscheint auf der Website und in der Rundmail.</li>
<li><strong>Interne Hinweise:</strong> nur für Ihre Einrichtung, zum Beispiel „Raum ab 13 Uhr offen“. Sie erscheinen nie auf der Website, in der Kalenderdatei oder in einer Rundmail.</li>
<li><strong>Später veröffentlichen:</strong> Wählen Sie hier Datum und Uhrzeit. Der Knopf heißt dann „Veröffentlichung planen“, und die Veranstaltung erscheint von selbst. Fehlt zu diesem Zeitpunkt eine Pflichtangabe, bleibt sie ein Entwurf.</li>
</ul>
</details>
</section>

<section class="kn-guide-section" id="kn-aendern">
<h2>Ändern, absagen, kopieren</h2>
<p>Öffnen Sie die Veranstaltung über die Startseite oder über „Veranstaltungen“ im Menü. Der Assistent zeigt gleich den Schritt „Prüfen“.</p>
<h3>Etwas ändern</h3>
<ol class="kn-guide-steps">
<li>Klicken Sie bei der Angabe auf „Ändern“.</li>
<li>Ändern Sie die Angabe und gehen Sie mit „Weiter ›“ bis zum Schritt „Prüfen“, oder klicken Sie oben auf „9. Prüfen“.</li>
<li>Klicken Sie auf „Änderungen speichern“. Die Website zeigt die Änderung sofort.</li>
</ol>
<h3>Eine Veranstaltung absagen</h3>
<p>Setzen Sie im Schritt „Prüfen“ das Häkchen „Die Veranstaltung ist abgesagt“ und speichern Sie. Die Veranstaltung bleibt auf der Website, ist aber deutlich als abgesagt gekennzeichnet. Eine geplante Rundmail dazu geht nicht hinaus.</p>
<h3>Eine Veranstaltung kopieren</h3>
<p>Das ist praktisch für einen Kurs, der mehrmals stattfindet. Klicken Sie im Schritt „Prüfen“ auf „Veranstaltung kopieren“. Sie bekommen einen Entwurf mit allen Angaben und dem Zusatz „(Kopie)“ im Titel. Ändern Sie Datum und Titel und veröffentlichen Sie ihn.</p>
<details class="kn-guide-more"><summary>Mehr dazu</summary>
<ul class="kn-guide-list">
<li><strong>Stellen und Nachrichten</strong> kopieren Sie mit dem Knopf „Als Kopie neu anlegen“. In den Listen unter „Veranstaltungen“, „Stellen“ und „Nachrichten“ steht dafür auch der Link „Duplizieren“.</li>
<li><strong>Abgesagte Veranstaltungen</strong> erscheinen in der Liste der Website mit dem Hinweis „abgesagt“. Im Baustein „Aktuelle Veranstaltungen“ auf der Startseite der Website fehlen sie.</li>
<li><strong>Löschen:</strong> Fahren Sie in der Liste mit der Maus über den Eintrag und wählen Sie „Papierkorb“. Aus dem Papierkorb lässt er sich wiederherstellen. Vergangene Veranstaltungen müssen Sie nicht löschen, sie verschwinden von selbst aus den Listen.</li>
<li><strong>Zwischendurch speichern</strong> gibt es nur, solange die Veranstaltung noch nicht auf der Website steht. Danach heißt der Knopf „Änderungen speichern“.</li>
</ul>
</details>
</section>

<section class="kn-guide-section" id="kn-stelle">
<h2>Eine Stelle eintragen</h2>
<p>Klicken Sie auf der Startseite auf „Stelle eintragen“. Der Assistent führt Sie durch acht Schritte.</p>
<ol class="kn-guide-steps">
<li><strong>Titel:</strong> Welche Stelle ist frei? Zum Beispiel „Klassenlehrerin oder Klassenlehrer für die Unterstufe“. Das ist die einzige Pflichtangabe.</li>
<li><strong>Beschreibung:</strong> Aufgaben, was Sie sich wünschen und was Sie bieten.</li>
<li><strong>Ort und Umfang:</strong> Zum Beispiel „Überlingen, 60 bis 80 Prozent“.</li>
<li><strong>Frist:</strong> Bis wann man sich bewerben kann. Freiwillig.</li>
<li><strong>Bewerbung:</strong> Eine E-Mail-Adresse, eine Ansprechperson oder eine Internetadresse.</li>
<li><strong>Bild:</strong> Freiwillig, am besten ein Foto im Querformat.</li>
<li><strong>Rundmail:</strong> Soll eine Mail an Ihre Abonnenten gehen?</li>
<li><strong>Prüfen:</strong> Wie bei der Veranstaltung, siehe <a href="#kn-pruefen">Prüfen und veröffentlichen</a>.</li>
</ol>
<details class="kn-guide-more"><summary>Mehr dazu</summary>
<ul class="kn-guide-list">
<li><strong>Bewerbungsweg:</strong> Eine Internetadresse (https://…) wird auf der Website zum Knopf „Zur Bewerbung“. Anderer Text, etwa eine E-Mail-Adresse oder ein Name, erscheint so, wie Sie ihn schreiben.</li>
<li><strong>Bewerbungsfrist:</strong> Nach diesem Tag verschwindet die Stelle von selbst aus der Stellenbörse. Ohne Frist bleibt sie, bis Sie sie löschen.</li>
<li><strong>Kopieren:</strong> Im Schritt „Prüfen“ gibt es den Knopf „Als Kopie neu anlegen“.</li>
</ul>
</details>
</section>

<section class="kn-guide-section" id="kn-nachricht">
<h2>Eine Nachricht schreiben</h2>
<p>Klicken Sie auf der Startseite auf „Nachricht schreiben“. Der Assistent hat fünf Schritte.</p>
<ol class="kn-guide-steps">
<li><strong>Überschrift:</strong> Kurz und klar, zum Beispiel „Neue Räume für den Kindergarten“. Pflichtangabe.</li>
<li><strong>Text:</strong> Was möchten Sie mitteilen? Die Eingabetaste beginnt einen neuen Absatz.</li>
<li><strong>Bild:</strong> Freiwillig, am besten ein Foto im Querformat.</li>
<li><strong>Rundmail:</strong> Soll eine Mail an Ihre Abonnenten gehen?</li>
<li><strong>Prüfen:</strong> Siehe <a href="#kn-pruefen">Prüfen und veröffentlichen</a>.</li>
</ol>
<details class="kn-guide-more"><summary>Mehr dazu</summary>
<p>Über der Nachricht steht auf der Website der Name Ihrer Einrichtung. Die Rundmail geht an alle, die Ihre Einrichtung abonniert haben, und an alle, die „Alles erhalten“ gewählt haben.</p>
</details>
</section>

<section class="kn-guide-section" id="kn-profil">
<h2>Unsere Einrichtung</h2>
<p>Das Profil stellt Ihre Einrichtung im Verzeichnis vor. Es hat keinen Assistenten: Alle Felder stehen auf einer Seite. <?php if ( $profile ) echo '<a href="' . $profile . '">' . ( $admin ? 'Institutionen öffnen' : 'Ihr Profil jetzt öffnen' ) . '</a>'; ?></p>
<ol class="kn-guide-steps">
<li>Öffnen Sie im Menü „Unsere Einrichtung“.</li>
<li>Tragen Sie den Namen, eine Beschreibung, Ihre Angebote und Ihre Kontaktdaten ein. Antworten auf Ihre Rundmails gehen an die Kontakt-E-Mail.</li>
<li>Wählen Sie das Logo und die passenden Institutionskategorien, zum Beispiel Schule oder Gesundheit.</li>
<li>Klicken Sie oben rechts auf den Knopf zum Speichern.</li>
</ol>
<details class="kn-guide-more"><summary>Mehr dazu</summary>
<ul class="kn-guide-list">
<li><strong>Speichern:</strong> Oben rechts steht bei einem veröffentlichten Profil „Aktualisieren“. Ist es noch nicht veröffentlicht, heißen die Knöpfe „Speichern“ und „Veröffentlichen“.</li>
<li><strong>Logo:</strong> quadratisch, 800 × 800 Pixel, am besten als PNG mit durchsichtigem Hintergrund. Es wird klein und rund gezeigt, lassen Sie also etwas Rand um das Motiv. Ohne Logo erscheinen die Anfangsbuchstaben in der Farbe Ihrer Kategorie.</li>
<li><strong>Was wir anbieten:</strong> Eine Zeile pro Angebot, zum Beispiel „Waldorfkindergarten für Kinder von 3 bis 6 Jahren“. Die Liste steht auf der Seite Ihrer Einrichtung unter der Überschrift „Was wir anbieten“. Bleibt das Feld leer, erscheint auch die Überschrift nicht.</li>
<li><strong>Adresse:</strong> Straße und Hausnummer, Postleitzahl, Ort, Land, Bundesland oder Kanton. Aus dieser Adresse kann der Assistent bei Veranstaltungen „Adresse unserer Einrichtung übernehmen“.</li>
<li><strong>Ansprechpersonen:</strong> Pro Person Name, Telefon und E-Mail, jedes Feld ist freiwillig. Mit „Weitere Person hinzufügen“ kommt eine Zeile dazu, eine leere Zeile verschwindet beim Speichern. Zwei Nummern einer Person trennen Sie mit „/“. Die Personen stehen auf der Seite Ihrer Einrichtung unter „Kontakt“.</li>
<li><strong>Förderung und Spenden:</strong> Unter „Eigene Förderinformationen / Spendenkonto“ schreiben Sie, wie man Sie unterstützen kann, etwa Spendenkonto und Verwendungszweck. Unter „Förder- oder Spendenlink“ steht die Adresse Ihrer Spendenseite. Beides erscheint in Ihrem Profil und im Bereich „Fördern“ der Website. Über KonstAnth selbst läuft keine Zahlung.</li>
<li>Verwenden Sie nur Bilder und Texte, die Sie verwenden dürfen.</li>
</ul>
</details>
</section>

<section class="kn-guide-section" id="kn-rundmail">
<h2>Die Rundmail</h2>
<p>Zu jeder Veranstaltung, Stelle und Nachricht kann KonstAnth eine Rundmail verschicken. Titel, Bild und Text kommen aus Ihrem Eintrag.</p>
<ol class="kn-guide-steps">
<li>Wählen Sie im Schritt „Rundmail“: „Keine“, „Sofort“ oder „Nach 24 Stunden“.</li>
<li>„Sofort“ heißt: gleich beim Veröffentlichen. „Nach 24 Stunden“ heißt: einen Tag danach.</li>
<li>Veröffentlichen Sie den Eintrag. Wann die Mail geht, sehen Sie im Menü unter „Rundmails“.</li>
</ol>
<details class="kn-guide-more"><summary>Mehr dazu</summary>
<ul class="kn-guide-list">
<li><strong>Wer sie bekommt:</strong> alle, die Ihre Einrichtung abonniert und das Abo bestätigt haben. Bei Veranstaltungen auch alle, die eines der gewählten Themen abonniert haben. Dazu kommen alle, die „Alles erhalten“ gewählt haben.</li>
<li><strong>Vorschau:</strong> Der Knopf „So sieht die Rundmail aus“ zeigt die Mail, sobald der Eintrag einmal gespeichert ist. Gezeigt wird der zuletzt gespeicherte Stand.</li>
<li><strong>Eine pro Tag:</strong> Pro Einrichtung geht höchstens eine Rundmail am Tag hinaus. Weitere folgen am nächsten Morgen um 8 Uhr. Wer „Alles erhalten“ gewählt hat, bekommt deshalb an manchen Tagen mehrere Rundmails von verschiedenen Einrichtungen.</li>
<li><strong>Freigabe:</strong> Je nach Einstellung der Plattform prüft ein Administrator die Rundmail vorher. Unter „Rundmails“ steht dann „Wartet auf Freigabe“.</li>
<li><strong>Nachträgliche Änderungen</strong> lösen keine zweite Rundmail aus. Stellen Sie vor dem Versand auf „Keine“ zurück, wird die geplante Mail gestoppt.</li>
<li><strong>Nicht verschickt</strong> werden Mails zu abgesagten oder schon begonnenen Veranstaltungen und zu abgelaufenen Stellen.</li>
<li><strong>„Nach 24 Stunden“</strong> passt nicht, wenn die Veranstaltung früher beginnt. Das Programm weist darauf hin. Wählen Sie dann „Sofort“.</li>
<li><strong>Interne Hinweise</strong> stehen nie in der Rundmail.</li>
</ul>
</details>
</section>

<section class="kn-guide-section" id="kn-treffen">
<h2>Netzwerktreffen</h2>
<p>Das nächste Treffen des Netzwerks steht auf Ihrer Startseite in der Kachel „Nächstes Netzwerktreffen“: Titel, Datum, Ort und unter „Was ansteht“ die Tagesordnung. Auf der Website erscheinen die Treffen nicht.</p>
<p>Lädt das Netzwerk per E-Mail ein, geht die Einladung an die Kontakt-E-Mail aus „Unsere Einrichtung“.</p>
<?php if ( $network ) : ?>
<ol class="kn-guide-steps">
<li>Öffnen Sie im Menü <a href="<?php echo $page( 'kn-meetings' ); ?>">Netzwerktreffen</a>.</li>
<li>Tragen Sie Titel, Datum, Beginn und Ort ein. Wenn nötig, auch einen Online-Link und was ansteht.</li>
<li>Sollen alle Einrichtungen eine Einladung bekommen, setzen Sie das Häkchen „Einladung per E-Mail an alle Einrichtungen senden“.</li>
<li>Klicken Sie auf „Speichern“. Oben steht dann, wie viele Einrichtungen die Einladung bekommen haben.</li>
</ol>
<details class="kn-guide-more"><summary>Mehr dazu</summary>
<ul class="kn-guide-list">
<li>Einrichtungen ohne Kontakt-E-Mail werden danach mit Namen genannt. Sie bekommen keine Einladung.</li>
<li>Ändert sich etwas, öffnen Sie das Treffen mit „Bearbeiten“ und schicken die Einladung mit dem Häkchen noch einmal.</li>
<li>Antworten auf die Einladung gehen an die Kontakt-E-Mail des Netzwerks.</li>
<li>Solange die Plattform im Testbetrieb ist, geht keine Einladung hinaus.</li>
</ul>
</details>
<?php endif; ?>
</section>

<section class="kn-guide-section" id="kn-bilder">
<h2>Bilder und Flyer</h2>
<p>Unter jedem Bildfeld steht das passende Format. Hier alles auf einen Blick. Am besten wirken Fotos im Querformat.</p>
<div class="kn-guide-scroll"><table class="kn-guide-table kn-guide-formats"><thead><tr><th>Bild</th><th>Format</th><th>Am besten</th><th>Mindestens</th><th>Dateityp</th></tr></thead><tbody>
<tr><th>Bild der Veranstaltung</th><td>Querformat 16:9</td><td>1600 × 900 Pixel</td><td>1200 × 675 Pixel</td><td>JPG oder WebP</td></tr>
<tr><th>Bild zur Stelle</th><td>Querformat 16:9</td><td>1600 × 900 Pixel</td><td>1200 × 675 Pixel</td><td>JPG oder WebP</td></tr>
<tr><th>Bild zur Nachricht</th><td>Querformat 16:9</td><td>1600 × 900 Pixel</td><td>1200 × 675 Pixel</td><td>JPG oder WebP</td></tr>
<tr><th>Logo der Einrichtung</th><td>Quadratisch 1:1</td><td>800 × 800 Pixel</td><td>400 × 400 Pixel</td><td>PNG mit durchsichtigem Hintergrund oder JPG</td></tr>
<tr><th>Kopfbild einer Veranstaltung</th><td>Querformat 3:1</td><td>2400 × 800 Pixel</td><td>1600 × 533 Pixel</td><td>JPG oder WebP</td></tr>
<tr><th>Flyer</th><td>zum Beispiel A4</td><td>2480 × 3508 Pixel oder PDF</td><td>kein Mindestmaß</td><td>PDF, JPG, PNG, WebP oder GIF</td></tr>
</tbody></table></div>
<details class="kn-guide-more"><summary>Mehr dazu</summary>
<ul class="kn-guide-list">
<li><strong>Logo:</strong> Es wird klein und rund angezeigt. Lassen Sie rund um das Motiv etwas Rand, sonst werden Ecken abgeschnitten.</li>
<li><strong>Kopfbild:</strong> Setzen Sie Wichtiges in die Mitte. Je nach Bildschirm werden oben und unten oder links und rechts ein Stück abgeschnitten.</li>
<li><strong>Flyer:</strong> Er erscheint auf der Veranstaltungsseite neben der Beschreibung, genau wie Sie ihn hochladen und ohne Rahmen. Bei einem PDF steht die erste Seite in ihrem eigenen Format. Darunter liegt der Knopf „Flyer herunterladen“ mit der ganzen Datei. Zum Entfernen klicken Sie im Feld auf „Entfernen“ und speichern.</li>
<li><strong>Rundmail:</strong> Das Bild der Veranstaltung, Stelle oder Nachricht steht auch in der Mail. WebP-Bilder wandelt KonstAnth dafür selbst um.</li>
<li><strong>Rechte:</strong> Verwenden Sie nur eigene Bilder oder Bilder, die Sie verwenden dürfen.</li>
</ul>
</details>
</section>

<section class="kn-guide-section" id="kn-fragen">
<h2>Wenn etwas nicht klappt</h2>
<dl class="kn-guide-faq">
<dt>Der Assistent lässt mich nicht weiter oder nicht veröffentlichen.</dt><dd>Ein roter Kasten nennt die fehlende Angabe. Pflicht sind bei Veranstaltungen der Titel, Datum und Beginn sowie ein bis drei Themen, bei Stellen und Nachrichten der Titel.</dd>
<dt>Meine Veranstaltung fehlt auf der Startseite der Website.</dt><dd>Dort stehen nur die nächsten Veranstaltungen, abgesagte nicht. Prüfen Sie Datum, ob sie auf der Website steht und das Häkchen „Die Veranstaltung ist abgesagt“.</dd>
<dt>Das Bild ist abgeschnitten.</dt><dd>Prüfen Sie das Format in der Tabelle unter <a href="#kn-bilder">Bilder und Flyer</a>. Querbilder 16:9 und quadratische Logos passen ohne Beschnitt.</dd>
<dt>Die Rundmail ist nicht angekommen.</dt><dd>Unter „Rundmails“ steht der Stand: geplant, wartet auf Freigabe, übergeben oder beendet mit Grund. Die Plattform kann sich außerdem noch im Testbetrieb befinden. Dann geht keine Mail hinaus.</dd>
<dt>Ich sehe die Vorschau nicht.</dt><dd>Auf schmalen Bildschirmen steht sie unter den Fragen. Sie zeigt eine vereinfachte Ansicht; auf der Website kann die Schrift etwas anders aussehen.</dd>
<dt>Das Hochladen bricht ab.</dt><dd>Die Datei ist vermutlich größer als erlaubt. Verkleinern Sie das Bild vorher, zum Beispiel auf 1600 Pixel Breite.</dd>
</dl>
</section>
<?php if ( $network ) : ?>
<section class="kn-guide-section" id="kn-spenden">
<h2>Spenden für das Netzwerk</h2>
<p>Auf der Seite „Fördern“ steht über den Einrichtungen, wie man das Netzwerk unterstützen kann. Dasselbe zeigt der Baustein „Spendenaufruf des Netzwerks“ auf der Startseite der Website.</p>
<ol class="kn-guide-steps">
<li>Öffnen Sie im Menü <a href="<?php echo $page( 'kn-network-donation' ); ?>">Spenden für das Netzwerk</a>.</li>
<li>Tragen Sie unter „Spendenkonto“ den Kontoinhaber und die IBAN ein. Ohne IBAN steht auf der Website „Das Spendenkonto folgt in Kürze.“</li>
<li>Für einen Spendenaufruf setzen Sie das Häkchen „Spendenaufruf auf der Website zeigen“ und tragen Überschrift, Text und, wenn Sie möchten, ein Spendenziel ein.</li>
<li>Klicken Sie auf „Speichern“.</li>
</ol>
<details class="kn-guide-more"><summary>Mehr dazu</summary>
<ul class="kn-guide-list">
<li><strong>Stand:</strong> Was eingegangen ist, tragen Sie unter „Bisher eingegangen“ von Hand nach. Der Balken zeigt, wie viel vom Ziel schon da ist.</li>
<li><strong>Ende:</strong> Nach dem Tag bei „Läuft bis“ steht wieder der allgemeine Text. Ohne Datum läuft der Aufruf, bis Sie das Häkchen entfernen.</li>
<li><strong>Allgemeiner Text:</strong> Er steht da, wenn kein Aufruf läuft. Sie können ihn ändern.</li>
<li>Über KonstAnth selbst läuft keine Zahlung. Ein Link zu PayPal oder betterplace wird zum Knopf „Online spenden“.</li>
</ul>
</details>
</section>
<?php endif; ?>
<?php if ( $admin ) : ?>

<p class="kn-guide-divider">Nur für Administratoren</p>

<section class="kn-guide-section" id="kn-import">
<h2>Alte Mailtexte importieren</h2>
<p>Frühere Rundmails lassen sich als Nachrichtenentwürfe übernehmen. <a href="<?php echo $page( 'kn-import' ); ?>">Zum Import</a></p>
<ol class="kn-guide-steps">
<li>Bereiten Sie eine CSV-Datei mit den Spalten <code>title,content,date</code> vor.</li>
<li>Laden Sie zuerst eine kleine Testdatei hoch.</li>
<li>Prüfen Sie die Entwürfe unter „Nachrichten“ und veröffentlichen Sie sie einzeln.</li>
</ol>
<details class="kn-guide-more"><summary>Mehr dazu</summary>
<p>Die Datei muss UTF-8 sein, mit Komma oder Semikolon getrennt, höchstens 1 MB und 100 Einträge. Am einfachsten speichern Sie sie in einer Tabellenkalkulation „als CSV“. Der Import übernimmt keine Empfängeradressen und verschickt keine Rundmails. Gleiche Texte werden nicht doppelt angelegt. Im Menü sehen nur Administratoren den Punkt „Mailtexte importieren“.</p>
</details>
</section>

<section class="kn-guide-section" id="kn-bausteine">
<h2>Bausteine auf der Website</h2>
<p>Die Inhalte erscheinen über Bausteine, die Sie in Ihre Seiten setzen. Kopf, Menü, Fuß und Schrift bleiben beim Theme.</p>
<ol class="kn-guide-steps">
<li>Öffnen Sie eine Seite, klicken Sie auf <strong>+</strong> und suchen Sie nach „KonstAnth“.</li>
<li>Wählen Sie den Baustein, zum Beispiel „KonstAnth: Veranstaltungen“ für die Veranstaltungsseite oder „KonstAnth: Aktuelle Veranstaltungen“ für die Startseite.</li>
<li>Stellen Sie rechts in der Seitenleiste Einrichtung, Anzahl, Anordnung und Überschrift ein.</li>
<li>Speichern Sie die Seite.</li>
</ol>
<details class="kn-guide-more"><summary>Mehr dazu</summary>
<p>Kurzzeilen (Shortcodes) zum Kopieren und alle Einstellungen stehen unter <a href="<?php echo $page( 'konstanth' ); ?>">Übersicht und Shortcodes</a>.</p>
<p class="kn-guide-tip">Der Knopf „Alle Veranstaltungen“ auf der Startseite und unten auf jeder Veranstaltungsseite führt automatisch zur ersten veröffentlichten Seite mit dem Baustein „KonstAnth: Veranstaltungen“. Wie die Seite heißt, spielt keine Rolle.</p>
<p>Den Spendenaufruf des Netzwerks zeigt der Baustein „KonstAnth: Fördern“ von selbst über den Einrichtungen. Für die Startseite gibt es den Baustein „KonstAnth: Spendenaufruf des Netzwerks“. Sein Knopf führt zur Seite mit „KonstAnth: Fördern“.</p>
</details>
</section>

<section class="kn-guide-section" id="kn-darstellung">
<h2>Darstellung und Standard-Kopfbild</h2>
<ol class="kn-guide-steps">
<li>Öffnen Sie <a href="<?php echo $page( 'kn-display' ); ?>">KonstAnth → Darstellung</a>.</li>
<li>Wählen Sie ein breites Bild, 3:1, am besten 2400 × 800 Pixel. Es steht oben auf jeder Veranstaltungsseite ohne eigenes Kopfbild.</li>
<li>Speichern Sie.</li>
</ol>
<details class="kn-guide-more"><summary>Mehr dazu</summary>
<p>Bausteine, Veranstaltungsseiten und Rundmails sind in den Farben „Goldlicht“ gehalten (Gold, Creme, dunkles Braun). Die Farben der Themen bleiben. Die Schrift kommt von Ihrem Theme. Andere Farben lassen sich bei Bedarf per CSS über die Variablen der Bausteine setzen.</p>
</details>
</section>

<section class="kn-guide-section" id="kn-kategorien">
<h2>Kategorien und Farben</h2>
<p>Unter <a href="<?php echo $page( 'kn-categories' ); ?>">Kategorien &amp; Farben</a> pflegen Sie die Themen der Veranstaltungen und die Einrichtungsarten.</p>
<details class="kn-guide-more"><summary>Mehr dazu</summary>
<p>Sie können Kategorien hinzufügen, umbenennen, sortieren und einfärben. Die Schriftfarbe berechnet KonstAnth selbst, damit der Kontrast stimmt. Beim Löschen nennt KonstAnth vorher, wie viele Einträge und Abos betroffen sind.</p>
</details>
</section>

<section class="kn-guide-section" id="kn-konten">
<h2>Institutionen und Konten</h2>
<ol class="kn-guide-steps">
<li>Legen Sie unter <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=kn_institution' ) ); ?>">Institutionen</a> die Einrichtung an und veröffentlichen Sie sie.</li>
<li>Legen Sie unter <a href="<?php echo esc_url( admin_url( 'user-new.php' ) ); ?>">Benutzer → Neu hinzufügen</a> ein Konto an und wählen Sie die Rolle <strong>Institution</strong>.</li>
<li>Ordnen Sie im Abschnitt „KonstAnth · Institutionszugang“ die Einrichtung zu. Mehrere Konten pro Einrichtung sind möglich.</li>
<li>Für das Netzwerk selbst legen Sie eine Einrichtung „Netzwerk KonstAnth“ an und ein Konto mit der Rolle <strong>Netzwerk</strong>.</li>
</ol>
<details class="kn-guide-more"><summary>Mehr dazu</summary>
<p>Das Konto mit der Rolle Netzwerk kann alles, was eine Einrichtung kann. Dazu trägt es Netzwerktreffen ein und pflegt den Spendenaufruf. Konten, Einrichtungen und Einstellungen verwaltet es nicht.</p>
<p>Institutionskonten bearbeiten nur die Einträge ihrer eigenen Einrichtung. Sie sehen weder die Übersicht der Shortcodes noch Darstellung, Kategorien oder „Brevo &amp; Versand“. Im Profil einer Einrichtung können Sie deren Rundmails sperren.</p>
</details>
</section>

<section class="kn-guide-section" id="kn-versand">
<h2>Brevo und Rundmails</h2>
<p>KonstAnth verschickt Rundmails und Bestätigungsmails über Ihr Brevo-Konto. Alles Nötige tragen Sie unter <a href="<?php echo $page( 'kn-settings' ); ?>">Brevo &amp; Versand</a> ein; dort steht jeder Schritt ausführlich.</p>
<ol class="kn-guide-steps">
<li>Legen Sie bei Brevo ein Konto an, am besten nur für KonstAnth.</li>
<li>Bestätigen Sie bei Brevo die Absenderadresse, besser noch die ganze Domain.</li>
<li>Erzeugen Sie bei Brevo einen API-Schlüssel und einen Ordner, zum Beispiel „KonstAnth“.</li>
<li>Tragen Sie unter „Brevo &amp; Versand“ API-Schlüssel, Absenderadresse, Absendername, Ordner-ID und Postanschrift ein und speichern Sie.</li>
<li>Klicken Sie auf „Verbindung prüfen“. Der Kasten „Stand“ zeigt, was noch fehlt.</li>
<li>Legen Sie eine Seite „Rundmail“ mit dem Baustein „KonstAnth: Rundmail-Anmeldung“ an, ohne eine Einrichtung zu wählen.</li>
<li>Schalten Sie live: „Newsletter grundsätzlich aktivieren“ an, „Testmodus“ aus, speichern. Testen Sie dann mit einer eigenen Adresse.</li>
</ol>
<details class="kn-guide-more"><summary>Mehr dazu</summary>
<p class="kn-guide-tip">In Brevo brauchen Sie keine Formulare, Listen oder Kategorien. Leser melden sich auf Ihrer Website an und wählen dort Themen, Einrichtungen oder „Alles erhalten“. KonstAnth legt die passenden Listen bei Brevo selbst an.</p>
<ul class="kn-guide-list">
<li><strong>Freigabe:</strong> Ist unter „Brevo &amp; Versand“ der Punkt „Rundmails von Einrichtungen brauchen meine Freigabe“ an, warten diese Rundmails unter <a href="<?php echo $page( 'kn-mail' ); ?>">Rundmails</a> auf Ihr „Freigeben“ oder „Abbrechen“.</li>
<li><strong>Testbetrieb:</strong> Nach der Installation geht keine Mail hinaus. Schalten Sie den Livebetrieb erst ein, wenn Brevo, Absenderadresse und Rechtliches fertig sind. Offene Aufträge aus dem Testbetrieb werden dabei nicht verschickt.</li>
<li><strong>Warteschlange:</strong> Sie läuft etwa alle fünf Minuten. Unter „Rundmails“ sehen Sie den letzten Lauf und können sie von Hand starten.</li>
<li>Die ausführliche Einrichtung (Brevo, Server-Cron, Updates, Datenschutz) steht in der Betreiber-Anleitung (ANLEITUNG.md).</li>
</ul>
</details>
</section>
<?php endif; ?>
</div>
        <?php
    }
}
