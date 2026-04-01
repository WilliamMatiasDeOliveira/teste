function loadTableListParams(id, url_query, field, order, num_page, params) {
	var oTable = $('#' + id).DataTable( {
		"processing": true,
		"serverSide": true,
		"deferRender": true, 
		"responsive": true,
		"fixedHeader": true,
		"searchDelay": 600,
		"order": [[ field, order ]],
		"sPaginationType": "full_numbers",
		"lengthMenu": [[num_page, num_page*2.5, num_page*5], [num_page, num_page*2.5, num_page*5]],
		// "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
		// "dom": '<"top"rBlf>t<"bottom"ip><"clear">',
		// buttons: [
		//     { extend: 'print', text: '<i class="fas fa-print"></i>' }
		// ],
		"ajax": {
			"url": url_query + params,
			"type": "POST"
		},
		"language": {
			"sEmptyTable": "Nenhum registro encontrado",
			"sInfo": "Mostrando de _START_ até _END_ de _TOTAL_ registros",
			"sInfoEmpty": "Mostrando 0 até 0 de 0 registros",
			"sInfoFiltered": "(Filtrados de _MAX_ registros)",
			"sInfoPostFix": "",
			"sInfoThousands": ".",
			"sLengthMenu": "_MENU_ &nbsp;&nbsp;resultados por página",
			"sLoadingRecords": "Carregando...",
			"sProcessing": "Processando...",
			"sZeroRecords": "Nenhum registro encontrado",
			"sSearch": "",
			"sSearchPlaceholder": "",
			"oPaginate": {
				"sNext": "<i class='fas fa-angle-right'></i>",
				"sPrevious": "<i class='fas fa-angle-left'></i>",
				"sFirst": "<i class='fas fa-angle-double-left'></i>",
				"sLast": "<i class='fas fa-angle-double-right'></i>"
			},
			"oAria": {
				"sSortAscending": ": Ordenar colunas de forma crescente",
				"sSortDescending": ": Ordenar colunas de forma decrescente"
			}
		}
	});

	$('#searchButton').click(function () {
		oTable.search($(".dataTables_filter input").val()).draw();
	});

	$(".dataTables_filter input")
		.unbind()
		.bind("keyup", function(e) { 
			if(e.keyCode == 13) {
				oTable.search(this.value).draw();
			}
			if(this.value == "") {
				oTable.search("").draw();
			}
			return;
		});
}