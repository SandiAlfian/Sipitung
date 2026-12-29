<script src="https://cdn.canvasjs.com/ga/canvasjs.min.js"></script>
<script>
window.onload = function () {

var chart = new CanvasJS.Chart("chartContainer", {
	animationEnabled: true,
	theme: "light2", // "light1", "light2", "dark1", "dark2"
	title:{
		text: ""
	},
	axisY: {
		title: "Pendukung"
	},
	data: [{        
		type: "column",  
		showInLegend: true, 
		legendMarkerColor: "grey",
		legendText: "Kecamatan",
		dataPoints: [      
			{ y: 10, label: "Aluh Aluh" },
			{ y: 20,  label: "Aranio" },
			{ y: 30,  label: "Astambul" },
			{ y: 40,  label: "Beruntung Baru" },
			{ y: 50,  label: "Cintapuri Darussalam" },
			{ y: 20, label: "Gambut" },
			{ y: 30,  label: "Karang Intan" },
			{ y: 40,  label: "Kertak Hanyar" },
            { y: 50,  label: "Mataraman" },
            { y: 60,  label: "Martapura" },
            { y: 50,  label: "Martapura Barat" },
            { y: 40,  label: "Martapura Timur" },
            { y: 30,  label: "Paramasan" },
            { y: 20,  label: "Pengaron" },
            { y: 10,  label: "Sambung Makmur" },
            { y: 30,  label: "Simpang Empat" },
            { y: 40,  label: "Sungai Pinang" },
            { y: 50,  label: "Sungai Tabuk" },
            { y: 40,  label: "Tatah Makmur" },
            { y: 30,  label: "Telaga Bauntung" }
		]
	}]
});
chart.render();

}
</script>