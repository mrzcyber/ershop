@extends('layout.app')

@section('title','product')
@section('content')
    
<div class="produk2">
    <div class="header">
        <p>ershop product.</p>
    <form action="{{ route('produk') }}" method="GET">
        @csrf
        <input type="text" name="search" placeholder="search" value="{{ request('search') }}">
    </form>
    </div>

    <div class="item">
        @foreach ($data as $item)
        <div class="item-card2">
        <div class="item-card">
            
            <div class="item-frame">
                <img src="{{asset("/storage/".$item->image )}}" alt="image" class="item-image">
            </div>
            <div class="item-ket">
                <h2>Rp.{{ $item->price }}</h2>
                <h1>{{ $item->description }}</h1>
                
            </div>
        </div>
        </div>
        @endforeach
    </div>
</div>
    
@endsection