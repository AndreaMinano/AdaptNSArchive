<!DOCTYPE html>
<html>
<head>
<title>Adapting Nova Scotia</title>
<meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
<link type="text/css" rel="stylesheet" href="css/stylesheet.css" />
<!--[if lte IE 6]>
<style type="text/css">
#map {
    height:expression(document.body.clientHeight-35); /* 10+10+15=35 */
    width:expression(document.body.clientWidth-20); /* 10+10=20 */
}
</style>
<![endif]-->

<link rel="stylesheet" href="script/jquery-ui.css">
<script src="script/external/jquery/jquery.js"></script>
<script src="script/jquery-ui.js"></script>
<link rel="stylesheet" href="/resources/demos/style.css">


<script>
  $(function() {
    $( "#radio" ).buttonset();
  });
</script>

<script>
     function submit_form() {
			var lat = get_lat();
			var lon = get_lon();
			var sc_year = get_scenario_year();

          $.ajax({
            type: 'post',
            url: 'add_marker.php?year=' + sc_year + '&lat=' + lat + '&lon=' + lon + '&reason=' + concern_reason,
            data: $('form').serialize(),
            success: function () {
				alert('Thank you, your concern was saved');
				clear_marker();
				var tmp_position = get_position();
				placeMarker(tmp_position);
            }
          });


      };
</script>


<script src="https://maps.googleapis.com/maps/api/js?v=3.exp"></script>
<script type="text/javascript" src="http://maps.google.com/maps/api/js?sensor=false"></script>
<script type="text/javascript" src="https://www.google.com/jsapi"></script>

<script src="http://maps.google.com/maps/api/js?sensor=true&libraries=drawing,geometry&.js"></script>
<script src="http://cdnjs.cloudflare.com/ajax/libs/json2/20121008/json2.js"></script>


<script>
    google.load("visualization", "1", {packages:["corechart"]});
	var infoWindow_chart;
	var scenario_year;
	var map;
	var concern_reason;
	
	//Locations to zoom to

	
	function zoom_to_layer(name){
		var birchtown = new google.maps.LatLng(43.74, -65.38);
		var clyde_river =  new google.maps.LatLng(43.616109, -65.474441);
		var gunning_cove = new google.maps.LatLng(43.687856, -65.335715);
		var jordan_falls = new google.maps.LatLng(43.799998, -65.23);
		var louis_head = new google.maps.LatLng(43.755, -65.01);
		var sable_river = new google.maps.LatLng(43.827, -65.045997);
		var sandy_point = new google.maps.LatLng(43.730089, -65.31);
		var lockeport = new google.maps.LatLng(43.697, -65.118);
		var shelburne = new google.maps.LatLng(43.764954, -65.31997);
		
		if (name == "Birchtown"){
			map.setCenter(birchtown);
			map.setZoom(15);
			infoWindow_chart.close();
		}
		
		else if (name == 'Clyde River'){
			map.setCenter(clyde_river);
			map.setZoom(15);
			infoWindow_chart.close();
			
		}
		
		else if (name == 'Gunning Cove'){
			map.setCenter(gunning_cove);
			map.setZoom(15);
			infoWindow_chart.close();
		}
		
		else if (name == 'Jordan Falls'){
			map.setCenter(jordan_falls);
			map.setZoom(15);
			infoWindow_chart.close();
		}
		
		else if (name == 'Louis Head'){
			map.setCenter(louis_head);
			map.setZoom(15);
			infoWindow_chart.close();
		}
		
		else if (name == 'Sable River'){
			map.setCenter(sable_river);
			map.setZoom(15);
			infoWindow_chart.close();
		}
		
		else if (name == 'Sandy Point'){
			map.setCenter(sandy_point);
			map.setZoom(15);
			infoWindow_chart.close();
		}
		
		else if (name == 'Town of Lockeport'){
			map.setCenter(lockeport);
			map.setZoom(15);
			infoWindow_chart.close();
		}
		
		else if (name == 'Town of Shelburne'){
			map.setCenter(shelburne);
			map.setZoom(15);
			infoWindow_chart.close();
		}	
		
	}

	
	function drawChart(marker, name, etsl, total, year, slr, pubwl, desc) {
	 var unaffected;
	 var only_storm;
	 var only_extreme;
    // Create the data table.
	
	if (year == 2000){
		unaffected  = parseInt(total) - parseInt(etsl);
        var data = google.visualization.arrayToDataTable([
          ['Source of Damage', 'Number of Properties'],
		  ['Damaged by Storms', parseInt(etsl)],
		  ['Unaffected', unaffected]
        ]);

        var options = {
          title: 'Number of Affected Properties in ' + name + " in " + year, 
		  titleTextStyle: {fontName: 'Trebuchet MS',fontSize: 14,bold: true},
		  width: 500,
          height: 300,
		  chartArea: {left: 0, top: 40, width: "90%", height: "70%" },
		  legend: {textStyle:  {fontName: 'Trebuchet MS',fontSize: 12,bold: false}},
		  tooltip: {textStyle:  {fontName: 'Trebuchet MS',fontSize: 12,bold: false}}
        };	
	}
	
	else {
		only_storm = parseInt(etsl) - parseInt(slr);
		only_extreme = parseInt(pubwl) - parseInt(etsl);
		unaffected  = parseInt(total) - parseInt(pubwl);
		
        var data = google.visualization.arrayToDataTable([
          ['Source of Damage', 'Number of Properties'],
		  ['Damaged by Sea Level Rise', parseInt(slr)],
		  ['Damaged by Only Storms', only_storm],
		  ['Damaged by Only Extreme Events', only_extreme],
		  ['Unaffected', unaffected]
		  
        ]);

        var options = {
          title: 'Number of Affected Properties in ' + name + " in " + year, 
		  titleTextStyle: {fontName: 'Trebuchet MS',fontSize: 14,bold: true},
		  width: 500,
          height: 300,
		  chartArea: {left: 0, top: 40, width: "90%", height: "70%" },
		  legend: {textStyle:  {fontName: 'Trebuchet MS',fontSize: 12,bold: false}},
		  tooltip: {textStyle:  {fontName: 'Trebuchet MS',fontSize: 12,bold: false}}
        };	
	
	}

    var node = document.createElement('div');
	
	infoWindow_chart = new google.maps.InfoWindow();
    //var chart = new google.visualization.PieChart(node);

	node.id = "Pie-Chart";
	node.innerHTML = node.innerHTML + '<p style="font-size: 18px; text-align: center; font-weight: bold;">' + name + '</p><p style="font-size: 16px;">' + desc + '</p><center><button class="submit_button" onclick="zoom_to_layer(\'' + name + '\');">Zoom to this place</button></center><br>Source: Census 2011, MCCAPs 2013';

    //chart.draw(data, options);
    infoWindow_chart.setContent(node);
	infoWindow_chart.setPosition(marker.latLng);
    infoWindow_chart.open(map);
  }
  


//This function is for specific building points

  	function drawChart_Public_Prop(marker, name, etsl_10yr, etsl_25yr, etsl_50yr, etsl_100yr, year, slr, pubwl, total) {
    // Create the data table.

  	//function drawChart_Public_Prop(marker, name, etsl_10yr) {
	
	var final_slr = (parseInt(slr) / parseInt(total)) * 100;
	var final_etsl_10yr = ((parseInt(slr) + parseInt(etsl_10yr)) / parseInt(total)) * 100;
	var final_etsl_25yr = ((parseInt(slr) + parseInt(etsl_10yr) + parseInt(etsl_25yr)) / parseInt(total)) * 100;
	var final_etsl_50yr = ((parseInt(slr) + parseInt(etsl_10yr) + parseInt(etsl_25yr) + parseInt(etsl_50yr)) / parseInt(total)) * 100;
	var final_etsl_100yr  = ((parseInt(slr) + parseInt(etsl_10yr) + parseInt(etsl_25yr) + parseInt(etsl_50yr) + parseInt(etsl_100yr)) / parseInt(total)) * 100;
	var final_pubwl = ((parseInt(slr) + parseInt(etsl_10yr) + parseInt(etsl_25yr) + parseInt(etsl_50yr) + parseInt(etsl_100yr) + parseInt(pubwl)) / parseInt(total)) * 100;
	
	//if (year == 2000){
        var data = google.visualization.arrayToDataTable([
          ['SLR', '10 Year', '25 Year', '50 Year', '100 Year', 'Extreme'],
		  [final_slr, final_etsl_10yr, final_etsl_25yr, final_etsl_50yr, final_etsl_100yr, final_pubwl]
        ]);

        var options = {
          title: 'Percentage of total damage by property area \n Type of establishment: ' + name
		  //titleTextStyle: {fontName: 'Trebuchet MS',fontSize: 14,bold: true},
		 // width: 500,
         // height: 300,
		  //chartArea: {left: 0, top: 40, width: "90%", height: "70%" },
		 // legend: {textStyle:  {fontName: 'Trebuchet MS',fontSize: 12,bold: false}}
        };	
	//}

    var node = document.createElement('div');
	
	infoWindow_chart = new google.maps.InfoWindow();
    var chart = new google.visualization.ColumnChart(node);

	node.id = "Column-Chart";

    chart.draw(data, options);
    infoWindow_chart.setContent(node);
	infoWindow_chart.setPosition(marker.latLng);
    infoWindow_chart.open(map);
  }
</script>
<script type="text/javascript">

var zoomLevel;

// Define building layers
var pub_building_poly;

//Define road layers

var road_etsl_2000;
var road_etsl_2025;
var road_etsl_2055;
var road_etsl_2085;
var road_etsl_2100;

var road_pubwl_2025;
var road_pubwl_2055;
var road_pubwl_2085;
var road_pubwl_2100;

var road_slr_2025;
var road_slr_2055;
var road_slr_2085;
var road_slr_2100;

var road_all_2000;
var road_all_2025;
var road_all_2055;
var road_all_2085;
var road_all_2100;

//Define the main path of docs on server

var main_path = "tiles"; 

//Year 2000

//ETSL

var birchtown_etsl_2000;
var clyde_river_etsl_2000;
var gunning_cove_etsl_2000;
var jordan_falls_etsl_2000;
var louis_head_etsl_2000;
var sable_river_etsl_2000;
var sandy_point_etsl_2000;
var lockeport_etsl_2000;
var shelburne_etsl_2000;

//Year 2025

//ETSL

var birchtown_etsl_2025;
var clyde_river_etsl_2025;
var gunning_cove_etsl_2025;
var jordan_falls_etsl_2025;
var louis_head_etsl_2025;
var sable_river_etsl_2025;
var sandy_point_etsl_2025;
var lockeport_etsl_2025;
var shelburne_etsl_2025;

//SLR

var birchtown_slr_2025;
var clyde_river_slr_2025;
var gunning_cove_slr_2025;
var jordan_falls_slr_2025;
var louis_head_slr_2025;
var sable_river_slr_2025;
var sandy_point_slr_2025;
var lockeport_slr_2025;
var shelburne_slr_2025;

//PUBWL

var birchtown_pubwl_2025;
var clyde_river_pubwl_2025;
var gunning_cove_pubwl_2025;
var jordan_falls_pubwl_2025;
var louis_head_pubwl_2025;
var sable_river_pubwl_2025;
var sandy_point_pubwl_2025;
var lockeport_pubwl_2025;
var shelburne_pubwl_2025;

//ALL

var birchtown_all_2025;
var clyde_river_all_2025;
var gunning_cove_all_2025;
var jordan_falls_all_2025;
var louis_head_all_2025;
var sable_river_all_2025;
var sandy_point_all_2025;
var lockeport_all_2025;
var shelburne_all_2025;

//Year 2055

//ETSL

var birchtown_etsl_2055;
var clyde_river_etsl_2055;
var gunning_cove_etsl_2055;
var jordan_falls_etsl_2055;
var louis_head_etsl_2055;
var sable_river_etsl_2055;
var sandy_point_etsl_2055;
var lockeport_etsl_2055;
var shelburne_etsl_2055;

//SLR

var birchtown_slr_2055;
var clyde_river_slr_2055;
var gunning_cove_slr_2055;
var jordan_falls_slr_2055;
var louis_head_slr_2055;
var sable_river_slr_2055;
var sandy_point_slr_2055;
var lockeport_slr_2055;
var shelburne_slr_2055;

//PUBWL

var birchtown_pubwl_2055;
var clyde_river_pubwl_2055;
var gunning_cove_pubwl_2055;
var jordan_falls_pubwl_2055;
var louis_head_pubwl_2055;
var sable_river_pubwl_2055;
var sandy_point_pubwl_2055;
var lockeport_pubwl_2055;
var shelburne_pubwl_2055;

