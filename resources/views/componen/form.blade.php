@extends('layout/app')

@section('title','form')
@section('content')
    
<div class=" form">
    <h1>form ershop</h1>
<form action="/dashboard/create" method="post" enctype="multipart/form-data">
    @csrf
<input type="text" placeholder="title" name="title">
<input type="deskripsi" placeholder="deskripsi" name="deskripsi">
<input type="number" placeholder="price" name="price">
<input type="file" name="image">
<button type="submit">submit</button>
</form>
</div>
    
@endsection
