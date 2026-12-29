<script src="https://cdn.canvasjs.com/ga/canvasjs.min.js"></script>
<script>
function loadCharts() {
    var chart = new CanvasJS.Chart("chartContainer", {
        animationEnabled: true,
        theme: "light2",
        title: {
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
            dataPoints: <?= jumlah_dtdc_kecamatan() ?>,
        }]
    });
    chart.render();

    var chartJK = new CanvasJS.Chart("chartJK", {
        theme: "light2",
        animationEnabled: true,
        data: [{
            type: "pie",
            startAngle: 25,
            toolTipContent: "<b>{label}</b>: {y}",
            showInLegend: "true",
            legendText: "{label}",
            indexLabelFontSize: 16,
            indexLabel: "{label} - {y}",
            dataPoints: <?= jumlah_dtdc_jk() ?>,
        }]
    });
    chartJK.render();

    var chartGenerasi = new CanvasJS.Chart("chartGenerasi", {
        theme: "light2",
        animationEnabled: true,
        data: [{
            type: "pie",
            startAngle: 25,
            toolTipContent: "<b>{label}</b>: {y}",
            showInLegend: "true",
            legendText: "{label}",
            indexLabelFontSize: 12,
            indexLabel: "{label} - {y}",
            dataPoints: <?= jumlah_dtdc_generasi() ?>,
        }]
    });
    chartGenerasi.render();
}

$(document).ready(function() {
    // Initial chart rendering
    loadCharts();

    // Auto-refresh every 10 minutes (600000 milliseconds)
    setInterval(function() {
        loadCharts();
    }, 600000);
});
</script>
