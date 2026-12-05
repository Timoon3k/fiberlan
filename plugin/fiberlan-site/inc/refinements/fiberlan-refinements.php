<?php
/**
 * Module Name: FIBERLAN – korekta układu i treści
 * Description: Uzupełnienie 4.17.2: O nas, Ribbon, pomiary i niepubliczne realizacje. Bez zmian animacji.
 * Version: 4.17.6
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Author: FIBERLAN
 */
defined('ABSPATH') || exit;

function fl4176_classes($b) { return preg_split('/\s+/', trim($b['attrs']['className'] ?? ''), -1, PREG_SPLIT_NO_EMPTY); }
function fl4176_has($b,$c) { return in_array($c,fl4176_classes($b),true); }
function fl4176_plain($s) { return trim(preg_replace('/\s+/u',' ',html_entity_decode(wp_strip_all_tags($s),ENT_QUOTES,'UTF-8'))); }
function fl4176_heading($b) { return ($b['blockName'] ?? '')==='core/heading' ? fl4176_plain($b['innerHTML'] ?? '') : ''; }
function fl4176_headings($b) {
    $out=[];
    foreach($b['innerBlocks'] ?? [] as $c) {
        $h=fl4176_heading($c); if($h!=='') $out[]=$h;
        if(fl4176_has($c,'fl-shell') || fl4176_has($c,'fl-section-head')) foreach($c['innerBlocks'] ?? [] as $g) { $h=fl4176_heading($g); if($h!=='') $out[]=$h; }
    }
    return $out;
}
function fl4176_match($headings,$patterns) { foreach($headings as $h) foreach($patterns as $p) if(preg_match($p,$h)) return true; return false; }
function fl4176_selected($b) {
    return fl4176_has($b,'fl-project-catalogue') || fl4176_match(fl4176_headings($b),['~^Wybrane realizacje[.!]?$~iu','~^Selected (?:projects|case studies)[.!]?$~iu']);
}
function fl4176_other($b) { return fl4176_match(fl4176_headings($b),['~^Pozostałe realizacje[.!]?$~iu','~^(?:Other|Remaining|Additional|Further) projects[.!]?$~iu']); }
function fl4176_measure($b) { return fl4176_match(fl4176_headings($b),['~^Przykładowe pomiary\b~iu','~^(?:Sample|Example|Examples of|Typical) (?:test |optical )?(?:measurements|test results|measurement reports)\b~iu']); }
function fl4176_group($class,$children) {
    $open='<div class="wp-block-group '.esc_attr($class).'">'; $close='</div>';
    return ['blockName'=>'core/group','attrs'=>['className'=>$class,'layout'=>['type'=>'default']], 'innerBlocks'=>array_values($children),'innerHTML'=>$open.$close,'innerContent'=>array_merge([$open],array_fill(0,count($children),null),[$close])];
}
function fl4176_add_class($b,$class) {
    if(fl4176_has($b,$class)) return $b;
    if(($b['blockName'] ?? '')!=='core/group') return $b;
    // Update the actual wrapper AND block attributes so Gutenberg stays valid.
    $new=trim(($b['attrs']['className'] ?? '').' '.$class);
    foreach($b['innerContent'] as $i=>$fragment) {
        if(!is_string($fragment) || !preg_match('/<\s*(?:div|section|article)\b/i',$fragment)) continue;
        $tag=new WP_HTML_Tag_Processor($fragment);
        if($tag->next_tag()) { $tag->add_class($class); $b['innerContent'][$i]=$tag->get_updated_html(); $b['attrs']['className']=$new; }
        break;
    }
    $b['innerHTML']=implode('',array_filter($b['innerContent'],'is_string'));
    return $b;
}
function fl4176_replace_children($b,$new) {
    // Each original child consumes exactly one null; splice replacements at that location.
    $blocks=[]; $fragments=[]; $i=0;
    foreach($b['innerContent'] ?? [] as $f) {
        if($f!==null) { $fragments[]=$f; continue; }
        foreach($new[$i] ?? [] as $c) { $blocks[]=$c; $fragments[]=null; }
        ++$i;
    }
    $b['innerBlocks']=$blocks; $b['innerContent']=$fragments;
    $b['innerHTML']=implode('',array_filter($fragments,'is_string'));
    return $b;
}
function fl4176_about_story($b,$lang) {
    $children=$b['innerBlocks'] ?? []; $photo=-1; $copy=[];
    foreach($children as $i=>$c) { if(fl4176_has($c,'fl-team-photo')) { if($photo!==-1) return $b; $photo=$i; } else $copy[]=$c; }
    if($photo<0 || !$copy) return $b;
    if(count($copy)===1 && fl4176_has($copy[0],'fl-about-story-copy')) { $copygroup=$copy[0]; }
    else { foreach($copy as $c) if(!in_array($c['blockName'] ?? '',['core/heading','core/paragraph','core/group','core/list','core/buttons'],true)) return $b; $copygroup=fl4176_group('fl-about-story-copy',$copy); }
    $has_heading=false; foreach($copygroup['innerBlocks'] as $c) if(fl4176_heading($c)!=='') $has_heading=true;
    if(!$has_heading) {
        $title=$lang==='en'?'Our team and experience':'Zespół i doświadczenie';
        $h=parse_blocks('<!-- wp:heading --><h2 class="wp-block-heading">'.esc_html($title).'</h2><!-- /wp:heading -->')[0];
        array_unshift($copygroup['innerBlocks'],$h); array_splice($copygroup['innerContent'],1,0,[null]);
    }
    $replacement=[]; foreach($children as $i=>$c) $replacement[$i]=$i===$photo?[$c]:[];
    // Put the copy after the photo regardless of the previous child order.
    $replacement[$photo][]=$copygroup;
    return fl4176_replace_children($b,$replacement);
}
function fl4176_strengths($b) {
    $children=$b['innerBlocks'] ?? []; if(!$children) return $b;
    foreach($children as $c) if(fl4176_has($c,'fl-open-info')) return $b;
    $patterns=['~^(?:Bezpośredni kontakt|Direct (?:access|contact)|Gotowość|Round-the-clock|24/7|Certyfikowana jakość|Certified quality|20 lat|20 years|Two decades)~iu'];
    $starts=[]; foreach($children as $i=>$c) if(fl4176_match([fl4176_heading($c)],$patterns)) $starts[]=$i;
    if(count($starts)<3) return $b;
    $replacement=[]; $startSet=array_flip($starts); $i=0;
    while($i<count($children)) {
        if(!isset($startSet[$i])) { $replacement[$i]=[$children[$i]]; ++$i; continue; }
        $j=$i+1; while(isset($children[$j]) && ($children[$j]['blockName'] ?? '')==='core/paragraph') ++$j;
        if($j===$i+1) { $replacement[$i]=[$children[$i]]; ++$i; continue; }
        $replacement[$i]=[fl4176_group('fl-open-info',array_slice($children,$i,$j-$i))];
        for($k=$i+1;$k<$j;$k++) $replacement[$k]=[];
        $i=$j;
    }
    return fl4176_replace_children($b,$replacement);
}
function fl4176_details($b) {
    $children=$b['innerBlocks'] ?? [];
    if($children) return $children;
    // Legacy details may store the body as HTML instead of nested blocks.
    if(preg_match('~</summary>(.*?)</details>~isu',$b['innerHTML'] ?? '',$m)) {
        $s=trim($m[1]); if($s!=='') {
            if(preg_match('~^<p\b[^>]*>.*</p>$~isu',$s)) return parse_blocks('<!-- wp:html -->'.$s.'<!-- /wp:html -->');
            $text=fl4176_plain($s); if($text!=='') return parse_blocks('<!-- wp:paragraph --><p>'.esc_html($text).'</p><!-- /wp:paragraph -->');
        }
    }
    return [$b]; // Never erase unrecognised client copy.
}
function fl4176_transform($b,$page,$lang,$ribbon=false) {
    $name=$b['blockName'] ?? '';
    if(in_array($page,['home','projects'],true) && (fl4176_selected($b) || fl4176_other($b))) return [];
    // The starter home portfolio is the same catalogue of unverified examples.
    if($page==='home' && fl4176_has($b,'fl-projects') && preg_match('~(?:Frankfurt|Bordeaux)~iu',serialize_block($b))) return [];
    if($page==='projects' && $name==='fiberlan/projects') return [];
    $ribbon=$ribbon || fl4176_has($b,'fl-ribbon-copy');
    if($page==='home' && $ribbon && $name==='core/details') return fl4176_details($b);
    if(!empty($b['innerBlocks'])) {
        $children=[]; foreach($b['innerBlocks'] as $i=>$c) $children[$i]=fl4176_transform($c,$page,$lang,$ribbon);
        $b=fl4176_replace_children($b,$children);
    }
    if($page==='about' && fl4176_has($b,'fl-about-story')) $b=fl4176_about_story($b,$lang);
    if($page==='about' && fl4176_has($b,'fl-ribbon-copy')) $b=fl4176_strengths($b);
    if(fl4176_measure($b)) $b=fl4176_add_class($b,'fl4176-measurements');
    return [$b];
}
function fl4176_content($content,$page,$lang) {
    $blocks=[]; foreach(parse_blocks($content) as $b) foreach(fl4176_transform($b,$page,$lang) as $out) $blocks[]=$out;
    return serialize_blocks($blocks);
}
function fl4176_ids() { $ids=get_option('fl_site_pages',[]); return is_array($ids)?$ids:[]; }
function fl4176_page() {
    if(!is_page()) return ['', 'pl'];
    $id=get_queried_object_id(); foreach(fl4176_ids() as $lang=>$pages) foreach($pages as $key=>$pid) if((int)$pid===$id) return [$key,$lang];
    return ['', 'pl'];
}
// Content is changed once on admin request, with a non-autoloaded backup and no page recreation.
function fl4176_apply() {
    if(!current_user_can('manage_options')) return;
    if(get_option('fl4176_applied')) return;
    $ids=fl4176_ids(); if(empty($ids['pl']['home']) || empty($ids['en']['home'])) return;
    if(!add_option('fl4176_lock',time(),'',false)) { if((int)get_option('fl4176_lock')>time()-120) return; delete_option('fl4176_lock'); return; }
    $backup=get_option('fl4176_backup',[]); $report=[]; $failed=false;
    try {
        foreach(['pl','en'] as $lang) foreach(['home','about','services','equipment','projects'] as $key) {
            $id=(int)($ids[$lang][$key] ?? 0); $p=$id?get_post($id):null;
            if(!$p || $p->post_type!=='page') { $report[]="$lang/$key: nie znaleziono"; $failed=true; continue; }
            if(function_exists('wp_check_post_lock') && wp_check_post_lock($id)) { $failed=true; continue; }
            $new=fl4176_content($p->post_content,$key,$lang);
            if($new===$p->post_content) continue;
            if(!isset($backup[$id])) { $backup[$id]=['post_content'=>$p->post_content,'post_status'=>$p->post_status]; update_option('fl4176_backup',$backup,false); }
            $saved=wp_update_post(wp_slash(['ID'=>$id,'post_content'=>$new]),true);
            if(is_wp_error($saved)) { $failed=true; $report[]="$lang/$key: błąd zapisu"; } else $report[]="$lang/$key: zaktualizowano";
        }
        // Explicitly named French and German case-study pages go to drafts, never trash.
        foreach(['pl','en'] as $lang) foreach(['frankfurt','bordeaux'] as $key) {
            $id=(int)($ids[$lang][$key] ?? 0); $parent=(int)($ids[$lang]['projects'] ?? 0);
            $p=$id?get_post($id):null;
            if(!$p && $parent) { $path=get_page_uri($parent); $p=$path?get_page_by_path($path.'/'.$key):null; }
            if(!$p || (int)$p->post_parent!==$parent || $p->post_type!=='page' || $p->post_status!=='publish') continue;
            $id=$p->ID;
            if(function_exists('wp_check_post_lock') && wp_check_post_lock($id)) { $failed=true; continue; }
            if(!isset($backup[$id])) { $backup[$id]=['post_content'=>$p->post_content,'post_status'=>$p->post_status]; update_option('fl4176_backup',$backup,false); }
            $saved=wp_update_post(['ID'=>$id,'post_status'=>'draft'],true);
            if(is_wp_error($saved)) { $failed=true; $report[]="$lang/$key: błąd zapisu"; } else $report[]="$lang/$key: przeniesiono do szkiców";
        }
        update_option('fl4176_report',$report,false);
        if(!$failed) { update_option('fl4176_applied',1,false); do_action('litespeed_purge_all'); }
    } finally { delete_option('fl4176_lock'); }
}
add_action('admin_init',function(){ if(!wp_doing_ajax()) fl4176_apply(); },30);
add_action('admin_notices',function(){
    if(!current_user_can('manage_options') || get_option('fl4176_notice_dismissed')) return;
    if(!get_option('fl4176_applied')) { echo '<div class="notice notice-warning"><p>FIBERLAN 4.17.6: oczekiwanie na zakończenie aktualizacji stron PL/EN. Zamknij edytory stron i odśwież panel. Korekta jest częścią FIBERLAN Core.</p></div>'; return; }
    echo '<div class="notice notice-success"><p>FIBERLAN 4.17.6: zapisano korekty. Kopia poprzednich treści jest w opcji fl4176_backup.  wyczyść cache i sprawdź wersje PL/EN.</p><p><a href="'.esc_url(wp_nonce_url(admin_url('admin-post.php?action=fl4176_dismiss'),'fl4176_dismiss')).'">Ukryj komunikat</a></p></div>';
});
add_action('admin_post_fl4176_dismiss',function(){ check_admin_referer('fl4176_dismiss'); if(current_user_can('manage_options')) update_option('fl4176_notice_dismissed',1,false); wp_safe_redirect(admin_url('plugins.php')); exit; });
// Presentation remains independent of the original theme animation script.
add_filter('body_class',function($classes){ [$key,$lang]=fl4176_page(); if($key) $classes[]='fl4176-page-'.$key; return $classes; });
add_action('wp_enqueue_scripts',function(){ [$key,$lang]=fl4176_page(); if(!$key) return; wp_enqueue_style('fl4176-layout',plugin_dir_url(__FILE__).'layout.css',[],'4.17.6'); wp_enqueue_script('fl4176-measurements',plugin_dir_url(__FILE__).'measurements.js',[],'4.17.6',true); },100);
// Keep the full attachment source available to the measurement lightbox without changing the saved image.
add_filter('render_block_core/image',function($html,$block){ [$key,$lang]=fl4176_page(); if(!$key || !class_exists('WP_HTML_Tag_Processor')) return $html; $id=absint($block['attrs']['id'] ?? 0); if(!$id) return $html; $full=wp_get_original_image_url($id) ?: wp_get_attachment_image_url($id,'full'); if(!$full) return $html; $p=new WP_HTML_Tag_Processor($html); if($p->next_tag('IMG')) $p->set_attribute('data-fl4176-full',$full); return $p->get_updated_html(); },99,2);
