<!DOCTYPE html>
<html>

<head>

<title>Incident History</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Incident History</h2>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>No</th>

<th>Time</th>

<th>Incident</th>

<th>Action</th>

<th>Status</th>

</tr>

</thead>

<tbody>

<?php $no=1; ?>

<?php foreach($history as $h): ?>

<tr>

<td><?= $no++ ?></td>

<td><?= $h->created_at ?></td>

<td><?= $h->incident ?></td>

<td><?= $h->action_taken ?></td>

<td>

<?php if($h->status=="Recovered"): ?>

<span class="badge bg-success">

Recovered

</span>

<?php else: ?>

<span class="badge bg-danger">

Active

</span>

<?php endif; ?>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

<a href="<?= base_url('/') ?>" class="btn btn-primary">

Dashboard

</a>

</div>

</body>

</html>