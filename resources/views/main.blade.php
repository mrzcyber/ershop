@extends('layout.app')

@section('title','beranda')
@section('content')
    
<div class="main" id="home">
    <div class="content">
        <h1>Market ershop</h1>
        <h2>enjoying your shopping</h2>
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Incidunt magni omnis quam
             deserunt corrupti necessitatibus cupiditate, perspiciatis quis! Eius, esse.</p>
             <a href="/produk">Goo shopping</a>
    </div>
    <div class="image">
        <img src="{{ asset('image/ershop.webp') }}" alt="ershop" class="aset">
    </div>
    
</div>

{{-- about --}}

<div class="about" id="about">


    <div class="content1">
        <div class="image1 ">
            <img src="{{ asset('image/aset2.webp') }}" alt="aset" class="aset2">
        </div>
        <div class="codesk1 ">
            <h1>
                Our Mission: Helping Millions  poeple for comfort shopping
            </h1>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ducimus voluptatem similique vel facere reprehenderit 
                officiis laboriosam dolor, nobis vero accusantium nesciunt quia quae magni odit.
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Rerum, deleniti dolorum? Consequatur neque corporis quod!</p>
        </div>
    </div>

    <div class="content2">
       

        <div class="codesk2">
            <h1>
                Our Story
            </h1>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ducimus voluptatem similique vel facere reprehenderit 
                officiis laboriosam dolor, nobis vero accusantium nesciunt quia quae magni odit.
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Qui magnam quas neque, dolor enim eum?
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Cumque asperiores, modi consequatur optio similique quia.
            </p>
        </div>
 <div class="image2">
            <img src="{{ asset('image/about.webp') }}" alt="aset" class="aset3">
        </div>
    </div>

    <div class="ket">
        <h1>1000+ <span>Suplier</span> </h1>
        <h1>50000+ <span>Costumers</span> </h1>
        {{-- <h2>50000+ <span>Customers</span> <h2> --}}
        <h3>2000+ <span>Download</span></h3>
    </div>
</div>


{{-- catalog --}}

<div class="produk" id="catalog">
<div class="ketproduk">
    <h1>Our Product</h1>
    <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Similique quasi explicabo ad veniam dolorum 
        perferendis, maiores vel saepe rem itaque accusantium eos possimus nulla, Lorem, ipsum dolor sit amet consectetur adipisicing elit. Ullam magni ratione harum quae laudantium 
        commodi omnis placeat porro repellendus modi?</p>
</div>
<div class="frame">
    <div class="card">
        <div class="border"> 
            <img src="{{ asset('image/clothes.png') }}" alt="clothes" class="clothes">
        </div>
        <div class="prodesk">
            <h1>Clothes</h1>
            <p>Lorem ipsum dolor sit amet consectetur Lorem ipsum dolor sit amet,</p>
        </div>
    </div>
    <div class="card">
        <div class="border"> 
            <img src="{{ asset('image/aset gadget.jpg') }}" alt="clothes" class="clothes">
        </div>
        <div class="prodesk">
            <h1>Gadget</h1>
            <p>Lorem ipsum dolor sit amet consectetur Lorem ipsum dolor sit amet,</p>
        </div>
    </div>
    <div class="card">
        <div class="border"> 
            <img src="{{ asset('image/aset furniture.jpg') }}" alt="clothes" class="clothes">
        </div>
        <div class="prodesk">
            <h1>Furnitue</h1>
            <p>Lorem ipsum dolor sit amet consectetur Lorem ipsum dolor sit amet,</p>
        </div>
    </div>
    <div class="card">
        <div class="border"> 
            <img src="{{ asset('image/clothes.png') }}" alt="clothes" class="clothes">
        </div>
        <div class="prodesk">
            <h1>Clothes</h1>
            <p>Lorem ipsum dolor sit amet consectetur Lorem ipsum dolor sit amet,</p>
        </div>
    </div>
    <div class="card">
        <div class="border"> 
            <img src="{{ asset('image/aset gadget.jpg') }}" alt="clothes" class="clothes">
        </div>
        <div class="prodesk">
            <h1>Gadget</h1>
            <p>Lorem ipsum dolor sit amet consectetur Lorem ipsum dolor sit amet,</p>
        </div>
    </div>
    <div class="card">
        <div class="border"> 
            <img src="{{ asset('image/aset furniture.jpg') }}" alt="clothes" class="clothes">
        </div>
        <div class="prodesk">
            <h1>Furnitue</h1>
            <p>Lorem ipsum dolor sit amet consectetur Lorem ipsum dolor sit amet,</p>
        </div>
    </div>


</div>

    
@endsection