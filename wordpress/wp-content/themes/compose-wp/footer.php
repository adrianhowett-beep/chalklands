<?php
/**
 * The template for displaying the footer.
 *
 * @package Compose
 */
?>
	
</div><!-- Main /.row -->
</div><!-- Main /.container -->

<footer class="<?php if ( get_theme_mod( 'compose_site_width' ) === 'full' ) : ?><?php else : ?>container<?php endif; ?> compose-footer" role="contentinfo"<?php if ( get_theme_mod( 'compose_frbg_color' ) ) : // bg color ?> style="background: <?php echo get_theme_mod( 'compose_frbg_color' ); ?>"<?php endif; ?>>
		
	<?php if ( get_theme_mod( 'compose_site_width' ) === 'full' ) : ?><div class="container"><?php else : ?><?php endif; ?>
	<div class="row">
			
		<section class="col-xs-12 <?php if ( get_theme_mod( 'compose_footer_widgets_number' ) === 'four' ) : ?>
			col-sm-3
			<?php elseif ( get_theme_mod( 'compose_footer_widgets_number' ) === 'three' ) : ?>
			col-sm-4
			<?php elseif ( get_theme_mod( 'compose_footer_widgets_number' ) === 'two' ) : ?>
			col-sm-6
			<?php elseif ( get_theme_mod( 'compose_footer_widgets_number' ) === 'one' ) : ?>
			<?php endif; ?>
			compose-footer-one">
				<ul>
					<?php dynamic_sidebar( 'footer-1' ); ?>
				</ul>
		</section>
			
		<?php if ( get_theme_mod( 'compose_footer_widgets_number' ) === 'four' ) : ?>
			<section class="col-xs-12 col-sm-3 compose-footer-two">
				<ul>
					<?php dynamic_sidebar( 'footer-2' ); ?>
				</ul>
			</section>
		<?php elseif ( get_theme_mod( 'compose_footer_widgets_number' ) === 'three' ) : ?>
			<section class="col-xs-12 col-sm-4 compose-footer-two">
				<ul>
					<?php dynamic_sidebar( 'footer-2' ); ?>
				</ul>
			</section>
		<?php elseif ( get_theme_mod( 'compose_footer_widgets_number' ) === 'two' ) : ?>
			<section class="col-xs-12 col-sm-6 compose-footer-two">
				<ul>
					<?php dynamic_sidebar( 'footer-2' ); ?>
				</ul>
			</section>
		<?php endif; ?>
		
		<?php if ( get_theme_mod( 'compose_footer_widgets_number' ) === 'four' ) : ?>
			<section class="col-xs-12 col-sm-3 compose-footer-three">
				<ul>
					<?php dynamic_sidebar( 'footer-3' ); ?>
				</ul>
			</section>
		<?php elseif ( get_theme_mod( 'compose_footer_widgets_number' ) === 'three' ) : ?>
			<section class="col-xs-12 col-sm-4 compose-footer-two">
				<ul>
					<?php dynamic_sidebar( 'footer-3' ); ?>
				</ul>
			</section>
		<?php endif; ?>
		
		<?php if ( get_theme_mod( 'compose_footer_widgets_number' ) === 'four' ) : ?>
			<section class="col-xs-12 col-sm-3 compose-footer-four">
				<ul>
					<?php dynamic_sidebar( 'footer-4' ); ?>
				</ul>
			</section>
		<?php endif; ?>
			
		<div class="col-xs-12 compose-credit">
			<?php if ( get_theme_mod( 'compose_credit' ) !== 'no' ) : // Get the button text ?>
				<p><?php printf( __( 'Built with %1$s', 'compose' ), '<a href="http://www.weborithm.com/compose">Compose</a>, ', '' ); ?> &copy; <?php bloginfo( 'name' ); ?></p>
				<?php else : ?>
					<p>&copy; <?php bloginfo( 'name' ); ?></p>
				<?php endif; ?>
		</div><!-- .compose-credit -->
			
	</div><!-- /.row -->
	<?php if ( get_theme_mod( 'compose_site_width' ) === 'full' ) : ?></div><!-- /.container --><?php else : ?><?php endif; ?>
	
</footer><!-- #colophon /.compose-footer -->

<?php wp_footer(); ?>

</body>
</html>