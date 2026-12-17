<?php
/**
 * Blog index.
 *
 * @package Zaytoun
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="entry-header">
	<div class="wrap">
		<span class="meta"><?php esc_html_e( 'Journal', 'zaytoun' ); ?></span>
		<h1><?php esc_html_e( 'Notes from the shop', 'zaytoun' ); ?></h1>
	</div>
</section>

<div class="wrap">
	<?php if ( have_posts() ) : ?>
		<div class="post-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'post-card' ); ?>>
					<a class="thumb" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'zaytoun-card', array( 'loading' => 'lazy' ) ); ?>
						<?php endif; ?>
					</a>
					<div class="body">
						<span class="meta"><?php echo esc_html( get_the_date() ); ?></span>
						<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<p><?php echo esc_html( get_the_excerpt() ); ?></p>
					</div>
				</article>
				<?php
			endwhile;
			?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'No posts yet.', 'zaytoun' ); ?></p>
	<?php endif; ?>
</div>

<?php
get_footer();
