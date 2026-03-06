<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Multiplication Table</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="card m-4 col-sm-2">

<div class="card-header">
Multiplication Table
</div>

<div class="card-body">

<table>

@foreach(range(1,10) as $i)

<tr>
<td>{{$i}} * 5</td>
<td>= {{$i*5}}</td>
</tr>

@endforeach

</table>

</div>
</div>

</body>
</html>