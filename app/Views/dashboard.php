<!DOCTYPE html>
<html>

<head>

<title>BCP Simulator</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2 class="mb-4">

Business Continuity Plan Simulator

</h2>

<div class="row">

<div class="col-md-3">

<div class="card text-center">

<div class="card-body">

<h5>Server</h5>

<h2><?= session('server')=="Running" ? "🟢":"🔴" ?></h2>

<?= session('server') ?>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card text-center">

<div class="card-body">

<h5>Database</h5>

<h2><?= session('database')=="Connected" ? "🟢":"🔴" ?></h2>

<?= session('database') ?>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card text-center">

<div class="card-body">

<h5>Internet</h5>

<h2><?= session('internet')=="Connected" ? "🟢":"🔴" ?></h2>

<?= session('internet') ?>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card text-center">

<div class="card-body">

<h5>Office</h5>

<h2><?= session('office')=="Open" ? "🟢":"🔴" ?></h2>

<?= session('office') ?>

</div>

</div>

</div>

</div>

<hr>

<h4>Simulate Incident</h4>

<div class="row">

<div class="col-md-4">

<form action="<?= base_url('incident/internet') ?>" method="post">

<button class="btn btn-warning w-100">

Internet Down

</button>

</form>

</div>

<div class="col-md-4">

<form action="<?= base_url('incident/server') ?>" method="post">

<button class="btn btn-danger w-100">

Server Down

</button>

</form>

</div>

<div class="col-md-4">

<form action="<?= base_url('incident/power') ?>" method="post">

<button class="btn btn-dark w-100">

Power Failure

</button>

</form>

</div>

</div>

<hr>

<?php if(session('incident')): ?>

<div class="alert alert-danger">

<h4>Business Continuity Activated</h4>

<ul>

<li>✔ Backup ISP digunakan</li>

<li>✔ Cloud Backup tersedia</li>

<li>✔ Disaster Recovery Team aktif</li>

<li>✔ Operasional tetap berjalan</li>

</ul>

<form action="<?= base_url('incident/recover') ?>" method="post">

<button class="btn btn-success">

Recover System

</button>

</form>

</div>

<?php endif; ?>

<hr>

<a href="<?= base_url('history') ?>" class="btn btn-info">

📋 Incident History

</a>

</div>

</body>

</html>