//ALL

var birchtown_all_2055;
var clyde_river_all_2055;
var gunning_cove_all_2055;
var jordan_falls_all_2055;
var louis_head_all_2055;
var sable_river_all_2055;
var sandy_point_all_2055;
var lockeport_all_2055;
var shelburne_all_2055;

//Year 2085

//ETSL

var birchtown_etsl_2085;
var clyde_river_etsl_2085;
var gunning_cove_etsl_2085;
var jordan_falls_etsl_2085;
var louis_head_etsl_2085;
var sable_river_etsl_2085;
var sandy_point_etsl_2085;
var lockeport_etsl_2085;
var shelburne_etsl_2085;

//SLR

var birchtown_slr_2085;
var clyde_river_slr_2085;
var gunning_cove_slr_2085;
var jordan_falls_slr_2085;
var louis_head_slr_2085;
var sable_river_slr_2085;
var sandy_point_slr_2085;
var lockeport_slr_2085;
var shelburne_slr_2085;

//PUBWL

var birchtown_pubwl_2085;
var clyde_river_pubwl_2085;
var gunning_cove_pubwl_2085;
var jordan_falls_pubwl_2085;
var louis_head_pubwl_2085;
var sable_river_pubwl_2085;
var sandy_point_pubwl_2085;
var lockeport_pubwl_2085;
var shelburne_pubwl_2085;

//ALL

var birchtown_all_2085;
var clyde_river_all_2085;
var gunning_cove_all_2085;
var jordan_falls_all_2085;
var louis_head_all_2085;
var sable_river_all_2085;
var sandy_point_all_2085;
var lockeport_all_2085;
var shelburne_all_2085;

//Year 2100

//ETSL

var birchtown_etsl_2100;
var clyde_river_etsl_2100;
var gunning_cove_etsl_2100;
var jordan_falls_etsl_2100;
var louis_head_etsl_2100;
var sable_river_etsl_2100;
var sandy_point_etsl_2100;
var lockeport_etsl_2100;
var shelburne_etsl_2100;

//SLR

var birchtown_slr_2100;
var clyde_river_slr_2100;
var gunning_cove_slr_2100;
var jordan_falls_slr_2100;
var louis_head_slr_2100;
var sable_river_slr_2100;
var sandy_point_slr_2100;
var lockeport_slr_2100;
var shelburne_slr_2100;

//PUBWL

var birchtown_pubwl_2100;
var clyde_river_pubwl_2100;
var gunning_cove_pubwl_2100;
var jordan_falls_pubwl_2100;
var louis_head_pubwl_2100;
var sable_river_pubwl_2100;
var sandy_point_pubwl_2100;
var lockeport_pubwl_2100;
var shelburne_pubwl_2100;

//ALL

var birchtown_all_2100;
var clyde_river_all_2100;
var gunning_cove_all_2100;
var jordan_falls_all_2100;
var louis_head_all_2100;
var sable_river_all_2100;
var sandy_point_all_2100;
var lockeport_all_2100;
var shelburne_all_2100;

//Defining tiles

var mapBounds = new google.maps.LatLngBounds(
    new google.maps.LatLng(42.664, -66.272),
    new google.maps.LatLng(45.917, -63.75));
var mapMinZoom = 12;
var mapMaxZoom = 20;
var opacity_map = 0.5;
var opacity_map_slr = 0.7;

birchtown_etsl_2000 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Birchtown/Tiling/ETSL/2000/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

clyde_river_etsl_2000 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Clyde_River/Tiling/ETSL/2000/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

gunning_cove_etsl_2000 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Gunning_Cove/Tiling/ETSL/2000/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

jordan_falls_etsl_2000 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Jordan_Falls/Tiling/ETSL/2000/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

louis_head_etsl_2000 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Louis_Head/Tiling/ETSL/2000/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

sable_river_etsl_2000 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sable_River/Tiling/ETSL/2000/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

sandy_point_etsl_2000 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sandy_Point/Tiling/ETSL/2000/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

lockeport_etsl_2000 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Lockeport/Tiling/ETSL/2000/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

shelburne_etsl_2000 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Shelburne/Tiling/ETSL/2000/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

// Tiles 2025 ETSL

birchtown_etsl_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Birchtown/Tiling/ETSL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

clyde_river_etsl_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Clyde_River/Tiling/ETSL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

gunning_cove_etsl_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Gunning_Cove/Tiling/ETSL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

jordan_falls_etsl_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Jordan_Falls/Tiling/ETSL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

louis_head_etsl_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Louis_Head/Tiling/ETSL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

sable_river_etsl_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sable_River/Tiling/ETSL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

sandy_point_etsl_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sandy_Point/Tiling/ETSL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

lockeport_etsl_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Lockeport/Tiling/ETSL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

shelburne_etsl_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Shelburne/Tiling/ETSL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});


//Tiles 2055 ETSL

birchtown_etsl_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Birchtown/Tiling/ETSL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

clyde_river_etsl_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Clyde_River/Tiling/ETSL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

gunning_cove_etsl_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Gunning_Cove/Tiling/ETSL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

jordan_falls_etsl_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Jordan_Falls/Tiling/ETSL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

louis_head_etsl_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Louis_Head/Tiling/ETSL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

sable_river_etsl_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sable_River/Tiling/ETSL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

sandy_point_etsl_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sandy_Point/Tiling/ETSL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

lockeport_etsl_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Lockeport/Tiling/ETSL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

shelburne_etsl_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Shelburne/Tiling/ETSL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

// Tiles 2085 ETSL

birchtown_etsl_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Birchtown/Tiling/ETSL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

clyde_river_etsl_2085  = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Clyde_River/Tiling/ETSL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

gunning_cove_etsl_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Gunning_Cove/Tiling/ETSL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

jordan_falls_etsl_2085  = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Jordan_Falls/Tiling/ETSL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

louis_head_etsl_2085  = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Louis_Head/Tiling/ETSL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

sable_river_etsl_2085  = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sable_River/Tiling/ETSL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

sandy_point_etsl_2085  = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sandy_Point/Tiling/ETSL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

lockeport_etsl_2085  = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Lockeport/Tiling/ETSL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

shelburne_etsl_2085  = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Shelburne/Tiling/ETSL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

// Tiles 2100 ETSL

birchtown_etsl_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Birchtown/Tiling/ETSL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

clyde_river_etsl_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Clyde_River/Tiling/ETSL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

gunning_cove_etsl_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Gunning_Cove/Tiling/ETSL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

jordan_falls_etsl_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Jordan_Falls/Tiling/ETSL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

louis_head_etsl_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Louis_Head/Tiling/ETSL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

sable_river_etsl_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sable_River/Tiling/ETSL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

sandy_point_etsl_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sandy_Point/Tiling/ETSL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

lockeport_etsl_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Lockeport/Tiling/ETSL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

shelburne_etsl_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Shelburne/Tiling/ETSL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

//Defining SLR Tiles

//Tiles 2025 SLR

birchtown_slr_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Birchtown/Tiling/SLR/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

clyde_river_slr_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Clyde_River/Tiling/SLR/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

gunning_cove_slr_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Gunning_Cove/Tiling/SLR/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

jordan_falls_slr_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Jordan_Falls/Tiling/SLR/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

louis_head_slr_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Louis_Head/Tiling/SLR/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

sable_river_slr_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sable_River/Tiling/SLR/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

sandy_point_slr_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sandy_Point/Tiling/SLR/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

lockeport_slr_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Lockeport/Tiling/SLR/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

shelburne_slr_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Shelburne/Tiling/SLR/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

//Tiles 2055 SLR

birchtown_slr_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Birchtown/Tiling/SLR/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

clyde_river_slr_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Clyde_River/Tiling/SLR/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

gunning_cove_slr_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Gunning_Cove/Tiling/SLR/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

jordan_falls_slr_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Jordan_Falls/Tiling/SLR/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

louis_head_slr_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Louis_Head/Tiling/SLR/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

sable_river_slr_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sable_River/Tiling/SLR/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

sandy_point_slr_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sandy_Point/Tiling/SLR/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

lockeport_slr_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Lockeport/Tiling/SLR/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

shelburne_slr_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Shelburne/Tiling/SLR/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});


//Tiles 2085 SLR

birchtown_slr_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Birchtown/Tiling/SLR/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

clyde_river_slr_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Clyde_River/Tiling/SLR/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

gunning_cove_slr_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Gunning_Cove/Tiling/SLR/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

jordan_falls_slr_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Jordan_Falls/Tiling/SLR/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

louis_head_slr_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Louis_Head/Tiling/SLR/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

sable_river_slr_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sable_River/Tiling/SLR/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

sandy_point_slr_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sandy_Point/Tiling/SLR/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

lockeport_slr_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Lockeport/Tiling/SLR/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

shelburne_slr_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Shelburne/Tiling/SLR/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

//Tiles 2100 SLR

birchtown_slr_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Birchtown/Tiling/SLR/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

clyde_river_slr_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Clyde_River/Tiling/SLR/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

gunning_cove_slr_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Gunning_Cove/Tiling/SLR/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

jordan_falls_slr_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Jordan_Falls/Tiling/SLR/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

louis_head_slr_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Louis_Head/Tiling/SLR/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

sable_river_slr_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sable_River/Tiling/SLR/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

sandy_point_slr_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sandy_Point/Tiling/SLR/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

lockeport_slr_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Lockeport/Tiling/SLR/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});

shelburne_slr_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Shelburne/Tiling/SLR/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_slr
});


//Defining PUBWL Tiles

//Tiles 2025 PUBWL
var opacity_map_pubwl = 0.5;

birchtown_pubwl_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Birchtown/Tiling/PUBWL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

clyde_river_pubwl_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Clyde_River/Tiling/PUBWL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

gunning_cove_pubwl_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Gunning_Cove/Tiling/PUBWL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

jordan_falls_pubwl_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Jordan_Falls/Tiling/PUBWL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

louis_head_pubwl_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Louis_Head/Tiling/PUBWL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

sable_river_pubwl_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sable_River/Tiling/PUBWL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

sandy_point_pubwl_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sandy_Point/Tiling/PUBWL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

lockeport_pubwl_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Lockeport/Tiling/PUBWL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

shelburne_pubwl_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Shelburne/Tiling/PUBWL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});



//Tiles 2055 PUBWL

birchtown_pubwl_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Birchtown/Tiling/PUBWL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

clyde_river_pubwl_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Clyde_River/Tiling/PUBWL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

gunning_cove_pubwl_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Gunning_Cove/Tiling/PUBWL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

jordan_falls_pubwl_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Jordan_Falls/Tiling/PUBWL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

louis_head_pubwl_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Louis_Head/Tiling/PUBWL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

sable_river_pubwl_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sable_River/Tiling/PUBWL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

sandy_point_pubwl_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sandy_Point/Tiling/PUBWL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

lockeport_pubwl_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Lockeport/Tiling/PUBWL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

shelburne_pubwl_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Shelburne/Tiling/PUBWL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});



//Tiles 2085 PUBWL

birchtown_pubwl_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Birchtown/Tiling/PUBWL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

clyde_river_pubwl_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Clyde_River/Tiling/PUBWL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

gunning_cove_pubwl_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Gunning_Cove/Tiling/PUBWL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

jordan_falls_pubwl_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Jordan_Falls/Tiling/PUBWL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

louis_head_pubwl_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Louis_Head/Tiling/PUBWL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

sable_river_pubwl_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sable_River/Tiling/PUBWL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

sandy_point_pubwl_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sandy_Point/Tiling/PUBWL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

lockeport_pubwl_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Lockeport/Tiling/PUBWL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

shelburne_pubwl_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Shelburne/Tiling/PUBWL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});


//Tiles 2100 PUBWL

birchtown_pubwl_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Birchtown/Tiling/PUBWL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

clyde_river_pubwl_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Clyde_River/Tiling/PUBWL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

gunning_cove_pubwl_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Gunning_Cove/Tiling/PUBWL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

jordan_falls_pubwl_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Jordan_Falls/Tiling/PUBWL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

louis_head_pubwl_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Louis_Head/Tiling/PUBWL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

sable_river_pubwl_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sable_River/Tiling/PUBWL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

sandy_point_pubwl_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sandy_Point/Tiling/PUBWL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

lockeport_pubwl_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Lockeport/Tiling/PUBWL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});

shelburne_pubwl_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Shelburne/Tiling/PUBWL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map_pubwl
});


// Define tile layers with ALL scenarios per year from 2025 to 2100

