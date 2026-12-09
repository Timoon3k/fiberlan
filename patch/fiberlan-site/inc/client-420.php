<?php
/** FIBERLAN 4.20.1: only hero image, existing equipment catalogue and anniversary preloader. */
defined( 'ABSPATH' ) || exit;

function fl420_assets() {
    return array(
        'hero' => array( 'fiberlan-hero-datacenter.webp', 'Spawarka taśmowa Fujikura FSM-90R i narzędzia na stanowisku w centrum danych', 'Fujikura FSM-90R ribbon fusion splicer and tools at a data centre workstation' ),
        'fi' => array( 'fiberlan-fi3000.webp', 'Kamera inspekcyjna Fluke Networks FI-3000 i podgląd czoła złącza MPO', 'Fluke Networks FI-3000 inspection camera and MPO end-face view' ),
    );
}
function fl420_media( $key ) {
    $assets = fl420_assets();
    if ( ! isset( $assets[ $key ] ) ) { return 0; }
    $id = absint( get_option( 'fl420_media_' . $key, 0 ) );
    if ( $id && wp_attachment_is_image( $id ) && wp_get_attachment_url( $id ) ) { return $id; }
    $file = FL_SITE_DIR . '/assets/' . $assets[ $key ][0];
    if ( ! is_readable( $file ) || ! current_user_can( 'upload_files' ) ) { return 0; }
    $bytes = file_get_contents( $file );
    if ( false === $bytes ) { return 0; }
    $upload = wp_upload_bits( $assets[ $key ][0], null, $bytes );
    if ( ! empty( $upload['error'] ) ) { return 0; }
    $id = wp_insert_attachment( array( 'post_mime_type' => 'image/webp', 'post_title' => $assets[ $key ][1], 'post_status' => 'inherit' ), $upload['file'], 0, true );
    if ( is_wp_error( $id ) || ! $id ) { wp_delete_file( $upload['file'] ); return 0; }
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $meta = wp_generate_attachment_metadata( $id, $upload['file'] );
    if ( is_array( $meta ) ) { wp_update_attachment_metadata( $id, $meta ); }
    update_post_meta( $id, '_wp_attachment_image_alt', $assets[ $key ][1] );
    update_option( 'fl420_media_' . $key, $id, false );
    return (int) $id;
}
function fl420_card( $lang, $id ) {
    $en = 'en' === $lang;
    $title = $en ? 'Inspection camera for MPO connector end faces' : 'Kamera inspekcyjna do weryfikacji czoła złącz MPO';
    $paragraphs = $en ? array(
        'The FI-3000 FiberInspector Ultra offers a comprehensive set of features that makes testing fibre trunks, cassettes and array cables easy and efficient. Its multi-camera design delivers an instant live view with simple touchscreen gestures.',
        'Tap “TEST” and get an automated PASS/FAIL result in seconds, in accordance with IEC 61300-3-35. Store results on your phone and share them via text or email, or use the industry-leading LinkWare platform.',
        'The compact, ergonomic design with autofocus makes inspection comfortable and fast, even when testing hundreds of cables or ports.'
    ) : array(
        'FI-3000 FiberInspector Ultra oferuje rozbudowany zestaw funkcji, który sprawia, że testowanie światłowodowych magistral, kaset i kabli macierzowych jest łatwe i wydajne. Konstrukcja z wieloma kamerami zapewnia natychmiastowy podgląd na żywo za pomocą prostych gestów na ekranie dotykowym.',
        'Dotknij „TEST”, a w ciągu kilku sekund otrzymasz automatyczny wynik PASS/FAIL zgodny z normą IEC 61300-3-35. Przechowuj wyniki w telefonie i udostępniaj je za pośrednictwem wiadomości tekstowych, e-mail lub skorzystaj z wiodącej w branży platformy LinkWare.',
        'Kompaktowa, ergonomiczna konstrukcja z autofokusem sprawia, że urządzenie jest wygodne i szybkie, nawet podczas testowania setek kabli lub portów.'
    );
    $alt = fl420_assets()['fi'][ $en ? 2 : 1 ];
    $attrs = array( 'id' => $id, 'sizeSlug' => 'full', 'linkDestination' => 'none', 'className' => 'fl-section-image is-style-fiberlan-full', 'lightbox' => array( 'enabled' => false ) );
    $image = '<!-- wp:image ' . serialize_block_attributes( $attrs ) . ' --><figure class="wp-block-image size-full fl-section-image is-style-fiberlan-full"><img src="' . esc_url( wp_get_attachment_url( $id ) ) . '" alt="' . esc_attr( $alt ) . '" class="wp-image-' . $id . '"/></figure><!-- /wp:image -->';
    $copy = fl_heading( $title );
    foreach ( $paragraphs as $p ) { $copy .= fl_paragraph( $p ); }
    return parse_blocks( fl_group( 'fl-equipment-item fl-fi3000-item', $image . fl_group( 'fl-equipment-copy', $copy ), 'article', 'fi-3000' ) )[0];
}
function fl420_has_class( $block, $class ) {
    return in_array( $class, preg_split( '/\s+/', trim( $block['attrs']['className'] ?? '' ), -1, PREG_SPLIT_NO_EMPTY ), true );
}
function fl420_insert_card( &$blocks, $card ) {
    foreach ( $blocks as &$block ) {
        $children = $block['innerBlocks'] ?? array();
        if ( fl420_has_class( $block, 'fl-equipment' ) ) {
            foreach ( $children as $child ) { if ( fl420_has_class( $child, 'fl-fi3000-item' ) ) { return true; } }
            $last = -1; $fluke = -1;
            foreach ( $children as $i => $child ) {
                if ( ! fl420_has_class( $child, 'fl-equipment-item' ) ) { continue; }
                $last = $i;
                if ( false !== stripos( serialize_block( $child ), 'DSX-5000' ) ) { $fluke = $i; }
            }
            $after = $fluke >= 0 ? $fluke : $last;
            if ( $after >= 0 ) {
                $j = -1;
                foreach ( $block['innerContent'] as $i => $part ) {
                    if ( null === $part && ++$j === $after ) {
                        array_splice( $block['innerBlocks'], $after + 1, 0, array( $card ) );
                        array_splice( $block['innerContent'], $i + 1, 0, array( "\n", null ) );
                        return true;
                    }
                }
            }
        }
        if ( ! empty( $block['innerBlocks'] ) && fl420_insert_card( $block['innerBlocks'], $card ) ) { return true; }
    }
    unset( $block );
    return false;
}
function fl420_migrate() {
    if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) ) { return; }
    
    foreach ( array( 'hero' => 'home', 'fi' => 'equipment' ) as $key => $page ) {
        $id = fl420_media( $key );
        if ( ! $id ) { continue; }
        foreach ( array( 'pl', 'en' ) as $lang ) {
            $pid = fl_page_id( $page, $lang );
            $marker = '_fl420_' . $key;
            if ( ! $pid || get_post_meta( $pid, $marker, true ) || wp_check_post_lock( $pid ) ) { continue; }
            $post = get_post( $pid );
            if ( ! $post ) { continue; }
            if ( 'hero' === $key ) {
                // Use the theme's original editor API. Preserve all classes, layout and other blocks.
                if ( ! function_exists( 'fiberlan_hero_apply' ) || ! function_exists( 'fiberlan_hero_targets' ) ) { continue; }
                $blocks = parse_blocks( $post->post_content );
                $targets = fiberlan_hero_targets( $blocks );
                if ( empty( $targets['image'] ) ) { continue; }
                $content = fiberlan_hero_apply( $post->post_content, array( 'image' => $id, 'alt' => fl420_assets()['hero'][ 'en' === $lang ? 2 : 1 ] ) );
            } else {
                $blocks = parse_blocks( $post->post_content );
                if ( ! fl420_insert_card( $blocks, fl420_card( $lang, $id ) ) ) { continue; }
                $content = serialize_blocks( $blocks );
            }
            if ( $content !== $post->post_content ) {
                add_post_meta( $pid, '_fl420_backup_' . $key, wp_slash( $post->post_content ), true );
                if ( get_post_field( 'post_content', $pid ) !== $post->post_content || is_wp_error( wp_update_post( wp_slash( array( 'ID' => $pid, 'post_content' => $content ) ), true ) ) ) { continue; }
            }
            update_post_meta( $pid, $marker, '1' );
        }
    }
}
add_action( 'admin_init', 'fl420_migrate', 145 );
function fl420_admin() {
    if ( ! current_user_can( 'manage_options' ) ) { return; }
    echo '<div class="wrap"><h1>FIBERLAN — zdjęcia i intro</h1><p>Wgraj oba zdjęcia z paczki fotograficznej. Zostaną dodane do biblioteki mediów i bloków Gutenberg PL/EN. Zmiany nie zastępują pozostałej treści.</p>';
    if ( isset( $_GET['fl420_saved'] ) ) { echo '<div class="notice notice-info"><p>Ustawienia zapisane. Sprawdź status poniżej.</p></div>'; }
    if ( isset( $_GET['fl420_error'] ) ) { echo '<div class="notice notice-error"><p>Nie udało się wgrać jednego ze zdjęć. Wybierz poprawny plik JPG lub WebP i spróbuj ponownie.</p></div>'; }
    echo '<form method="post" enctype="multipart/form-data" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="fl420_save">';
    wp_nonce_field( 'fl420_save' );
    foreach ( fl420_assets() as $key => $a ) {
        $id = fl420_media( $key );
        echo '<p><label><strong>' . esc_html( $a[0] ) . '</strong><br><input type="file" name="fl420_' . esc_attr( $key ) . '" accept="image/webp,image/jpeg"' . ( $id ? ' disabled' : '' ) . '></label> ' . ( $id ? '✓ Zdjęcie dostępne' : 'Brak zdjęcia' ) . '</p>';
        foreach ( array( 'pl', 'en' ) as $lang ) { $pid = fl_page_id( 'hero' === $key ? 'home' : 'equipment', $lang ); echo '<p>' . esc_html( strtoupper( $lang ) . ': ' . ( $pid && get_post_meta( $pid, '_fl420_' . $key, true ) ? 'zaktualizowano' : 'oczekuje na aktualizację' ) ) . '</p>'; }
    }
    echo '<p><label><input type="checkbox" name="fl420_intro" value="1"' . checked( (bool) get_option( 'fl420_intro', true ), true, false ) . '> Włącz intro jubileuszowe na stronie głównej (raz na sesję)</label></p>';
    submit_button( 'Zapisz i zastosuj' ); echo '</form></div>';
}
add_action( 'admin_menu', static function () { add_management_page( 'FIBERLAN — zdjęcia i intro', 'FIBERLAN — zdjęcia i intro', 'manage_options', 'fiberlan-420', 'fl420_admin' ); } );
add_action( 'admin_post_fl420_save', static function () {
    if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'upload_files' ) ) { wp_die( 'Access denied', '', array( 'response' => 403 ) ); }
    check_admin_referer( 'fl420_save' );
    require_once ABSPATH . 'wp-admin/includes/file.php'; require_once ABSPATH . 'wp-admin/includes/media.php'; require_once ABSPATH . 'wp-admin/includes/image.php';
    $error = false;
    foreach ( fl420_assets() as $key => $a ) {
        $field = 'fl420_' . $key;
        if ( empty( $_FILES[ $field ]['name'] ) || fl420_media( $key ) ) { continue; }
        $id = media_handle_upload( $field, 0, array( 'post_title' => $a[1] ), array( 'test_form' => false, 'mimes' => array( 'jpg|jpeg|jpe' => 'image/jpeg', 'webp' => 'image/webp' ) ) );
        if ( is_wp_error( $id ) || ! wp_attachment_is_image( $id ) ) { $error = true; continue; }
        update_post_meta( $id, '_wp_attachment_image_alt', $a[1] ); update_option( 'fl420_media_' . $key, $id, false );
    }
    update_option( 'fl420_intro', ! empty( $_POST['fl420_intro'] ), false ); fl420_migrate();
    wp_safe_redirect( add_query_arg( $error ? 'fl420_error' : 'fl420_saved', '1', admin_url( 'tools.php?page=fiberlan-420' ) ) ); exit;
} );
function fl420_home() {
    $id = (int) get_queried_object_id();
    return $id && in_array( $id, array( fl_page_id( 'home', 'pl' ), fl_page_id( 'home', 'en' ) ), true );
}
add_action( 'wp_enqueue_scripts', static function () {
    if ( ! fl420_home() || ! get_option( 'fl420_intro', true ) || is_customize_preview() ) { return; }
    wp_enqueue_style( 'fl420-client', plugins_url( 'assets/client-420.css', FL_SITE_DIR . '/fiberlan-site.php' ), array(), FL_SITE_VERSION );
}, 110 );
add_action( 'wp_body_open', static function () {
    if ( ! fl420_home() || ! get_option( 'fl420_intro', true ) || is_customize_preview() ) { return; }
    $en = (int) get_queried_object_id() === fl_page_id( 'home', 'en' );
    ?>
    <div id="fl420-intro" class="fl420-intro" hidden role="dialog" aria-modal="true" aria-label="<?php echo esc_attr( $en ? '20 years of experience' : '20 lat doświadczenia' ); ?>">
      <div class="fl420-grid" aria-hidden="true"></div><div class="fl420-content"><div class="fl420-brand">FIBER<span>LAN</span><small>.PL</small></div><div class="fl420-period">2006 <i></i> 2026</div><div class="fl420-count" aria-hidden="true">20</div><div class="fl420-label"><?php echo esc_html( $en ? 'Years of experience' : 'Lat doświadczenia' ); ?></div><div class="fl420-progress" aria-hidden="true"><i></i></div></div><button class="fl420-skip" type="button"><?php echo esc_html( $en ? 'Skip intro' : 'Pomiń intro' ); ?> <span aria-hidden="true">↗</span></button>
    </div>
    <?php
    $js = file_get_contents( FL_SITE_DIR . '/assets/client-420.js' );
    if ( false !== $js ) { wp_print_inline_script_tag( $js ); }
}, 1 );


