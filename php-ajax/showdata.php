<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>PHP with Ajax</title>

<style>

body {

font-family: Arial, sans-serif;

background-color: #b2bec3;

margin: 0;

padding: 0;

}



#main {

width: 700px;

margin: 0 auto;

background: #ffffff;

min-height: 100vh;

}



#header {

background: #ffd180;

text-align: center;

padding: 15px 0;

}



#header h1 {

display: inline-block;

margin: 0;

padding: 5px 15px;

background: #2176ff;

color: #ffffff;

font-size: 32px;

}



#table-load {

background: #26e0c3;

text-align: center;

padding: 15px 0;

}



#load-button {

padding: 6px 14px;

font-size: 16px;

background: #ffffff;

border: 1px solid #999;

cursor: pointer;

}



#load-button:hover {

background: #f1f1f1;

}



#table-data {

padding: 20px;

}



table {

width: 100%;

border-collapse: collapse;

}



table th {

background: #74b9ff;

color: #000000;

padding: 10px;

border: 1px solid #000000;

font-size: 16px;

}



table td {

padding: 10px;

border: 1px solid #000000;

font-size: 16px;

}



table td:first-child,

table th:first-child {

text-align: center;

width: 150px;

}

</style>

</head>

<body>



<div id="main">

<div id="header">

<h1>PHP with Ajax</h1>

</div>



<div id="table-load">

<button id="load-button">Load Data</button>

</div>



<div id="table-data">

<table>

<thead>

<tr>

<th>Id</th>

<th>Name</th>

</tr>

</thead>

<tbody>

<tr>

<td>1</td>

<td>vipin yadav</td>

</tr>

</tbody>

</table>

</div>

</div>+

<script type="text/javascript" src="js/jquery.js"></script>



<script type="text/javascript">

$(document).ready(function(){

$("#load-button").on("click",function(e){

$.ajax({

url: "ajax-load.php",

type: "POST",

success: function(data){

$("#table-data").html(data);

}



});

});

});

</script>



</body>

</html>