//2025

birchtown_all_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Birchtown/Tiling/ALL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

clyde_river_all_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Clyde_River/Tiling/ALL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

gunning_cove_all_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Gunning_Cove/Tiling/ALL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

jordan_falls_all_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Jordan_Falls/Tiling/ALL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

louis_head_all_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Louis_Head/Tiling/ALL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

sable_river_all_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sable_River/Tiling/ALL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

sandy_point_all_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sandy_Point/Tiling/ALL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

lockeport_all_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Lockeport/Tiling/ALL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

shelburne_all_2025 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Shelburne/Tiling/ALL/2025/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

//2055

birchtown_all_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Birchtown/Tiling/ALL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

clyde_river_all_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Clyde_River/Tiling/ALL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

gunning_cove_all_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Gunning_Cove/Tiling/ALL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

jordan_falls_all_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Jordan_Falls/Tiling/ALL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

louis_head_all_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Louis_Head/Tiling/ALL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

sable_river_all_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sable_River/Tiling/ALL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

sandy_point_all_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sandy_Point/Tiling/ALL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

lockeport_all_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Lockeport/Tiling/ALL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

shelburne_all_2055 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Shelburne/Tiling/ALL/2055/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

//2085

birchtown_all_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Birchtown/Tiling/ALL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

clyde_river_all_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Clyde_River/Tiling/ALL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

gunning_cove_all_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Gunning_Cove/Tiling/ALL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

jordan_falls_all_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Jordan_Falls/Tiling/ALL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

louis_head_all_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Louis_Head/Tiling/ALL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

sable_river_all_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sable_River/Tiling/ALL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

sandy_point_all_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sandy_Point/Tiling/ALL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

lockeport_all_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Lockeport/Tiling/ALL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

shelburne_all_2085 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Shelburne/Tiling/ALL/2085/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

//2100

birchtown_all_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Birchtown/Tiling/ALL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

clyde_river_all_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Clyde_River/Tiling/ALL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

gunning_cove_all_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Gunning_Cove/Tiling/ALL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

jordan_falls_all_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Jordan_Falls/Tiling/ALL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

louis_head_all_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Louis_Head/Tiling/ALL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

sable_river_all_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sable_River/Tiling/ALL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

sandy_point_all_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Sandy_Point/Tiling/ALL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

lockeport_all_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Lockeport/Tiling/ALL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});

shelburne_all_2100 = new google.maps.ImageMapType({
    getTileUrl: function(coord, zoom) { 
        var proj = map.getProjection();
        var z2 = Math.pow(2, zoom);
        var tileXSize = 256 / z2;
        var tileYSize = 256 / z2;
        var tileBounds = new google.maps.LatLngBounds(
            proj.fromPointToLatLng(new google.maps.Point(coord.x * tileXSize, (coord.y + 1) * tileYSize)),
            proj.fromPointToLatLng(new google.maps.Point((coord.x + 1) * tileXSize, coord.y * tileYSize))
        );
        var y = coord.y;
        if (mapBounds.intersects(tileBounds) && (mapMinZoom <= zoom) && (zoom <= mapMaxZoom))
            return main_path + "/Town_of_Shelburne/Tiling/ALL/2100/" + zoom + "/" + coord.x + "/" + y + ".png";
        else
            return "http://www.maptiler.org/img/none.png";
    },
    tileSize: new google.maps.Size(256, 256),
    isPng: true,

    opacity: opacity_map
});


	//Define location of all etsl events
	
	
	road_etsl_2025 = new google.maps.KmlLayer({
		suppressInfoWindows: true, 
		preserveViewport: true, 
		url: 'http://env.uwaterloo.ca/u/aminano/kml/etsl_transport_2025.kmz'
	});
	
	road_etsl_2055 = new google.maps.KmlLayer({
		suppressInfoWindows: true, 
		preserveViewport: true, 
		url: 'http://env.uwaterloo.ca/u/aminano/kml/etsl_transport_2055.kmz'
	});
	
	
	road_etsl_2085 = new google.maps.KmlLayer({
		suppressInfoWindows: true, 
		preserveViewport: true, 
		url: 'http://env.uwaterloo.ca/u/aminano/kml/etsl_transport_2085.kmz'
	});
	
	
	road_etsl_2100 = new google.maps.KmlLayer({
		suppressInfoWindows: true, 
		preserveViewport: true, 
		url: 'http://env.uwaterloo.ca/u/aminano/kml/etsl_transport_2100.kmz'
	});
	
	//Define location of all slr events

	
	road_slr_2025 = new google.maps.KmlLayer({
		suppressInfoWindows: true, 
		preserveViewport: true, 
		url: 'http://env.uwaterloo.ca/u/aminano/kml/slr_transport_2025.kmz'
	});

	
	road_slr_2055 = new google.maps.KmlLayer({
		suppressInfoWindows: true, 
		preserveViewport: true, 
		url: 'http://env.uwaterloo.ca/u/aminano/kml/slr_transport_2055.kmz'
	});

	
	road_slr_2085 = new google.maps.KmlLayer({
		suppressInfoWindows: true, 
		preserveViewport: true, 
		url: 'http://env.uwaterloo.ca/u/aminano/kml/slr_transport_2085.kmz'
	});

	
	road_slr_2100 = new google.maps.KmlLayer({
		suppressInfoWindows: true, 
		preserveViewport: true, 
		url: 'http://env.uwaterloo.ca/u/aminano/kml/slr_transport_2100.kmz'
	});
	
	//Define location of all extreme events

	
	road_pubwl_2025 = new google.maps.KmlLayer({
		suppressInfoWindows: true, 
		preserveViewport: true, 
		url: 'http://strauss.uwaterloo.ca/aminano/adaptns/kml/all_transport_pubwl_2025.kml'
	});

	
	road_pubwl_2055 = new google.maps.KmlLayer({
		suppressInfoWindows: true, 
		preserveViewport: true, 
		url: 'http://strauss.uwaterloo.ca/aminano/adaptns/kml/all_transport_pubwl_2055.kml'
	});

	
	road_pubwl_2085 = new google.maps.KmlLayer({
		suppressInfoWindows: true, 
		preserveViewport: true, 
		url: 'http://strauss.uwaterloo.ca/aminano/adaptns/kml/all_transport_pubwl_2085.kml'
	});

	
	road_pubwl_2100 = new google.maps.KmlLayer({
		suppressInfoWindows: true, 
		preserveViewport: true, 
		url: 'http://strauss.uwaterloo.ca/aminano/adaptns/kml/all_transport_pubwl_2100.kml'
	});
	
	//Define road layers with all symbologies
	
	road_all_2000 = new google.maps.KmlLayer({
		suppressInfoWindows: true, 
		preserveViewport: true, 
		url: 'http://env.uwaterloo.ca/u/aminano/kml/all_transport_2000.kmz'
	});
	
	
	road_all_2025 = new google.maps.KmlLayer({
		suppressInfoWindows: true, 
		preserveViewport: true, 
		url: 'http://env.uwaterloo.ca/u/aminano/kml/all_transport_2025.kmz'
	});
	
	road_all_2055 = new google.maps.KmlLayer({
		suppressInfoWindows: true, 
		preserveViewport: true, 
		url: 'http://env.uwaterloo.ca/u/aminano/kml/all_transport_2055.kmz'
	});

	road_all_2085 = new google.maps.KmlLayer({
		suppressInfoWindows: true, 
		preserveViewport: true, 
		url: 'http://env.uwaterloo.ca/u/aminano/kml/all_transport_2085.kmz'
	});	
	
	road_all_2100 = new google.maps.KmlLayer({
		suppressInfoWindows: true, 
		preserveViewport: true, 
		url: 'http://env.uwaterloo.ca/u/aminano/kml/all_transport_2100.kmz'
	});
	
//Defining overlay map functions 
function etsl_2000() {
	map.overlayMapTypes.clear();
	map.overlayMapTypes.insertAt(0, birchtown_etsl_2000);
	map.overlayMapTypes.insertAt(0, clyde_river_etsl_2000);
	map.overlayMapTypes.insertAt(0, gunning_cove_etsl_2000);
	map.overlayMapTypes.insertAt(0, jordan_falls_etsl_2000);
	map.overlayMapTypes.insertAt(0, louis_head_etsl_2000);
	map.overlayMapTypes.insertAt(0, sable_river_etsl_2000);
	map.overlayMapTypes.insertAt(0, sandy_point_etsl_2000);
	map.overlayMapTypes.insertAt(0, lockeport_etsl_2000);
	map.overlayMapTypes.insertAt(0, shelburne_etsl_2000);
	
	road_slr_2025.setMap(null);
	road_slr_2055.setMap(null);
	road_slr_2085.setMap(null);
	road_slr_2100.setMap(null);
	
	road_etsl_2025.setMap(null);
	road_etsl_2055.setMap(null);
	road_etsl_2085.setMap(null);
	road_etsl_2100.setMap(null);
	
	//ALL
	road_all_2000.setMap(map);
	road_all_2025.setMap(null);
	road_all_2055.setMap(null);
	road_all_2085.setMap(null);
	road_all_2100.setMap(null);
}

function etsl_2025() {
	map.overlayMapTypes.clear();
	//map.overlayMapTypes.insertAt(0, birchtown_slr_2025);
	//map.overlayMapTypes.insertAt(0, clyde_river_slr_2025);
	//map.overlayMapTypes.insertAt(0, gunning_cove_slr_2025);
	//map.overlayMapTypes.insertAt(0, jordan_falls_slr_2025);
	//map.overlayMapTypes.insertAt(0, louis_head_slr_2025);
	//map.overlayMapTypes.insertAt(0, sable_river_slr_2025);
	//map.overlayMapTypes.insertAt(0, sandy_point_slr_2025);
	//map.overlayMapTypes.insertAt(0, lockeport_slr_2025);
	//map.overlayMapTypes.insertAt(0, shelburne_slr_2025);
	
	
	map.overlayMapTypes.insertAt(0, birchtown_etsl_2025);
	map.overlayMapTypes.insertAt(0, clyde_river_etsl_2025);
	map.overlayMapTypes.insertAt(0, gunning_cove_etsl_2025);
	map.overlayMapTypes.insertAt(0, jordan_falls_etsl_2025);
	map.overlayMapTypes.insertAt(0, louis_head_etsl_2025);
	map.overlayMapTypes.insertAt(0, sable_river_etsl_2025);
	map.overlayMapTypes.insertAt(0, sandy_point_etsl_2025);
	map.overlayMapTypes.insertAt(0, lockeport_etsl_2025);
	map.overlayMapTypes.insertAt(0, shelburne_etsl_2025);
	
	//map.overlayMapTypes.insertAt(0, birchtown_pubwl_2025);
	//map.overlayMapTypes.insertAt(0, clyde_river_pubwl_2025);
	//map.overlayMapTypes.insertAt(0, gunning_cove_pubwl_2025);
	//map.overlayMapTypes.insertAt(0, jordan_falls_pubwl_2025);
	//map.overlayMapTypes.insertAt(0, louis_head_pubwl_2025);
	//map.overlayMapTypes.insertAt(0, sable_river_pubwl_2025);
	//map.overlayMapTypes.insertAt(0, sandy_point_pubwl_2025);
	//map.overlayMapTypes.insertAt(0, lockeport_pubwl_2025);
	//map.overlayMapTypes.insertAt(0, shelburne_pubwl_2025);
	
	places_of_concern.setMap(null);
	
	//SLR Roads 
	road_slr_2025.setMap(null);
	road_slr_2055.setMap(null);
	road_slr_2085.setMap(null);
	road_slr_2100.setMap(null);
	
	//ETSL Roads
	road_etsl_2025.setMap(map);
	road_etsl_2055.setMap(null);
	road_etsl_2085.setMap(null);
	road_etsl_2100.setMap(null);
	
	//ALL
	road_all_2000.setMap(null);
	road_all_2025.setMap(null);
	road_all_2055.setMap(null);
	road_all_2085.setMap(null);
	road_all_2100.setMap(null);
	
}

