<div class="container">
  @foreach ($major_categories as $major_castegory)
    <h2>{{ $major_castegory->name}}</h2>
    @foreach ($categories as $category)
      @if ($category->major_category_id === $major_castegory->id)
        <label class="samuraimart-sidebar-category-label"><a href="{{ route('products.index', ['category' => $category->id]) }}">{{ $category->name }}</a></label>
      @endif
    @endforeach
  @endforeach
</div>