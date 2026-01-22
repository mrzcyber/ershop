@extends('layout.app')

@section('title','product')
@section('content')
<div class="dashboard">
    <div class="head">
            <h1>ershop dashboard</h1>
        <form action="/dashboard" method="get"  >
            @csrf
        <input class="search" type="text" name="search" value="{{ request('search') }}" placeholder="Search">
        </form>
    </div>
    <div class="table">
        <div class="btn">
            <a href="/dashboard/create">tambah produk</a>
        </div>

        

    <table >
        <thead>
            <tr class="thead">
                <th>title</th>
                <th>deskkripsi</th>
                <th>price</th>
                <th>image</th>
                <th>action</th>
            </tr>
        </thead>
    @foreach ($data as $item)
        <tbody>
            <tr class="tbody">
                <td>{{ $item['title'] }}</td>
                <td>{{ $item['description'] }}</td>
                <td>{{ $item['price'] }}</td>
                <td class="img"> <img src=" {{ asset('/storage/'.$item->image)}}" alt=" image"></td>
                <td>
                    <div class="action">
                           <a href="{{ '/dashboard/edit/'.$item->id }}">edit</a>
                    <form action="{{ route('delete.produk',['id'=>$item->id]) }}" method="POST" onsubmit="return confirm('apakah anda yakin product ini?')">
                        @method('delete')
                        @csrf
                        <button >delete</button>
                    </form>
                    </div>
                 

                </td>
            </tr>
        </tbody>
    
       @endforeach

    </table>
    </div>

</div>
@endsection