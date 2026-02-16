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
					<h1>Portfolio</h1>
				</div> <!-- /.opacity -->
			</div> <!-- /inner-page-banner -->

			<!-- 
			=============================================
				Portfolio Details
			============================================== 
			-->
			<div class="portfolio-details">
				<div class="container">
					<div class="title">
						<h2><?php the_title(); ?></h2>
						<ul>
							<li>Share:</li>
							<li>
								<a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode(get_the_permalink()); ?>&source=michaelalves.me" class="tran3s share-linkedin" onclick="javascript:window.open(this.href,'', 'menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=600,width=600');return false;"><i class="fa fa-linkedin" aria-hidden="true"></i></a>
							</li>
							<li>
								<a target="_blank" href="<?php the_permalink(); ?>"  class="tran3s share-facebook"><i class="fa fa-facebook" aria-hidden="true"></i></a>
							</li>
							<li>
								<a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(get_the_permalink()); ?>&via=miclimaalves" class="tran3s"><i class="fa fa-twitter" aria-hidden="true"></i></a>
							</li>
						</ul>
					</div> <!-- /.title -->
					<img src="images/portfolio/23.jpg" alt="">
					<div class="project-details-wrapper">
						<div class="row">
							<div class="col-sm-12 col-md-4">
								<div class="project-info-list">
									<ul>
										<li>
											<h6>Brief</h6>
											<?php the_content(); ?>
										</li>
										<li>
											<h6>Skills</h6>
											<p><?php echo get_post_meta( get_the_ID(), 'portfolio_skills', true ); ?></p>
										</li>
										<li>
											<h6><a href="<?php echo get_post_meta( get_the_ID(), 'portfolio_link', true ); ?>" target="_blank" rel="noopener">Learn more about this project</a></h6>
										</li>
									</ul>
								</div> <!-- /.project-info-list -->
							</div>
							<div class="col-sm-12 col-md-8">
								<div class="text">
									<img src="<?php echo get_the_post_thumbnail_url(); ?>" />
								</div>
							</div> <!-- /.col- -->
						</div> <!-- /.row -->
					</div> <!-- /.project-details-wrapper -->
					<div class="page-changer clearfix">
						<a href="http://michaelalves.me/projects/" class="btn-square">see more projects</a>
					</div> <!-- /.page-changer -->
				</div> <!-- /.container -->
			</div> <!-- /.portfolio-details -->
			

	

<?php 
  endwhile; // End of the loop.
  get_footer(); 
?>