@extends('mobile/layouts/app')

@section('title')
    Détails catégories
@endsection

@section('content')

        <!-- Section Catégories -->
        <div class="container-fluid mt-4">
            <div class="row">
                <div class="col-12">
                    <h5 class="mb-3">Détails catégories</h5>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-start">
                                <div class="me-3 flex-shrink-0">
                                    <img src="{{ getImage($category->path_img) }}" class="rounded" style="width: 100px; height: 100px; object-fit: cover;" alt="">
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="card-title mb-2">{{ $category->name }}</h6>
                                    <p class="card-text text-muted small">
                                        {!! $category->description !!}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Section Catégories -->
        
        <!-- Section blog --> 
            @include('mobile/layouts/includes/blogs/mobile-pages-blogs-index')
        <!-- Section blog -->

@endsection