function etsl_2055() {
	map.overlayMapTypes.clear();
	
	//map.overlayMapTypes.insertAt(0, birchtown_slr_2055);
	//map.overlayMapTypes.insertAt(0, clyde_river_slr_2055);
	//map.overlayMapTypes.insertAt(0, gunning_cove_slr_2055);
	//map.overlayMapTypes.insertAt(0, jordan_falls_slr_2055);
	//map.overlayMapTypes.insertAt(0, louis_head_slr_2055);
	//map.overlayMapTypes.insertAt(0, sable_river_slr_2055);
	//map.overlayMapTypes.insertAt(0, sandy_point_slr_2055);
	//map.overlayMapTypes.insertAt(0, lockeport_slr_2055);
	//map.overlayMapTypes.insertAt(0, shelburne_slr_2055);
	
	map.overlayMapTypes.insertAt(0, birchtown_etsl_2055);
	map.overlayMapTypes.insertAt(0, clyde_river_etsl_2055);
	map.overlayMapTypes.insertAt(0, gunning_cove_etsl_2055);
	map.overlayMapTypes.insertAt(0, jordan_falls_etsl_2055);
	map.overlayMapTypes.insertAt(0, louis_head_etsl_2055);
	map.overlayMapTypes.insertAt(0, sable_river_etsl_2055);
	map.overlayMapTypes.insertAt(0, sandy_point_etsl_2055);
	map.overlayMapTypes.insertAt(0, lockeport_etsl_2055);
	map.overlayMapTypes.insertAt(0, shelburne_etsl_2055);
	
	//map.overlayMapTypes.insertAt(0, birchtown_pubwl_2055);
	//map.overlayMapTypes.insertAt(0, clyde_river_pubwl_2055);
	//map.overlayMapTypes.insertAt(0, gunning_cove_pubwl_2055);
	//map.overlayMapTypes.insertAt(0, jordan_falls_pubwl_2055);
	//map.overlayMapTypes.insertAt(0, louis_head_pubwl_2055);
	//map.overlayMapTypes.insertAt(0, sable_river_pubwl_2055);
	//map.overlayMapTypes.insertAt(0, sandy_point_pubwl_2055);
	//map.overlayMapTypes.insertAt(0, lockeport_pubwl_2055);
	//map.overlayMapTypes.insertAt(0, shelburne_pubwl_2055);
	
	places_of_concern.setMap(null);
	
	road_slr_2025.setMap(null);
	road_slr_2055.setMap(null);
	road_slr_2085.setMap(null);
	road_slr_2100.setMap(null);
	
	road_etsl_2025.setMap(null);
	road_etsl_2055.setMap(map);
	road_etsl_2085.setMap(null);
	road_etsl_2100.setMap(null);
	
	//ALL
	road_all_2000.setMap(null);
	road_all_2025.setMap(null);
	road_all_2055.setMap(null);
	road_all_2085.setMap(null);
	road_all_2100.setMap(null);
}

function etsl_2085() {
	map.overlayMapTypes.clear();
	
	//map.overlayMapTypes.insertAt(0, birchtown_slr_2085);
	//map.overlayMapTypes.insertAt(0, clyde_river_slr_2085);
	//map.overlayMapTypes.insertAt(0, gunning_cove_slr_2085);
	//map.overlayMapTypes.insertAt(0, jordan_falls_slr_2085);
	//map.overlayMapTypes.insertAt(0, louis_head_slr_2085);
	//map.overlayMapTypes.insertAt(0, sable_river_slr_2085);
	//map.overlayMapTypes.insertAt(0, sandy_point_slr_2085);
	//map.overlayMapTypes.insertAt(0, lockeport_slr_2085);
	//map.overlayMapTypes.insertAt(0, shelburne_slr_2085);
	
	map.overlayMapTypes.insertAt(0, birchtown_etsl_2085);
	map.overlayMapTypes.insertAt(0, clyde_river_etsl_2085);
	map.overlayMapTypes.insertAt(0, gunning_cove_etsl_2085);
	map.overlayMapTypes.insertAt(0, jordan_falls_etsl_2085);
	map.overlayMapTypes.insertAt(0, louis_head_etsl_2085);
	map.overlayMapTypes.insertAt(0, sable_river_etsl_2085);
	map.overlayMapTypes.insertAt(0, sandy_point_etsl_2085);
	map.overlayMapTypes.insertAt(0, lockeport_etsl_2085);
	map.overlayMapTypes.insertAt(0, shelburne_etsl_2085);
	
	//map.overlayMapTypes.insertAt(0, birchtown_pubwl_2085);
	//map.overlayMapTypes.insertAt(0, clyde_river_pubwl_2085);
	//map.overlayMapTypes.insertAt(0, gunning_cove_pubwl_2085);
	//map.overlayMapTypes.insertAt(0, jordan_falls_pubwl_2085);
	//map.overlayMapTypes.insertAt(0, louis_head_pubwl_2085);
	//map.overlayMapTypes.insertAt(0, sable_river_pubwl_2085);
	//map.overlayMapTypes.insertAt(0, sandy_point_pubwl_2085);
	//map.overlayMapTypes.insertAt(0, lockeport_pubwl_2085);
	//map.overlayMapTypes.insertAt(0, shelburne_pubwl_2085);
	
	places_of_concern.setMap(null);
	
	road_slr_2025.setMap(null);
	road_slr_2055.setMap(null);
	road_slr_2085.setMap(null);
	road_slr_2100.setMap(null);
	
	road_etsl_2025.setMap(null);
	road_etsl_2055.setMap(null);
	road_etsl_2085.setMap(map);
	road_etsl_2100.setMap(null);
	
	//ALL
	road_all_2000.setMap(null);
	road_all_2025.setMap(null);
	road_all_2055.setMap(null);
	road_all_2085.setMap(null);
	road_all_2100.setMap(null);
	
}

function etsl_2100() {
	map.overlayMapTypes.clear();
	
	//map.overlayMapTypes.insertAt(0, birchtown_slr_2100);
	//map.overlayMapTypes.insertAt(0, clyde_river_slr_2100);
	//map.overlayMapTypes.insertAt(0, gunning_cove_slr_2100);
	//map.overlayMapTypes.insertAt(0, jordan_falls_slr_2100);
	//map.overlayMapTypes.insertAt(0, louis_head_slr_2100);
	//map.overlayMapTypes.insertAt(0, sable_river_slr_2100);
	//map.overlayMapTypes.insertAt(0, sandy_point_slr_2100);
	//map.overlayMapTypes.insertAt(0, lockeport_slr_2100);
	//map.overlayMapTypes.insertAt(0, shelburne_slr_2100);
	
	map.overlayMapTypes.insertAt(0, birchtown_etsl_2100);
	map.overlayMapTypes.insertAt(0, clyde_river_etsl_2100);
	map.overlayMapTypes.insertAt(0, gunning_cove_etsl_2100);
	map.overlayMapTypes.insertAt(0, jordan_falls_etsl_2100);
	map.overlayMapTypes.insertAt(0, louis_head_etsl_2100);
	map.overlayMapTypes.insertAt(0, sable_river_etsl_2100);
	map.overlayMapTypes.insertAt(0, sandy_point_etsl_2100);
	map.overlayMapTypes.insertAt(0, lockeport_etsl_2100);
	map.overlayMapTypes.insertAt(0, shelburne_etsl_2100);
	
	//map.overlayMapTypes.insertAt(0, birchtown_pubwl_2100);
	//map.overlayMapTypes.insertAt(0, clyde_river_pubwl_2100);
	//map.overlayMapTypes.insertAt(0, gunning_cove_pubwl_2100);
	//map.overlayMapTypes.insertAt(0, jordan_falls_pubwl_2100);
	//map.overlayMapTypes.insertAt(0, louis_head_pubwl_2100);
	//map.overlayMapTypes.insertAt(0, sable_river_pubwl_2100);
	//map.overlayMapTypes.insertAt(0, sandy_point_pubwl_2100);
	//map.overlayMapTypes.insertAt(0, lockeport_pubwl_2100);
	//map.overlayMapTypes.insertAt(0, shelburne_pubwl_2100);
	
	places_of_concern.setMap(null);
	
	road_slr_2025.setMap(null);
	road_slr_2055.setMap(null);
	road_slr_2085.setMap(null);
	road_slr_2100.setMap(null);
	
	road_etsl_2025.setMap(null);
	road_etsl_2055.setMap(null);
	road_etsl_2085.setMap(null);
	road_etsl_2100.setMap(map);
	
	//ALL
	road_all_2000.setMap(null);
	road_all_2025.setMap(null);
	road_all_2055.setMap(null);
	road_all_2085.setMap(null);
	road_all_2100.setMap(null);
}

function slr_2025(){
	map.overlayMapTypes.clear();
	
	//ALL
	//map.overlayMapTypes.insertAt(0, birchtown_all_2025);
	//map.overlayMapTypes.insertAt(0, clyde_river_all_2025);
	//map.overlayMapTypes.insertAt(0, gunning_cove_all_2025);
	//map.overlayMapTypes.insertAt(0, jordan_falls_all_2025);
	//map.overlayMapTypes.insertAt(0, louis_head_all_2025);
	//map.overlayMapTypes.insertAt(0, sable_river_all_2025);
	//map.overlayMapTypes.insertAt(0, sandy_point_all_2025);
	//map.overlayMapTypes.insertAt(0, lockeport_all_2025);
	//map.overlayMapTypes.insertAt(0, shelburne_all_2025);
	
	//SLR
	map.overlayMapTypes.insertAt(0, birchtown_slr_2025);
	map.overlayMapTypes.insertAt(0, clyde_river_slr_2025);
	map.overlayMapTypes.insertAt(0, gunning_cove_slr_2025);
	map.overlayMapTypes.insertAt(0, jordan_falls_slr_2025);
	map.overlayMapTypes.insertAt(0, louis_head_slr_2025);
	map.overlayMapTypes.insertAt(0, sable_river_slr_2025);
	map.overlayMapTypes.insertAt(0, sandy_point_slr_2025);
	map.overlayMapTypes.insertAt(0, lockeport_slr_2025);
	map.overlayMapTypes.insertAt(0, shelburne_slr_2025);
	
	//ETSL
	
	//map.overlayMapTypes.insertAt(0, birchtown_etsl_2025);
	//map.overlayMapTypes.insertAt(0, clyde_river_etsl_2025);
	//map.overlayMapTypes.insertAt(0, gunning_cove_etsl_2025);
	//map.overlayMapTypes.insertAt(0, jordan_falls_etsl_2025);
	//map.overlayMapTypes.insertAt(0, louis_head_etsl_2025);
	//map.overlayMapTypes.insertAt(0, sable_river_etsl_2025);
	//map.overlayMapTypes.insertAt(0, sandy_point_etsl_2025);
	//map.overlayMapTypes.insertAt(0, lockeport_etsl_2025);
	//map.overlayMapTypes.insertAt(0, shelburne_etsl_2025);
	
	places_of_concern.setMap(null);
	
	road_slr_2025.setMap(map);
	road_slr_2055.setMap(null);
	road_slr_2085.setMap(null);
	road_slr_2100.setMap(null);
	
	road_etsl_2025.setMap(null);
	road_etsl_2055.setMap(null);
	road_etsl_2085.setMap(null);
	road_etsl_2100.setMap(null);
	
	//ALL
	road_all_2000.setMap(null);
	road_all_2025.setMap(null);
	road_all_2055.setMap(null);
	road_all_2085.setMap(null);
	road_all_2100.setMap(null);
}

function slr_2055(){
	map.overlayMapTypes.clear();
	
	//ALL
	//map.overlayMapTypes.insertAt(0, birchtown_all_2055);
	//map.overlayMapTypes.insertAt(0, clyde_river_all_2055);
	//map.overlayMapTypes.insertAt(0, gunning_cove_all_2055);
	//map.overlayMapTypes.insertAt(0, jordan_falls_all_2055);
	//map.overlayMapTypes.insertAt(0, louis_head_all_2055);
	//map.overlayMapTypes.insertAt(0, sable_river_all_2055);
	//map.overlayMapTypes.insertAt(0, sandy_point_all_2055);
	//map.overlayMapTypes.insertAt(0, lockeport_all_2055);
	//map.overlayMapTypes.insertAt(0, shelburne_all_2055);
	
	//SLR
	map.overlayMapTypes.insertAt(0, birchtown_slr_2055);
	map.overlayMapTypes.insertAt(0, clyde_river_slr_2055);
	map.overlayMapTypes.insertAt(0, gunning_cove_slr_2055);
	map.overlayMapTypes.insertAt(0, jordan_falls_slr_2055);
	map.overlayMapTypes.insertAt(0, louis_head_slr_2055);
	map.overlayMapTypes.insertAt(0, sable_river_slr_2055);
	map.overlayMapTypes.insertAt(0, sandy_point_slr_2055);
	map.overlayMapTypes.insertAt(0, lockeport_slr_2055);
	map.overlayMapTypes.insertAt(0, shelburne_slr_2055);
	
	//ETSL
	//map.overlayMapTypes.insertAt(0, birchtown_etsl_2055);
	//map.overlayMapTypes.insertAt(0, clyde_river_etsl_2055);
	//map.overlayMapTypes.insertAt(0, gunning_cove_etsl_2055);
	//map.overlayMapTypes.insertAt(0, jordan_falls_etsl_2055);
	//map.overlayMapTypes.insertAt(0, louis_head_etsl_2055);
	//map.overlayMapTypes.insertAt(0, sable_river_etsl_2055);
	//map.overlayMapTypes.insertAt(0, sandy_point_etsl_2055);
	//map.overlayMapTypes.insertAt(0, lockeport_etsl_2055);
	//map.overlayMapTypes.insertAt(0, shelburne_etsl_2055);
	
	places_of_concern.setMap(null);
	
	road_slr_2025.setMap(null);
	road_slr_2055.setMap(map);
	road_slr_2085.setMap(null);
	road_slr_2100.setMap(null);
	
	road_etsl_2025.setMap(null);
	road_etsl_2055.setMap(null);
	road_etsl_2085.setMap(null);
	road_etsl_2100.setMap(null);
	
	//ALL
	road_all_2000.setMap(null);
	road_all_2025.setMap(null);
	road_all_2055.setMap(null);
	road_all_2085.setMap(null);
	road_all_2100.setMap(null);
}

