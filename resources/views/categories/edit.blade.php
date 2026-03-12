<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category</title>
</head>
<body>
    <h1>Edit Category</h1>
    <p><a href="{{ route('categories.index') }}">Back to categories</a></p>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('categories.update', $category) }}">
        @csrf
        @method('PUT')

        <label for="name">Name</label>
        <input id="name" name="name" type="text" value="{{ old('name', $category->name) }}" maxlength="255" required>

        <label for="hex_color">Hex Color</label>
        <input id="hex_color" name="hex_color" type="text" value="{{ old('hex_color', $category->hex_color) }}" maxlength="7" required>

        <button type="submit">Update</button>
    </form>
</body>
</html>
