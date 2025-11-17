<div class="container">
    <h2>Edit category</h2>
    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method("PATCH")
        <div class="mb-3">
            <label for="category_name" class="form-label">category_name</label>
            <input type="text" class="form-control" name="category_name" value="{{old("category_name", $category["category_name"])}}">
            @error("category_name")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="parent_category_id" class="form-label">parent_category_id</label>
            <input type="text" class="form-control" name="parent_category_id" value="{{old("parent_category_id", $category["parent_category_id"])}}">
            @error("parent_category_id")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="description" class="form-label">description</label>
            <input type="text" class="form-control" name="description" value="{{old("description", $category["description"])}}">
            @error("description")
                <p>{{$message}}</p>
            @enderror
        </div>
<div class="mb-3">
            <label for="seasonal_factor" class="form-label">seasonal_factor</label>
            <input type="text" class="form-control" name="seasonal_factor" value="{{old("seasonal_factor", $category["seasonal_factor"])}}">
            @error("seasonal_factor")
                <p>{{$message}}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>