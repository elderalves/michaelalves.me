<?php
	get_header();
?>
			
			<!-- 
			=============================================
				Theme Main Banner
			============================================== 
			-->
			<div id="intro-main-banner" class="banner-one">
				<div data-src="<?php echo get_stylesheet_directory_uri(); ?>/images/home/slide-1.jpg">
					<div class="camera_caption">
						<div class="container">
							
							<h1 class="wow fadeInUp animated" data-wow-delay="0.2s">
								<span>I'm a</span><br>
								<span class="my-role">Designer</span><br>
							</h1>
							<h5 class="wow fadeInUp animated">making cool things for the web</h5>
							<a href="<?php echo get_permalink( get_page_by_path( 'projects' ) ); ?>" class="tran3s hvr-trim wow fadeInUp animated p-bg-color button-one" data-wow-delay="0.3s">view my portfolio</a>
							<div class="wow fadeInRight animated image-shape image-shape-one" data-wow-delay="0.33s">
								<div class="intro-feature intro-feature-1">
									
								</div>
							</div>
							<div class="wow fadeInRight animated image-shape image-shape-two" data-wow-delay="0.39s">
								<div class="intro-feature intro-feature-2">
									
								</div>
							</div>
							<div class="wow fadeInRight animated image-shape image-shape-three" data-wow-delay="0.42s">
								<div class="intro-feature intro-feature-3">
									<!-- <div class="circle-pong"></div>
									<div class="bar bar-1"></div>
									<div class="bar bar-2"></div> -->
								</div>
							</div>
						</div> <!-- /.container -->
					</div> <!-- /.camera_caption -->
				</div>
			</div> <!-- /#intro-main-banner -->

			<div class="section-social-icons container">
				<div>
					<a href="https://www.linkedin.com/in/michael-alves/" target="_blank" rel="noopener"><i class="icon-mic-linkedin"></i></a>
				</div>
				<div>
					<a href="https://github.com/elderalves" target="_blank" rel="noopener"><i class="icon-mic-github"></i></a>
				</div>
				<div>
					<a href="https://codepen.io/MichaelAlves/" target="_blank" rel="noopener"><i class="icon-mic-codepen"></i></a>
				</div>
				<div>
					<a href="https://portfolium.com/MichaelAlves4/portfolio" target="_blank" rel="noopener"><i class="icon-pf-logo"></i></a>
				</div>
				<div>
					<a href="https://dribbble.com/michaelalves" target="_blank" rel="noopener"><i class="icon-mic-dribble"></i></a>
				</div>
			</div>

			<!-- 
			=============================================
				What We Do
			============================================== 
			-->
			<div class="section-i-do">
				<div class="container">
					<h6>A BUNCH OF THINGS I LOVE DOING</h6>
					
					<div class="row love-todo-icons">
						<div class="wow fadeInLeft todo-ux">
							<div class="single-block">
								<div class="icon color-one"><i class="icon-50"></i></div>
								<h6>ux strategy</h6>
							</div> <!-- /.single-block -->
						</div> <!-- /.col- -->
						
						<div class="wow fadeInRight todo-prototyping">
							<div class="single-block">
								<div class="icon"><i class="icon-mic-prototyping"></i></div>
								<h6>prototyping</h6>
							</div> <!-- /.single-block -->
						</div> <!-- /.col- -->
						<div class="wow fadeInUp todo-animation">
							<div class="single-block">
								<div class="icon color-two middle-block"><i class="icon-mic-animation"></i></div>
								<h6>animation</h6>
							</div> <!-- /.single-block -->
						</div> <!-- /.col- -->
						<div class="wow fadeInRight todo-engineering">
							<div class="single-block">
								<div class="icon"><i class="icon-mic-engineering"></i></div>
								<h6>engineering</h6>
							</div> <!-- /.single-block -->
						</div> <!-- /.col- -->
						<div class="wow fadeInRight todo-speaking">
							<div class="single-block">
								<div class="icon"><i class="icon-mic-speaking"></i></div>
								<h6>speaking</h6>
							</div> <!-- /.single-block -->
						</div> <!-- /.col- -->
					</div> <!-- /.row -->
					<h3>I’m a full process front-end developer, obsessed with simplifying complex user problems through <b>design</b>, <b>code,</b> and <b>interaction</b>. A selection of projects I've worked on are below.</h3>

					<a href="<?php echo get_permalink( get_page_by_path( 'projects' ) ); ?>" class="btn-square">view portfolio</a>
					

				</div> <!-- /.container -->
			</div> <!-- /.section-i-do -->
			

			<!-- 
			=============================================
				Home Blog Section
			============================================== 
			-->
			<div class="home-blog-section">
				<div class="container">
					<div class="section-title text-center">
						<h6>latest from my blog</h6>
					</div> <!-- /.section-title -->
					<div class="row">
					<?php
								$the_query = new WP_Query(array( 'post_type' => 'post' ));
								/* Start the Loop */
								while ( $the_query->have_posts() ) : $the_query->the_post();
					?>
						<div class="col-md-4 col-xs-12">
							<div class="single-blog">
								<a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>">
									<img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title(); ?>">
								</a>
							</div> <!-- /.single-blog -->
						</div> <!-- /.col- -->
					<?php 
						endwhile; // End of the loop.
					?>
						
					</div> <!-- /.row -->
				</div> <!-- /.container -->
			</div> <!-- /.home-blog-section -->

<?php get_footer(); ?>