// The stock 4.18.1 theme sets this class on its original hero photograph at render time.
// Keep the identical native workbench composition when the new client attachment is used.
// Do not modify the theme, Gutenberg layout, or any other image.
add_filter( 'render_block_core/image', static function ( $html, $block ) {
    $id = absint( get_option( 'fl420_media_hero', 0 ) );
    if ( ! $id || $id !== absint( $block['attrs']['id'] ?? 0 ) || ! fl420_home() || ! fl420_has_class( $block, 'fl-hero-figure' ) ) { return $html; }
    $tag = new WP_HTML_Tag_Processor( $html );
    if ( ! $tag->next_tag( 'figure' ) ) { return $html; }
    $tag->add_class( 'fl-hero-workbench' );
    if ( $tag->next_tag( 'img' ) ) {
        $size = wp_get_attachment_image_src( $id, $block['attrs']['sizeSlug'] ?? 'full' );
        if ( $size ) {
            $tag->set_attribute( 'width', (string) $size[1] );
            $tag->set_attribute( 'height', (string) $size[2] );
        }
        $tag->set_attribute( 'loading', 'eager' );
        $tag->set_attribute( 'fetchpriority', 'high' );
        $tag->set_attribute( 'sizes', '(max-width: 52rem) 100vw, min(58vw, 68rem)' );
    }
    return $tag->get_updated_html();
}, 40, 2 );
