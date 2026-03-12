<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Details</title>
</head>
<body>
    <h1>Expense Details</h1>

    <p>Date: {{ $expense->date->format('Y-m-d') }}</p>
    <p>Amount: EUR {{ number_format((float) $expense->amount, 2) }}</p>
    <p>
        Category:
        @if ($expense->category)
            <a href="{{ route('categories.show', $expense->category) }}">{{ $expense->category->name }}</a>
        @else
            Unknown
        @endif
    </p>
    <p>Notes: {{ $expense->notes ?: '-' }}</p>

    <p>
        <a href="{{ route('expenses.edit', $expense) }}">Edit expense</a> |
        <a href="{{ route('expenses.index') }}">Back to expenses</a>
    </p>
</body>
</html>
