  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1 class="text-center">
        Selamat Datang <?= $this->session->nama;?>!
      </h1>
    </section>

    <!-- Main content -->
    <section class="content">

    <?php
    if($this->session->status == 'guru'){

      if($passwdguru['username'] == $this->session->nama || $passwdguru['password'] == $this->session->nama){
      ?>
      <div class="alert alert-danger alert-dismissable">
        <button class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <h4><i class="fa fa-lock"></i> Password Default</h4>
        Anda masih menggunakan username dan password default, silahkan ubah demi kenyamanan anda. 
        <a href="<?=base_url('setting');?>">Klik Disini !</a>
      </div>
      <?php } 
    } ?>

	<div class="well">
		<h3>
			Info PPDB
		</h3>
    	<div class="row">
    	    <div class="col-lg-6 col-xs-12">
    			<div class="col-lg-6 col-xs-12">
    				<div class="info-box">
    				<!-- Apply any bg-* class to to the icon to color it -->
    					<span class="info-box-icon bg-blue"><i class="fa fa-users"></i></span>
    					<div class="info-box-content">
    						<span class="info-box-text">Laki-Laki</span>
    						<span class="info-box-number"><?= $jmlcowo;?> Calon Siswa</span>
    					</div><!-- /.info-box-content -->
    				</div><!-- /.info-box -->
    			</div>
    			<div class="col-lg-6 col-xs-12">
    				<div class="info-box">
    				<!-- Apply any bg-* class to to the icon to color it -->
    					<span class="info-box-icon bg-red"><i class="fa fa-users"></i></span>
    					<div class="info-box-content">
    						<span class="info-box-text">Perempuan</span>
    						<span class="info-box-number"><?= $jmlcewe;?> Calon Siswa</span>
    					</div><!-- /.info-box-content -->
    				</div><!-- /.info-box -->
    			</div>
    			<div class="col-lg-6 col-xs-12">
    				<div class="info-box">
    				<!-- Apply any bg-* class to to the icon to color it -->
    					<span class="info-box-icon bg-yellow"><i class="fa fa-user-o"></i></span>
    					<div class="info-box-content">
    						<span class="info-box-text">Hari Ini</span>
    						<span class="info-box-number"><?= $jmlhariini;?> Calon Siswa</span>
    					</div><!-- /.info-box-content -->
    				</div><!-- /.info-box -->
    			</div>
    			<div class="col-lg-6 col-xs-12">
    				<div class="info-box">
    				<!-- Apply any bg-* class to to the icon to color it -->
    					<span class="info-box-icon bg-green"><i class="fa fa-users"></i></span>
    					<div class="info-box-content">
    						<span class="info-box-text">Total</span>
    						<span class="info-box-number"><?= $jmlkeseluruhan;?> Calon Siswa</span>
    					</div><!-- /.info-box-content -->
    				</div><!-- /.info-box -->
    			</div>
			</div>
		    <div class="col-lg-6 col-xs-12">
                <!-- DONUT CHART -->
                <div class="box box-danger">
                    <div class="box-header with-border">
                        <h3 class="box-title">Perolehan Keseluruhan</h3>
                    </div>
                    <div class="box-body">
                        <canvas id="pieChart" style="height:250px"></canvas>
                    </div>
                    <!-- /.box-body -->
                </div>
                <!-- /.box -->
		    </div>
		</div>
	</div>
      <!-- Small boxes (Stat box) -->
	  <div class="well">
		<h3>
			Keseluruhan
		</h3>
		  <div class="row">
			<div class="col-lg-3 col-xs-6">
			  <!-- small box -->
			  <div class="small-box bg-aqua">
				<div class="inner">
				  <h3><?=$jmlmapel;?></h3>

				  <p>Mata Pelajaran</p>
				</div>
				<div class="icon">
				  <i class="fa fa-file-text"></i>
				</div>
				<a href="<?=base_url('mapel');?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
			  </div>
			</div>
			<!-- ./col -->
			<div class="col-lg-3 col-xs-6">
			  <!-- small box -->
			  <div class="small-box bg-green">
				<div class="inner">
				  <h3><?=$jmljurusan;?></h3>

				  <p>Jurusan</p>
				</div>
				<div class="icon">
				  <i class="fa fa-th-large"></i>
				</div>
				<a href="#" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
			  </div>
			</div>
			<!-- ./col -->
			<div class="col-lg-3 col-xs-6">
			  <!-- small box -->
			  <div class="small-box bg-yellow">
				<div class="inner">
				  <h3><?=$jmlsiswa;?></h3>

				  <p>Siswa</p>
				</div>
				<div class="icon">
				  <i class="fa fa-user"></i>
				</div>
				<a href="<?=base_url('siswa');?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
			  </div>
			</div>
			<!-- ./col -->
			<div class="col-lg-3 col-xs-6">
			  <!-- small box -->
			  <div class="small-box bg-red">
				<div class="inner">
				  <h3><?=$jmlkelas;?></h3>

				  <p>Kelas</p>
				</div>
				<div class="icon">
				  <i class="fa fa-th"></i>
				</div>
				<a href="<?=base_url('kelas');?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
			  </div>
			</div>
			<!-- ./col -->
		  </div>
	  </div>
      <!-- /.row -->

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  
<!-- Chart.js -->
<script src="<?= base_url('./../assets/adminlte/bower_components/chart.js/Chart.js');?>"></script>
<script>
  $(function () {
    /* ChartJS
     * -------
     * Here we will create a few charts using ChartJS
     */
    //-------------
    //- PIE CHART -
    //-------------
    // Get context with jQuery - using jQuery's .get() method.
    var pieChartCanvas = $('#pieChart').get(0).getContext('2d')
    var pieChart       = new Chart(pieChartCanvas)
    var PieData        = [
      {
        value    : <?= $jmlcowo;?>,
        color    : '#f56954',
        highlight: '#f56954',
        label    : 'Laki-Laki'
      },
      {
        value    : <?= $jmlcewe;?>,
        color    : '#00c0ef',
        highlight: '#00c0ef',
        label    : 'Perempuan'
      },
      {
        value    : <?= $jmlhariini;?>,
        color    : '#f39c12',
        highlight: '#f39c12',
        label    : 'Total Hari Ini'
      },
      {
        value    : <?= $jmlkeseluruhan;?>,
        color    : '#00a65a',
        highlight: '#00a65a',
        label    : 'Total Keseluruhan'
      }
    ]
    var pieOptions     = {
      //Boolean - Whether we should show a stroke on each segment
      segmentShowStroke    : true,
      //String - The colour of each segment stroke
      segmentStrokeColor   : '#fff',
      //Number - The width of each segment stroke
      segmentStrokeWidth   : 2,
      //Number - The percentage of the chart that we cut out of the middle
      percentageInnerCutout: 50, // This is 0 for Pie charts
      //Number - Amount of animation steps
      animationSteps       : 100,
      //String - Animation easing effect
      animationEasing      : 'easeOutBounce',
      //Boolean - Whether we animate the rotation of the Doughnut
      animateRotate        : true,
      //Boolean - Whether we animate scaling the Doughnut from the centre
      animateScale         : false,
      //Boolean - whether to make the chart responsive to window resizing
      responsive           : true,
      // Boolean - whether to maintain the starting aspect ratio or not when responsive, if set to false, will take up entire container
      maintainAspectRatio  : true,
      //String - A legend template
      legendTemplate       : '<ul class="<%=name.toLowerCase()%>-legend"><% for (var i=0; i<segments.length; i++){%><li><span style="background-color:<%=segments[i].fillColor%>"></span><%if(segments[i].label){%><%=segments[i].label%><%}%></li><%}%></ul>'
    }
    //Create pie or douhnut chart
    // You can switch between pie and douhnut using the method below.
    pieChart.Doughnut(PieData, pieOptions)

  })
</script>
