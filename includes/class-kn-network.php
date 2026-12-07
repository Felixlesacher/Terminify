<?php
/**
 * The network behind KonstAnth: its own role, the donation appeal on "Fördern" and the start page,
 * and network meetings that only member institutions see, in their backend.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

class KN_Network {
    const CAP = 'kn_manage_network';
    const OPTION = 'kn_network_donation';
    const GENERAL = 'Die Website und das Netzwerk verursachen laufende Kosten. Über eine freiwillige Spende freuen wir uns.';

    public function __construct() {
        add_action( 'init', array( __CLASS__, 'register' ) );
        add_action( 'admin_post_kn_network_donation', array( __CLASS__, 'save_donation' ) );
        add_action( 'admin_post_kn_meeting_save', array( __CLASS__, 'save_meeting' ) );
        add_action( 'admin_post_kn_meeting_delete', array( __CLASS__, 'delete_meeting' ) );
    }

    /** Meetings never reach the website: no public queries, no search, no REST, no feeds; only this class reads them. */
    public static function register() {
        $caps = array_fill_keys( array( 'edit_post', 'read_post', 'delete_post', 'edit_posts', 'edit_others_posts', 'publish_posts', 'read_private_posts', 'create_posts', 'delete_posts', 'delete_others_posts', 'delete_published_posts', 'delete_private_posts', 'edit_published_posts', 'edit_private_posts' ), self::CAP );
        register_post_type( 'kn_meeting', array(
            'labels' => array( 'name' => 'Netzwerktreffen', 'singular_name' => 'Netzwerktreffen' ),
            'public' => false, 'publicly_queryable' => false, 'exclude_from_search' => true, 'show_ui' => false, 'show_in_menu' => false,
            'show_in_nav_menus' => false, 'show_in_admin_bar' => false, 'show_in_rest' => false, 'has_archive' => false, 'rewrite' => false, 'query_var' => false,
            'supports' => array( 'title' ), 'capabilities' => $caps, 'map_meta_cap' => false, 'delete_with_user' => false,
        ) );
    }

    /* ------------------------------------------------------------------ Donation appeal */

    public static function defaults() {
        return array( 'holder' => '', 'iban' => '', 'bic' => '', 'bank' => '', 'purpose' => '', 'link' => '', 'general' => self::GENERAL, 'active' => 0, 'title' => '', 'text' => '', 'goal' => 0, 'raised' => 0, 'until' => '' );
    }
    public static function donation() {
        $stored = get_option( self::OPTION, array() );
        return array_merge( self::defaults(), is_array( $stored ) ? $stored : array() );
    }
    /** An appeal shows while it is switched on, has a heading and its last day has not passed. */
    public static function appeal_active( $d = null ) {
        $d = $d ?: self::donation();
        return ! empty( $d['active'] ) && '' !== trim( (string) $d['title'] ) && ( '' === (string) $d['until'] || (string) $d['until'] >= wp_date( 'Y-m-d' ) );
    }
    /** Checksum of an IBAN (ISO 13616): letters become numbers, the remainder modulo 97 must be 1. */
    public static function valid_iban( $iban ) {
        if ( ! is_string( $iban ) || ! preg_match( '/^[A-Z]{2}\d{2}[A-Z0-9]{11,30}$/D', $iban ) ) return false;
        $digits = '';
        foreach ( str_split( substr( $iban, 4 ) . substr( $iban, 0, 4 ) ) as $char ) $digits .= ctype_alpha( $char ) ? (string) ( ord( $char ) - 55 ) : $char;
        $rest = 0;
        foreach ( str_split( $digits, 7 ) as $part ) $rest = (int) ( $rest . $part ) % 97;
        return 1 === $rest;
    }
    /** A link to show: only http and https (the value was cleaned with esc_url_raw when saved). */
    private static function http( $url ) { return is_string( $url ) && (bool) preg_match( '#^https?://[^\s]+$#i', $url ); }
    public static function money( $euros ) { return number_format( (int) $euros, 0, ',', '.' ) . ' €'; }
    /** Whole euros from what people type: "1.500", "1500 €", "1.500,50" all give 1500. */
    private static function euros( $value ) {
        $value = trim( is_scalar( $value ) ? (string) $value : '' );
        if ( preg_match( '/^(.*?)[,.](\d{1,2})\s*€?$/u', $value, $m ) ) $value = $m[1];
        return min( 100000000, absint( preg_replace( '/\D/', '', $value ) ) );
    }

    /**
     * The box on the website: the running appeal with its goal, or the general text; the account or "folgt".
     * Compact (start page): heading, short text, progress and a button to "Fördern"; full ("Fördern"): with the account.
     */
    public static function render( $compact = false, $link = '' ) {
        $d = self::donation(); $appeal = self::appeal_active( $d );
        $title = $appeal ? $d['title'] : 'Das Netzwerk KonstAnth unterstützen';
        $text = $appeal ? $d['text'] : $d['general'];
        if ( $compact && mb_strlen( $text ) > 280 ) $text = rtrim( mb_substr( $text, 0, 280 ) ) . ' …';
        $html = KN_Frontend::portal( 'kn-network-donation' . ( $compact ? ' kn-network-compact' : '' ) );
        $html .= '<div class="kn-detail-box"><h2>' . esc_html( $title ) . '</h2>';
        if ( '' !== trim( $text ) ) $html .= '<div class="kn-rich-text">' . wpautop( esc_html( $text ) ) . '</div>';
        if ( $appeal && (int) $d['goal'] > 0 ) {
            $share = min( 100, (int) round( 100 * (int) $d['raised'] / (int) $d['goal'] ) );
            $until = '' !== (string) $d['until'] ? ' · bis ' . wp_date( 'j. F Y', strtotime( $d['until'] . ' 12:00:00' ) ) : '';
            $html .= '<div class="kn-donation-progress"><div class="kn-donation-bar" role="progressbar" aria-label="Spendenstand" aria-valuemin="0" aria-valuemax="' . (int) $d['goal'] . '" aria-valuenow="' . min( (int) $d['raised'], (int) $d['goal'] ) . '" aria-valuetext="' . esc_attr( self::money( $d['raised'] ) . ' von ' . self::money( $d['goal'] ) ) . '"><span style="width:' . $share . '%"></span></div>';
            $html .= '<p class="kn-donation-status"><strong>' . esc_html( self::money( $d['raised'] ) ) . '</strong> von ' . esc_html( self::money( $d['goal'] ) ) . ' gesammelt' . esc_html( $until ) . '</p></div>';
        }
        if ( $compact ) {
            $target = $link ?: KN_Frontend::donations_page_url();
            // Without account and online link "Fördern" only says that the account follows; then no button.
            if ( $target && ( '' !== (string) $d['iban'] || self::http( (string) $d['link'] ) ) ) $html .= '<p><a class="kn-button" href="' . esc_url( $target ) . '">Jetzt unterstützen</a></p>';
        } else {
            $html .= self::account( $d );
            $url = self::http( (string) $d['link'] ) ? $d['link'] : '';
            if ( $url ) $html .= '<p><a class="kn-button" href="' . esc_url( $url ) . '" rel="external noopener">Online spenden ↗</a></p>';
        }
        return $html . '</div></section>';
    }
    private static function account( $d ) {
        if ( '' === (string) $d['iban'] ) return '<p class="kn-donation-account-missing">Das Spendenkonto folgt in Kürze.</p>';
        $rows = array( 'Kontoinhaber' => $d['holder'], 'IBAN' => trim( chunk_split( $d['iban'], 4, ' ' ) ), 'BIC' => $d['bic'], 'Bank' => $d['bank'], 'Verwendungszweck' => $d['purpose'] );
        $html = '<dl class="kn-donation-account">';
        foreach ( $rows as $label => $value ) if ( '' !== trim( (string) $value ) ) $html .= '<div><dt>' . esc_html( $label ) . '</dt><dd>' . esc_html( $value ) . '</dd></div>';
        return $html . '</dl>';
    }

    public static function donation_page() {
        if ( ! current_user_can( self::CAP ) ) return;
        $d = self::donation(); $field = static function ( $key ) use ( $d ) { return esc_attr( (string) $d[ $key ] ); };
        echo '<div class="wrap kn-admin kn-network"><h1>Spenden für das Netzwerk</h1>';
        self::notices();
        echo '<p class="kn-admin-intro">Was Sie hier eintragen, steht auf der Seite „Fördern“ über den Einrichtungen und im Baustein „Spendenaufruf des Netzwerks“ auf der Startseite.</p>';
        $page = KN_Frontend::donations_page_url();
        echo '<p class="kn-network-now">Auf der Website steht gerade ' . ( self::appeal_active( $d ) ? 'der Spendenaufruf „' . esc_html( $d['title'] ) . '“.' : 'der allgemeine Text, weil kein Spendenaufruf läuft.' ) . ( $page ? ' <a href="' . esc_url( $page ) . '" target="_blank" rel="noopener">Seite „Fördern“ ansehen ↗</a>' : '' ) . '</p>';
        echo '<form class="kn-network-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="kn_network_donation">';
        wp_nonce_field( 'kn_network_donation' );
        echo '<section class="kn-admin-panel"><h2>Spendenaufruf</h2>';
        echo '<p class="kn-field kn-check"><label><input type="checkbox" name="kn[active]" value="1" ' . checked( ! empty( $d['active'] ), true, false ) . '> Spendenaufruf auf der Website zeigen</label></p>';
        self::field( 'title', 'Überschrift', $field( 'title' ), 'text', 'Zum Beispiel „Helfen Sie uns durch das Jahr 2027“.' );
        echo '<p class="kn-field"><label for="kn-net-text">Text</label><textarea id="kn-net-text" name="kn[text]" rows="5">' . esc_textarea( $d['text'] ) . '</textarea></p>';
        echo '<div class="kn-field-grid">';
        self::field( 'goal', 'Spendenziel in Euro (freiwillig)', $d['goal'] ? $field( 'goal' ) : '', 'text', 'Wenn Sie ein Ziel eintragen, zeigt ein Balken den Stand.' );
        self::field( 'raised', 'Bisher eingegangen in Euro', $d['raised'] ? $field( 'raised' ) : '', 'text', 'Tragen Sie den Stand von Hand nach, zum Beispiel einmal pro Woche.' );
        echo '</div>';
        self::field( 'until', 'Läuft bis (freiwillig)', $field( 'until' ), 'date', 'Nach diesem Tag steht wieder der allgemeine Text da.' );
        echo '</section><section class="kn-admin-panel"><h2>Allgemeiner Text</h2>';
        echo '<p class="kn-field"><label for="kn-net-general">Text, wenn kein Spendenaufruf läuft</label><textarea id="kn-net-general" name="kn[general]" rows="3">' . esc_textarea( $d['general'] ) . '</textarea></p>';
        echo '</section><section class="kn-admin-panel"><h2>Spendenkonto</h2><p class="description">Ohne IBAN steht auf der Website „Das Spendenkonto folgt in Kürze.“</p>';
        self::field( 'holder', 'Kontoinhaber', $field( 'holder' ) );
        echo '<div class="kn-field-grid">';
        self::field( 'iban', 'IBAN', $d['iban'] ? esc_attr( trim( chunk_split( $d['iban'], 4, ' ' ) ) ) : '' );
        self::field( 'bic', 'BIC (freiwillig)', $field( 'bic' ) );
        echo '</div>';
        self::field( 'bank', 'Bank (freiwillig)', $field( 'bank' ) );
        self::field( 'purpose', 'Verwendungszweck (freiwillig)', $field( 'purpose' ), 'text', 'Zum Beispiel „Spende Netzwerk KonstAnth“.' );
        self::field( 'link', 'Link zum Online-Spenden (freiwillig)', $field( 'link' ), 'url', 'Zum Beispiel eine Seite bei PayPal oder betterplace. Daraus wird der Knopf „Online spenden“.' );
        echo '</section><p><button type="submit" class="button button-primary">Speichern</button></p></form></div>';
    }
    /** $value comes escaped for an attribute. */
    private static function field( $key, $label, $value, $type = 'text', $hint = '' ) {
        $id = 'kn-net-' . $key;
        echo '<p class="kn-field"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label><input type="' . esc_attr( $type ) . '" id="' . esc_attr( $id ) . '" name="kn[' . esc_attr( $key ) . ']" value="' . $value . '"' . ( $hint ? ' aria-describedby="' . esc_attr( $id ) . '-hint"' : '' ) . '>' . ( $hint ? '<span class="description" id="' . esc_attr( $id ) . '-hint">' . esc_html( $hint ) . '</span>' : '' ) . '</p>';
    }
    /** Stores the form; an IBAN with a wrong checksum keeps the previous one. Returns the notices for the next page. */
    public static function store_donation( $in ) {
        $in = is_array( $in ) ? $in : array();
        $old = self::donation();
        $text = static function ( $key, $max = 200 ) use ( $in ) { return isset( $in[ $key ] ) && is_scalar( $in[ $key ] ) ? mb_substr( sanitize_text_field( (string) $in[ $key ] ), 0, $max ) : ''; };
        $area = static function ( $key ) use ( $in ) { return isset( $in[ $key ] ) && is_scalar( $in[ $key ] ) ? mb_substr( sanitize_textarea_field( (string) $in[ $key ] ), 0, 2000 ) : ''; };
        $until = $text( 'until', 10 ); $date = DateTimeImmutable::createFromFormat( '!Y-m-d', $until );
        $link = isset( $in['link'] ) && is_scalar( $in['link'] ) ? esc_url_raw( trim( mb_substr( (string) $in['link'], 0, 1000 ) ), array( 'http', 'https' ) ) : '';
        $d = array(
            'holder' => $text( 'holder' ), 'iban' => strtoupper( preg_replace( '/\s+/', '', $text( 'iban', 60 ) ) ), 'bic' => strtoupper( preg_replace( '/\s+/', '', $text( 'bic', 20 ) ) ),
            'bank' => $text( 'bank' ), 'purpose' => $text( 'purpose', 140 ), 'link' => $link,
            'general' => $area( 'general' ) ?: self::GENERAL, 'active' => empty( $in['active'] ) ? 0 : 1, 'title' => $text( 'title', 120 ), 'text' => $area( 'text' ),
            'goal' => self::euros( $in['goal'] ?? '' ), 'raised' => self::euros( $in['raised'] ?? '' ), 'until' => $date && $date->format( 'Y-m-d' ) === $until ? $until : '',
        );
        $notes = array();
        if ( '' !== $d['iban'] && ! self::valid_iban( $d['iban'] ) ) { $notes[] = array( 'error', 'Die IBAN stimmt nicht. Bitte prüfen Sie sie. Es gilt weiter die bisherige.' ); $d['iban'] = $old['iban']; }
        if ( $d['active'] && '' === $d['title'] ) $notes[] = array( 'error', 'Der Spendenaufruf braucht eine Überschrift. Bis dahin steht auf der Website der allgemeine Text.' );
        elseif ( $d['active'] && '' !== $d['until'] && $d['until'] < wp_date( 'Y-m-d' ) ) $notes[] = array( 'error', 'Das Datum bei „Läuft bis“ ist schon vorbei. Auf der Website steht deshalb der allgemeine Text.' );
        update_option( self::OPTION, $d, false );
        array_unshift( $notes, array( 'success', 'Gespeichert.' ) );
        return $notes;
    }
    public static function save_donation() {
        if ( ! current_user_can( self::CAP ) ) wp_die( 'Dafür fehlt Ihnen die Berechtigung.', '', array( 'response' => 403 ) );
        check_admin_referer( 'kn_network_donation' );
        self::remember( self::store_donation( isset( $_POST['kn'] ) && is_array( $_POST['kn'] ) ? wp_unslash( $_POST['kn'] ) : array() ) );
        wp_safe_redirect( admin_url( 'admin.php?page=kn-network-donation' ) ); exit;
    }

    /* ------------------------------------------------------------------ Meetings */

    /** Coming meetings (still running or later), earliest first. */
    public static function upcoming( $limit = 4 ) {
        return get_posts( array( 'post_type' => 'kn_meeting', 'post_status' => 'publish', 'posts_per_page' => $limit, 'no_found_rows' => true, 'meta_key' => '_kn_start', 'orderby' => 'meta_value_num', 'order' => 'ASC', 'meta_query' => array( array( 'key' => '_kn_end', 'value' => time(), 'compare' => '>=', 'type' => 'NUMERIC' ) ) ) );
    }
    private static function past( $limit = 5 ) {
        return get_posts( array( 'post_type' => 'kn_meeting', 'post_status' => 'publish', 'posts_per_page' => $limit, 'no_found_rows' => true, 'meta_key' => '_kn_start', 'orderby' => 'meta_value_num', 'order' => 'DESC', 'meta_query' => array( array( 'key' => '_kn_end', 'value' => time(), 'compare' => '<', 'type' => 'NUMERIC' ) ) ) );
    }
    public static function when( $id ) {
        $start = (int) get_post_meta( $id, '_kn_start', true ); $end = (int) get_post_meta( $id, '_kn_end', true );
        if ( ! $start ) return '';
        // Without an own end the meeting lasts two hours; then only the beginning is shown, as it was entered.
        $same = $end > $start && '1' === get_post_meta( $id, '_kn_end_set', true ) && wp_date( 'Ymd', $start ) === wp_date( 'Ymd', $end );
        return wp_date( 'l, j. F Y, H:i', $start ) . ( $same ? '–' . wp_date( 'H:i', $end ) : '' ) . ' Uhr';
    }

    /** The card on the start page of institutions: the next meeting, what is on, and the dates after it. */
    public static function meeting_card() {
        $meetings = self::upcoming( 4 ); $next = $meetings ? array_shift( $meetings ) : null; $manage = current_user_can( self::CAP );
        $html = '<section class="kn-start-meeting" aria-labelledby="kn-start-meeting-title"><h2 id="kn-start-meeting-title">Nächstes Netzwerktreffen</h2>';
        if ( ! $next ) {
            $html .= '<p>Zurzeit ist kein Treffen geplant.</p>';
        } else {
            $html .= '<p class="kn-meeting-title"><strong>' . esc_html( get_the_title( $next ) ) . '</strong></p><p>' . esc_html( self::when( $next->ID ) ) . '</p>';
            $place = (string) get_post_meta( $next->ID, '_kn_place', true ); $online = (string) get_post_meta( $next->ID, '_kn_online', true );
            if ( '' !== $place ) $html .= '<p>' . esc_html( $place ) . '</p>';
            if ( self::http( $online ) ) $html .= '<p><a href="' . esc_url( $online ) . '" target="_blank" rel="noopener noreferrer">Online teilnehmen ↗</a></p>';
            if ( '' !== trim( $next->post_content ) ) $html .= '<details><summary>Was ansteht</summary>' . wpautop( esc_html( $next->post_content ) ) . '</details>';
            if ( $meetings ) $html .= '<p class="kn-meeting-later">Danach: ' . esc_html( implode( ', ', array_map( static function ( $m ) { return wp_date( 'j. F Y', (int) get_post_meta( $m->ID, '_kn_start', true ) ); }, $meetings ) ) ) . '</p>';
        }
        if ( $manage ) $html .= '<p><a href="' . esc_url( admin_url( 'admin.php?page=kn-meetings' . ( $next ? '&meeting=' . $next->ID : '' ) ) ) . '">' . ( $next ? 'Treffen bearbeiten' : 'Treffen eintragen' ) . '</a></p>';
        return $html . '</section>';
    }

    public static function meetings_page() {
        if ( ! current_user_can( self::CAP ) ) return;
        $id = isset( $_GET['meeting'] ) ? absint( $_GET['meeting'] ) : 0;
        $meeting = $id && 'kn_meeting' === get_post_type( $id ) ? get_post( $id ) : null;
        // After an error the form shows what was typed.
        $typed = get_transient( 'kn_meeting_form_' . get_current_user_id() ); delete_transient( 'kn_meeting_form_' . get_current_user_id() );
        $v = is_array( $typed ) ? $typed : array();
        $start = $meeting ? (int) get_post_meta( $meeting->ID, '_kn_start', true ) : 0; $end = $meeting ? (int) get_post_meta( $meeting->ID, '_kn_end', true ) : 0;
        $value = static function ( $key, $fallback ) use ( $v ) { return isset( $v[ $key ] ) && is_scalar( $v[ $key ] ) ? (string) $v[ $key ] : $fallback; };
        echo '<div class="wrap kn-admin kn-network"><h1>Netzwerktreffen</h1>';
        self::notices();
        echo '<p class="kn-admin-intro">Netzwerktreffen sehen nur die Einrichtungen, und zwar auf ihrer Startseite nach dem Anmelden. Auf der Website erscheinen sie nie.</p>';
        echo '<form class="kn-network-form kn-admin-panel" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="kn_meeting_save"><input type="hidden" name="meeting" value="' . ( $meeting ? (int) $meeting->ID : 0 ) . '">';
        wp_nonce_field( 'kn_meeting_save' );
        echo '<input type="hidden" name="kn_token" value="' . esc_attr( strtolower( wp_generate_password( 24, false ) ) ) . '">';
        echo '<h2>' . ( $meeting ? 'Treffen bearbeiten' : 'Neues Treffen eintragen' ) . '</h2>';
        echo '<p class="kn-field"><label for="kn-meet-title">Titel</label><input type="text" id="kn-meet-title" name="kn[title]" value="' . esc_attr( $value( 'title', $meeting ? $meeting->post_title : '' ) ) . '" placeholder="Zum Beispiel: Netzwerktreffen im Frühjahr"></p>';
        echo '<div class="kn-field-grid kn-field-grid-times">';
        echo '<p class="kn-field"><label for="kn-meet-date">Datum</label><input type="date" id="kn-meet-date" name="kn[date]" value="' . esc_attr( $value( 'date', $start ? wp_date( 'Y-m-d', $start ) : '' ) ) . '"></p>';
        echo '<p class="kn-field"><label for="kn-meet-from">Beginn</label><input type="time" id="kn-meet-from" name="kn[from]" value="' . esc_attr( $value( 'from', $start ? wp_date( 'H:i', $start ) : '' ) ) . '"></p>';
        echo '<p class="kn-field"><label for="kn-meet-until">Ende (freiwillig)</label><input type="time" id="kn-meet-until" name="kn[until]" value="' . esc_attr( $value( 'until', $end && '1' === get_post_meta( $meeting->ID, '_kn_end_set', true ) ? wp_date( 'H:i', $end ) : '' ) ) . '"></p>';
        echo '</div>';
        echo '<p class="kn-field"><label for="kn-meet-place">Ort</label><input type="text" id="kn-meet-place" name="kn[place]" value="' . esc_attr( $value( 'place', $meeting ? (string) get_post_meta( $meeting->ID, '_kn_place', true ) : '' ) ) . '" aria-describedby="kn-meet-place-hint"><span class="description" id="kn-meet-place-hint">Zum Beispiel „Freie Waldorfschule Überlingen, Saal“.</span></p>';
        echo '<p class="kn-field"><label for="kn-meet-online">Online-Link (freiwillig)</label><input type="url" id="kn-meet-online" name="kn[online]" value="' . esc_attr( $value( 'online', $meeting ? (string) get_post_meta( $meeting->ID, '_kn_online', true ) : '' ) ) . '" aria-describedby="kn-meet-online-hint"><span class="description" id="kn-meet-online-hint">Wenn man auch online teilnehmen kann.</span></p>';
        echo '<p class="kn-field"><label for="kn-meet-text">Was ansteht (freiwillig)</label><textarea id="kn-meet-text" name="kn[text]" rows="5" aria-describedby="kn-meet-text-hint">' . esc_textarea( $value( 'text', $meeting ? $meeting->post_content : '' ) ) . '</textarea><span class="description" id="kn-meet-text-hint">Zum Beispiel die Tagesordnung.</span></p>';
        $sent = $meeting ? get_post_meta( $meeting->ID, '_kn_invited', true ) : '';
        if ( is_array( $sent ) && ! empty( $sent['time'] ) ) echo '<p class="kn-network-now">' . ( empty( $sent['unclear'] ) ? 'Einladung verschickt am ' . esc_html( wp_date( 'j. F Y, H:i', (int) $sent['time'] ) ) . ' Uhr an ' . (int) $sent['count'] . ( 1 === (int) $sent['count'] ? ' Einrichtung.' : ' Einrichtungen.' ) : 'Ob die Einladung vom ' . esc_html( wp_date( 'j. F Y, H:i', (int) $sent['time'] ) ) . ' Uhr verschickt wurde, ist unklar. Fragen Sie bitte die Verwaltung der Website, bevor Sie sie noch einmal senden.' ) . '</p>';
        // A meeting that is over gets no invitation.
        if ( ! $start || $start >= time() ) echo '<p class="kn-field kn-check"><label><input type="checkbox" name="kn[invite]" value="1" aria-describedby="kn-meet-invite-hint"' . checked( ! empty( $v['invite'] ), true, false ) . '> ' . ( is_array( $sent ) && ! empty( $sent['time'] ) ? 'Einladung noch einmal senden, zum Beispiel nach einer Änderung' : 'Einladung per E-Mail an alle Einrichtungen senden' ) . '</label><span class="description" id="kn-meet-invite-hint">Sie geht an die E-Mail-Adresse, die jede Einrichtung unter „Unsere Einrichtung“ eingetragen hat.</span></p>';
        echo '<p class="kn-network-actions"><button type="submit" class="button button-primary">Speichern</button>' . ( $meeting ? ' <a class="button" href="' . esc_url( admin_url( 'admin.php?page=kn-meetings' ) ) . '">Abbrechen</a>' : '' ) . '</p></form>';
        foreach ( array( 'Kommende Treffen' => self::upcoming( 20 ), 'Vergangene Treffen' => self::past( 5 ) ) as $heading => $list ) {
            echo '<section class="kn-admin-panel"><h2>' . esc_html( $heading ) . '</h2>';
            if ( ! $list ) { echo '<p>' . ( 'Kommende Treffen' === $heading ? 'Noch kein Treffen eingetragen.' : 'Noch keine vergangenen Treffen.' ) . '</p></section>'; continue; }
            echo '<ul class="kn-meeting-list">';
            foreach ( $list as $item ) {
                $invited = get_post_meta( $item->ID, '_kn_invited', true );
                $delete = wp_nonce_url( admin_url( 'admin-post.php?action=kn_meeting_delete&meeting=' . $item->ID ), 'kn_meeting_delete_' . $item->ID );
                echo '<li><strong>' . esc_html( get_the_title( $item ) ) . '</strong><span>' . esc_html( self::when( $item->ID ) ) . ( is_array( $invited ) && ! empty( $invited['time'] ) ? ( empty( $invited['unclear'] ) ? ' · eingeladen' : ' · Einladung unklar' ) : ' · noch keine Einladung' ) . '</span><span class="kn-meeting-links"><a href="' . esc_url( admin_url( 'admin.php?page=kn-meetings&meeting=' . $item->ID ) ) . '" aria-label="' . esc_attr( '„' . get_the_title( $item ) . '“ bearbeiten' ) . '">Bearbeiten</a> <a class="kn-delete" href="' . esc_url( $delete ) . '" aria-label="' . esc_attr( '„' . get_the_title( $item ) . '“ löschen' ) . '" data-kn-confirm="Dieses Treffen wirklich löschen?">Löschen</a></span></li>';
            }
            echo '</ul></section>';
        }
        echo '</div>';
    }

    /**
     * Validates and stores a meeting; with $invite the institutions get an invitation by e-mail.
     * Returns array( id or 0, notices ). On an error nothing is stored.
     */
    public static function store_meeting( $in, $id = 0 ) {
        $in = is_array( $in ) ? $in : array();
        $text = static function ( $key, $max = 200 ) use ( $in ) { return isset( $in[ $key ] ) && is_scalar( $in[ $key ] ) ? mb_substr( sanitize_text_field( (string) $in[ $key ] ), 0, $max ) : ''; };
        $title = $text( 'title', 160 );
        list( $start, $end ) = KN_Core::form_times( array( 'start_date' => $text( 'date', 10 ), 'start_time' => $text( 'from', 5 ), 'end_time' => $text( 'until', 5 ) ) );
        if ( '' === $title ) return array( 0, array( array( 'error', 'Tragen Sie einen Titel ein.' ) ) );
        if ( ! $start ) return array( 0, array( array( 'error', 'Tragen Sie Datum und Beginn ein.' ) ) );
        if ( $end <= $start ) return array( 0, array( array( 'error', 'Das Ende liegt vor dem Beginn. Bitte prüfen Sie die Uhrzeiten.' ) ) );
        $id = $id && 'kn_meeting' === get_post_type( $id ) ? (int) $id : 0;
        $postarr = array( 'post_type' => 'kn_meeting', 'post_status' => 'publish', 'post_title' => $title, 'post_content' => isset( $in['text'] ) && is_scalar( $in['text'] ) ? mb_substr( sanitize_textarea_field( (string) $in['text'] ), 0, 4000 ) : '' );
        if ( $id ) $postarr['ID'] = $id;
        $saved = wp_insert_post( wp_slash( $postarr ), true );
        if ( is_wp_error( $saved ) ) return array( 0, array( array( 'error', 'Das Treffen konnte nicht gespeichert werden.' ) ) );
        update_post_meta( $saved, '_kn_start', $start ); update_post_meta( $saved, '_kn_end', $end );
        update_post_meta( $saved, '_kn_end_set', '' !== $text( 'until', 5 ) ? '1' : '' );
        update_post_meta( $saved, '_kn_place', $text( 'place' ) );
        // A link (Teams, Zoom) keeps its %xx sequences: only esc_url_raw, never sanitize_text_field.
        update_post_meta( $saved, '_kn_online', isset( $in['online'] ) && is_scalar( $in['online'] ) ? esc_url_raw( trim( mb_substr( (string) $in['online'], 0, 1000 ) ), array( 'http', 'https' ) ) : '' );
        $notes = array( array( 'success', 'Das Treffen ist gespeichert.' ) );
        if ( ! empty( $in['invite'] ) ) $notes = array_merge( $notes, $start < time() ? array( array( 'error', 'Das Treffen ist schon vorbei. Es wurde keine Einladung verschickt.' ) ) : self::invite( $saved ) );
        return array( (int) $saved, $notes );
    }
    public static function save_meeting() {
        if ( ! current_user_can( self::CAP ) ) wp_die( 'Dafür fehlt Ihnen die Berechtigung.', '', array( 'response' => 403 ) );
        check_admin_referer( 'kn_meeting_save' );
        // Each form carries a one-time token: a second click on "Speichern" neither stores the meeting twice nor invites twice.
        $token = isset( $_POST['kn_token'] ) ? sanitize_key( wp_unslash( $_POST['kn_token'] ) ) : '';
        if ( '' !== $token ) {
            if ( get_transient( 'kn_meeting_form_used_' . $token ) ) {
                $editing = isset( $_POST['meeting'] ) ? absint( $_POST['meeting'] ) : 0;
                self::remember( array( array( 'error', 'Dieses Formular wurde schon abgeschickt. Bitte prüfen Sie die Liste unten.' ) ) );
                wp_safe_redirect( admin_url( 'admin.php?page=kn-meetings' . ( $editing ? '&meeting=' . $editing : '' ) ) ); exit;
            }
            set_transient( 'kn_meeting_form_used_' . $token, 1, DAY_IN_SECONDS );
        }
        $in = isset( $_POST['kn'] ) && is_array( $_POST['kn'] ) ? wp_unslash( $_POST['kn'] ) : array();
        $id = isset( $_POST['meeting'] ) ? absint( $_POST['meeting'] ) : 0;
        list( $saved, $notes ) = self::store_meeting( $in, $id );
        self::remember( $notes );
        if ( ! $saved ) {
            // What was typed comes back into the form; a link only through esc_url_raw, so Teams links keep their %xx.
            $typed = array();
            foreach ( $in as $key => $value ) if ( is_scalar( $value ) ) $typed[ $key ] = 'online' === $key ? esc_url_raw( trim( mb_substr( (string) $value, 0, 1000 ) ), array( 'http', 'https' ) ) : sanitize_textarea_field( (string) $value );
            set_transient( 'kn_meeting_form_' . get_current_user_id(), $typed, 120 );
        }
        wp_safe_redirect( admin_url( 'admin.php?page=kn-meetings' . ( ! $saved && $id ? '&meeting=' . $id : '' ) ) ); exit;
    }
    public static function delete_meeting() {
        $id = isset( $_GET['meeting'] ) ? absint( $_GET['meeting'] ) : 0;
        if ( ! current_user_can( self::CAP ) ) wp_die( 'Dafür fehlt Ihnen die Berechtigung.', '', array( 'response' => 403 ) );
        check_admin_referer( 'kn_meeting_delete_' . $id );
        if ( 'kn_meeting' === get_post_type( $id ) ) { wp_trash_post( $id ); self::remember( array( array( 'success', 'Das Treffen ist gelöscht.' ) ) ); }
        wp_safe_redirect( admin_url( 'admin.php?page=kn-meetings' ) ); exit;
    }

    /** Every published institution with a valid e-mail address, once per address; the others by name. */
    public static function recipients() {
        $to = array(); $missing = array(); $network = self::network_org();
        foreach ( get_posts( array( 'post_type' => 'kn_institution', 'post_status' => 'publish', 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC', 'suppress_filters' => true, 'post__not_in' => $network ? array( $network ) : array() ) ) as $org ) {
            $email = sanitize_email( (string) get_post_meta( $org->ID, '_kn_email', true ) );
            if ( is_email( $email ) ) $to[ strtolower( $email ) ] = $email; else $missing[] = get_the_title( $org );
        }
        return array( array_values( $to ), $missing );
    }
    /** The institution of the network: that of the inviting network account, else that of the first account with the role "Netzwerk". */
    public static function network_org() {
        // Only an account with the role "Netzwerk" speaks for the network; an administrator may belong to an ordinary institution.
        if ( in_array( 'kn_network', (array) wp_get_current_user()->roles, true ) && KN_Core::org_id() ) return KN_Core::org_id();
        foreach ( get_users( array( 'role' => 'kn_network', 'fields' => 'ID', 'number' => 5, 'orderby' => 'ID' ) ) as $user ) if ( KN_Core::org_id( (int) $user ) ) return KN_Core::org_id( (int) $user );
        return 0;
    }
    /** One mail per institution through Brevo (each sees only its own address); answers go to the network's address. */
    public static function invite( $id ) {
        // Only one invitation run per meeting at a time (a second click while Brevo still answers).
        if ( get_transient( 'kn_inviting_' . (int) $id ) ) return array( array( 'error', 'Die Einladung zu diesem Treffen wird gerade verschickt. Bitte warten Sie einen Moment.' ) );
        set_transient( 'kn_inviting_' . (int) $id, 1, 120 );
        try { return self::send_invitation( $id ); } finally { delete_transient( 'kn_inviting_' . (int) $id ); }
    }
    private static function send_invitation( $id ) {
        list( $to, $missing ) = self::recipients();
        if ( ! $to ) return array( array( 'error', 'Keine Einrichtung hat eine E-Mail-Adresse eingetragen. Es wurde keine Einladung verschickt.' ) );
        $meeting = get_post( $id ); $start = (int) get_post_meta( $id, '_kn_start', true );
        $subject = 'Einladung: ' . html_entity_decode( wp_strip_all_tags( $meeting->post_title ), ENT_QUOTES, 'UTF-8' ) . ' am ' . wp_date( 'j. F Y', $start );
        $org = self::network_org(); $reply = $org ? sanitize_email( (string) get_post_meta( $org, '_kn_email', true ) ) : '';
        $reply = is_email( $reply ) ? $reply : '';
        $result = KN_Mail::network_mail( $to, $subject, self::invitation_html( $id, '' !== $reply ), $reply );
        if ( is_wp_error( $result ) ) {
            // A timeout: the mails may be out already. It is noted, so nobody sends again without checking.
            $data = $result->get_error_data();
            if ( is_array( $data ) && ! empty( $data['ambiguous'] ) ) {
                update_post_meta( $id, '_kn_invited', array( 'time' => time(), 'count' => count( $to ), 'unclear' => 1 ) );
                return array( array( 'error', 'Ob die Einladung verschickt wurde, ist unklar. Fragen Sie bitte die Verwaltung der Website, bevor Sie sie noch einmal senden.' ) );
            }
            return array( array( 'error', 'kn_mail_disabled' === $result->get_error_code() ? 'Die Einladung wurde nicht verschickt. Der E-Mail-Versand ist noch nicht eingerichtet oder im Testbetrieb.' : 'Die Einladung wurde nicht verschickt: ' . $result->get_error_message() ) );
        }
        update_post_meta( $id, '_kn_invited', array( 'time' => time(), 'count' => count( $to ) ) );
        $notes = array( array( 'success', 'Die Einladung ging an ' . count( $to ) . ( 1 === count( $to ) ? ' Einrichtung.' : ' Einrichtungen.' ) ) );
        if ( $missing ) $notes[] = array( 'error', 'Ohne E-Mail-Adresse und deshalb nicht eingeladen: ' . implode( ', ', $missing ) . '.' );
        return $notes;
    }
    public static function invitation_html( $id, $answer = true ) {
        $meeting = get_post( $id ); $place = (string) get_post_meta( $id, '_kn_place', true ); $online = (string) get_post_meta( $id, '_kn_online', true );
        $font = 'font-family:-apple-system,BlinkMacSystemFont,\'Segoe UI\',Arial,sans-serif';
        $html = '<div style="' . $font . ';color:#1f1b16;max-width:600px;margin:0 auto;padding:24px;background:#fbf9f4;border-radius:14px">';
        $html .= '<h1 style="font-size:22px;line-height:1.3;margin:0 0 16px">' . esc_html( $meeting->post_title ) . '</h1>';
        $html .= '<p style="font-size:16px;margin:0 0 8px"><strong>Wann:</strong> ' . esc_html( self::when( $id ) ) . '</p>';
        if ( '' !== $place ) $html .= '<p style="font-size:16px;margin:0 0 8px"><strong>Wo:</strong> ' . esc_html( $place ) . '</p>';
        if ( self::http( $online ) ) $html .= '<p style="font-size:16px;margin:0 0 8px"><strong>Online:</strong> <a style="color:#80621b" href="' . esc_url( $online ) . '">' . esc_html( $online ) . '</a></p>';
        if ( '' !== trim( $meeting->post_content ) ) $html .= '<div style="font-size:16px;line-height:1.5;margin:16px 0">' . wpautop( esc_html( $meeting->post_content ) ) . '</div>';
        $html .= '<p style="font-size:14px;color:#6b6155;margin:16px 0 0">Diese Einladung geht an alle Einrichtungen im Netzwerk KonstAnth. ' . ( $answer ? 'Antworten Sie einfach auf diese E-Mail, wenn Sie zu- oder absagen möchten. ' : '' ) . 'Sie finden das Treffen auch auf Ihrer Startseite, wenn Sie sich bei KonstAnth anmelden.</p></div>';
        return $html;
    }

    /* ------------------------------------------------------------------ Notices */

    private static function remember( $notes ) { set_transient( 'kn_network_notes_' . get_current_user_id(), $notes, 120 ); }
    private static function notices() {
        $notes = get_transient( 'kn_network_notes_' . get_current_user_id() );
        if ( ! is_array( $notes ) ) return;
        delete_transient( 'kn_network_notes_' . get_current_user_id() );
        foreach ( $notes as $note ) if ( is_array( $note ) && 2 === count( $note ) ) echo '<div class="notice notice-' . ( 'error' === $note[0] ? 'error' : 'success' ) . ' kn-network-note"' . ( 'error' === $note[0] ? ' role="alert"' : ' role="status"' ) . '><p>' . esc_html( $note[1] ) . '</p></div>';
    }
}
