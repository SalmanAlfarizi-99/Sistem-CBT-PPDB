<div class="content-wrapper">
    <section class="content-header">
        <h1 class="text-center"><?=$judul;?></h1>
    </section>

    <section class="content">
        <div class="box box-info box-solid">
			<div class="box-header with-border">
                <form class="form-inline">
                    <div class="form-group">
                        <label for="Ujian">Pilih Ujian :</label>
                        <select id="pilihujian" class="form-control">
                            <option selected>Pilih Ujian...</option>
                            <?php foreach($listujian as $lu){ ?>
                            <option value="<?= $lu->id_ujian;?>"><?= $lu->nama_ujian;?></option>
                            <?php } ?>
                        </select>
                    </div>
                </form>
				<button class="btn btn-sm btn-flat btn-warning" id="freeze"><i></i>Freeze</button>
            </div>
			<div class="box-body">
				<div class="col-lg-6 col-xs-12">
					<!-- DONUT CHART -->
					<div class="box box-danger">
						<div class="box-header with-border">
							<h3 class="box-title">Perolehan Keseluruhan</h3>
						</div>
						<div class="box-body">
							<canvas id="pieChart" width="700" height="600"></canvas>
						</div>
						<!-- /.box-body -->
					</div>
					<!-- /.box -->
				</div>
            </div>
        </div>
    </section>
</div>

<!-- Chart.js -->
<script src="<?= base_url('./../assets/adminlte/bower_components/chart.js/Chart2.js');?>"></script>

<script>
$(document).ready(function(){
    $('#pilihujian').on('change', function(){
		var id_mapel = $('#pilihujian').val();
        var id = $(this).val();
        location.href = '<?=base_url("liveperolehan/");?>'+id_mapel;
    });

	var isPaused = false;

	//with jquery
	$('#freeze').on('click', function(e) {
		e.preventDefault();
		if(isPaused == false) {
			$("#freeze").text("Jalankan");
			isPaused = true;
			alert("Waktu refresh telah berhenti");
		}else {
			$("#freeze").text("Freeze");
			isPaused = false;
			alert("Waktu refresh telah berjalan lagi");
		}
	});
	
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
	var tess = [];
	var nomer = 0;
	<?php
	if($this->uri->segment(2) != null){
	?>
		var chartdata = {
			labels: ['Fahmi & Rahdian', 'Wafiq & Agung', 'Milkha & Rosalinda'],
			datasets: [{
				label: '# of Votes',
				backgroundColor: [
					'rgba(0, 181, 89, 0.8)',
					'rgba(0, 29, 184, 0.8)',
					'rgba(215, 208, 0, 0.8)'
				],
				borderColor: [
					'rgba(23, 107, 64, 0.8)',
					'rgba(30, 45, 122, 0.8)',
					'rgba(135, 132, 40, 0.8)'
				],
				borderWidth: 1,
				fill: true,
				data: []
			}]
		};
		var chartoption = {
			tooltips: {
				enabled: true
			},
			plugins: {
			  datalabels: {
				display: true,
				align: 'bottom',
				backgroundColor: '#ccc',
				borderRadius: 3,
				font: {
				  size: 18,
				},
			  },
			},
			legend: {
				display: true,
				position: 'top',
				labels: {
					boxWidth: 20,
					fontColor: 'black'
				}
			}
		};
		var noooo = 0
		function addData( chart, data ) {
			
				// chart.data.datasets.forEach((dataset) => {
					// dataset.data.splice(0, 1);
				// });
				// chart.update();
			
			// pop last label and data point if we have 1 minutes data in chart
			chart.data.datasets[0].data = data;
			chart.update();
			// noooo++;
		}
		var pieChart = new Chart(pieChartCanvas, {
			type: 'pie',
			data: chartdata,
			options: chartoption		
		})
		var t = window.setInterval(function() {
		var nomer = 0;
		  if(!isPaused) {
			$.ajax({
				url : "<?php echo base_url();?>liveperolehanscore",
				method : "POST",
				data : { id_ujian: <?=$this->uri->segment(2);?> },
				async : false,
				dataType : 'json',
				success: function(data){
					$.each(data, function(index, value) {
						tess[nomer] = value;
						nomer++;
					})
					addData(pieChart, tess);
				}
			});
		  }
		}, 3500);
	<?php
	}
	?>
  })
})
</script>