function slr_2085(){
	map.overlayMapTypes.clear();
	
	//ALL
	//map.overlayMapTypes.insertAt(0, birchtown_all_2085);
	//map.overlayMapTypes.insertAt(0, clyde_river_all_2085);
	//map.overlayMapTypes.insertAt(0, gunning_cove_all_2085);
	//map.overlayMapTypes.insertAt(0, jordan_falls_all_2085);
	//map.overlayMapTypes.insertAt(0, louis_head_all_2085);
	//map.overlayMapTypes.insertAt(0, sable_river_all_2085);
	//map.overlayMapTypes.insertAt(0, sandy_point_all_2085);
	//map.overlayMapTypes.insertAt(0, lockeport_all_2085);
	//map.overlayMapTypes.insertAt(0, shelburne_all_2085);
	
	//SLR
	map.overlayMapTypes.insertAt(0, birchtown_slr_2085);
	map.overlayMapTypes.insertAt(0, clyde_river_slr_2085);
	map.overlayMapTypes.insertAt(0, gunning_cove_slr_2085);
	map.overlayMapTypes.insertAt(0, jordan_falls_slr_2085);
	map.overlayMapTypes.insertAt(0, louis_head_slr_2085);
	map.overlayMapTypes.insertAt(0, sable_river_slr_2085);
	map.overlayMapTypes.insertAt(0, sandy_point_slr_2085);
	map.overlayMapTypes.insertAt(0, lockeport_slr_2085);
	map.overlayMapTypes.insertAt(0, shelburne_slr_2085);
	
	//ETSL
	//map.overlayMapTypes.insertAt(0, birchtown_etsl_2085);
	//map.overlayMapTypes.insertAt(0, clyde_river_etsl_2085);
	//map.overlayMapTypes.insertAt(0, gunning_cove_etsl_2085);
	//map.overlayMapTypes.insertAt(0, jordan_falls_etsl_2085);
	//map.overlayMapTypes.insertAt(0, louis_head_etsl_2085);
	//map.overlayMapTypes.insertAt(0, sable_river_etsl_2085);
	//map.overlayMapTypes.insertAt(0, sandy_point_etsl_2085);
	//map.overlayMapTypes.insertAt(0, lockeport_etsl_2085);
	//map.overlayMapTypes.insertAt(0, shelburne_etsl_2085);
	
	places_of_concern.setMap(null);
	
	road_slr_2025.setMap(null);
	road_slr_2055.setMap(null);
	road_slr_2085.setMap(map);
	road_slr_2100.setMap(null);
	
	road_etsl_2025.setMap(null);
	road_etsl_2055.setMap(null);
	road_etsl_2085.setMap(null);
	road_etsl_2100.setMap(null);
	
	//ALL
	road_all_2000.setMap(null);
	road_all_2025.setMap(null);
	road_all_2055.setMap(null);
	road_all_2085.setMap(null);
	road_all_2100.setMap(null);
}

function slr_2100(){
	map.overlayMapTypes.clear();
	
	//ALL
	//map.overlayMapTypes.insertAt(0, birchtown_all_2100);
	//map.overlayMapTypes.insertAt(0, clyde_river_all_2100);
	//map.overlayMapTypes.insertAt(0, gunning_cove_all_2100);
	//map.overlayMapTypes.insertAt(0, jordan_falls_all_2100);
	//map.overlayMapTypes.insertAt(0, louis_head_all_2100);
	//map.overlayMapTypes.insertAt(0, sable_river_all_2100);
	//map.overlayMapTypes.insertAt(0, sandy_point_all_2100);
	//map.overlayMapTypes.insertAt(0, lockeport_all_2100);
	//map.overlayMapTypes.insertAt(0, shelburne_all_2100);
	
	//SLR
	map.overlayMapTypes.insertAt(0, birchtown_slr_2100);
	map.overlayMapTypes.insertAt(0, clyde_river_slr_2100);
	map.overlayMapTypes.insertAt(0, gunning_cove_slr_2100);
	map.overlayMapTypes.insertAt(0, jordan_falls_slr_2100);
	map.overlayMapTypes.insertAt(0, louis_head_slr_2100);
	map.overlayMapTypes.insertAt(0, sable_river_slr_2100);
	map.overlayMapTypes.insertAt(0, sandy_point_slr_2100);
	map.overlayMapTypes.insertAt(0, lockeport_slr_2100);
	map.overlayMapTypes.insertAt(0, shelburne_slr_2100);
	
	//ETSL
	//map.overlayMapTypes.insertAt(0, birchtown_etsl_2100);
	//map.overlayMapTypes.insertAt(0, clyde_river_etsl_2100);
	//map.overlayMapTypes.insertAt(0, gunning_cove_etsl_2100);
	//map.overlayMapTypes.insertAt(0, jordan_falls_etsl_2100);
	//map.overlayMapTypes.insertAt(0, louis_head_etsl_2100);
	//map.overlayMapTypes.insertAt(0, sable_river_etsl_2100);
	//map.overlayMapTypes.insertAt(0, sandy_point_etsl_2100);
	//map.overlayMapTypes.insertAt(0, lockeport_etsl_2100);
	//map.overlayMapTypes.insertAt(0, shelburne_etsl_2100);
	
	places_of_concern.setMap(null);
	
	road_slr_2025.setMap(null);
	road_slr_2055.setMap(null);
	road_slr_2085.setMap(null);
	road_slr_2100.setMap(map);
	
	road_etsl_2025.setMap(null);
	road_etsl_2055.setMap(null);
	road_etsl_2085.setMap(null);
	road_etsl_2100.setMap(null);
	
	//ALL
	road_all_2000.setMap(null);
	road_all_2025.setMap(null);
	road_all_2055.setMap(null);
	road_all_2085.setMap(null);
	road_all_2100.setMap(null);
	
}


function all_2025(){
	map.overlayMapTypes.clear();
	
	//ALL
	map.overlayMapTypes.insertAt(0, birchtown_all_2025);
	map.overlayMapTypes.insertAt(0, clyde_river_all_2025);
	map.overlayMapTypes.insertAt(0, gunning_cove_all_2025);
	map.overlayMapTypes.insertAt(0, jordan_falls_all_2025);
	map.overlayMapTypes.insertAt(0, louis_head_all_2025);
	map.overlayMapTypes.insertAt(0, sable_river_all_2025);
	map.overlayMapTypes.insertAt(0, sandy_point_all_2025);
	map.overlayMapTypes.insertAt(0, lockeport_all_2025);
	map.overlayMapTypes.insertAt(0, shelburne_all_2025);
	
	//SLR
	//map.overlayMapTypes.insertAt(0, birchtown_slr_2025);
	//map.overlayMapTypes.insertAt(0, clyde_river_slr_2025);
	//map.overlayMapTypes.insertAt(0, gunning_cove_slr_2025);
	//map.overlayMapTypes.insertAt(0, jordan_falls_slr_2025);
	//map.overlayMapTypes.insertAt(0, louis_head_slr_2025);
	//map.overlayMapTypes.insertAt(0, sable_river_slr_2025);
	//map.overlayMapTypes.insertAt(0, sandy_point_slr_2025);
	//map.overlayMapTypes.insertAt(0, lockeport_slr_2025);
	//map.overlayMapTypes.insertAt(0, shelburne_slr_2025);
	
	//ETSL
	
	//map.overlayMapTypes.insertAt(0, birchtown_etsl_2025);
	//map.overlayMapTypes.insertAt(0, clyde_river_etsl_2025);
	//map.overlayMapTypes.insertAt(0, gunning_cove_etsl_2025);
	//map.overlayMapTypes.insertAt(0, jordan_falls_etsl_2025);
	//map.overlayMapTypes.insertAt(0, louis_head_etsl_2025);
	//map.overlayMapTypes.insertAt(0, sable_river_etsl_2025);
	//map.overlayMapTypes.insertAt(0, sandy_point_etsl_2025);
	//map.overlayMapTypes.insertAt(0, lockeport_etsl_2025);
	//map.overlayMapTypes.insertAt(0, shelburne_etsl_2025);
	
	places_of_concern.setMap(null);
	
	//SLR
	road_slr_2025.setMap(null);
	road_slr_2055.setMap(null);
	road_slr_2085.setMap(null);
	road_slr_2100.setMap(null);
	
	//ETSL
	road_etsl_2025.setMap(null);
	road_etsl_2055.setMap(null);
	road_etsl_2085.setMap(null);
	road_etsl_2100.setMap(null);
	
	//ALL
	road_all_2000.setMap(null);
	road_all_2025.setMap(map);
	road_all_2055.setMap(null);
	road_all_2085.setMap(null);
	road_all_2100.setMap(null);
	
}

function all_2055(){
	map.overlayMapTypes.clear();
	
	//ALL
	map.overlayMapTypes.insertAt(0, birchtown_all_2055);
	map.overlayMapTypes.insertAt(0, clyde_river_all_2055);
	map.overlayMapTypes.insertAt(0, gunning_cove_all_2055);
	map.overlayMapTypes.insertAt(0, jordan_falls_all_2055);
	map.overlayMapTypes.insertAt(0, louis_head_all_2055);
	map.overlayMapTypes.insertAt(0, sable_river_all_2055);
	map.overlayMapTypes.insertAt(0, sandy_point_all_2055);
	map.overlayMapTypes.insertAt(0, lockeport_all_2055);
	map.overlayMapTypes.insertAt(0, shelburne_all_2055);
	
	//SLR
	//map.overlayMapTypes.insertAt(0, birchtown_slr_2055);
	//map.overlayMapTypes.insertAt(0, clyde_river_slr_2055);
	//map.overlayMapTypes.insertAt(0, gunning_cove_slr_2055);
	//map.overlayMapTypes.insertAt(0, jordan_falls_slr_2055);
	//map.overlayMapTypes.insertAt(0, louis_head_slr_2055);
	//map.overlayMapTypes.insertAt(0, sable_river_slr_2055);
	//map.overlayMapTypes.insertAt(0, sandy_point_slr_2055);
	//map.overlayMapTypes.insertAt(0, lockeport_slr_2055);
	//map.overlayMapTypes.insertAt(0, shelburne_slr_2055);
	
	//ETSL
	//map.overlayMapTypes.insertAt(0, birchtown_etsl_2055);
	//map.overlayMapTypes.insertAt(0, clyde_river_etsl_2055);
	//map.overlayMapTypes.insertAt(0, gunning_cove_etsl_2055);
	//map.overlayMapTypes.insertAt(0, jordan_falls_etsl_2055);
	//map.overlayMapTypes.insertAt(0, louis_head_etsl_2055);
	//map.overlayMapTypes.insertAt(0, sable_river_etsl_2055);
	//map.overlayMapTypes.insertAt(0, sandy_point_etsl_2055);
	//map.overlayMapTypes.insertAt(0, lockeport_etsl_2055);
	//map.overlayMapTypes.insertAt(0, shelburne_etsl_2055);
	
	places_of_concern.setMap(null);
	
	//SLR
	road_slr_2025.setMap(null);
	road_slr_2055.setMap(null);
	road_slr_2085.setMap(null);
	road_slr_2100.setMap(null);
	
	//ETSL
	road_etsl_2025.setMap(null);
	road_etsl_2055.setMap(null);
	road_etsl_2085.setMap(null);
	road_etsl_2100.setMap(null);
	
	//ALL
	road_all_2000.setMap(null);
	road_all_2025.setMap(null);
	road_all_2055.setMap(map);
	road_all_2085.setMap(null);
	road_all_2100.setMap(null);
}

