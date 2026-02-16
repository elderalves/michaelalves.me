
<?php
	get_header();
?>

<?php

			/* Start the Loop */
      while ( have_posts() ) : the_post();
?>
<!-- 
			=============================================
				Theme Inner Banner 
			============================================== 
			-->
			<div class="inner-page-banner">
				<div class="opacity">
					<h2><?php the_title(); ?></h2>
					<ul>
						<li><?php the_date(); ?></li>
					</ul>
				</div> <!-- /.opacity -->
			</div> <!-- /inner-page-banner -->



			<!-- 
			=============================================
				Blog Details
			============================================== 
			-->
			<div class="blog-details blog-v3">
				<div class="container">
					<div class="wrapper">
						<div class="blog-main-post">
              <?php the_content(); ?>
						</div> <!-- /.blog-main-post -->
						<div class="tag-option clearfix">
							<ul class="float-left tag-list">
                <li>Tag:</li>
                <?php the_tags( '<ul><li>', '</li><li>', '</li></ul>' ); ?>
							</ul>
							<ul class="float-right">
								<li>Share:</li>
								<li>
									<a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode(get_the_permalink()); ?>&source=michaelalves.me" class="tran3s share-linkedin" onclick="javascript:window.open(this.href,'', 'menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=600,width=600');return false;"><i class="fa fa-linkedin" aria-hidden="true"></i></a>
								</li>
								<li>
									<a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(get_the_permalink()); ?>&via=miclimaalves" class="tran3s"><i class="fa fa-twitter" aria-hidden="true"></i></a>
								</li>
								<li>
									<a target="_blank" href="<?php the_permalink(); ?>"  class="tran3s share-facebook"><i class="fa fa-facebook" aria-hidden="true"></i></a>
								</li>
							</ul>
						</div> <!-- /.tag-option -->
					</div> <!-- /.wrapper -->
				</div> <!-- /.container -->

				<?php
					// If comments are open or we have at least one comment, load up the comment template.
					if ( comments_open() || get_comments_number() ) :
						comments_template();
					endif;
				?>

			</div> <!-- /.blog-details -->
      
<?php 
  endwhile; // End of the loop.
  get_footer(); 
?>