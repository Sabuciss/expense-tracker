<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            margin: 2rem;
            background: #f8fafc;
            color: #1f2937;
        }
        a {
            color: #2563eb;
            text-decoration: none;
        }
        .card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
        }
        .badge {
            display: inline-block;
            width: 14px;
            height: 14px;
            border-radius: 999px;
            border: 1px solid #d1d5db;
            margin-right: 0.5rem;
            vertical-align: middle;
        }
        ul {
            margin-top: 0.75rem;
            padding-left: 1.25rem;
        }
    </style>
</head>
<body>
    <h1>Categories</h1>
    <p>
        <a href="{{ route('expenses.index') }}">View all expenses</a> |
        <a href="{{ route('categories.create') }}">Create category</a>
    </p>

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    @forelse ($categories as $category)
        <div class="card">
            <h2>
                <span class="badge" style="background-color: {{ $category->hex_color }};"></span>
                <a href="{{ route('categories.show', $category) }}">{{ $category->name }}</a>
                <small>({{ $category->hex_color }})</small>
            </h2>

            <p>
                <a href="{{ route('categories.edit', $category) }}">Edit</a>
            </p>
            <form method="POST" action="{{ route('categories.destroy', $category) }}">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>

            @if ($category->expenses->isEmpty())
                <p>No expenses in this category.</p>
            @else
                <ul>
                    @foreach ($category->expenses as $expense)
                        <li>
                            <a href="{{ route('expenses.show', $expense) }}">{{ $expense->date }} - EUR {{ number_format((float) $expense->amount, 2) }}</a>
                            @if ($expense->notes)
                                ({{ $expense->notes }})
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    @empty
        <p>No categories found.</p>
    @endforelse
</body>
</html>
