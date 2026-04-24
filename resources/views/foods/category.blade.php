@extends('layouts.app')

@section('title', 'AT10 - ' . $category)

@section('extra-css')
<style>
    .category-header {
        background: linear-gradient(135deg, #6abf4b 0%, #4a9e32 100%);
        color: white;
        padding: 40px 20px;
        margin-bottom: 40px;
        border-radius: 10px;
        text-align: center;
    }

    .category-header h1 {
        font-size: 32px;
        margin: 0;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
        margin-bottom: 40px;
    }

    /* ===== PRODUCT CARD ===== */
    .product-card {
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,.06);
        transition: transform .3s ease, box-shadow .3s ease;
        cursor: pointer;
    }
    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 14px 36px rgba(0,0,0,.13);
    }

    /* Fixed image area */
    .card-img-wrap {
        width: 100%;
        height: 200px;
        overflow: hidden;
        background: #f5f5f5;
        position: relative;
    }
    .card-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .4s ease;
    }
    .product-card:hover .card-img-wrap img {
        transform: scale(1.07);
    }

    /* Card body */
    .card-body {
        padding: 16px 18px 18px;
    }
    .card-name {
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        color: #222;
        margin-bottom: 8px;
        letter-spacing: .3px;
    }
    .card-price {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
    }
    .card-price .current {
        font-size: 15px;
        font-weight: 700;
        color: #d9534f;
    }
    .card-price .old {
        font-size: 12px;
        color: #bbb;
        text-decoration: line-through;
    }

    .card-description {
        font-size: 12px;
        color: #666;
        margin-bottom: 10px;
        line-height: 1.4;
    }

    .card-nutrition {
        font-size: 11px;
        color: #999;
        margin-bottom: 10px;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .btn-detail {
        display: inline-block;
        padding: 6px 22px;
        border: 2px solid #6abf4b;
        border-radius: 20px;
        color: #6abf4b;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .5px;
        transition: background .25s, color .25s;
        cursor: pointer;
        text-decoration: none;
    }
    .btn-detail:hover {
        background: #6abf4b;
        color: #fff;
    }

    sup { font-size: 10px; }

    /* ===== EMPTY STATE ===== */
    .empty-state {
        text-align: center;
        padding: 70px 20px;
        color: #bbb;
    }
    .empty-state i {
        font-size: 48px;
        margin-bottom: 14px;
        display: block;
    }
    .empty-state p { font-size: 15px; }

    .back-link {
        display: inline-block;
        margin-bottom: 20px;
        color: #6abf4b;
        text-decoration: none;
        font-weight: 600;
        transition: color .25s;
    }
    .back-link:hover {
        color: #4a9e32;
    }

    @media (max-width: 960px) {
        .product-grid { grid-template-columns: repeat(2, 1fr); }
        .category-header h1 { font-size: 24px; }
    }
    @media (max-width: 560px) {
        .product-grid { grid-template-columns: 1fr; }
        .category-header { padding: 30px 15px; }
        .category-header h1 { font-size: 20px; }
    }
</style>
@endsection

@section('content')
<div class="container" style="padding-top: 20px;">

    <a href="{{ route('home') }}" class="back-link">← Quay lại</a>

    <div class="category-header">
        <h1>{{ $category }}</h1>
    </div>

    @if($foods->count())
        <div class="product-grid">
            @foreach($foods as $food)
                <div class="product-card">
                    <div class="card-img-wrap">
                        <img src="{{ asset($food->image) }}" alt="{{ $food->name }}" onerror="this.src='https://via.placeholder.com/400x400?text=No+Image'">
                    </div>
                    <div class="card-body">
                        <div class="card-name">{{ $food->name }}</div>
                        <div class="card-price">
                            <span class="current">{{ number_format($food->price) }}<sup>đ</sup></span>
                            @if($food->old_price)
                                <span class="old">{{ number_format($food->old_price) }}<sup>đ</sup></span>
                            @endif
                        </div>
                        @if($food->description)
                            <div class="card-description">{{ Str::limit($food->description, 60) }}</div>
                        @endif
                        @if($food->sodium || $food->fiber || $food->vitamin_c)
                            <div class="card-nutrition">
                                @if($food->sodium)<span>Na: {{ $food->sodium }}</span>@endif
                                @if($food->fiber)<span>Fiber: {{ $food->fiber }}</span>@endif
                                @if($food->vitamin_c)<span>Vit C: {{ $food->vitamin_c }}</span>@endif
                            </div>
                        @endif
                        <a href="{{ route('foods.show', $food->id) }}" class="btn-detail">Chi tiết</a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <i class="fa-solid fa-box-open"></i>
            <p>Chưa có sản phẩm nào trong danh mục "{{ $category }}".</p>
        </div>
    @endif

</div>
@endsection
