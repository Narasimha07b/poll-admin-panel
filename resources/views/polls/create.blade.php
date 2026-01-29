@extends('layouts.app')

@section('title', 'Create Poll')

@section('content')
<div class="card">
    <h1 style="margin-bottom: 2rem;">Create New Poll</h1>
    
    <form method="POST" action="{{ route('polls.store') }}">
        @csrf
        
        <div class="form-group">
            <label for="question">Poll Question</label>
            <input type="text" id="question" name="question" class="form-control" value="{{ old('question') }}" required>
        </div>

        <div class="form-group">
            <label>Poll Options</label>
            <div id="options-container">
                <div class="option-input-group">
                    <input type="text" name="options[]" class="form-control" placeholder="Option 1" required>
                </div>
                <div class="option-input-group">
                    <input type="text" name="options[]" class="form-control" placeholder="Option 2" required>
                </div>
            </div>
            <button type="button" id="add-option" class="btn btn-secondary" style="margin-top: 0.5rem;">Add Option</button>
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">Create Poll</button>
            <a href="{{ route('polls.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script>
    let optionCount = 2;
    document.getElementById('add-option').addEventListener('click', function() {
        optionCount++;
        const container = document.getElementById('options-container');
        const newOption = document.createElement('div');
        newOption.className = 'option-input-group';
        newOption.innerHTML = `
            <input type="text" name="options[]" class="form-control" placeholder="Option ${optionCount}" required>
            <button type="button" class="btn btn-danger" onclick="this.parentElement.remove()" style="padding: 0.5rem 1rem;">Remove</button>
        `;
        container.appendChild(newOption);
    });
</script>
@endsection
