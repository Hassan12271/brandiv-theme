<?php
/**
 * Generic page template.
 *
 * @package Brandiv
 */

get_header();
?>
<section class="section">
	<div class="container narrow">
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'content-block' ); ?>>
				<h1 class="page-title"><?php the_title(); ?></h1>
				<div class="entry-content"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	</div>
</section>
<?php
get_footer();