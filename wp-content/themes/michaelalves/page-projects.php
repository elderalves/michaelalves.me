<?php 

get_header(); 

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
				Our Portfolio V1
			============================================== 
			-->
			<div class="mic-portfolio">
				<div class="container">
					<div class="mixitUp-menu">
						<h2>Throughout my career, I have completed a wide range of projects. Here are some examples:</h2>
	        			<ul>
	        				<li class="filter active tran3s" data-filter="all">All</li>
									<li class="filter tran3s" data-filter=".port-design">UI Design</li>
									<li class="filter tran3s" data-filter=".port-animation">Animations</li>
									<li class="filter tran3s" data-filter=".port-frontend">Front-End</li>
									<li class="filter tran3s" data-filter=".port-backend">Back-End</li>
	        			</ul>
	        		</div> <!-- End of .mixitUp-menu -->
				</div> <!-- /.container -->

				<div class="container-fluid">
				<div class="row" id="mixitUp-item">

				<?php
								$the_query = new WP_Query(array( 'post_type' => 'portfolio', "posts_per_page" => "-1" ));
								/* Start the Loop */
								while ( $the_query->have_posts() ) : $the_query->the_post();

								$terms = get_the_taxonomies();
								$tagsArr = get_portfolio_tags(["frontend", "animation", "backend", "design"], $terms);

								$classSkill = "";
								foreach($tagsArr as $skill) {
									$classSkill .= " port-" . $skill;
								}

					?>

					<div class="mix <?php echo $classSkill; ?>">
						<div class="single-item">
							<a href="<?php the_permalink(); ?>">
								<img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title(); ?>">
							</a>
						</div> <!-- /.single-item -->
					</div> <!-- /.col-md-4 -->

					<?php 
						endwhile; // End of the loop.
					?>
				</div> <!-- /.row -->
			</div>
			</div> <!-- /.mic-portfolio -->
			
<?php get_footer(); ?>