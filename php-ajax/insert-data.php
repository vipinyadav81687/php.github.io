<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PHP with Ajax - Insert Data</title>
  <style>
   * {
      box-sizing: border-box;
     }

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
      margin: 0;
      font-size: 32px;
      font-weight: bold;
      color: #000000;
    }

    #table-form {
      background: #26e0c3;
      padding: 15px 20px;
      text-align: center;
    }

    #table-form form {
      display: inline-block;
    }

    #table-form label {
      font-size: 16px;
      font-weight: 500;
      color: #000000;
      margin-right: 5px;
    }

    #table-form input[type="text"] {
      padding: 5px 8px;
      font-size: 14px;
      border: 1px solid #999;
      margin-right: 15px;
      outline: none;
      width: 140px;
    }

    #save-button {
      padding: 5px 16px;
      font-size: 14px;
      background: #ffffff;
      border: 1px solid #999;
      cursor: pointer;
    }

    #save-button:hover {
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
      width: 120px;
    }

    table td:last-child {
      text-align: left;
      padding-left: 15px;
    }
  </style>
</head>
<body>

  <div id="main">
    <div id="header">
      <h1>Add Records with PHP &amp; Ajax</h1>
    </div>

    <div id="table-form">
      <form id="addForm">
        <label for="fname">First Name :</label>
        <input type="text" id="fname" autocomplete="off">

        <label for="lname">Last Name :</label>
        <input type="text" id="lname" autocomplete="off">

        <input type="submit" id="save-button" value="Save">
      </form>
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
            
          </tr>
        </tbody>
      </table>
    </div>
  </div>
<script type="text/javascript" src="js/jquery.js"></script>
<script type="text/javascript">
$(document).ready(function(){
function loadTable(){
  $.ajax({
    url : "ajax-load.php",
    type: "POST",
    success: function(data){
      $("#table-data").html(data);
    }
  });
}
loadTable();
$("#save-button").on("click",function(e){
  e.preventDefault();
  var fname = $("#fname").val();
  var lname = $("#lname").val();

  if(fname == "" || lname)

  $.ajax({
   url: "ajax-insert.php",
   type: "POST",
   data : {first_name:fname, last_name: lname},
   success: function(data){
    if (data == 1){
      loadTable();
      $("#addForm").trigger("reset");
    }else{
      alert("Can't save Record.");
    }
   }
  });
})

});
</script>

</body>
</html>