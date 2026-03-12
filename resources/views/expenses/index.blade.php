<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expenses</title>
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
        table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            text-align: left;
            padding: 0.75rem;
            border-bottom: 1px solid #e5e7eb;
        }
        th {
            background: #f3f4f6;
        }
        tr:last-child td {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <h1>Expenses</h1>
    <p>
        <a href="{{ route('categories.index') }}">View all categories</a> |
        <a href="{{ route('expenses.create') }}">Create expense</a>
    </p>

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    @if ($expenses->isEmpty())
        <p>No expenses found.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Category</th>
                    <th>Notes</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($expenses as $expense)
                    <tr>
                        <td>{{ $expense->date }}</td>
                        <td>EUR {{ number_format((float) $expense->amount, 2) }}</td>
                        <td>
                            @if ($expense->category)
                                <a href="{{ route('categories.show', $expense->category) }}">{{ $expense->category->name }}</a>
                            @else
                                Unknown
                            @endif
                        </td>
                        <td>{{ $expense->notes ?? '-' }}</td>
                        <td>
                            <a href="{{ route('expenses.show', $expense) }}">View</a>
                            <a href="{{ route('expenses.edit', $expense) }}">Edit</a>
                            <form method="POST" action="{{ route('expenses.destroy', $expense) }}" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
