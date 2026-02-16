<?php get_header(); ?>

<!-- 
			=============================================
				Theme Inner Banner 
			============================================== 
			-->
			<div class="inner-page-banner">
				<div class="opacity">
					<h1>Articles, Tips, and Things</h1>
				</div> <!-- /.opacity -->
			</div> <!-- /inner-page-banner -->



			

<!-- 
			=============================================
				Our Blog / Blog V1
			============================================== 
			-->
			<div class="section-page-blog">
				<div class="container">
					<div class="row">

					<?php
								$the_query = new WP_Query(array( 'post_type' => 'post' ));
								/* Start the Loop */
								while ( $the_query->have_posts() ) : $the_query->the_post();
					?>
						<div class="col-md-4 col-xs-12">
							<div class="single-blog">
								<a href="<?php the_permalink(); ?>">
									<img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title(); ?>">
								</a>
							</div> <!-- /.single-blog -->
						</div> <!-- /.col- -->
					<?php 
					endwhile; // End of the loop.
					?>
					
					</div> <!-- /.blog-masonary -->

					<!-- <ul class="page-pagination">
						<li class="active"><a href="" class="tran3s">1</a></li>
						<li><a href="" class="tran3s">2</a></li>
						<li><a href="" class="tran3s">3</a></li>
						<li><a href="" class="tran3s">Next</a></li>
					</ul> -->
				</div> <!-- /.container -->
      </div> <!-- /.section-page-blog -->
      
<?php get_footer(); ?>