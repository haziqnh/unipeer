@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/dbaddon.css') }}">
@endpush

@section('title', 'Learner My Subjects')

@section('content')
  <!-- ===== Subject Section ===== -->
      <div class="mb-4">
        <h2 class="mb-1">Your Subjects</h2>
        <p class="text-muted">Manage your active and previously viewed subjects here.</p>
      </div>

      <!-- Search Bar -->
      <div class="input-group mb-4" style="max-width: 400px;">
        <span class="input-group-text bg-white"><span class="material-icons">search</span></span>
        <input type="text" class="form-control" placeholder="Search subjects...">
      </div>

      <div class="row">

  <!-- Previously Viewed Subjects -->
    <div class="col-lg-12 col-md-12 mb-4">
        <div class="card shadow-sm rounded-3 h-100">
            <div class="card-header bg-primary text-white fw-semibold d-flex align-items-center justify-content-between"
                data-bs-toggle="collapse" data-bs-target="#previouslyViewed" role="button" aria-expanded="true">
                <div class="d-flex align-items-center">
                    <span class="material-icons me-2 align-middle">book</span>
                    Previously Viewed Subjects
                </div>
                <span class="material-icons expand-icon">expand_more</span>
            </div>

            <div id="previouslyViewed" class="collapse show">
                <div class="card-body d-flex justify-content-center flex-wrap">
                    <?php for ($i = 1; $i <= 3; $i++): ?>
                        <div class="m-2" style="width: 300px;">
                            <a href="subject.php?id=<?= $i ?>" class="text-decoration-none">
                                <div class="card shadow-sm h-100" style="min-height: 220px; transition: 0.3s;"
                                onmouseover="this.style.backgroundColor='#f0f8ff'; this.style.transform='scale(1.03)';"
                                onmouseout="this.style.backgroundColor=''; this.style.transform='scale(1)';">
                                    <div class="card-body d-flex flex-column justify-content-center align-items-center">
                                        <span class="material-icons text-primary mb-2" style="font-size:48px;">book</span>
                                        <h5 class="card-title">Subject <?= $i ?></h5>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
    </div>

<!-- Active Subjects -->
    <div class="col-lg-12 col-md-12 mb-4">
        <div class="card shadow-sm rounded-3 h-100">
            <div class="card-header bg-primary text-white fw-semibold d-flex align-items-center justify-content-between"
                data-bs-toggle="collapse" data-bs-target="#activeSubjects" role="button" aria-expanded="true">
                <div class="d-flex align-items-center">
                    <span class="material-icons me-2 align-middle">check_circle</span>
                    Active Subjects
                </div>
                <span class="material-icons expand-icon">expand_more</span>
            </div>

            <div id="activeSubjects" class="collapse show">
                <div class="card-body d-flex justify-content-center flex-wrap">
                    <?php for ($i = 4; $i <= 6; $i++): ?>
                        <div class="m-2" style="width: 300px;">
                            <a href="subject.php?id=<?= $i ?>" class="text-decoration-none">
                                <div class="card shadow-sm h-100" style="min-height: 220px; transition: 0.3s;"
                                onmouseover="this.style.backgroundColor='#e6f7ff'; this.style.transform='scale(1.03)';"
                                onmouseout="this.style.backgroundColor=''; this.style.transform='scale(1)';">
                                    <div class="card-body d-flex flex-column justify-content-center align-items-center">
                                        <span class="material-icons text-primary mb-2" style="font-size:48px;">check_circle</span>
                                        <h5 class="card-title">Subject <?= $i ?></h5>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
    </div>
@endsection