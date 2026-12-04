<?php
/**
 * Title: Strona główna · Realizacje międzynarodowe
 * Slug: fiberlan/home-projects
 * Categories: fiberlan
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","anchor":"realizacje","className":"fl-projects","layout":{"type":"default"}} -->
<section id="realizacje" class="wp-block-group fl-projects">
<!-- wp:group {"className":"fl-shell fl-project-layout","layout":{"type":"default"}} -->
<div class="wp-block-group fl-shell fl-project-layout">
<!-- wp:group {"className":"fl-project-intro","layout":{"type":"default"}} -->
<div class="wp-block-group fl-project-intro">
<!-- wp:paragraph {"className":"fl-eyebrow"} -->
<p class="fl-eyebrow">Realizacje międzynarodowe</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Doświadczenie na globalną skalę</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Od sieci w centrach danych po instalacje na statkach wycieczkowych.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"fl-text-link"} -->
<p class="fl-text-link"><a href="mailto:info@fiberlan.pl?subject=Zapytanie%20o%20realizacje%20FIBERLAN">Zapytaj o realizacje</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<?php echo fiberlan_home_projects_grid( 'pl', function_exists( 'fl_home_project_links' ) ? fl_home_project_links( 'pl' ) : array() ); ?>
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