function all_2085(){
	map.overlayMapTypes.clear();
	
	//ALL
	map.overlayMapTypes.insertAt(0, birchtown_all_2085);
	map.overlayMapTypes.insertAt(0, clyde_river_all_2085);
	map.overlayMapTypes.insertAt(0, gunning_cove_all_2085);
	map.overlayMapTypes.insertAt(0, jordan_falls_all_2085);
	map.overlayMapTypes.insertAt(0, louis_head_all_2085);
	map.overlayMapTypes.insertAt(0, sable_river_all_2085);
	map.overlayMapTypes.insertAt(0, sandy_point_all_2085);
	map.overlayMapTypes.insertAt(0, lockeport_all_2085);
	map.overlayMapTypes.insertAt(0, shelburne_all_2085);
	
	//SLR
	//map.overlayMapTypes.insertAt(0, birchtown_slr_2085);
	//map.overlayMapTypes.insertAt(0, clyde_river_slr_2085);
	//map.overlayMapTypes.insertAt(0, gunning_cove_slr_2085);
	//map.overlayMapTypes.insertAt(0, jordan_falls_slr_2085);
	//map.overlayMapTypes.insertAt(0, louis_head_slr_2085);
	//map.overlayMapTypes.insertAt(0, sable_river_slr_2085);
	//map.overlayMapTypes.insertAt(0, sandy_point_slr_2085);
	//map.overlayMapTypes.insertAt(0, lockeport_slr_2085);
	//map.overlayMapTypes.insertAt(0, shelburne_slr_2085);
	
	//ETSL
	//map.overlayMapTypes.insertAt(0, birchtown_etsl_2085);
	//map.overlayMapTypes.insertAt(0, clyde_river_etsl_2085);
	//map.overlayMapTypes.insertAt(0, gunning_cove_etsl_2085);
	//map.overlayMapTypes.insertAt(0, jordan_falls_etsl_2085);
	//map.overlayMapTypes.insertAt(0, louis_head_etsl_2085);
	//map.overlayMapTypes.insertAt(0, sable_river_etsl_2085);
	//map.overlayMapTypes.insertAt(0, sandy_point_etsl_2085);
	//map.overlayMapTypes.insertAt(0, lockeport_etsl_2085);
	//map.overlayMapTypes.insertAt(0, shelburne_etsl_2085);
	
	places_of_concern.setMap(null);
	
	//SLR
	road_slr_2025.setMap(null);
	road_slr_2055.setMap(null);
	road_slr_2085.setMap(null);
	road_slr_2100.setMap(null);
	
	//ETSL
	road_etsl_2025.setMap(null);
	road_etsl_2055.setMap(null);
	road_etsl_2085.setMap(null);
	road_etsl_2100.setMap(null);
	
	//ALL
	road_all_2000.setMap(null);
	road_all_2025.setMap(null);
	road_all_2055.setMap(null);
	road_all_2085.setMap(map);
	road_all_2100.setMap(null);
}

function all_2100(){
	map.overlayMapTypes.clear();
	
	//ALL
	map.overlayMapTypes.insertAt(0, birchtown_all_2100);
	map.overlayMapTypes.insertAt(0, clyde_river_all_2100);
	map.overlayMapTypes.insertAt(0, gunning_cove_all_2100);
	map.overlayMapTypes.insertAt(0, jordan_falls_all_2100);
	map.overlayMapTypes.insertAt(0, louis_head_all_2100);
	map.overlayMapTypes.insertAt(0, sable_river_all_2100);
	map.overlayMapTypes.insertAt(0, sandy_point_all_2100);
	map.overlayMapTypes.insertAt(0, lockeport_all_2100);
	map.overlayMapTypes.insertAt(0, shelburne_all_2100);
	
	//SLR
	//map.overlayMapTypes.insertAt(0, birchtown_slr_2100);
	//map.overlayMapTypes.insertAt(0, clyde_river_slr_2100);
	//map.overlayMapTypes.insertAt(0, gunning_cove_slr_2100);
	//map.overlayMapTypes.insertAt(0, jordan_falls_slr_2100);
	//map.overlayMapTypes.insertAt(0, louis_head_slr_2100);
	//map.overlayMapTypes.insertAt(0, sable_river_slr_2100);
	//map.overlayMapTypes.insertAt(0, sandy_point_slr_2100);
	//map.overlayMapTypes.insertAt(0, lockeport_slr_2100);
	//map.overlayMapTypes.insertAt(0, shelburne_slr_2100);
	
	//ETSL
	//map.overlayMapTypes.insertAt(0, birchtown_etsl_2100);
	//map.overlayMapTypes.insertAt(0, clyde_river_etsl_2100);
	//map.overlayMapTypes.insertAt(0, gunning_cove_etsl_2100);
	//map.overlayMapTypes.insertAt(0, jordan_falls_etsl_2100);
	//map.overlayMapTypes.insertAt(0, louis_head_etsl_2100);
	//map.overlayMapTypes.insertAt(0, sable_river_etsl_2100);
	//map.overlayMapTypes.insertAt(0, sandy_point_etsl_2100);
	//map.overlayMapTypes.insertAt(0, lockeport_etsl_2100);
	//map.overlayMapTypes.insertAt(0, shelburne_etsl_2100);
	
	places_of_concern.setMap(null);
	
	//SLR
	road_slr_2025.setMap(null);
	road_slr_2055.setMap(null);
	road_slr_2085.setMap(null);
	road_slr_2100.setMap(null);
	
	//ETSL
	road_etsl_2025.setMap(null);
	road_etsl_2055.setMap(null);
	road_etsl_2085.setMap(null);
	road_etsl_2100.setMap(null);
	
	//ALL
	road_all_2000.setMap(null);
	road_all_2025.setMap(null);
	road_all_2055.setMap(null);
	road_all_2085.setMap(null);
	road_all_2100.setMap(map);
	
}

function pubwl_2025(){
	map.overlayMapTypes.clear();
	
	//ALL
	map.overlayMapTypes.insertAt(0, birchtown_pubwl_2025);
	map.overlayMapTypes.insertAt(0, clyde_river_pubwl_2025);
	map.overlayMapTypes.insertAt(0, gunning_cove_pubwl_2025);
	map.overlayMapTypes.insertAt(0, jordan_falls_pubwl_2025);
	map.overlayMapTypes.insertAt(0, louis_head_pubwl_2025);
	map.overlayMapTypes.insertAt(0, sable_river_pubwl_2025);
	map.overlayMapTypes.insertAt(0, sandy_point_pubwl_2025);
	map.overlayMapTypes.insertAt(0, lockeport_pubwl_2025);
	map.overlayMapTypes.insertAt(0, shelburne_pubwl_2025);
	
	//SLR
	//map.overlayMapTypes.insertAt(0, birchtown_slr_2025);
	//map.overlayMapTypes.insertAt(0, clyde_river_slr_2025);
	//map.overlayMapTypes.insertAt(0, gunning_cove_slr_2025);
	//map.overlayMapTypes.insertAt(0, jordan_falls_slr_2025);
	//map.overlayMapTypes.insertAt(0, louis_head_slr_2025);
	//map.overlayMapTypes.insertAt(0, sable_river_slr_2025);
	//map.overlayMapTypes.insertAt(0, sandy_point_slr_2025);
	//map.overlayMapTypes.insertAt(0, lockeport_slr_2025);
	//map.overlayMapTypes.insertAt(0, shelburne_slr_2025);
	
	//ETSL
	
	//map.overlayMapTypes.insertAt(0, birchtown_etsl_2025);
	//map.overlayMapTypes.insertAt(0, clyde_river_etsl_2025);
	//map.overlayMapTypes.insertAt(0, gunning_cove_etsl_2025);
	//map.overlayMapTypes.insertAt(0, jordan_falls_etsl_2025);
	//map.overlayMapTypes.insertAt(0, louis_head_etsl_2025);
	//map.overlayMapTypes.insertAt(0, sable_river_etsl_2025);
	//map.overlayMapTypes.insertAt(0, sandy_point_etsl_2025);
	//map.overlayMapTypes.insertAt(0, lockeport_etsl_2025);
	//map.overlayMapTypes.insertAt(0, shelburne_etsl_2025);
	
	places_of_concern.setMap(null);
	
	//SLR
	road_slr_2025.setMap(null);
	road_slr_2055.setMap(null);
	road_slr_2085.setMap(null);
	road_slr_2100.setMap(null);
	
	//ETSL
	road_etsl_2025.setMap(null);
	road_etsl_2055.setMap(null);
	road_etsl_2085.setMap(null);
	road_etsl_2100.setMap(null);
	
	//ALL
	road_all_2000.setMap(null);
	road_all_2025.setMap(map);
	road_all_2055.setMap(null);
	road_all_2085.setMap(null);
	road_all_2100.setMap(null);
	
}

function pubwl_2055(){
	map.overlayMapTypes.clear();
	
	//ALL
	map.overlayMapTypes.insertAt(0, birchtown_pubwl_2055);
	map.overlayMapTypes.insertAt(0, clyde_river_pubwl_2055);
	map.overlayMapTypes.insertAt(0, gunning_cove_pubwl_2055);
	map.overlayMapTypes.insertAt(0, jordan_falls_pubwl_2055);
	map.overlayMapTypes.insertAt(0, louis_head_pubwl_2055);
	map.overlayMapTypes.insertAt(0, sable_river_pubwl_2055);
	map.overlayMapTypes.insertAt(0, sandy_point_pubwl_2055);
	map.overlayMapTypes.insertAt(0, lockeport_pubwl_2055);
	map.overlayMapTypes.insertAt(0, shelburne_pubwl_2055);
	
	//SLR
	//map.overlayMapTypes.insertAt(0, birchtown_slr_2055);
	//map.overlayMapTypes.insertAt(0, clyde_river_slr_2055);
	//map.overlayMapTypes.insertAt(0, gunning_cove_slr_2055);
	//map.overlayMapTypes.insertAt(0, jordan_falls_slr_2055);
	//map.overlayMapTypes.insertAt(0, louis_head_slr_2055);
	//map.overlayMapTypes.insertAt(0, sable_river_slr_2055);
	//map.overlayMapTypes.insertAt(0, sandy_point_slr_2055);
	//map.overlayMapTypes.insertAt(0, lockeport_slr_2055);
	//map.overlayMapTypes.insertAt(0, shelburne_slr_2055);
	
	//ETSL
	//map.overlayMapTypes.insertAt(0, birchtown_etsl_2055);
	//map.overlayMapTypes.insertAt(0, clyde_river_etsl_2055);
	//map.overlayMapTypes.insertAt(0, gunning_cove_etsl_2055);
	//map.overlayMapTypes.insertAt(0, jordan_falls_etsl_2055);
	//map.overlayMapTypes.insertAt(0, louis_head_etsl_2055);
	//map.overlayMapTypes.insertAt(0, sable_river_etsl_2055);
	//map.overlayMapTypes.insertAt(0, sandy_point_etsl_2055);
	//map.overlayMapTypes.insertAt(0, lockeport_etsl_2055);
	//map.overlayMapTypes.insertAt(0, shelburne_etsl_2055);
	
	places_of_concern.setMap(null);
	
	//SLR
	road_slr_2025.setMap(null);
	road_slr_2055.setMap(null);
	road_slr_2085.setMap(null);
	road_slr_2100.setMap(null);
	
	//ETSL
	road_etsl_2025.setMap(null);
	road_etsl_2055.setMap(null);
	road_etsl_2085.setMap(null);
	road_etsl_2100.setMap(null);
	
	//ALL
	road_all_2000.setMap(null);
	road_all_2025.setMap(null);
	road_all_2055.setMap(map);
	road_all_2085.setMap(null);
	road_all_2100.setMap(null);
}

