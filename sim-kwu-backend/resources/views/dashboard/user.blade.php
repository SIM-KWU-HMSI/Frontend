@extends('layouts.app')

@section('title', 'Dashboard User')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow">
                <div class="card-body p-5">
                    <h1 class="display-4 text-primary mb-4">
                        <i class="bi bi-house-door me-3"></i>Dashboard User
                    </h1>
                    <p class="lead">
                        Halo, <strong>{{ session('user_name') }}</strong>! Selamat datang di SIM Kewirausahaan HMSI.
                    </p>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        Fitur lengkap akan tersedia setelah setup database selesai.
                    </div>
                    <a href="/catalog" class="btn btn-primary btn-lg me-2">
                        <i class="bi bi-shop me-2"></i>Lihat Katalog
                    </a>
                    <form method="POST" action="/logout" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary btn-lg">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
