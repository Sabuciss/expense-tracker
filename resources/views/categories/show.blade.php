<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Details</title>
</head>
<body>
    <h1>{{ $category->name }}</h1>
    <p>Color: <span style="display:inline-block;width:14px;height:14px;border:1px solid #ccc;background: {{ $category->hex_color }};"></span> {{ $category->hex_color }}</p>

    <p>
        <a href="{{ route('categories.edit', $category) }}">Edit category</a> |
        <a href="{{ route('categories.index') }}">Back to categories</a>
    </p>

    <h2>Related expenses</h2>
    @if ($category->expenses->isEmpty())
        <p>No expenses in this category.</p>
    @else
        <ul>
            @foreach ($category->expenses as $expense)
                <li>
                    <a href="{{ route('expenses.show', $expense) }}">
                        {{ $expense->date }} - EUR {{ number_format((float) $expense->amount, 2) }}
                    </a>
                    @if ($expense->notes)
                        ({{ $expense->notes }})
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
</body>
</html>
