<!DOCTYPE html>
<html>
<head>
<style>
.append-po-table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

.append-po-table-td, .append-po-table-th {
  border: 1px solid #000000;
  text-align: center;
  align-content: center;
  padding: 5px;
}
.append-po-div-header{
  font-family:serif;
  font-size: x-large;
  color: #466c99

}
.append-po-footer {
    text-align: center;
    position:absolute;
    bottom:0px;
    width:100%;
	align-content: center;
 	color: #000;
	font-size:small
  }
</style>
</head>
<body>
<table class="append-po-table">
  <tr>
    <th class="append-po-table-th" rowspan="4"><img src="{{ NEPRA_LOGO }}" style="width: 100%; max-width: 90px"  /></th>
    <th class="append-po-table-th" rowspan="2">NEPRA Resource Management Private <br>Limited </th>
    <th class="append-po-table-th">Document No. </th>
    <td class="append-po-table-td">F-LEM-027</td>
  </tr>
  <tr>
    <th class="append-po-table-th">Revision No. </th>
    <td class="append-po-table-td">0</td>
  </tr>
  <tr>
    <th class="append-po-table-th" rowspan="2">Communication about EHS <br>requirements for Suppliers,<br>Contractor and Service Provider </th>
    <th class="append-po-table-th">Effective Date:  </th>
    <td class="append-po-table-td">01-04-2022</td>
  </tr>
  <tr>
    <th class="append-po-table-th">Page No:  </th>
    <td class="append-po-table-td">Page <b>{{$pageNo}}</b> of <b>13</b></td>
  </tr>
</table>
</body>
<footer class="append-po-footer">
	Acknowledgment of this communication indicates acceptance of the EHS requirements and assuring its adherence by the person(s) deployed at site location.
</footer>
</html>
