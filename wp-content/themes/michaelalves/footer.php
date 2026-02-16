

			
			<!-- 
			=============================================
				Footer
			============================================== 
			-->
			<footer class="">
					<div class="container">
						<div class="footer-data-wrapper">
							<div class="bottom-footer">
								<div class="row">
									<div class="col-lg-12 text-center footer-widget">
										<div class="logo"><a href="<?php echo home_url(); ?>"><img src="<?php echo get_stylesheet_directory_uri(); ?>/images/logo-mic-alt.svg" alt="Michael Alves"></a></div>
										<p>Thank you for reading! =)</p>
										<p>Say hi at <a href="mailto:michaelalves@outlook.com">michaelalves@outlook.com</a> or follow me on:</p>
										<ul class="social-icon">
											<li><a href="https://www.linkedin.com/in/michael-alves/" target="_blank" rel="noopener"><i class="icon-mic-linkedin"></i></a></li>
											<li><a href="https://github.com/elderalves" target="_blank" rel="noopener"><i class="icon-mic-github"></i></a></li>
											<li><a href="https://codepen.io/MichaelAlves/" target="_blank" rel="noopener"><i class="icon-mic-codepen"></i></a></li>
											<li><a href="https://portfolium.com/MichaelAlves4/portfolio" target="_blank" rel="noopener"><i class="icon-pf-logo"></i></a></li>
											<li><a href="https://dribbble.com/michaelalves" target="_blank" rel="noopener"><i class="icon-mic-dribble"></i></a></li>
										</ul>
										<ul class="footer-menu">
											<li><a href="<?php echo home_url(); ?>" class="tran3s">Home </a></li>
											<li><a href="<?php echo get_permalink( get_page_by_path( 'projects' ) ); ?>" class="tran3s">Portfolio</a></li>
											<li><a href="<?php echo get_permalink( get_page_by_path( 'blog' ) ); ?>" class="tran3s">Blog</a></li>
										</ul>
									</div>
								</div> <!-- /.row -->
							</div> <!-- /.bottom-footer -->
						</div>
					</div> <!-- /.container -->
				</footer>  

	        <!-- Scroll Top Button -->
			<button class="scroll-top tran3s">
				<i class="fa fa-angle-up" aria-hidden="true"></i>
			</button>

			<div id="svag-shape">
				<svg height="0" width="0">
					<defs>
					    <clipPath id="shape-one">
					     	<path fill-rule="evenodd"  fill="rgb(168, 168, 168)"
					 d="M343.000,25.000 C343.000,25.000 100.467,106.465 25.948,237.034 C-30.603,336.119 15.124,465.228 74.674,495.331 C134.224,525.434 212.210,447.071 227.280,432.549 C242.349,418.028 338.889,359.517 460.676,506.542 C582.737,653.896 725.650,527.546 751.000,478.000 C789.282,403.178 862.636,-118.314 343.000,25.000 Z"/>
					    </clipPath>
					</defs>
				</svg>
			</div>
			
		
    <?php wp_footer(); ?>

		</div> <!-- /.main-page-wrapper -->
	</body>
</html>