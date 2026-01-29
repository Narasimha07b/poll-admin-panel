@extends('layouts.app')

@section('title', 'Edit Poll')

@section('content')
<div class="card">
    <h1 style="margin-bottom: 2rem;">Edit Poll</h1>
    
    <form method="POST" action="{{ route('polls.update', $poll) }}">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="question">Poll Question</label>
            <input type="text" id="question" name="question" class="form-control" value="{{ old('question', $poll->question) }}" required>
        </div>

        <div class="form-group">
            <label>Poll Options</label>
            <div id="options-container">
                @foreach($poll->options as $index => $option)
                    <div class="option-input-group">
                        <input type="text" name="options[]" class="form-control" value="{{ old('options.'.$index, $option->option_text) }}" required>
                        @if($index >= 2)
                            <button type="button" class="btn btn-danger" onclick="this.parentElement.remove()" style="padding: 0.5rem 1rem;">Remove</button>
                        @endif
                    </div>
                @endforeach
            </div>
            <button type="button" id="add-option" class="btn btn-secondary" style="margin-top: 0.5rem;">Add Option</button>
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">Update Poll</button>
            <a href="{{ route('polls.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script>
    let optionCount = {{ $poll->options->count() }};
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
