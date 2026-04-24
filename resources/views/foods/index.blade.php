@extends('layouts.app')

@section('title', 'AT10 - Sản phẩm')

@section('extra-css')
<style>
    /* ===== CATEGORY TABS ===== */
    .category-tabs {
        display: flex;
        justify-content: center;
        gap: 40px;
        padding: 30px 0 0;
        border-bottom: 2px solid #eee;
        margin-bottom: 36px;
    }
    .category-tabs a {
        font-size: 14px;
        font-weight: 600;
        text-transform: uppercase;
        color: #888;
        padding-bottom: 12px;
        border-bottom: 3px solid transparent;
        margin-bottom: -2px;
        transition: color .25s, border-color .25s;
        letter-spacing: .5px;
        cursor: pointer;
    }
    .category-tabs a:hover { color: #555; }
    .category-tabs a.active {
        color: #6abf4b;
        border-bottom-color: #6abf4b;
    }

    /* ===== PRODUCT GRID ===== */
    .category-section { display: none; }
    .category-section.active { display: block; }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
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
    sup { font-size: 10px; }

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
    }
    .btn-detail:hover {
        background: #6abf4b;
        color: #fff;
    }

    /* Featured first card: green body */
    .product-card.featured .card-body {
        background: linear-gradient(135deg, #6abf4b 0%, #4a9e32 100%);
    }
    .product-card.featured .card-name { color: #fff; }
    .product-card.featured .current { color: #fff; }
    .product-card.featured .old { color: rgba(255,255,255,.65); }
    .product-card.featured .btn-detail {
        border-color: #fff;
        color: #fff;
    }
    .product-card.featured .btn-detail:hover {
        background: #fff;
        color: #6abf4b;
    }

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

    @media (max-width: 960px) {
        .product-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 560px) {
        .product-grid { grid-template-columns: 1fr; }
        .category-tabs { gap: 16px; flex-wrap: wrap; padding: 20px 0 0; }
    }
</style>
@endsection

@section('content')
<div class="container" style="padding-top: 10px;">

    {{-- Category Tabs --}}
    <div class="category-tabs" id="categoryTabs">
        @php
            $categories = ['Hoa quả', 'Thực phẩm hữu cơ', 'Thực phẩm khô', 'Sản phẩm nổi bật'];
        @endphp
        <a href="#" data-category="all" class="active">TẤT CẢ</a>
        @foreach($categories as $cat)
            <a href="{{ route('foods.category', $cat) }}" data-category="{{ $cat }}">{{ $cat }}</a>
        @endforeach
    </div>

    {{-- Category Sections --}}
    {{-- All Products Section --}}
    <section class="category-section active" data-category="all">
        @if($foodsByCategory->sum(fn($items) => $items->count()))
            <div class="product-grid">
                @foreach($foodsByCategory as $categoryFoods)
                    @foreach($categoryFoods as $idx => $food)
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
                                <a href="{{ route('foods.show', $food->id) }}" class="btn-detail">Chi tiết</a>
                            </div>
                        </div>
                    @endforeach
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="fa-solid fa-box-open"></i>
                <p>Chưa có sản phẩm nào.</p>
            </div>
        @endif
    </section>

    {{-- Individual Category Sections --}}
    @foreach($categories as $cat)
        <section class="category-section" data-category="{{ $cat }}">
            @if(isset($foodsByCategory[$cat]) && $foodsByCategory[$cat]->count())
                <div class="product-grid">
                    @foreach($foodsByCategory[$cat] as $idx => $food)
                        <div class="product-card {{ $idx === 0 ? 'featured' : '' }}">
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
                                <a href="{{ route('foods.show', $food->id) }}" class="btn-detail">Chi tiết</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <i class="fa-solid fa-box-open"></i>
                    <p>Chưa có sản phẩm nào trong danh mục này.</p>
                </div>
            @endif
        </section>
    @endforeach

</div>
@endsection

@section('scripts')
<script>
    document.querySelectorAll('#categoryTabs a').forEach(tab => {
        tab.addEventListener('click', function(e) {
            e.preventDefault();
            const cat = this.dataset.category;

            document.querySelectorAll('#categoryTabs a').forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            document.querySelectorAll('.category-section').forEach(s => s.classList.remove('active'));
            document.querySelector(`.category-section[data-category="${cat}"]`).classList.add('active');
        });
    });
</script>
@endsection
