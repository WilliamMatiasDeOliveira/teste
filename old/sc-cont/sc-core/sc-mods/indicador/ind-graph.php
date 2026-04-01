<?php 
	require_once '../authenticate.php';
    $active_module = 11;
	$core->checkModulePermission($active_module, $user_id);

	require_once 'ind-class.php';
	$conn = New Indicador($connection);	
	
	$indicador_id = $_GET["id"]; 

	$result_indicador = $conn->listIndicadorInfo($indicador_id);
	if ($result_indicador !== 'error') {
		foreach ($result_indicador as $row) {
			$nome_indicador = $row["nome"];
			$tipo_grafico = $row["grafico"];
		}
	} else {
		echo "Nenhum indicador encontrado";
	}

	$result_indice = $conn->listIndiceInfo($indicador_id);


	// parei aqui - erro

	$legenda_grafico = array();

	if ($result_indice !== 'error') {
		foreach ($result_indice as $row) {
			if (!in_array($row["legenda_grafico"], $legenda_grafico)) {
				$legenda_grafico[] = $row["legenda_grafico"];
			}
		}
	} else {
		echo "Nenhum indicador encontrado";
	}



	print_r($legenda_grafico);
?>

<canvas id="myChart" width="400" height="150"></canvas>
<script>
var ctx = document.getElementById('myChart').getContext('2d');
var myChart = new Chart(ctx, {
    type: '<?php echo $tipo_grafico; ?>',
    data: {
        labels: ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
        datasets: [
            {
                label: '# of Votes',
                data: [9, 19, 14],
            },
            {
                label: 'N of Votes',
                data: [17, 9, 3],
            },
            {
                label: 'X of Votes',
                data: [13, 1, 24], 
            }
        ]
    },
    options: {
        scales: {
            yAxes: [{
                ticks: {
                    beginAtZero: true
                }
            }]
        }
    }
});
</script>