function pubwl_2085(){
	map.overlayMapTypes.clear();
	
	//ALL
	map.overlayMapTypes.insertAt(0, birchtown_pubwl_2085);
	map.overlayMapTypes.insertAt(0, clyde_river_pubwl_2085);
	map.overlayMapTypes.insertAt(0, gunning_cove_pubwl_2085);
	map.overlayMapTypes.insertAt(0, jordan_falls_pubwl_2085);
	map.overlayMapTypes.insertAt(0, louis_head_pubwl_2085);
	map.overlayMapTypes.insertAt(0, sable_river_pubwl_2085);
	map.overlayMapTypes.insertAt(0, sandy_point_pubwl_2085);
	map.overlayMapTypes.insertAt(0, lockeport_pubwl_2085);
	map.overlayMapTypes.insertAt(0, shelburne_pubwl_2085);
	
	//SLR
	//map.overlayMapTypes.insertAt(0, birchtown_slr_2085);
	//map.overlayMapTypes.insertAt(0, clyde_river_slr_2085);
	//map.overlayMapTypes.insertAt(0, gunning_cove_slr_2085);
	//map.overlayMapTypes.insertAt(0, jordan_falls_slr_2085);
	//map.overlayMapTypes.insertAt(0, louis_head_slr_2085);
	//map.overlayMapTypes.insertAt(0, sable_river_slr_2085);
	//map.overlayMapTypes.insertAt(0, sandy_point_slr_2085);
	//map.overlayMapTypes.insertAt(0, lockeport_slr_2085);
	//map.overlayMapTypes.insertAt(0, shelburne_slr_2085);
	
	//ETSL
	//map.overlayMapTypes.insertAt(0, birchtown_etsl_2085);
	//map.overlayMapTypes.insertAt(0, clyde_river_etsl_2085);
	//map.overlayMapTypes.insertAt(0, gunning_cove_etsl_2085);
	//map.overlayMapTypes.insertAt(0, jordan_falls_etsl_2085);
	//map.overlayMapTypes.insertAt(0, louis_head_etsl_2085);
	//map.overlayMapTypes.insertAt(0, sable_river_etsl_2085);
	//map.overlayMapTypes.insertAt(0, sandy_point_etsl_2085);
	//map.overlayMapTypes.insertAt(0, lockeport_etsl_2085);
	//map.overlayMapTypes.insertAt(0, shelburne_etsl_2085);
	
	places_of_concern.setMap(null);
	
	//SLR
	road_slr_2025.setMap(null);
	road_slr_2055.setMap(null);
	road_slr_2085.setMap(null);
	road_slr_2100.setMap(null);
	
	//ETSL
	road_etsl_2025.setMap(null);
	road_etsl_2055.setMap(null);
	road_etsl_2085.setMap(null);
	road_etsl_2100.setMap(null);
	
	//ALL
	road_all_2000.setMap(null);
	road_all_2025.setMap(null);
	road_all_2055.setMap(null);
	road_all_2085.setMap(map);
	road_all_2100.setMap(null);
}

function pubwl_2100(){
	map.overlayMapTypes.clear();
	
	//ALL
	map.overlayMapTypes.insertAt(0, birchtown_pubwl_2100);
	map.overlayMapTypes.insertAt(0, clyde_river_pubwl_2100);
	map.overlayMapTypes.insertAt(0, gunning_cove_pubwl_2100);
	map.overlayMapTypes.insertAt(0, jordan_falls_pubwl_2100);
	map.overlayMapTypes.insertAt(0, louis_head_pubwl_2100);
	map.overlayMapTypes.insertAt(0, sable_river_pubwl_2100);
	map.overlayMapTypes.insertAt(0, sandy_point_pubwl_2100);
	map.overlayMapTypes.insertAt(0, lockeport_pubwl_2100);
	map.overlayMapTypes.insertAt(0, shelburne_pubwl_2100);
	
	//SLR
	//map.overlayMapTypes.insertAt(0, birchtown_slr_2100);
	//map.overlayMapTypes.insertAt(0, clyde_river_slr_2100);
	//map.overlayMapTypes.insertAt(0, gunning_cove_slr_2100);
	//map.overlayMapTypes.insertAt(0, jordan_falls_slr_2100);
	//map.overlayMapTypes.insertAt(0, louis_head_slr_2100);
	//map.overlayMapTypes.insertAt(0, sable_river_slr_2100);
	//map.overlayMapTypes.insertAt(0, sandy_point_slr_2100);
	//map.overlayMapTypes.insertAt(0, lockeport_slr_2100);
	//map.overlayMapTypes.insertAt(0, shelburne_slr_2100);
	
	//ETSL
	//map.overlayMapTypes.insertAt(0, birchtown_etsl_2100);
	//map.overlayMapTypes.insertAt(0, clyde_river_etsl_2100);
	//map.overlayMapTypes.insertAt(0, gunning_cove_etsl_2100);
	//map.overlayMapTypes.insertAt(0, jordan_falls_etsl_2100);
	//map.overlayMapTypes.insertAt(0, louis_head_etsl_2100);
	//map.overlayMapTypes.insertAt(0, sable_river_etsl_2100);
	//map.overlayMapTypes.insertAt(0, sandy_point_etsl_2100);
	//map.overlayMapTypes.insertAt(0, lockeport_etsl_2100);
	//map.overlayMapTypes.insertAt(0, shelburne_etsl_2100);
	
	places_of_concern.setMap(null);
	
	//SLR
	road_slr_2025.setMap(null);
	road_slr_2055.setMap(null);
	road_slr_2085.setMap(null);
	road_slr_2100.setMap(null);
	
	//ETSL
	road_etsl_2025.setMap(null);
	road_etsl_2055.setMap(null);
	road_etsl_2085.setMap(null);
	road_etsl_2100.setMap(null);
	
	//ALL
	road_all_2000.setMap(null);
	road_all_2025.setMap(null);
	road_all_2055.setMap(null);
	road_all_2085.setMap(null);
	road_all_2100.setMap(map);
}

var places_of_concern; 
var marker_concern; 
var concern_listener;
var infowindow_concern; 


function init() {
	scenario_year = 2000;
	
    var opts = {
        streetViewControl: false,
		scaleControl: true,
		disableDoubleClickZoom: true,
        center: new google.maps.LatLng(43.742557, -65.175971),
        zoom: 12,
		mapTypeControl: false
    };

	concern_reason = "ETSL";
	
	map = new google.maps.Map(document.getElementById("map"), opts);
	map.setMapTypeId('hybrid');
	
	//Insert all tiles
	map.overlayMapTypes.insertAt(0, birchtown_etsl_2000);
	map.overlayMapTypes.insertAt(0, clyde_river_etsl_2000);
	map.overlayMapTypes.insertAt(0, gunning_cove_etsl_2000);
	map.overlayMapTypes.insertAt(0, jordan_falls_etsl_2000);
	map.overlayMapTypes.insertAt(0, louis_head_etsl_2000);
	map.overlayMapTypes.insertAt(0, sable_river_etsl_2000);
	map.overlayMapTypes.insertAt(0, sandy_point_etsl_2000);
	map.overlayMapTypes.insertAt(0, lockeport_etsl_2000);
	map.overlayMapTypes.insertAt(0, shelburne_etsl_2000);
	
	//Insert all sites boundary fusion table and statistics
	//path online: https://www.google.com/fusiontables/data?docid=1U_vMTIprVL4Q4wIVsEz0ioQFLjtytKgPydDyKWoC#map:id=3

	//
	
	var bound_layer = new google.maps.FusionTablesLayer({
	suppressInfoWindows: true,
    query: {
	select: 'geometry', 
      from: '1U_vMTIprVL4Q4wIVsEz0ioQFLjtytKgPydDyKWoC'
    },
	styles: [{
      polygonOptions: {
        fillColor: '#FFFFFF',
        fillOpacity: 0.1,
		strokeColor: "#989898"
      }
	}]
	});

	google.maps.event.addListener(bound_layer, 'click', function(e) {
	
		drawChart(e, e.row['Name'].value, e.row['ETSL_' + scenario_year].value, e.row['Total_Prop'].value, scenario_year, e.row['SLR_' + scenario_year].value, e.row['PUBWL_' + scenario_year].value, e.row['DESC'].value);
		//alert("help");
    });
	
	
	bound_layer.setMap(map);
	

	
	// Get public property locations KmlLayer
	
	var pub_build_layer = new google.maps.FusionTablesLayer({
		suppressInfoWindows: true,
		query: {
			from: '1Oi0KCAUjobBUVZH9gmBOPLUWx6dNKFL3MUqn_40z'
		}
	});
	
	
	
	google.maps.event.addListener(pub_build_layer, 'click', function(e) {
	
		drawChart_Public_Prop(e, e.row['DESCR'].value, e.row['YR_10_' + scenario_year].value, e.row['YR_25_' + scenario_year].value, e.row['YR_50_' + scenario_year].value, e.row['YR_100_' + scenario_year].value, scenario_year, e.row['SLR_' + scenario_year].value, e.row['PUBWL_' + scenario_year].value, e.row['Shape_Area'].value);

		//drawChart_Public_Prop(e, e.row['DESCR'].value, e.row['YR_10_2000'].value, e.row['YR_25_2000'].value, e.row['YR_50_2000'].value, e.row['YR_100_2000'].value, scenario_year, e.row['SLR_2000'].value, e.row['PUBWL_2000'].value);


    });
	
	//pub_build_layer.setMap(map);

	pub_building_poly = new google.maps.FusionTablesLayer({
		//suppressInfoWindows: true,
		query: {
			from: '10UHNBXCsiuo4_nGmE0Txnl-HDrjigqBQ1duKlcgn'
		},
		styleId: 2
		
	});
	
	google.maps.event.addListener(pub_building_poly, 'click', function(e) {
          // Change the content of the InfoWindow
          e.infoWindowHtml = "<div style='width: 100px'><b>Building type:</b> " + e.row['DESCR_2'].value;
		  
		  if (e.row['INDUSTRY'].value != 'N/A'){
			e.infoWindowHtml += "<br><b>Type of Industry: </b>" + e.row['INDUSTRY'].value + "</div>";
		  }
		  else {
		  e.infoWindowHtml += "</div>"; 
		  }
		  
		  
        });
		
	
	//pub_building_poly.setMap(map);
	
	// End public property locations 
	
	// Add wharf and harbour locations within LiDAR boundary
	var harbours = new google.maps.FusionTablesLayer({
		//suppressInfoWindows: true,
		query: {
			from: '1gp-eXzZjm7IHifgdwDgo04a_o7jUDMrsqK987xWO'
		},
		styleId: 2
		
	});
	
	google.maps.event.addListener(harbours, 'click', function(e) {
          // Change the content of the InfoWindow
          e.infoWindowHtml = "<div style='width: 100px'><b>Harbour Name:</b> " + e.row['Name'].value;
		  
		  if (e.row['DESCR'].value != ''){
			e.infoWindowHtml += "<br><b>Details: </b>" + e.row['DESCR'].value + "</div>";
		  }
		  else {
		  e.infoWindowHtml += "</div>"; 
		  }
		  
		  
        });
	
	
	//end wharf and harbour addition
	
	//add places of concern
	
	places_of_concern = new google.maps.FusionTablesLayer({
		//suppressInfoWindows: true,
		query: {
			from: '1dHHmRuxcaG6peBfXYmJ5yf_6V9V_VfQP6bOPuYMR'
		}		
	});

	google.maps.event.addListener(places_of_concern, 'click', function(e) {
          // Change the content of the InfoWindow
          e.infoWindowHtml = "<div style='width: 450px'><center><b>Present Concern: </b>" + e.row['Name'].value + "<br><br>" + e.row["DESCR"].value;
		  
		  if (e.row['PICTURE'].value != ''){
			e.infoWindowHtml += "<br><br><img src='" + e.row['PICTURE'].value + "'></center>Source: Lockeport MCCAP, 2013 & ParCA Research, 2013-2014</div>";
		  }
		  else {
		  e.infoWindowHtml += "</center></div>"; 
		  }
		  
		  
        });
	
	//end of places of concern
	
	google.maps.event.addListener(map, "zoom_changed", function(){
	
	zoomLevel = map.getZoom();
	
	if (zoomLevel > 14 && scenario_year == 2000){
		//pub_building_poly.setMap(map);
		
		bound_layer.setMap(null);
		harbours.setMap(map);
		places_of_concern.setMap(null);
		road_all_2000.setMap(map);
	}
	
	else if (zoomLevel > 14 && scenario_year == 2025) {
		//pub_building_poly.setMap(map);
		
		bound_layer.setMap(null);
		harbours.setMap(map);
		places_of_concern.setMap(null);
		
	

	}
	
	else if (zoomLevel > 14 && scenario_year == 2055) {
		//pub_building_poly.setMap(map);
		
		bound_layer.setMap(null);
		harbours.setMap(map);
		places_of_concern.setMap(null);
	

	}
	
	else if (zoomLevel > 14 && scenario_year == 2085) {
		//pub_building_poly.setMap(map);
		
		bound_layer.setMap(null);
		harbours.setMap(map);
		places_of_concern.setMap(null);	

	
	}
	
	else if (zoomLevel > 14 && scenario_year == 2100) {
		//pub_building_poly.setMap(map);
		
		bound_layer.setMap(null);
		harbours.setMap(map);
		places_of_concern.setMap(null);	
	
	}
	
	else if (zoomLevel <= 14){
		//pub_building_poly.setMap(null);
		
		bound_layer.setMap(map);
		harbours.setMap(null);
		places_of_concern.setMap(null);

	}
	});
	
	var text = "<div id=info_window_concern' style='width: 300px; text-align: center; font-size: 18px;height: 350px;'><form enctype='multipart/form-data'><b>Level of concern:</b><br>" +
    "<table style='width: 100%'><tr><td>" + 
	"<input type='radio' id='radio1_concern'  class='css-checkbox' name='radio_concern' value='Critical' /><label  class='css-label radGroup2' for='radio1_concern'>Critical</label>" +
	"</td><td>" + 
	"<input type='radio' id='radio4_concern' class='css-checkbox' name='radio_concern' value='High' /><label class='css-label radGroup2' for='radio4_concern'>High</label><br>" + 
    "</td></tr><tr><td>" + 
	"<input type='radio' id='radio2_concern' class='css-checkbox' name='radio_concern' value='Medium' /><label class='css-label radGroup2' for='radio2_concern'>Medium</label>" + 
    "</td><td>" + 
	"<input type='radio' id='radio3_concern'class='css-checkbox' name='radio_concern' value='Low'/><label class='css-label radGroup2' for='radio3_concern'>Low</label>" + 
	"</td></tr></table><br>" + 
	"<b>Type of community value:</b>" + 
	"<select name='com_value'>" + 
	"<option value='N/A'>N/A</option>" + 
	"<option value='Economic'>Economic</option>" + 
	"<option value='Cultural'>Cultural/Heritage</option>" + 
	"<option value='Ecological'>Ecological</option>" + 
	"<option value='Future'>Future generations</option>" + 
	"<option value='Other'>Other</option>" + 
	"</select><br>" + 
	"<br><b>Reason for concern:</b>" +
	"<select name='concern_comment'>" + 
	"<option value='N/A'>N/A</option>" + 
	"<option value='Building/infrastructure damage'>Building/infrastructure damage</option>" + 
	"<option value='Loss of road access'>Loss of road access</option>" + 
	"<option value='Residents safety at risk'>Residents safety at risk</option>" + 
	"<option value='Water/wastewater/utility system at risk'>Water/wastewater/utility system at risk</option>" + 
	"<option value='High community/personal value'>High community/personal value</option>" + 
	"<option value='Other'>Other</option>" + 
	"</select><br><br>" + 	
	//"<textarea id='concern_comment' name='concern_comment' class='text' cols='30' rows ='5' maxlength='300'></textarea><br>" + 
	"<input class='submit_button' type='button' value='Save' onclick='submit_form();'></input>" + 
	"</form>" + 
	"<hr style='border: 0;height: 0;border-top: 1px solid rgba(0, 0, 0, 0.1);border-bottom: 1px solid rgba(255, 255, 255, 0.3);'><button class='cancel_button' style='display:inline-block;' onclick='clear_marker()'>Cancel</button>" + 
	"</div>";
  
	infowindow_concern = new google.maps.InfoWindow();
	infowindow_concern.setContent(text);
	
	google.maps.event.addListenerOnce(map, "dblclick", function(event) {
		
        marker_concern = new google.maps.Marker({
          position: event.latLng,
          map: map,
		  draggable: true
        });
		marker_concern.info = infowindow_concern;
		marker_concern.info.open(map, marker_concern);
		
		google.maps.event.addListener(marker_concern, "click", function(event){
			marker_concern.info.open(map, marker_concern);
		});
	
	});



} //end of init

