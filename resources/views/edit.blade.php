@extends('layout.app')
@section('content')
@include('layout.navbar')
<div class="container" style="margin-top:40px;">
	<form action="{{url('update')}}" method="post" enctype="multipart/form-data">
        @csrf
        <input type="hidden" value="{{encrypt($blog->id)}}" name="blog_id">
        <div class="form-group">
            <label for="exampleInputEmail1">Title</label>
            <input type="text" class="form-control" id="title" name="title" value="{{$blog->title}}" aria-describedby="" placeholder="Enter Title">
            @error('title')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label for="exampleInputPassword1">Content</label>
            <textarea class="form-control" id="content" name="content" placeholder="Content" style="height:200px;">{{$blog->content}}</textarea>
            @error('content')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label for="exampleInputEmail1">Image</label>
            <input type="file" class="form-control" id="image" name="image">
            @error('image')
                <div class="text-danger">{{ $message }}</div>
            @enderror
            <input type="hidden" name="old_image" value="{{$blog->image}}">
            @if($blog->image !='')
            <img src="{{asset('uploads')}}/{{$blog->image}}" style="width:100px;height:100px;border-radius:50%;">
            @endif
        </div>
        <button type="submit" class="btn btn-primary">update</button>
    </form>
</div>
@endsection