<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Expense</title>
</head>
<body>
    <h1>Edit Expense</h1>
    <p><a href="{{ route('expenses.index') }}">Back to expenses</a></p>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('expenses.update', $expense) }}">
        @csrf
        @method('PUT')

        <label for="date">Date</label>
        <input id="date" name="date" type="date" value="{{ old('date', $expense->date->format('Y-m-d')) }}" required>

        <label for="amount">Amount</label>
        <input id="amount" name="amount" type="text" value="{{ old('amount', $expense->amount) }}" required>

        <label for="category_id">Category</label>
        <select id="category_id" name="category_id" required>
            <option value="">Choose category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $expense->category_id) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <label for="notes">Notes</label>
        <textarea id="notes" name="notes">{{ old('notes', $expense->notes) }}</textarea>

        <button type="submit">Update</button>
    </form>
</body>
</html>