function clear_marker() {
	marker_concern.setMap(null);
	
	google.maps.event.addListenerOnce(map, "dblclick", function(event) {
		
        marker_concern = new google.maps.Marker({
          position: event.latLng,
          map: map,
		  draggable: true
        });
		marker_concern.info = infowindow_concern;
		marker_concern.info.open(map, marker_concern);
		
		google.maps.event.addListener(marker_concern, "click", function(event){
			marker_concern.info.open(map, marker_concern);
		});
	
	});
}

function get_lat(){
	var latlng = marker_concern.getPosition();
	var tmp_lat = latlng.lat();
	return tmp_lat;	
}
	
function get_lon(){
	var latlng = marker_concern.getPosition();
	var tmp_lon = latlng.lng();
	return tmp_lon;
}

function get_position(){
	var latlng = marker_concern.getPosition();
	return latlng;
}

function get_scenario_year(){
	return scenario_year;
}

function placeMarker(location) {
  var marker_new = new google.maps.Marker({
      position: location,
      map: map,
	  icon: 'markers/concern/symbol_blank.png'
  });
}

function change_title(year, type){
	if (type == "SLR"){
	document.getElementById("desc-box").innerHTML = "This map displays the areas that are<br> likely to be affected by future <br>sea level rise";
	document.getElementById("title").innerHTML = "Sea Level Rise in " + year;
	}
	else if (type == "ETSL") {
	document.getElementById("desc-box").innerHTML = "This map displays the areas that are<br> likely to be affected by future <br>storm surges";
	document.getElementById("title").innerHTML = "Storm Scenarios in " + year;
	}
	else {
	document.getElementById("desc-box").innerHTML = "This map displays the areas that are<br> likely to be affected by future <br>sea level rise and storm scenarios";
	document.getElementById("title").innerHTML = "Sea Level Rise and <br>Storm Scenarios in " + year;
	}

}


function change_wat_height_img(year, type){
	scenario_year = year;
	if (type == "ETSL"){
	document.getElementById("legend-img").innerHTML = "<img src='img/legend_heading.png'><table style='width:100%'><tr><td><input type='radio' name='test' id='legend-button1' class='radio_button' onclick='concern_reason=\"SLR\"; slr_" + year + "(); change_title(" + year + ", \"SLR\");'><label for='legend-button1'>&nbsp;</label></td><td><img src='img/legend_slr.png'></td></tr><tr><td><input type='radio' name='test' id='legend-button2' class='radio_button' checked='checked' onclick='concern_reason=\"ETSL\"; etsl_" + year + "(); change_title(" + year + ", \"ETSL\");'><label for='legend-button2'>&nbsp;</label></td><td><img src='img/legend_etsl.png'></td></tr><tr><td><input type='radio' name='test' id='legend-button3' class='radio_button' onclick='concern_reason=\"PUBWL\"; all_" + year + "(); change_title(" + year + ", \"ALL\");'><label for='legend-button3'>&nbsp;</label></td><td><img src='img/legend_pubwl.png'></td></tr></table>";
	}
	else if (type == "SLR"){
	document.getElementById("legend-img").innerHTML = "<img src='img/legend_heading.png'><table style='width:100%'><tr><td><input type='radio' name='test' id='legend-button1' class='radio_button' checked='checked' onclick='concern_reason=\"SLR\"; slr_" + year + "(); change_title(" + year + ", \"SLR\");'><label for='legend-button1'>&nbsp;</label></td><td><img src='img/legend_slr.png'></td></tr><tr><td><input type='radio' name='test' id='legend-button2' class='radio_button' onclick='concern_reason=\"ETSL\"; etsl_" + year + "(); change_title(" + year + ", \"ETSL\");'><label for='legend-button2'>&nbsp;</label></td><td><img src='img/legend_etsl.png'></td></tr><tr><td><input type='radio' name='test' id='legend-button3' class='radio_button' onclick='concern_reason=\"PUBWL\"; all_" + year + "(); change_title(" + year + ", \"ALL\");'><label for='legend-button3'>&nbsp;</label></td><td><img src='img/legend_pubwl.png'></td></tr></table>";
	}
	else {
	document.getElementById("legend-img").innerHTML = "<img src='img/legend_heading.png'><table style='width:100%'><tr><td><input type='radio' name='test' id='legend-button1' class='radio_button' onclick='concern_reason=\"SLR\"; slr_" + year + "(); change_title(" + year + ", \"SLR\");'><label for='legend-button1'>&nbsp;</label></td><td><img src='img/legend_slr.png'></td></tr><tr><td><input type='radio' name='test' id='legend-button2' class='radio_button' onclick='concern_reason=\"ETSL\"; etsl_" + year + "(); change_title(" + year + ", \"ETSL\");'><label for='legend-button2'>&nbsp;</label></td><td><img src='img/legend_etsl.png'></td></tr><tr><td><input type='radio' name='test' checked='checked' id='legend-button3' class='radio_button' onclick='concern_reason=\"PUBWL\"; all_" + year + "(); change_title(" + year + ", \"ALL\");'><label for='legend-button3'>&nbsp;</label></td><td><img src='img/legend_pubwl.png'></td></tr></table>";
	}
}

function change_legend() {
	scenario_year = 2000;
	document.getElementById("legend-img").innerHTML = '<img id="legend" src="img/legend_2000_basic.png">';
	document.getElementById("desc-box").innerHTML = "This map displays the areas affected <br>by different types of storm scenarios";
	document.getElementById("title").innerHTML = "Storm Scenarios in 2000";
			
}

function execute_all(year){
	if (concern_reason == "ETSL"){
		if (year == 2025) {
			etsl_2025();change_wat_height_img(2025, "ETSL");change_title(2025,'ETSL');
		}
		else if (year == 2055){
			etsl_2055();change_wat_height_img(2055, "ETSL");change_title(2055,'ETSL');
		}
		else if (year == 2085){
			etsl_2085();change_wat_height_img(2085, "ETSL");change_title(2085,'ETSL');
		}
		else if (year == 2100){
			etsl_2100();change_wat_height_img(2100, "ETSL");change_title(2100,'ETSL');
		}
	
	}
	
	else if (concern_reason == "SLR") {
	
		if (year == 2025) {
			slr_2025();change_wat_height_img(2025, "SLR");change_title(2025,'SLR');
		}
		else if (year == 2055){
			slr_2055();change_wat_height_img(2055, "SLR");change_title(2055,'SLR');
		}
		else if (year == 2085){
			slr_2085();change_wat_height_img(2085, "SLR");change_title(2085,'SLR');
		}
		else if (year == 2100){
			slr_2100();change_wat_height_img(2100, "SLR");change_title(2100,'SLR');
		}
	}
	
	else {
	
		if (year == 2025) {
			all_2025();change_wat_height_img(2025, "ALL");change_title(2025,'ALL');
		}
		else if (year == 2055){
			all_2055();change_wat_height_img(2055, "ALL");change_title(2055,'ALL');
		}
		else if (year == 2085){
			all_2085();change_wat_height_img(2085, "ALL");change_title(2085,'ALL');
		}
		else if (year == 2100){
			all_2100();change_wat_height_img(2100, "ALL");change_title(2100,'ALL');
		}
	}

}
</script>


</head>
<body onload="init()">

<?php include("header.php") ?>

<div id='years'>
<form>
  <div id="radio">
    <input type="radio" id="radio1" name="radio" checked="checked" onclick="etsl_2000();change_legend();"><label for="radio1">2000</label>
    <input type="radio" id="radio2" name="radio" onclick="execute_all(2025);"><label for="radio2">2025</label>
    <input type="radio" id="radio3" name="radio" onclick="execute_all(2055);"><label for="radio3">2055</label>
	<input type="radio" id="radio4" name="radio" onclick="execute_all(2085);"><label for="radio4">2085</label>
	<input type="radio" id="radio5" name="radio" onclick="execute_all(2100);"><label for="radio5">2100</label>
  </div>
</form>
</div>
<div id='desc'>
<center>
<p id='title' class='thick'>
Storm Scenarios in 2000</p>

<div id='desc-box'>

This map displays the areas affected 
<br>by different types of storm scenarios
</div>
<div id='legend-box'>
<hr>
<div id='legend-img'>
<img id="legend" src="img/legend_2000_basic.png">
</div>
<p id='concerns' style="background: #F8F8F8">
<b>Share places of concern that <br>should be priorities for adaptation</b><br><br>1. Zoom to a place of concern<br>
2. Double click on the map to add a point<br><mark><b>3. Click "Save"</b></mark>
</p>
</div>
</center>
</div>
<div id="map"></div>

<script>
$( "#menu_button_left" ).click(function() {
  $( "#toolbar" ).toggle("slide");
});

$( "#menu_button_right" ).click(function() {
  $( "#legend-box").toggle("slide", { direction: 'right' });
});

</script>

</body>
</html>
