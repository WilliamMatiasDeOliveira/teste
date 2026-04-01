<?php 

	require_once '../authenticate.php'; 
    include_once '../no-cache.php';

	$page_group = "";
	$page_menu  = "home";
	$page_name 	= "Home";
	$page_info	= "Sistema de Controle de Conteúdo";
	$page_icon	= "pe-7s-home";
	$page_btn		= "Incluir post";
	$page_btn_link	= "../post/post-inc.php";	

	require_once( "../header.php" );
	require_once 'home-class.php';	

	$conn = New Home($connection);		
?>

	<div class="row">
		<div class="col-lg-8">
			<div class="row">
		        <div class="col-xl-6 col-lg-12 col-md-6">

		        </div>				
		        <div class="col-xl-6 col-lg-12 col-md-6">

		        </div>
			</div>
			<div class="row">
				<div class="col-lg-12">
					<div class="main-card mb-3 card">
			            <div class="card-body">
							<h5 class="card-title">Posts por mês em <?php echo date("Y"); ?></h5>
							<div id="chart_month"></div>
				        </div>
			    	</div>		
				</div>
			</div>
			<div class="row">
				<div class="col-lg-12">
					<div class="main-card mb-3 card">
			            <div class="card-body">
							<h5 class="card-title">Posts por ano</h5>
							<div id="chart_year"></div>
				        </div>
			    	</div>		
				</div>
			</div>			
		</div>
		<div class="col-lg-4">
			<div class="row">
				<div class="col-lg-12 col-md-4">
		            <div class="card mb-3 widget-content bg-arielle-smile">
		                <div class="widget-content-wrapper text-white">
		                    <div class="widget-content-left">
		                        <div class="widget-heading">Páginas</div>
		                        <div class="widget-subheading">Total de páginas editáveis</div>
		                    </div>
		                    <div class="widget-content-right">
		                        <div class="widget-numbers text-white"><span>
									<?php 
										$total_pages = 0;
										$total_pages = $conn->countPages();                        	
		                        		echo $total_pages; 
		                        	?>                        	
		                        </span></div>
		                    </div>
		                </div>
		            </div>				
				</div>

				<div class="col-lg-12 col-md-4">
		            <div class="card mb-3 widget-content bg-midnight-bloom">
		                <div class="widget-content-wrapper text-white">
		                    <div class="widget-content-left">
		                        <div class="widget-heading">Posts</div>
		                        <div class="widget-subheading">Total de posts cadastrados</div>
		                    </div>
		                    <div class="widget-content-right">
		                        <div class="widget-numbers text-white"><span>
		                        	<?php 
										$total_posts = 0;
										$total_posts = $conn->countPosts();                        	
		                        		echo $total_posts; 
		                        	?>
		                        </span></div>
		                    </div>
		                </div>
		            </div>				
				</div>

				<div class="col-lg-12 col-md-4">
					<div class="card mb-3 widget-content">
						<?php
							$total_active_posts = 0;
							$total_active_posts_percent = 0;
							$total_active_posts = $conn->countActivePosts();
							// $total_active_posts_percent = round((($total_active_posts * 100) / $total_posts), 2);
							$total_active_posts_percent = $total_active_posts > 0 ? round((($total_active_posts * 100) / $total_posts), 2) : 0;
						?>					    
					    <div class="widget-content-outer">
					        <div class="widget-content-wrapper">
					            <div class="widget-content-left">
					                <div class="widget-heading">Posts ativos</div>
					                <div class="widget-subheading">Exibidos no site</div>
					            </div>
					            <div class="widget-content-right">
					                <div class="widget-numbers text-focus"><?php echo $total_active_posts; ?></div>
					            </div>
					        </div>
					        <div class="widget-progress-wrapper">
					            <div class="progress-bar-sm progress-bar-animated-alt progress">
					                <div class="progress-bar bg-success" role="progressbar" aria-valuenow="<?php echo $total_active_posts_percent; ?>" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $total_active_posts_percent."%"; ?>;"></div>
					            </div>
					            <div class="progress-sub-label">
					                <div class="sub-label-right"><?php echo $total_active_posts_percent."%"; ?></div>
					            </div>
					        </div>
					    </div>
					</div>					
				</div>
				<div class="col-lg-12 col-md-4">
					<div class="card mb-3 widget-content">
						<?php
							$total_main_posts = 0;
							$total_main_posts_percent = 0;
							$total_main_posts = $conn->countMainPosts();
							// $total_main_posts_percent = round((($total_main_posts * 100) / $total_posts), 2);
							$total_main_posts_percent = $total_main_posts > 0 ? round((($total_main_posts * 100) / $total_posts), 2) : 0;
						?>					    
					    <div class="widget-content-outer">
					        <div class="widget-content-wrapper">
					            <div class="widget-content-left">
					                <div class="widget-heading">Posts em destaque</div>
					                <div class="widget-subheading"></div>
					            </div>
					            <div class="widget-content-right">
					                <div class="widget-numbers text-focus"><?php echo $total_main_posts; ?></div>
					            </div>
					        </div>
					        <div class="widget-progress-wrapper">
					            <div class="progress-bar-sm progress-bar-animated-alt progress">
					                <div class="progress-bar bg-info" role="progressbar" aria-valuenow="<?php echo $total_main_posts_percent; ?>" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $total_main_posts_percent."%"; ?>;"></div>
					            </div>
					            <div class="progress-sub-label">
					                <div class="sub-label-right"><?php echo $total_main_posts_percent."%"; ?></div>
					            </div>
					        </div>
					    </div>
					</div>
			    </div>				
				<div class="col-lg-12 col-md-4">
					<div class="card mb-3 widget-content">
						<?php
							$total_inactive_posts = 0;
							$total_inactive_posts_percent = 0;
							$total_inactive_posts = $conn->countInactivePosts();
							// $total_inactive_posts_percent = round((($total_inactive_posts * 100) / $total_posts), 2);
							$total_inactive_posts_percent = $total_inactive_posts > 0 ? round((($total_inactive_posts * 100) / $total_posts), 2) : 0;
						?>					    
					    <div class="widget-content-outer">
					        <div class="widget-content-wrapper">
					            <div class="widget-content-left">
					                <div class="widget-heading">Posts inativos</div>
					                <div class="widget-subheading">Não exibidos no site</div>
					            </div>
					            <div class="widget-content-right">
					                <div class="widget-numbers text-focus"><?php echo $total_inactive_posts; ?></div>
					            </div>
					        </div>
					        <div class="widget-progress-wrapper">
					            <div class="progress-bar-sm progress-bar-animated-alt progress">
					                <div class="progress-bar bg-danger" role="progressbar" aria-valuenow="<?php echo $total_inactive_posts_percent; ?>" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $total_inactive_posts_percent."%"; ?>;"></div>
					            </div>
					            <div class="progress-sub-label">
					                <div class="sub-label-right"><?php echo $total_inactive_posts_percent."%"; ?></div>
					            </div>
					        </div>
					    </div>
					</div>
			    </div>
			</div>			
		</div>
	</div>

