<?php
/**
 * @package Compose
 * Aside content display
 */
?>
	
<article id="post-<?php the_ID(); ?>" <?php post_class('compose-blog-post clearfix'); ?>>
		
	<header class="entry-header">
		<?php
			if ( is_single() ) :
				the_title( '<h1 class="entry-title"><i class="fa fa-indent"></i> ', '</h1>' );
			elseif ( is_archive() || is_search() ) :
				the_title( '<h2 class="entry-title"><i class="fa fa-indent"></i> <a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
			else :
			endif;
		?>
	</header><!-- .entry-header -->
		
	<div class="compose-blog-text">
		 <?php if ( is_single() ) : ?>
			<?php the_content(); ?>
		<?php else : ?>
			<?php the_excerpt(); ?>
		<?php endif; ?>
	</div><!-- /.compose-blog-text -->
		
	<ul class="compose-blog-meta">	
		
		<?php if ( is_single() ) : ?>
			<li class="cat-links"><i class="fa fa-folder-o"></i>
				<?php the_category( ' ' ); ?>
			</li>
					
			<?php
			/* translators: used between list items, there is a space after the comma */
			$tags_list = get_the_tag_list( '', __( ', ', 'compose' ) );
			if ( $tags_list ) :
			?>
				<li class="tags-links"><i class="fa fa-tags"></i>
					<?php printf( __( '%1$s', 'compose' ), $tags_list ); ?>
				</li>
			<?php endif; // End if $tags_list ?>
		<?php endif; ?>
			
		<li><i class="fa fa-calendar-o"></i> <?php the_time('jS M, Y'); ?></li>
				
		<?php if ( ! post_password_required() && ( comments_open() || '0' != get_comments_number() ) ) : ?>
		<li><i class="fa fa-comments"></i> <span class="comments-link"><?php comments_popup_link( __( 'Comment', 'compose' ), __( '1', 'compose' ), __( '%' , 'compose' ) ); ?></span></li><?php endif; ?>
				
		<?php edit_post_link( __( 'Edit', 'compose' ), '<li><i class="fa fa-edit"></i> ', '</li>' ); ?>
	</ul>
	
</article><!-- /.compose-blog-post -->