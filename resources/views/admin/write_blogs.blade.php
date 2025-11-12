@extends('admin.nav')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Create Blog</h1>

    <form action="{{ route('admin.store_blogs') }}" method="post" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow-md max-w-2xl">
        @csrf
        <div class="mb-4">
            <label class="block font-medium mb-2">Title</label>
            <input type="text" name="blog_title" placeholder="Enter blog title" class="w-full border rounded p-2">
        </div>

        <div class="mb-4">
            <label class="block font-medium mb-2">Thumbnail</label>
            <input type="file" name="Thumbnail" class="w-full">
        </div>

        <div class="mb-4">
            <label class="block font-medium mb-2">Content</label>
            <textarea name="myeditor" id="myeditor" class="w-full border rounded p-2 h-40"></textarea>
        </div>

        <div class="mb-4">
            <label class="block font-medium mb-2">Author</label>
            <input type="text" name="Author" placeholder="Author name" class="w-full border rounded p-2">
        </div>

<div class="mb-4">
    <label class="block font-medium mb-2">Select Genre</label>
    <select name="genre" class="border rounded px-3 py-2 w-full">
        <option value="personal_lifestyle">Personal & Lifestyle</option>
        <option value="knowledge_education">Knowledge & Education</option>
        <option value="creative_entertainment">Creative & Entertainment</option>
    </select>
</div>


        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Submit
        </button>
    </form>



    <script src="https://cdn.tiny.cloud/1/lywsz62pnsesiaj6yqvoygbzhya604xark4k52t6xi4wp3jv/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>
<script>
  tinymce.init({
    selector: '#myeditor',
    plugins: 'lists link image code table',
    toolbar: 'undo redo | styles | bold italic | alignleft aligncenter alignright | bullist numlist | link image | code',
    menubar: false
  });
</script>
@endsection




