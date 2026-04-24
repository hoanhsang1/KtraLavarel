@extends('layouts.app')

@section('title', $food->name . ' - AT10')

@section('extra-css')
<style>
    /* ===== BREADCRUMB ===== */
    .breadcrumb {
        padding: 16px 0 10px;
        font-size: 13px;
        color: #aaa;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .breadcrumb a { color: #6abf4b; transition: color .2s; }
    .breadcrumb a:hover { color: #4a9e32; }
    .breadcrumb i { font-size: 10px; color: #ccc; }

    /* ===== DETAIL WRAPPER ===== */
    .detail-wrapper {
        display: flex;
        gap: 60px;
        padding: 30px 0 50px;
        align-items: flex-start;
    }

    /* ===== LEFT: fixed-size image ===== */
    .detail-image-col {
        flex: 0 0 440px;      /* fixed width, won't grow or shrink */
        position: relative;
    }
    .detail-img-box {
        width: 440px;
        height: 380px;        /* FIXED HEIGHT */
        border-radius: 14px;
        overflow: hidden;
        background: #f0f0f0;
        box-shadow: 0 8px 32px rgba(0,0,0,.12);
    }
    .detail-img-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;    /* always fills the box */
        display: block;
        transition: transform .4s ease;
    }
    .detail-img-box:hover img { transform: scale(1.04); }

    /* Nutrition floating labels (right side of image) */
    .nutrition-labels {
        position: absolute;
        top: 20px;
        right: -140px;
        display: flex;
        flex-direction: column;
        gap: 32px;
    }
    .nutrition-item {
        display: flex;
        align-items: center;
        gap: 0;
    }
    .nutrition-item .dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #6abf4b;
        flex-shrink: 0;
    }
    .nutrition-item .line {
        width: 50px;
        height: 2px;
        background: #ccc;
        flex-shrink: 0;
    }
    .nutrition-item .label {
        white-space: nowrap;
        font-size: 13px;
        color: #555;
        margin-left: 8px;
    }
    .nutrition-item .label strong {
        color: #333;
        font-weight: 700;
    }

    /* ===== RIGHT: Product info ===== */
    .detail-info {
        flex: 1;
        min-width: 0;
        padding-top: 10px;
        
    padding-left: 118px;
    }
    .product-name {
        font-size: 30px;
        font-weight: 900;
        text-transform: uppercase;
        color: #222;
        letter-spacing: 1.5px;
        margin-bottom: 18px;
        line-height: 1.2;
    }
    .price-row {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 22px;
    }
    .price-row .current-price {
        font-size: 26px;
        font-weight: 700;
        color: #6abf4b;
    }
    .price-row .old-price {
        font-size: 16px;
        color: #bbb;
        text-decoration: line-through;
    }
    sup { font-size: 12px; }

    .divider {
        border: none;
        border-top: 1px solid #eee;
        margin: 20px 0;
    }

    .description {
        font-size: 14px;
        line-height: 1.9;
        color: #666;
        margin-bottom: 32px;
    }

    /* Category badge */
    .category-badge {
        display: inline-block;
        background: #f0fae8;
        color: #4a9e32;
        border: 1px solid #c3e6a4;
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 20px;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    /* Action buttons row */
    .action-row { display: flex; gap: 12px; flex-wrap: wrap; }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 28px;
        border: 2px solid #ccc;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 600;
        color: #666;
        text-transform: uppercase;
        letter-spacing: .5px;
        transition: all .25s;
    }
    .btn-back:hover {
        border-color: #999;
        color: #333;
        background: #f5f5f5;
    }

    .btn-edit {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 28px;
        background: linear-gradient(135deg, #f0ad4e, #ec971f);
        border: none;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 600;
        color: #fff;
        text-transform: uppercase;
        letter-spacing: .5px;
        transition: transform .25s, box-shadow .25s;
    }
    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(240,173,78,.45);
        color: #fff;
    }

    @media (max-width: 900px) {
        .detail-wrapper { flex-direction: column; gap: 30px; padding: 20px 0 40px; }
        .detail-image-col { flex: none; width: 100%; }
        .detail-img-box { width: 100%; height: 280px; }
        .nutrition-labels { position: static; flex-direction: row; gap: 20px; flex-wrap: wrap; margin-top: 16px; }
    }
</style>
@endsection

@section('content')
<div class="container">

    {{-- Breadcrumb --}}
    <div class="breadcrumb">
        <a href="{{ route('foods.index') }}">Sản phẩm</a>
        <i class="fa-solid fa-chevron-right"></i>
        <span>{{ $food->name }}</span>
    </div>

    <div class="detail-wrapper">

        {{-- LEFT: Fixed-size image + nutrition --}}
        <div class="detail-image-col">
            <div class="detail-img-box">
                <img src="{{ asset($food->image) }}" alt="{{ $food->name }}" onerror="this.src='https://via.placeholder.com/440x380?text=No+Image'">
            </div>

            {{-- Nutrition labels --}}
            @if($food->sodium || $food->fiber || $food->vitamin_c)
            <div class="nutrition-labels">
                @if($food->sodium)
                <div class="nutrition-item">
                    <span class="dot"></span>
                    <span class="line"></span>
                    <span class="label"><strong>{{ $food->sodium }}</strong> Sodium</span>
                </div>
                @endif
                @if($food->fiber)
                <div class="nutrition-item">
                    <span class="dot"></span>
                    <span class="line"></span>
                    <span class="label"><strong>{{ $food->fiber }}</strong> Fiber</span>
                </div>
                @endif
                @if($food->vitamin_c)
                <div class="nutrition-item">
                    <span class="dot"></span>
                    <span class="line"></span>
                    <span class="label"><strong>{{ $food->vitamin_c }}</strong> Vitamin C</span>
                </div>
                @endif
            </div>
            @endif
        </div>

        {{-- RIGHT: Info --}}
        <div class="detail-info">
            <span class="category-badge">
                <i class="fa-solid fa-tag" style="margin-right:4px;"></i>{{ $food->category }}
            </span>

            <h1 class="product-name">{{ $food->name }}</h1>

            <div class="price-row">
                <span class="current-price">{{ number_format($food->price) }}<sup>đ</sup></span>
                @if($food->old_price)
                    <span class="old-price">{{ number_format($food->old_price) }}<sup>đ</sup></span>
                @endif
            </div>

            <hr class="divider">

            <p class="description">{{ $food->description }}</p>

            <div class="action-row">
                <a href="{{ route('foods.index') }}" class="btn-back">
                    <i class="fa-solid fa-arrow-left"></i> Quay lại
                </a>
                <a href="{{ route('foods.edit', $food->id) }}" class="btn-edit">
                    <i class="fa-solid fa-pen-to-square"></i> Sửa sản phẩm
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