<?php	
	require_once( "../footer.php" );
	require_once( '../scripts.php' );

	// $posts_values = $conn->getPostsValue();
	// $posts_years = $conn->getPostsYear();

	$posts_years = $conn->getYearPosts();
	$posts_mes 	 = $conn->getMonthPosts();
?>
	<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
	<script>
        var options_month = {
          	series: [{
          		name: "Posts",
          		data: [<?php echo $posts_mes[1]; ?>]
        	}],
          	chart: {
	          	type: 'bar',
	          	height: 300,
	          	zoom: {
	            	enabled: false
	          	}
        	},
			theme: {
			  	palette: 'palette4' // upto palette10
			},        	
	        dataLabels: {
	          	enabled: false
	        },
	        title: {
	          	text: 'Total de posts cadastrados por mês',
	          	align: 'left'
	        },
	        xaxis: {
			    categories: [<?php echo $posts_mes[0]; ?>]
	        },
	        yaxis: {
	          	opposite: true
	        },
	        legend: {
	          	horizontalAlign: 'left'
	        }
        };

        var chart = new ApexCharts(document.querySelector("#chart_month"), options_month);
        chart.render();

        var options_year = {
          	series: [{
          		name: "Posts",
          		data: [<?php echo $posts_years[1]; ?>]
        	}],
          	chart: {
	          	type: 'bar',
	          	height: 300,
	          	zoom: {
	            	enabled: false
	          	}
        	},
	        dataLabels: {
	          	enabled: false
	        },
	        title: {
	          	text: 'Total de posts cadastrados por ano',
	          	align: 'left'
	        },
	        xaxis: {
			    categories: [<?php echo $posts_years[0]; ?>]
	        },
	        yaxis: {
	          	opposite: true
	        },
	        legend: {
	          	horizontalAlign: 'left'
	        }
        };

        var chart = new ApexCharts(document.querySelector("#chart_year"), options_year);
        chart.render();
	</script>	
<?php
	require_once( '../end-page.php' );
?>