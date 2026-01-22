@extends('layout/app')

@section('title','form')
@section('content')
    
<div class=" form">
    <h1>form ershop</h1>
<form action="{{ route('update.produk',['id'=>$item->id]) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('put')
        
    
<input type="text" placeholder="title" name="title" value="{{ $item->title }}">
<input type="deskripsi" placeholder="deskripsi" name="deskripsi" value="{{ $item->description}}">
<input type="number" placeholder="price" name="price" value="{{ $item->price }}">
<input type="file" name="image" value="{{ $item->image }}">
<div>
    <button type="submit">submit</button>
</div>

</form>
</div>
    
@endsection